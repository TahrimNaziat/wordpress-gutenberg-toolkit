<?php
// Offline HTML fixture: actual plugin template, lightweight WordPress API doubles.
// Run via CLI only; never install this test in a production site.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('ABSPATH', __DIR__);
function __($value, $domain) { return $value; }
function esc_html($value) { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function esc_attr($value) { return esc_html($value); }
function wp_parse_url($url) { return parse_url($url); }
function esc_url($url, $protocols) { return in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), $protocols, true) ? esc_html($url) : ''; }
function get_block_wrapper_attributes($extra) { return 'class="wp-block-portfolio-toolkit-notice ' . esc_attr($extra['class']) . '"'; }
$fixtures = [
    ['variant'=>'info', 'level'=>2, 'heading'=>'Scheduled maintenance', 'message'=>'The example website will be offline briefly while updates are installed.', 'linkLabel'=>'Maintenance information', 'linkUrl'=>'https://example.org/maintenance'],
    ['variant'=>'success', 'level'=>2, 'heading'=>'Update complete', 'message'=>'The requested changes have been saved.'],
    ['variant'=>'warning', 'level'=>2, 'heading'=>'Action required', 'message'=>'Review your settings before continuing.'],
];
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Gutenberg Notice Toolkit — offline renderer fixture</title>
<style>
body { margin:0; background:#fff; color:#162738; font:16px/1.5 system-ui,sans-serif; }
main { max-width:760px; margin:auto; padding:24px; box-sizing:border-box; }
h1 { font-size:1.7rem; line-height:1.2; } .gnt-notice { margin:16px 0; }
<?php readfile(__DIR__ . '/../blocks/notice/style.css'); ?>
</style></head><body><main>
<h1>Gutenberg Notice Toolkit</h1><p>Offline renderer fixture — actual plugin PHP and CSS with WordPress API doubles. Not a live WordPress screenshot.</p>
<?php foreach ($fixtures as $attributes) { require __DIR__ . '/../blocks/notice/render.php'; } ?>
</main></body></html>
