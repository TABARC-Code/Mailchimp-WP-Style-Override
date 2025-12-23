<?php
/**
 * Plugin Name: Mailchimp WP Style Override
 * Plugin URI: https://github.com/TABARC-Code/
 * Description: Loads a small, scoped stylesheet to override Mailchimp embed form styling, without turning your theme into a crime scene.
 * Version: 2.0.0.1
 * Author: TABARC-Code
 * Text Domain: mailchimp-wp-style-override
 *
 * Notes:
 * - This plugin is intentionally boring. If you want a settings UI for CSS, you probably want a different plugin.
 * - We enqueue one stylesheet. That’s the whole trick. The rest is your theme being weird.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('MC_WP_STYLE_OVERRIDE_VERSION', '2.0.0.1');
define('MC_WP_STYLE_OVERRIDE_FILE', __FILE__);
define('MC_WP_STYLE_OVERRIDE_DIR', plugin_dir_path(__FILE__));
define('MC_WP_STYLE_OVERRIDE_URL', plugin_dir_url(__FILE__));

/**
 * Enqueue the override CSS.
 *
 * Slightly jaded maintainer note:
 * - If you enqueue globally, you’ll eventually hit a page where it collides with something else.
 * - But conditional enqueue requires a UI or shortcodes or heuristics, which all turn into feature creep.
 * - So yes: global enqueue by default. If that bites you, scope your selectors in the CSS.
 */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'mailchimp-wp-style-override',
        MC_WP_STYLE_OVERRIDE_URL . 'src/mailchimp-override.css',
        [],
        MC_WP_STYLE_OVERRIDE_VERSION
    );
}, 20);

/**
 * Admin side: nothing.
 * Because the fastest path to a messy plugin is “just add a settings page”.
 * If you truly need it, do it properly: capability checks, nonces, sanitisation, escaping.
 * Future-me would rather not.
 */
