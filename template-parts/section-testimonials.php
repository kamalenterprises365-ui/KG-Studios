<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$items = kg_content( 'testimonials' );
?>
<section class="section">
	<div class="wrap">
		<h2><?php esc_html_e( 'What people say', 'kgstudios' ); ?></h2>
		<div class="quotes">
			<?php foreach ( $items as $t ) : ?>
				<figure class="quote">
					<blockquote><p>&ldquo;<?php echo esc_html( $t[2] ); ?>&rdquo;</p></blockquote>
					<figcaption><b><?php echo esc_html( $t[0] ); ?></b><span><?php echo esc_html( $t[1] ); ?></span></figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
