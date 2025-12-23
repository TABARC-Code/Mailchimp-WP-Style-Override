# Mailchimp WP Style Override

WordPress plugin to override Mailchimp embed styling where themes and page builders insist on “helping”.

It’s small on purpose. The CSS surface area is a liability: the more selectors you ship, the more you’ll be debugging someone else’s theme at midnight.

## What it does
- Ships **scoped** CSS so it targets Mailchimp forms rather than every form on the site.

- Loads a small stylesheet to normalise/override Mailchimp embed output
- Keeps changes contained (no global style wrecking unless you configure it that way)

## Idiot’s guide
1. Install the plugin (upload ZIP or copy folder into `wp-content/plugins/`)
2. Activate **Mailchimp WP Style Override**
3. Check a page with a Mailchimp embed form
4. If it still looks wrong, your theme is probably doing something “creative”. Use browser dev tools and adjust the CSS file in `assets/` accordingly.

## Repo notes
- Branding assets live in `.branding/`
- Author: TABARC-Code
- Plugin URI: https://github.com/TABARC-Code/

## Licence
Use it, fork it, fix it. Just don’t pretend WordPress is predictable.
