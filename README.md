![Keron Rose – Editorial](cover.svg)

# Digipreneur Editorial

A three-collection WordPress publication with reading tools, a podcast sidebar, Google favourites and an interactive contents panel.

[Download the ZIP](./digipreneur-editorial.zip?raw=true) · [View the original site](https://keronrose.com/blog/)

**Developer preview v0.1.0** · Reusable edition adapted from KeronRose.com. Test in staging before deployment. For WordPress 6.0+ and PHP 7.4+, use Plugins → Add Plugin → Upload Plugin, select the named ZIP and activate it. Use a modern browser.

![Digipreneur Editorial design](screenshot.jpg)

Original KeronRose.com design. The public edition uses your own content and theme.

## Create a publication

Use a classic theme with get_header and get_footer. Under Settings → Reading choose a posts page. Activation replaces the posts index and published single-post templates. Block themes, previews and password prompts retain their templates.

- Posts in category slug case-study appear under My Portfolio.
- Posts in the-entrepreneur-journey appear under My Journey.
- Other posts appear under My Insights.

Open a published post as an administrator. Expand Article placement to override its collection or feature it. The homepage falls back to recent stories. Clear page caches after edits and bypass them for logged-in users.

## Reading experience

Filter and search the archive, save articles in local browser storage, change type size, print, share, or jump between headings. The Google preferred-source link uses your site host. Eligibility depends on Google. Author photos follow WordPress avatar settings.

To enable the latest podcast enclosure add a filter in a site plugin with your own trusted HTTPS feed

    add_filter('dpe_podcast_feed', function () {
        return 'https://example.org/feed.xml';
    });

WordPress fetches the feed server-side and caches it. The audio host receives playback requests. The template builds a list of matching IDs for manual assignments. Benchmark it on large archives.

## Staging check

Try an empty category, a pinned post, a search with no matches, pagination and a protected post. Check a long post with three H2s at mobile width, reopen a saved article and test comments and print preview.

## Credits

Built by [Keron Rose](https://keronrose.com/) with AI-assisted development. [More projects](https://github.com/keronrose) · [Website case study](https://github.com/keronrose/keronrose-website)

Code is GPL-2.0-or-later. Screenshots, branding and third-party material are shown for reference and excluded from the code license.

## Try this walkthrough

Open a long article, jump to a section and return to the list. Check that the active collection remains clear when a reader switches between a phone and a desktop.

[More projects by Keron Rose](https://github.com/keronrose/keronrose) · [Digipreneur Network](https://github.com/keronrose/digipreneur-portfolio) · [Luna product tour](https://github.com/keronrose/luna)
