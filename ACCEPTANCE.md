# Reviewer acceptance checklist

Open the [disposable WordPress demonstration](https://playground.wordpress.net/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2FTahrimNaziat%2Fwordpress-gutenberg-toolkit%2Fmain%2Fblueprint.json). Do not use a production site. The setup assertions run in WordPress itself; a successful setup is not a substitute for the editor checks below.

| Check | Expected behavior | Result |
|---|---|---|
| Open sample front page | Information, success and warning notices render with distinct text labels | Pending |
| Edit the sample page | Block editor opens without an invalid-block warning | Pending |
| Change heading, message and type | Editor reflects the change; save, reload and view the page to confirm persistence | Pending |
| Change heading level to H3 | Frontend uses H3 for the selected notice | Pending |
| Add a new Accessible Notice block | Inserter finds the block and default attributes appear | Pending |
| Set a valid absolute HTTPS link | Frontend displays a keyboard-focusable link | Pending |
| Enter an unsupported URL scheme | Frontend omits the unsafe link | Pending |
| Remove link label or URL | Frontend omits the link | Pending |
| Check mobile and keyboard use | No horizontal overflow; focus is visible; labels distinguish notice types | Pending |

Record the repository commit, WordPress version, PHP version, browser version and screenshots of the editor and frontend. Report actual observations, not assumed passes. Use only synthetic content.

## Engineering discussion

- **Why dynamic rendering?** Block attributes persist in post content; the PHP template centralizes markup and escaping. If the plugin is disabled the dynamic block has no saved HTML fallback.
- **Why avoid a build step?** WordPress supplies React and the editor packages. This keeps a small sample easy to install; a larger project would benefit from a conventional build and lint pipeline.
- **Where is output validated?** The renderer allowlists the notice variant and heading level, escapes text and permits only absolute HTTP(S) resource links. The editor UI is not a security boundary.
- **What has been verified already?** Isolated PHP and JS checks and standalone Chromium viewport tests. Live editor save/reload, theme compatibility and a full accessibility audit are distinct acceptance gates.

No real customer data, API keys or paid external services are necessary.
