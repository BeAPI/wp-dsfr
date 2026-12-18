<?php
// IMG OR SVG

use function Beapi\Theme\Dsfr\Helpers\Svg\get_the_attachment_svg;

$attachment_id = ! empty( $args['attachment_id'] ) ? (int) $args['attachment_id'] : 0;
$size          = ! empty( $args['size'] ) ? $args['size'] : '';
$class         = ! empty( $args['class'] ) ? $args['class'] : '';

if ( empty( $attachment_id ) ) {
	return;
}

// SVG files are inlined after sanitization, other images use the core markup.
$svg = get_the_attachment_svg( $attachment_id, $class );

if ( ! empty( $svg ) ) {
	echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitized by wp_kses() in the Svg service.
	return;
}

echo wp_get_attachment_image( $attachment_id, $size, false, [ 'class' => $class ] );
