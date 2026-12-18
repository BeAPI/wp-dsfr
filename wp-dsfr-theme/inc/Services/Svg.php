<?php

namespace Beapi\Theme\Dsfr\Services;

use Beapi\Theme\Dsfr\Service;
use Beapi\Theme\Dsfr\Service_Container;

/**
 * Class Svg
 *
 * @package Beapi\Theme\Dsfr
 */
class Svg implements Service {

	/**
	 * @param Service_Container $container
	 */
	public function register( Service_Container $container ): void {
		add_filter( 'wp_kses_allowed_html', [ $this, 'allow_svg_tag' ], 10, 2 );
	}

	/**
	 * @param Service_Container $container
	 */
	public function boot( Service_Container $container ): void {
	}

	/**
	 * @return string
	 */
	public function get_service_name(): string {
		return 'svg';
	}

	/**
	 * @param string $icon_class
	 * @param array  $additionnal_classes
	 *
	 * @return string
	 */
	public function get_the_icon( string $icon_class, array $additionnal_classes = [] ): string {
		if ( empty( $icon_class ) ) {
			return '';
		}

		$sprite_name = 'icons';

		if ( false !== strpos( $icon_class, '/' ) ) {
			$sprite_name = strtok( $icon_class, '/' );
			$icon_class  = substr( $icon_class, strpos( $icon_class, '/' ) + 1 );
		}

		$icon_slug = strpos( $icon_class, 'icon-' ) === 0 ? $icon_class : sprintf( 'icon-%s', $icon_class );
		$classes   = [ 'icon', $icon_slug ];
		$classes   = array_merge( $classes, $additionnal_classes );
		$classes   = array_map( 'sanitize_html_class', $classes );

		return sprintf( '<svg class="%s" aria-hidden="true" focusable="false"><use href="%s#%s"></use></svg>', implode( ' ', $classes ), \get_theme_file_uri( sprintf( '/dist/icons/%s.svg', $sprite_name ) ), $icon_slug ); //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * @param string $icon_class
	 * @param array $additionnal_classes
	 */
	public function the_icon( string $icon_class, array $additionnal_classes = [] ): void {
		echo $this->get_the_icon( $icon_class, $additionnal_classes ); //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Get an SVG attachment as inline markup, sanitized
	 *
	 * The SVG is decorative: it is hidden from assistive technologies.
	 *
	 * @param int    $attachment_id
	 * @param string $class
	 *
	 * @return string Empty string when the attachment is not a readable SVG.
	 */
	public function get_the_attachment_svg( int $attachment_id, string $class = '' ): string {
		// The stored MIME type does not depend on the SVG uploads allowed for the current user.
		if ( 'image/svg+xml' !== get_post_mime_type( $attachment_id ) ) {
			return '';
		}

		$file_path = get_attached_file( $attachment_id );

		if ( empty( $file_path ) || ! is_readable( $file_path ) ) {
			return '';
		}

		$svg = file_get_contents( $file_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		if ( empty( $svg ) ) {
			return '';
		}

		// Drop the XML prolog, doctype and comments before the root element.
		$svg_start = stripos( $svg, '<svg' );

		if ( false === $svg_start ) {
			return '';
		}

		// Uploaded files are untrusted: strip scripts, event handlers and unsafe URLs.
		$svg = wp_kses( substr( $svg, $svg_start ), $this->get_allowed_svg_tags() );

		$processor = new \WP_HTML_Tag_Processor( $svg );

		if ( ! $processor->next_tag( 'svg' ) ) {
			return '';
		}

		$processor->remove_attribute( 'role' );
		$processor->set_attribute( 'aria-hidden', 'true' );
		$processor->set_attribute( 'focusable', 'false' );

		if ( ! empty( $class ) ) {
			$processor->add_class( $class );
		}

		return $processor->get_updated_html();
	}

	/**
	 * Allowed tags and attributes for SVG files uploaded to the media library
	 *
	 * Kept apart from allow_svg_tag(), which applies to every kses context.
	 *
	 * @return array<string, array<string, array>>
	 */
	private function get_allowed_svg_tags(): array {
		$attributes = array_fill_keys(
			[
				'id',
				'class',
				'transform',
				'opacity',
				'fill',
				'fill-opacity',
				'fill-rule',
				'clip-rule',
				'clip-path',
				'mask',
				'stroke',
				'stroke-width',
				'stroke-opacity',
				'stroke-linecap',
				'stroke-linejoin',
				'stroke-miterlimit',
				'stroke-dasharray',
				'stroke-dashoffset',
			],
			[]
		);

		$shape_attributes = array_merge(
			$attributes,
			array_fill_keys( [ 'd', 'cx', 'cy', 'r', 'rx', 'ry', 'x', 'y', 'x1', 'y1', 'x2', 'y2', 'width', 'height', 'points', 'pathlength' ], [] )
		);

		$gradient_attributes = array_merge(
			$attributes,
			array_fill_keys( [ 'x1', 'y1', 'x2', 'y2', 'cx', 'cy', 'r', 'fx', 'fy', 'gradientunits', 'gradienttransform', 'spreadmethod', 'href', 'xlink:href' ], [] )
		);

		return [
			'svg'            => array_merge(
				$attributes,
				array_fill_keys( [ 'xmlns', 'xmlns:xlink', 'version', 'viewbox', 'width', 'height', 'x', 'y', 'preserveaspectratio' ], [] )
			),
			'g'              => $attributes,
			'defs'           => [],
			'title'          => [],
			'desc'           => [],
			'symbol'         => array_merge( $attributes, [ 'viewbox' => [] ] ),
			'use'            => array_merge( $shape_attributes, [ 'href' => [], 'xlink:href' => [] ] ),
			'path'           => $shape_attributes,
			'circle'         => $shape_attributes,
			'ellipse'        => $shape_attributes,
			'rect'           => $shape_attributes,
			'line'           => $shape_attributes,
			'polyline'       => $shape_attributes,
			'polygon'        => $shape_attributes,
			'clippath'       => array_merge( $attributes, [ 'clippathunits' => [] ] ),
			'mask'           => array_merge( $shape_attributes, [ 'maskunits' => [], 'maskcontentunits' => [] ] ),
			'lineargradient' => $gradient_attributes,
			'radialgradient' => $gradient_attributes,
			'stop'           => array_merge( $attributes, array_fill_keys( [ 'offset', 'stop-color', 'stop-opacity' ], [] ) ),
		];
	}

	/**
	 * Allow svg tag
	 *
	 * Only for named contexts: an explicit list passed to wp_kses() is left as is.
	 *
	 * @param array  $tags
	 * @param string $context
	 *
	 * @return array
	 * @author Egidio CORICA
	 */
	public function allow_svg_tag( $tags, $context = '' ) {
		if ( 'explicit' === $context ) {
			return $tags;
		}

		$tags['svg'] = [
			'xmlns'       => [],
			'fill'        => [],
			'viewbox'     => [],
			'role'        => [],
			'aria-hidden' => [],
			'focusable'   => [],
			'class'       => [],
			'style'       => [],
		];

		$tags['path'] = [
			'd'    => [],
			'fill' => [],
		];

		$tags['use'] = [
			'href'        => [],
			'xmlns:xlink' => [],
			'xlink:href'  => [],
		];

		return $tags;
	}
}
