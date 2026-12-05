# Initial verification

PHP 8.4.24; Node.js 22.16.0. Local isolated tests; no WordPress runtime or browser integration test executed.

```text
No syntax errors detected in wordpress-gutenberg-toolkit.php
No syntax errors detected in blocks/notice/index.asset.php
No syntax errors detected in blocks/notice/render.php
PASS: JavaScript syntax
PASS: JSON parses
PASS: variant
PASS: semantic heading
PASS: allowed URL escaped
PASS: invalid variant fallback
PASS: invalid heading level fallback
PASS: text escaped
PASS: unsafe protocol omitted
PASS: reject //example.org
PASS: reject /relative
PASS: reject https://user:password@example.org
PASS: reject data:text/html,bad
PASS: empty link label omitted
PASS: malformed text ignored
PASS: metadata name and dynamic save
PASS: editor controls update expected attributes
```
