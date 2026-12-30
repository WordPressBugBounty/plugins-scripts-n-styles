=== Scripts n Styles ===
Contributors: WraithKenny, CaptainN
Tags: admin, CSS, javascript, code, Style
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.6.1
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

This plugin allows Admin users to individually add HTML, custom CSS, Classes and JavaScript directly to Post, Pages or any other custom post types.

== Description ==

This plugin allows Admin users the ability to add custom CSS and JavaScript directly into individual Post, Pages or any other registered custom post types. You can also add classes to the body tag and the post container. There is a Global settings page for which you can write Scripts n Styles for the entire blog.

Admin's can also add classes to the TinyMCE "Formats" dropdown which users can use to style posts and pages directly. As of Scripts n Styles 3+ styles are reflected in the post editor.

Because only well trusted users should ever be allowed to insert JavaScript directly into the pages of your site, this plugin restricts usage to admin type users. Admin's have access to even more sensitive areas by definition, so that should be relatively safe ;)

= Notes about the implementation: =

*   Admin users, or more specifically, *any user with the `manage_options` and `unfiltered_html` capabilities* (which by default is *only* the admin type user) can use this plugin's functionality. Some plugins extend user rolls, and so this plugin would naturally extend include rolls that have the appropriate capability.
*   CSS Styles are embeded, not linked, at the bottom of the `head` element with `style` tags by using `wp-head`. If your theme doesn't have this hook, this plugin (as well as most others) won't work.
*   JavaScript is embeded, not linked, at the bottom of the `body` (or `head`) element with `script` tags by using `wp-footer` (or `wp-head`). If your theme doesn't have this hook, this plugin (as well as most others) won't work.
*   **There is no input validation.** This plugin puts exactly what you type in the meta box directly into the `html` with no error checking. You are an Admin, and we trust you to be carefull. Try not to break anything.
*   Do to the licensing of the libraries used, this plugin is released "GPL 3.0 or later" if you care about those things.

== Installation ==

This plugin does not require any special activation or template tags. Just get it from wordpress.org/extend, install and activate like normal.

== Frequently Asked Questions ==

= Will I lose all of my custom Styles and Scripts if I uninstall the plugin? =

Not by default. Your data stays in the database, so it will still be there if you install the plugin again. While the plugin is inactive or uninstalled, your Styles, Scripts and HTML aren't added to your site, and its shortcodes show as plain text.

= How do I delete my data when I uninstall? =

On the plugin's Settings page, set "Delete Data When Uninstalling" to "yes" and save before you uninstall. **This deletes all of your custom Styles, Scripts, HTML, classes and shortcodes, and the plugin's settings. It can't be undone**, so back up anything you want to keep first.

== Screenshots ==

1. Settings Page for Writing Scripts n Styles that apply to the whole blog.
2. The Scripts panel of the Meta Box.
3. The Styles panel of the Meta Box.
4. The Classes panel. Add classes to the Style dropdown!
5. Enqueue panel. You can enqueue jQuery from here if you need!
6. Your styles are reflected in the Editor.

== Changelog ==

= 3.6.1 =
* Fix the plugin slowing down typing in the Block Editor. Thanks to mt8biz for finding the cause and sharing a fix
* If you installed the "Scripts n Styles Fix" patch plugin for this, please remove it. It's no longer needed, and it replaces part of this plugin with an older version

= 3.6.0 =
* Requires WordPress 5.8. PHP 7.4 is still the minimum
* Fix the "Hide Metabox by default" setting, which worked in reverse. Your site keeps its current behavior, so the Settings page may now show the opposite of what you chose before. If that isn't what you want, change it and save
* Fix the "Automatically add paragraphs" setting of the Hoops widget, which could not be turned off in the Widgets screen. If you had turned it off, untick it and save the widget again
* Fix shortcode names that contain quotes, apostrophes or spaces when adding, updating, deleting or saving them on a post. Names that were already changed (for example to include %22 or a backslash) need to be corrected by hand
* Fix deleting classes from the Formats dropdown when the title contains quotes
* Fix the redirect after changing the menu position, and an error when saving without any settings
* The Usage page now lists HTML and shortcodes, and includes post types that are excluded from search
* Remove the Save button from the Usage page, which has nothing to save
* Multisite: uninstalling now deletes the data of every site that has "Delete Data When Uninstalling" set to "yes", instead of only the main site
* For themes that support Scripts n Styles: saving one theme's files no longer deletes the saved files of other themes, browsers load the new CSS after a change, and the "Settings saved" message shows again
* Fix several PHP warnings and replace deprecated WordPress functions

= 3.5.11 =
* Fix backslashes being removed from a post's scripts, styles, HTML and shortcodes when using the buttons in the metabox. Code that already lost its backslashes needs to be corrected by hand

= 3.5.10 =
* Fix shortcodes being lost on save when a shortcode name contains a quotation mark
* Check permissions for the specific post when saving
* Stop overriding other plugins that filter post metadata updates
* Uninstall now removes all of the plugin's data when that option is enabled

= 3.5.9 =
* Security: Fix missing authorization on the editor styles endpoint (CVE-2026-62042)

= 3.5.8 =
* Hardening select fields

= 3.5.7 =
* Hardening meta

= 3.5.5 =
* Restore activation hook

= 3.5.4 =
* Hardening

= 3.5.3 =
* No longer auto upgrading meta
* DISALLOW_UNFILTERED_HTML disables everything, not just admin screens

= 3.5.2 =
* Fix PHP 8 notice

= 3.5.1 =
* Fix JS error in Classic mode

= 3.5 =
* Fix some functionality for Gutenberg
* Add arbitrary HTML fields

= 3.4.4 =
* Rename codemirror handle for compatibility

= 3.4.3 =
* No newline at end of file
* Remove closing php tags
* More guards against PHP 7.1 array conversion breaking change

= 3.4.2 =
* Silence alert debug message.

= 3.4.1 =
* Fix meta box saving.

= 3.4 =
* Add option to not delete data on uninstall
* Version 4.0 will drop php support under 5.4
* This version disables updates for installs with php < 5.4
* 4.0 will launch when most have updated to 3.4 :) (and when it's done.)

= 3.3 =
* See the github repo commits

= 3.2.1 =
* metabox add shortcode bugfix

= 3.2 =
* Add AJAX to Shortcode Tab
* Add "Chosen" for selects
* General UI Improvements
* Add CoffeeScript Support
* Add Hoops Widget
* Add Global Hoops Shortcodes
* Add Markdown mode to code editor
* Add (fix) code editor themes
* Theme Support (Beta Feature)

= 3.1.1 =
* Add (fix) CodeMirror Themes

= 3.1 =
* Feature: Dynamic Shortcodes.
* Feature: LESS.js support.
* Bug Fix: Proper output escaping.

= 3.0.3 =
* Bug Fix: wpautop formatting.

= 3.0.2 =
* Bug Fix: Fatal Error on post save

= 3.0.1 =
* Option to show Metabox by default
* Check upgrade in more places
* Fix double Settings Message on general-options
* Fix empty post showing on usage
* Cleaned up constants (internal)

= 3 =
* AJAX Saving of Meta-box
* Dynamically populate the Styles Dropdown for TinyMCE
* Styles preview in Post Editor
* Enqueue dependant scripts if you need (like jQuery)
* Adjustable menu placement
* CodeMirror Themes

= 2.0.3 =
* fixed some bugs

= 2.0.1 =
* Better selection of `post_types` to add Scripts-n-Styles
* micro-optimization for storage of class names.
* Adds option page for globally adding Scripts and Styles.
* Defined a later priority for Scripts n Styles to print after other scripts and styles.
* Added a box for Scripts to be included in the `head`.
* Better adherence to coding standards.
* Tabbed interface on metabox
* added CodeMirror
* began contextual help

= 1.0.2 =
* Added fields for `body_clas`s and `post_class`
* Merged meta boxes
* Cleaned up code
* Improved compatibility
* Added Screenshot

= 1.0.1 =
* Some small plugin meta data updates.

= 1.0 =
* Initial Release.

== Upgrade Notice ==

= 3.6.1 =
Fixes slow typing in the Block Editor. If you use the "Scripts n Styles Fix" patch plugin, please remove it; it's no longer needed.

= 3.6.0 =
Requires WordPress 5.8. The "Hide Metabox by default" setting worked in reverse and may now show the opposite value; your site's behavior does not change.

= 3.3 =
Bug fixes and lib upgrades

= 3.2.1 =
Bug fix (add shortcode)

= 3.2 =
New Major Features

= 3.1.1 =
Add (fix) CodeMirror Themes

= 3.1 =
New Features and Bug fixes

= 3.0.3 =
Bug fix (wpauto issue)

= 3.0.2 =
Bug fix

= 3.0.1 =
Bug fixes

= 3 =
Adds new features.

= 2 =
Adds new features.

= 1.0.3 =
Adds a few new features.

= 1.0.2 =
Minor update. Adds a few new features.

= 1.0.1 =
Some small plugin meta data updates.

= 1.0 =
Initial Release, there is nothing to upgrade from.
