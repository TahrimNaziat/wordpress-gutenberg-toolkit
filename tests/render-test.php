<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Isolated renderer tests with lightweight WordPress API doubles; NOT a WordPress integration test.
define( 'ABSPATH', __DIR__ );
function __( $value, $domain ) { return $value; }
function esc_html( $value ) { return htmlspecialchars( $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ); }
function esc_attr( $value ) { return esc_html( $value ); }
function wp_parse_url( $url ) { return parse_url( $url ); }
function esc_url( $url, $protocols ) { return in_array( strtolower( parse_url( $url, PHP_URL_SCHEME ) ?? '' ), $protocols, true ) ? esc_html( $url ) : ''; }
function get_block_wrapper_attributes( $extra ) { return 'class="wp-block-portfolio-toolkit-notice ' . esc_attr( $extra['class'] ) . '"'; }
function render_notice( $attributes ) { ob_start(); require __DIR__ . '/../blocks/notice/render.php'; return ob_get_clean(); }
function check( $condition, $name ) { if ( ! $condition ) { fwrite( STDERR, "FAIL: $name\n" ); exit( 1 ); } echo "PASS: $name\n"; }
$html = render_notice( array( 'variant' => 'warning', 'level' => 3, 'heading' => 'Notice', 'message' => 'Details', 'linkLabel' => 'Read more', 'linkUrl' => 'https://example.org/?a=1&b=2' ) );
check( str_contains( $html, 'gnt-notice--warning' ), 'variant' );
check( str_contains( $html, '<h3 class="gnt-notice__heading">Notice</h3>' ), 'semantic heading' );
check( str_contains( $html, 'https://example.org/?a=1&amp;b=2' ), 'allowed URL escaped' );
$html = render_notice( array( 'variant' => '" onclick="bad()', 'level' => 'script', 'heading' => '<script>alert(1)</script>', 'message' => '<img src=x onerror=alert(1)>', 'linkLabel' => 'Click', 'linkUrl' => 'javascript:alert(1)' ) );
check( str_contains( $html, 'gnt-notice--info' ), 'invalid variant fallback' );
check( str_contains( $html, '<h2 class=' ), 'invalid heading level fallback' );
check( ! str_contains( $html, '<script>' ) && ! str_contains( $html, '<img' ) && str_contains( $html, '&lt;script&gt;' ), 'text escaped' );
check( ! str_contains( $html, 'href=' ), 'unsafe protocol omitted' );
foreach ( array( '//example.org', '/relative', 'https://user:password@example.org', 'data:text/html,bad' ) as $url ) {
    check( ! str_contains( render_notice( array( 'linkLabel' => 'Read', 'linkUrl' => $url ) ), 'href=' ), 'reject ' . $url );
}
check( ! str_contains( render_notice( array( 'linkUrl' => 'https://example.org', 'linkLabel' => ' ' ) ), 'href=' ), 'empty link label omitted' );
check( ! str_contains( render_notice( array( 'heading' => array(), 'message' => 99 ) ), 'gnt-notice__heading' ), 'malformed text ignored' );
