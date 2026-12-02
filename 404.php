<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
get_template_part( 'template-parts/page', 'hero', array(
	'title'   => __( 'Page not found', 'kgstudios' ),
	'lead'    => __( 'The page you are looking for does not exist or has moved.', 'kgstudios' ),
) );
?>
<section class="section">
	<div class="wrap"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'kgstudios' ); ?></a></div>
</section>
<?php
get_footer();
