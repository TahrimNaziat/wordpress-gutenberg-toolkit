"""Offline renderer browser smoke test. Requires PHP CLI, Playwright Python and Chromium."""
import argparse
import pathlib
import subprocess
from playwright.sync_api import sync_playwright

parser = argparse.ArgumentParser()
parser.add_argument('--chromium', help='Optional installed Chromium executable')
parser.add_argument('--screenshots', type=pathlib.Path)
args = parser.parse_args()
fixture = pathlib.Path(__file__).with_name('render-demo.php')
html = subprocess.check_output(['php', str(fixture)], text=True)
with sync_playwright() as p:
    options = {'executable_path': args.chromium} if args.chromium else {}
    browser = p.chromium.launch(**options)
    print('Chromium', browser.version)
    for width in (375, 768, 1280):
        page = browser.new_page(viewport={'width': width, 'height': 900})
        page.set_content(html)
        assert page.locator('.gnt-notice').count() == 3
        assert page.locator('.gnt-notice h2').count() == 3
        assert page.evaluate('document.documentElement.scrollWidth <= innerWidth')
        for notice in page.locator('.gnt-notice').all():
            assert notice.evaluate('(el) => el.scrollWidth <= el.clientWidth')
        colors = page.locator('.gnt-notice').evaluate_all('(nodes) => nodes.map(n => getComputedStyle(n).backgroundColor)')
        assert len(set(colors)) == 3
        page.keyboard.press('Tab')
        link = page.get_by_role('link', name='Maintenance information')
        assert link.evaluate('(el) => document.activeElement === el')
        assert link.evaluate('(el) => getComputedStyle(el).outlineStyle !== "none" && parseFloat(getComputedStyle(el).outlineWidth) >= 2')
        assert link.get_attribute('href') == 'https://example.org/maintenance'
        if args.screenshots:
            args.screenshots.mkdir(parents=True, exist_ok=True)
            page.screenshot(path=str(args.screenshots / f'notice-{width}.png'), full_page=True)
        print(f'PASS: {width}px — three variants, headings, no horizontal overflow, distinct colors, keyboard focus and link')
        page.close()
    browser.close()
