<?php
/**
 * Template part for displaying site info
 *
 * @package Bosa Finance Company
 */

?>

<div class="site-info">
	<?php echo wp_kses_post( html_entity_decode( esc_html__( 'Copyright &copy; ' , 'bosa-finance-company' ) ) );
		echo esc_html( date( 'Y' ) . ' ' . get_bloginfo( 'name' ) );
		echo esc_html__( '. Powered by', 'bosa-finance-company' );
	?>
	<a href="<?php echo esc_url( __( 'https://wordpress.org/', 'bosa-finance-company' ) ); ?>" target="_blank">
		<?php
			printf( esc_html__( 'WordPress', 'bosa-finance-company' ) );
		?>
	</a>
</div><!-- .site-info -->