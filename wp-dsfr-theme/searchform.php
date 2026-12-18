<?php
// SEARCHFORM
$id_prefix  = str_replace( '.', '-', uniqid( 'search-', true ) );
$input_id   = $id_prefix . '-input';
$message_id = $id_prefix . '-messages';

// Visible label variant (DSFR 1.15), e.g. get_search_form( [ 'labelled' => true ] ).
$classes = ! empty( $args['labelled'] ) ? 'fr-search-bar fr-search-bar--labelled' : 'fr-search-bar';
?>
<form class="<?php echo esc_attr( $classes ); ?>" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="fr-label" for="<?php echo esc_attr( $input_id ); ?>">
		<?php esc_html_e( 'Rechercher', 'wp-dsfr-theme' ); ?>
	</label>
	<input
		class="fr-input"
		aria-describedby="<?php echo esc_attr( $message_id ); ?>"
		placeholder="<?php esc_attr_e( 'Rechercher', 'wp-dsfr-theme' ); ?>"
		id="<?php echo esc_attr( $input_id ); ?>"
		type="search"
		name="s"
		value="<?php echo esc_attr( get_query_var( 's' ) ); ?>">
	<div class="fr-messages-group" id="<?php echo esc_attr( $message_id ); ?>" aria-live="polite">
	</div>
	<button class="fr-btn" type="submit" title="<?php esc_attr_e( 'Rechercher', 'wp-dsfr-theme' ); ?>">
	<?php esc_html_e( 'Rechercher', 'wp-dsfr-theme' ); ?>
	</button>
</form>
