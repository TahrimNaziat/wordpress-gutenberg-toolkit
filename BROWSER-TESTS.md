# Offline browser smoke test

**Run date:** 2026-12-05. Chromium 144.0.7559.96. Actual plugin PHP template and CSS with minimal WordPress API doubles. The HTML fixture is rendered with PHP CLI, then loaded in Chromium using Playwright.

## Reproduce

With PHP CLI, Python, Playwright and Chromium installed, from the repository root:

```sh
python tests/browser_check.py --screenshots screenshots
```

Use `--chromium /path/to/chromium` to select an installed browser. For Playwright-managed Chromium, install it using the official Playwright instructions. The test never follows the sample link and uses no customer data.

## Recorded result

```text
Chromium 144.0.7559.96
PASS: 375px — three variants, headings, no horizontal overflow, distinct colors, keyboard focus and link
PASS: 768px — three variants, headings, no horizontal overflow, distinct colors, keyboard focus and link
PASS: 1280px — three variants, headings, no horizontal overflow, distinct colors, keyboard focus and link
```

Three viewport scenarios passed, separate from the 15 isolated regression checks. Screenshots can be generated locally by the test command.

## Limitations

This is not a running WordPress site, Gutenberg editor test, theme compatibility check, accessibility certification or live production validation. It exercises the renderer and styles in a standalone HTML fixture, with actual keyboard focus and layout assertions. Full WordPress installation, edit/save/reload, theme and broader accessibility testing remain pending.
