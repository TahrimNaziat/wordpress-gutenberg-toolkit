# Gutenberg Notice Toolkit

A small, original WordPress portfolio project: an accessible notice block with configurable heading, message, information/success/warning variants and an optional resource link. Created as an AI-assisted engineering sample, not a past client project.

## Design

- `block.json` defines a shared server/editor contract (Block API v3).
- A React-based editor component uses WordPress-provided packages; no third-party runtime assets or npm installation are needed.
- Inspector controls configure the notice type, semantic heading level and resource link.
- The dynamic PHP template allowlists CSS variants and heading levels, escapes text and restricts links to absolute HTTP(S) URLs. No external URL is fetched by the server.
- The front end requires no custom JavaScript. Visible type labels supplement color; links retain keyboard focus indicators. Accessibility conformance has not been audited.

## Install locally

Target: WordPress 6.3+ and PHP 8.0+. These are intended minimum versions, not a tested compatibility matrix.

1. Copy this repository's plugin folder into `wp-content/plugins/wordpress-gutenberg-toolkit/`, or install its plugin ZIP through Plugins → Add New → Upload Plugin.
2. Activate Gutenberg Notice Toolkit on a disposable local or staging installation.
3. Open a post in the block editor and insert **Accessible Notice**.
4. Edit the heading and body, select a variant and heading level, and optionally enter a link label and absolute URL.
5. Save, reload the editor and inspect the rendered page.

## Reproducible checks

From the repository root:

```sh
php -l wordpress-gutenberg-toolkit.php
php -l blocks/notice/render.php
php -l blocks/notice/index.asset.php
node --check blocks/notice/index.js
php tests/render-test.php
node tests/editor-test.cjs
```

The automated tests use lightweight WordPress API doubles. They verify renderer branch behavior, output escaping calls, URL and enum handling, block registration and editor control callbacks. They do not establish actual WordPress runtime compatibility, browser behavior or the correctness of WordPress's own escaping routines.

## Browser verification

Three standalone Chromium viewport scenarios passed (375px, 768px and 1280px), including layout overflow, semantic headings and keyboard focus. See [reproducible browser smoke tests](BROWSER-TESTS.md). This uses actual PHP output and CSS with WordPress API doubles, not a running WordPress editor.

## Interactive WordPress demonstration

[Launch in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2FTahrimNaziat%2Fwordpress-gutenberg-toolkit%2Fmain%2Fblueprint.json)

The [Blueprint](blueprint.json) installs the plugin from the public main branch, creates a synthetic front page containing all three notices, and asserts registration, saved block parsing and rendering. The setup uses a disposable site; no credentials, live customer content or paid services are required. Actual Blueprint execution and editor interaction remain pending verification. For a stable historical test, record the source commit and WordPress/PHP versions used.

## Manual acceptance gate (pending)

- Activate on a clean WordPress installation; confirm no PHP errors or editor console errors.
- Insert the block, edit every attribute, save, reload and confirm changes persist.
- Test each notice variant, H2/H3/H4, empty heading/body and optional link behavior.
- Try invalid link protocols using a disposable test post; verify no unsafe link is output.
- Confirm frontend rendering on a block theme and a classic theme; verify keyboard focus, mobile wrapping, contrast and heading order in the page context.
- Capture real screenshots and record WordPress/PHP/browser versions and results. Do not claim a pass until performed.

## Trade-offs

This intentionally uses WordPress-managed React and editor packages rather than introducing a bundling toolchain for one small block. A subsequent version could use `@wordpress/scripts`, real WordPress integration tests and Playwright browser tests. Dynamic output disappears if the plugin is disabled; the block attributes remain in post content. No database schema changes, external services, telemetry or client data are included.

## References

- https://developer.wordpress.org/block-editor/reference-guides/block-api/block-metadata/
- https://developer.wordpress.org/block-editor/getting-started/fundamentals/static-dynamic-rendering/
- https://developer.wordpress.org/block-editor/getting-started/fundamentals/registration-of-a-block/

License: GPL-2.0-or-later (see LICENSE).
