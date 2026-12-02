<?php
/**
 * Client logo strip. The logo files are white, so the strip is always navy.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$clients = kg_content( 'clients' );
?>
<figure class="logos">
	<div class="logos__row">
		<?php foreach ( $clients as $c ) : ?>
			<img src="<?php echo kg_img( 'client-' . $c . '.png' ); ?>" alt="<?php echo esc_attr( ucwords( str_replace( '-', ' ', $c ) ) ); ?> logo" height="38" loading="lazy">
		<?php endforeach; ?>
	</div>
	<figcaption class="logos__cap"><?php esc_html_e( 'Trusted by ambitious brands across India & the Middle East', 'kgstudios' ); ?></figcaption>
</figure>
