<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$socials = array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn' );
$legal   = array(
	'privacy-policy'          => __( 'Privacy policy', 'kgstudios' ),
	'terms'                   => __( 'Terms', 'kgstudios' ),
	'cookie-policy'           => __( 'Cookie policy', 'kgstudios' ),
	'confidentiality-and-nda' => __( 'Confidentiality', 'kgstudios' ),
	'accessibility'           => __( 'Accessibility', 'kgstudios' ),
);
$wa = preg_replace( '/\D/', '', (string) kg_opt( 'whatsapp' ) );
?>
</main>

<footer class="site-footer">
	<div class="site-footer__grid">
		<div class="site-footer__brand">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>"><?php echo kg_logo(); ?></a>
			<p><?php esc_html_e( 'Presentation, brand and digital design agency in Gurgaon, India, working with clients across India and the Middle East.', 'kgstudios' ); ?></p>
		</div>
		<div>
			<h2><?php esc_html_e( 'Contact', 'kgstudios' ); ?></h2>
			<ul class="site-footer__places">
				<li><a href="mailto:<?php echo esc_attr( kg_opt( 'email' ) ); ?>"><?php echo esc_html( kg_opt( 'email' ) ); ?></a></li>
				<?php if ( kg_opt( 'phone' ) ) : ?>
					<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', kg_opt( 'phone' ) ) ); ?>"><?php echo esc_html( kg_opt( 'phone' ) ); ?></a></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( kg_page_url( 'presentation-design-agency-gurgaon' ) ); ?>"><?php echo esc_html( kg_opt( 'address' ) ); ?></a></li>
			</ul>
			<ul class="site-footer__list">
				<?php foreach ( $socials as $key => $label ) : if ( kg_opt( $key ) ) : ?>
					<li><a href="<?php echo esc_url( kg_opt( $key ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a></li>
				<?php endif; endforeach; ?>
			</ul>
		</div>
		<div>
			<h2><?php esc_html_e( 'Pages', 'kgstudios' ); ?></h2>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'site-footer__list',
				'fallback_cb'    => function () {
					$all = kg_pages();
					echo '<ul class="site-footer__list">';
					foreach ( array_keys( kg_menu_tree( 'footer' ) ) as $s ) {
						printf( '<li><a href="%s">%s</a></li>', esc_url( kg_slug_url( $s ) ), esc_html( $all[ $s ]['title'] ) );
					}
					echo '</ul>';
				},
				'depth'          => 1,
			) );
			?>
		</div>
	</div>
	<div class="site-footer__bar">
		<div>
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> KG Studios</p>
			<ul class="legal">
				<?php foreach ( $legal as $slug => $label ) : if ( kg_page_exists( $slug ) ) : ?>
					<li><a href="<?php echo esc_url( kg_page_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endif; endforeach; ?>
				<li><button type="button" class="linklike" data-consent-open><?php esc_html_e( 'Cookie settings', 'kgstudios' ); ?></button></li>
			</ul>
		</div>
	</div>
</footer>

<?php if ( $wa ) : ?>
	<a class="wa" href="<?php echo esc_url( 'https://wa.me/' . $wa ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'kgstudios' ); ?>"><?php esc_html_e( 'WhatsApp', 'kgstudios' ); ?></a>
<?php endif; ?>

<div class="consent" role="dialog" aria-label="<?php esc_attr_e( 'Cookie consent', 'kgstudios' ); ?>" hidden>
	<p><?php esc_html_e( 'We use analytics cookies to understand how the site is used and to improve it. You can accept or decline.', 'kgstudios' ); ?></p>
	<div class="consent__btns">
		<button type="button" class="btn btn--ghost" data-consent="denied"><?php esc_html_e( 'Decline', 'kgstudios' ); ?></button>
		<button type="button" class="btn" data-consent="granted"><?php esc_html_e( 'Accept', 'kgstudios' ); ?></button>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
