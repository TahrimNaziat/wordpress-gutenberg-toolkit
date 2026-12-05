<?php
/** @var array $attributes */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$variant = $attributes['variant'] ?? 'info';
if ( ! in_array( $variant, array( 'info', 'success', 'warning' ), true ) ) {
    $variant = 'info';
}
$level = $attributes['level'] ?? 2;
if ( ! in_array( $level, array( 2, 3, 4 ), true ) ) {
    $level = 2;
}
$heading = is_string( $attributes['heading'] ?? null ) ? trim( $attributes['heading'] ) : '';
$message = is_string( $attributes['message'] ?? null ) ? $attributes['message'] : '';
$label   = is_string( $attributes['linkLabel'] ?? null ) ? trim( $attributes['linkLabel'] ) : '';
$raw_url = is_string( $attributes['linkUrl'] ?? null ) ? trim( $attributes['linkUrl'] ) : '';
$url = '';
$parts = wp_parse_url( $raw_url );
if ( is_array( $parts ) && ! empty( $parts['host'] ) && isset( $parts['scheme'] ) && in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) && ! isset( $parts['user'] ) && ! isset( $parts['pass'] ) ) {
    $url = esc_url( $raw_url, array( 'http', 'https' ) );
}
$labels = array(
    'info' => __( 'Information', 'gutenberg-notice-toolkit' ),
    'success' => __( 'Success', 'gutenberg-notice-toolkit' ),
    'warning' => __( 'Warning', 'gutenberg-notice-toolkit' ),
);
$tag = 'h' . $level; // Safe: the level is strictly allowlisted above.
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'gnt-notice gnt-notice--' . $variant ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core API returns escaped attributes. ?>>
    <p class="gnt-notice__type"><?php echo esc_html( $labels[ $variant ] ); ?></p>
    <?php if ( '' !== $heading ) : ?>
        <<?php echo esc_attr( $tag ); ?> class="gnt-notice__heading"><?php echo esc_html( $heading ); ?></<?php echo esc_attr( $tag ); ?>>
    <?php endif; ?>
    <?php if ( '' !== trim( $message ) ) : ?>
        <p class="gnt-notice__message"><?php echo esc_html( $message ); ?></p>
    <?php endif; ?>
    <?php if ( '' !== $url && '' !== $label ) : ?>
        <p><a class="gnt-notice__link" href="<?php echo $url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Already escaped with esc_url above. ?>"><?php echo esc_html( $label ); ?></a></p>
    <?php endif; ?>
</div>
