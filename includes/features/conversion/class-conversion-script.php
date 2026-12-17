<?php

class Kicksite_Conversion_Script
{
  // Builds the tag that loads the school's conversion.js from Kicksite. That
  // script loads the school's Google, Meta and GTM tags and fires conversion
  // events when an embedded Kicksite form submits. With no subdomain there is
  // no school to load it for, so there is no tag.
  public static function get_script_tag() {
    $subdomain = trim( (string) get_option( KICKSITE_SUBDOMAIN_OPTION ) );

    if ( '' === $subdomain ) {
      return '';
    }

    return sprintf(
      '<script src="%s" async></script>',
      esc_url( "https://{$subdomain}.kicksite.net/conversion.js" )
    );
  }

  // Prints the tag at the end of every front-end page.
  public function render_script() {
    $tag = self::get_script_tag();

    if ( '' !== $tag ) {
      echo $tag . "\n";
    }
  }
}
