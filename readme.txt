=== Search Anything Anywhere ===
Contributors: iamsenthilprabu
Donate link: https://www.paypal.me/senthilprabu
Tags: search, taxonomy, filters, custom fields, sorting
Requires at least: 6.6
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: 1.1.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Add filters to WordPress search so visitors can narrow results by category, tag or custom taxonomy. Search selected custom fields too.

== Description ==

Help visitors find a post, page or guide even when they remember only a few details. Add filters to the core WordPress Search block or place the Search Anything Anywhere block on a page of your choice.

For example, someone planning a summer walk could search for **lake**, choose **Alpine Hikes** and **Day Hikes**, then select **Summer**. The results include posts in either category that also have the Summer tag.

= What you can do =

* **Choose your filters.** Show categories, tags or public custom taxonomies. Visitors can select several options and reset the search in one step.
* **Search beyond the title and content.** Include public term names and specific custom fields, such as a region or trail name.
* **Control the results.** Sort by relevance, date or title. Choose which post types to search from the homepage and optionally require a featured image.
* **Show post counts.** Sort filter options by name or count. The plugin caches counts and can refresh them when content changes.
* **Share a filtered search.** Enable friendly URLs so readers can bookmark a search or send someone the same results.

The form adapts to smaller screens and works with a keyboard. It uses native controls, loads its public assets only where the form appears and requires no frontend jQuery or Select2.

= Privacy and dependencies =

WordPress processes searches on your site. The plugin requires no external search service, API key or additional account. Custom-field search is optional. Only list fields whose values are safe for visitors to discover across all searchable post types.

== Installation ==

1. Check that the site runs WordPress 6.6 or later and PHP 7.4 or later.
2. Install Search Anything Anywhere from Plugins > Add New Plugin, or upload the built search-anything-anywhere.zip.
3. Activate the plugin. Open Settings > Search to configure it.
4. If you use friendly URLs, save Settings > Permalinks once after activation or upgrade.
5. Insert the Search Anything Anywhere block, or leave the core Search block replacement enabled.

== Frequently Asked Questions ==

= Can I keep my existing Search block? =

Yes. By default the plugin replaces the core Search block on the public site. To choose individual placements, turn off replacement under **Settings > Search > General** and insert the **Search Anything Anywhere** block. Custom theme search forms may work differently.

= Do I need Advanced Custom Fields (ACF)? =

No. The plugin can search ordinary WordPress post metadata as well as values stored by ACF. Use the field name, such as `trail_name`.

= Why did custom-field matches stop after upgrading? =

Version 1.1.0 requires an explicit list of public field names, even if field search was already enabled. In **Settings > Search > General**, enable **Search inside Advanced Custom Fields** and enter exact, comma-separated names under **Public field names**, for example `region, trail_name`. Save your changes and test while signed out.

An empty list searches no custom fields. Protected keys are excluded. A match can reveal a value even when your theme does not display it.

= Can I search custom post types? =

Yes, if the post type is public and included in WordPress search. Choose the homepage search scope under **Settings > Search > Miscellaneous**. Use **Taxonomies** to choose which public filters to display.

= Does the form work without JavaScript? =

Yes. Visitors can type a query, select filters, submit the form and reset it. JavaScript adds a search box to filter lists with more than eight options and builds friendly URLs when enabled.

= What do the numbers beside filter options mean? =

Each count includes published posts that belong directly to that term and fall within the selected post types. Password-protected posts are excluded. The counts do not change with the search text. If a count looks stale, clear the term cache under **Settings > Search > Miscellaneous**.

= How do friendly URLs work? =

With pretty permalinks and JavaScript enabled, the example above becomes `/search/lake/post/alpine-hikes+day-hikes+summer`. If two filters share a slug, the form can use a standard query string to preserve the exact selection. Set the priority under **Taxonomies** to resolve ambiguous slugs in existing friendly links.

= Does the plugin track or share searches? =

The plugin does not keep a search history or send queries to an external search provider. Search terms appear in URLs, so they may be saved in browser history, server logs or analytics tools configured separately on your site.

= Where can I find the source? =

The plugin includes readable JavaScript in `src/assets/js/` and rebuild instructions in `webpack.config.js`. The [source repository](https://github.com/SP-WordPress/search-anything-anywhere) includes the locked development dependencies and tests.

== Screenshots ==

1. A desktop search for “lake” returns three articles on Field Atlas, a demo site with a custom theme.
2. Type “hike” to narrow the category list, then combine Alpine Hikes and Day Hikes with the Summer tag.
3. The same search on a phone, with stacked filters and the first matching article.
4. Find the Search Anything Anywhere block in the editor and customize the search field placeholder.
5. General settings show the public fields region and trail_name, friendly URLs and Search block replacement.
6. Drag Categories and Tags into priority order to resolve matching slugs in friendly URLs.

== Changelog ==

= 1.1.0 =
* Limit custom-field search to explicitly selected public names. Preserve WordPress search restrictions.
* Use native checkboxes with keyboard support, optional filtering of long lists and a working form without JavaScript.
* Load public assets only on pages with a rendered form and batch term counts by taxonomy.
* Fix taxonomy priority, pagination and cache refresh after term assignments change.
* Declare the WordPress 6.6 editor runtime and PHP 7.4 minimum.

= 1.0.1 =
* Updated dependencies and maintenance tooling.

[Full changelog](https://github.com/SP-WordPress/search-anything-anywhere/blob/main/CHANGELOG.md)

== Upgrade Notice ==

= 1.1.0 =
Requires WordPress 6.6 and PHP 7.4. Choose Public field names under Settings > Search > General to resume field search. Save Permalinks for friendly URLs.

== Credits ==

Field search inspired by [Adam Balée's guide](https://adambalee.com/search-wordpress-by-custom-fields-without-a-plugin/).
