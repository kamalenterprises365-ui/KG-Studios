<?php
/**
 * The steps of a project, in order.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="section" id="process">
	<div class="wrap">
		<h2><?php esc_html_e( 'How we work', 'kgstudios' ); ?></h2>
		<ol class="bar">
			<?php foreach ( kg_process() as $s ) : ?>
				<li class="bar__seg">
					<span class="bar__block"><?php echo esc_html( $s[0] ); ?></span>
					<p><?php echo esc_html( $s[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
