# kicksite-connect

WordPress plugin for Kicksite integrations and connections.

## Site identity marker

The plugin prints a hidden meta tag into the head of every front-end page.
Its name and content are a fixed contract with a separate Kicksite service:
**never rename it, change its value, or gate it on configuration.**

`tests/Unit/SiteMarkerTest.php` asserts the exact tag as a hard-coded literal,
so any change to it fails the suite loudly. If the tag genuinely must change,
the old one stays in place alongside the new one until the consuming service
has been updated and confirmed.

Background and rationale: see "Kicksite Connect — site identity marker" in
Nexus.

## Conversion script

The plugin prints `<script src="https://{subdomain}.kicksite.net/conversion.js" async></script>`
at the end of every front-end page, using the subdomain from Kicksite Integration
Settings. No subdomain, no tag.

The script is served by kicksite-web. It loads the school's Google, Meta and GTM
tags from Kicksite → Settings → Integrations → Ad Conversion Tags, and fires
conversion events when an embedded Kicksite form submits. It does nothing for a
school with no IDs set, and runs once per page even if the tag appears twice, so
a copy pasted into Theme Scripts is harmless.

## Tests

```bash
composer install        # first time only
vendor/bin/phpunit --testdox
```
