<?php
/**
 * Home page. Plain sections in order: hero, clients, who we work with, services, advantages,
 * work, process, team, testimonials, contact.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$aud   = kg_content( 'audiences' );
$slugs = array( 'startups-and-founders', 'corporate-and-enterprise-teams', 'consulting-firms' );
?>
<section class="hero">
	<div class="wrap hero__grid">
		<div>
			<h1><?php esc_html_e( 'Presentation and brand design for founders, corporates and consulting firms', 'kgstudios' ); ?></h1>
			<p class="statement"><?php esc_html_e( 'We turn complex ideas into persuasive presentations, powerful brands, and high-performing digital experiences, helping you win approvals, secure funding, and drive growth.', 'kgstudios' ); ?></p>
			<div class="hero__actions">
				<a class="btn" href="<?php echo esc_url( kg_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Get a quote', 'kgstudios' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( kg_page_url( 'work' ) ); ?>"><?php esc_html_e( 'See our work', 'kgstudios' ); ?></a>
			</div>
			<p class="hero__note"><?php esc_html_e( 'Based in Gurgaon, India. Working with clients across India and the Middle East.', 'kgstudios' ); ?></p>
		</div>
		<?php kg_ba_figure( kg_img( 'slide-1.jpeg' ), kg_img( 'slide-2.jpeg' ) ); ?>
	</div>
</section>

<?php get_template_part( 'template-parts/section', 'logos' ); ?>

<section class="section" id="intro">
	<div class="wrap">
		<h2><?php esc_html_e( 'Who we work with', 'kgstudios' ); ?></h2>
		<ul class="aud">
			<?php foreach ( $aud as $i => $line ) : ?>
				<li><a href="<?php echo esc_url( kg_slug_url( $slugs[ $i ] ) ); ?>"><?php echo esc_html( $line ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php
get_template_part( 'template-parts/section', 'services' );
get_template_part( 'template-parts/section', 'why' );
get_template_part( 'template-parts/section', 'effect', array( 'limit' => 4 ) );
get_template_part( 'template-parts/section', 'process' );
get_template_part( 'template-parts/section', 'team' );
get_template_part( 'template-parts/section', 'testimonials' );
get_template_part( 'template-parts/section', 'cta' );
get_footer();
