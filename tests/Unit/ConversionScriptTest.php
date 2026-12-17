<?php

use PHPUnit\Framework\TestCase;

/**
 * Tests for includes/features/conversion/class-conversion-script.php
 *
 * The tag loads conversion.js from kicksite-web, which serves it at
 * https://{subdomain}.kicksite.net/conversion.js. The expected tag is a
 * hard-coded literal rather than built from constants, so a change to the URL
 * or the tag fails here instead of silently breaking conversion tracking on
 * every site.
 */
class ConversionScriptTest extends TestCase
{
  /** The exact tag for a school whose subdomain is "testschool". */
  private const EXPECTED_TAG = '<script src="https://testschool.kicksite.net/conversion.js" async></script>';

  protected function setUp(): void
  {
    $GLOBALS['kicksite_test_options'] = [ 'kicksite_subdomain' => 'testschool' ];
  }

  protected function tearDown(): void
  {
    $GLOBALS['kicksite_test_options'] = [];
  }

  public function test_script_tag_loads_conversion_js_for_the_school(): void
  {
    $this->assertSame( self::EXPECTED_TAG, Kicksite_Conversion_Script::get_script_tag() );
  }

  public function test_whitespace_around_the_subdomain_is_ignored(): void
  {
    $GLOBALS['kicksite_test_options'] = [ 'kicksite_subdomain' => "  testschool\n" ];

    $this->assertSame( self::EXPECTED_TAG, Kicksite_Conversion_Script::get_script_tag() );
  }

  public function test_no_tag_without_a_subdomain(): void
  {
    $GLOBALS['kicksite_test_options'] = [];

    $this->assertSame( '', Kicksite_Conversion_Script::get_script_tag() );
  }

  public function test_render_script_prints_the_tag(): void
  {
    ob_start();
    ( new Kicksite_Conversion_Script() )->render_script();
    $output = ob_get_clean();

    $this->assertSame( self::EXPECTED_TAG . "\n", $output );
  }

  public function test_render_script_prints_nothing_without_a_subdomain(): void
  {
    $GLOBALS['kicksite_test_options'] = [];

    ob_start();
    ( new Kicksite_Conversion_Script() )->render_script();
    $output = ob_get_clean();

    $this->assertSame( '', $output );
  }

  public function test_script_is_registered_once_on_wp_footer(): void
  {
    $wp_footer_callbacks = array_filter(
      $GLOBALS['kicksite_test_hooks'],
      fn( $registered ) => $registered['hook'] === 'wp_footer'
    );

    $conversion_hooks = array_filter(
      $wp_footer_callbacks,
      fn( $registered ) => is_array( $registered['callback'] )
        && $registered['callback'][0] instanceof Kicksite_Conversion_Script
        && $registered['callback'][1] === 'render_script'
    );

    $this->assertCount(
      1,
      $conversion_hooks,
      'The conversion script must be printed once at the end of every front-end page.'
    );
  }
}
