<?php
/**
 * Home services: the three service areas as cards, then the nine presentation services as a plain list.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$all     = kg_pages();
$items   = $all['presentation-design']['children'];
$pillars = array( 'presentation-design', 'brand-identity', 'digital-design' );
?>
<section class="section" id="what_we_do">
	<div class="wrap">
		<h2><?php esc_html_e( 'What we do', 'kgstudios' ); ?></h2>
		<p class="statement"><?php esc_html_e( 'Where ideas rise, flow, dive, and shine, through powerful presentations.', 'kgstudios' ); ?></p>

		<div class="cards" id="services">
			<?php foreach ( $pillars as $slug ) : $c = $all[ $slug ]; ?>
				<a class="card" href="<?php echo esc_url( kg_slug_url( $slug ) ); ?>">
					<?php if ( ! empty( $c['image'] ) ) : ?>
						<div class="card__img"><img src="<?php echo kg_img( $c['image'] ); ?>" alt="" loading="lazy" width="600" height="400"></div>
					<?php endif; ?>
					<div class="card__body">
						<h3><?php echo esc_html( $c['title'] ); ?></h3>
						<p><?php echo esc_html( $c['short'] ?? $c['lead'] ?? '' ); ?></p>
					</div>
				</a>
			<?php endforeach; ?>
		</div>

		<h3 class="sub-h"><?php esc_html_e( 'Presentation services', 'kgstudios' ); ?></h3>
		<ul class="linklist">
			<?php foreach ( $items as $slug ) : ?>
				<li><a href="<?php echo esc_url( kg_slug_url( $slug ) ); ?>"><?php echo esc_html( $all[ $slug ]['title'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
