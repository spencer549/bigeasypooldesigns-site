<?php
/**
 * Default page template: hero band + routed rich body.
 *
 * @package bigeasypooldesigns
 */

get_header();

while ( have_posts() ) :
	the_post();
	$hero = bpd_hero_photo();
	$sub  = has_excerpt() ? get_the_excerpt() : '';
	$bpd_slug   = get_post_field( 'post_name', get_the_ID() );
	$bpd_parent = get_post_parent( get_the_ID() );
	$bpd_pslug  = $bpd_parent ? $bpd_parent->post_name : '';

	/* Editorial pages (direction A): standard banner, custom headline + sub. */
	$bpd_editorial = array(
		'about'        => array(
			'h1'  => 'Built around design, not the shovel.',
			'sub' => 'A custom pool design and remodeling company serving New Orleans and the surrounding metro. One team from design plan to final walkthrough.',
		),
		'testimonials' => array(
			'h1'  => 'In their own words.',
			'sub' => '6 reviews, all 5 stars, nothing trimmed or paraphrased. This is what homeowners across the metro said after working with us.',
		),
		'contact'      => array(
			'h1'  => 'Let’s talk about your backyard.',
			'sub' => 'Free design consultations across the New Orleans metro. We follow up within one business day.',
		),
	);
	$bpd_ed = isset( $bpd_editorial[ $bpd_slug ] ) ? $bpd_editorial[ $bpd_slug ] : null;
	if ( $bpd_ed ) {
		$sub = $bpd_ed['sub'];
	}
	?>

	<section class="hero hero--plain">
		<?php if ( $hero ) : ?>
			<div class="hero-bg"><img src="<?php echo esc_url( $hero ); ?>" alt="" aria-hidden="true" fetchpriority="high"></div>
		<?php endif; ?>
		<div class="container hero-grid">
			<div class="hero-copy">
				<nav class="breadcrumb" aria-label="Breadcrumb">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
					<?php if ( $bpd_parent ) : ?>
						<span class="sep" aria-hidden="true">/</span>
						<a href="<?php echo esc_url( get_permalink( $bpd_parent ) ); ?>"><?php echo esc_html( get_the_title( $bpd_parent ) ); ?></a>
					<?php endif; ?>
					<span class="sep" aria-hidden="true">/</span>
					<span class="current"><?php echo esc_html( get_the_title() ); ?></span>
				</nav>
				<h1><?php echo $bpd_ed ? esc_html( $bpd_ed['h1'] ) : esc_html( get_the_title() ); ?></h1>
				<?php if ( $sub ) : ?>
					<p class="hero-sub"><?php echo esc_html( $sub ); ?></p>
				<?php endif; ?>
				<?php if ( 'thank-you' !== $bpd_slug ) : ?>
					<div class="hero-actions">
						<a class="btn btn-primary" href="<?php echo esc_url( 'contact' === $bpd_slug ? '#startform' : home_url( '/contact/#startform' ) ); ?>">Plan My Pool</a>
						<a class="btn btn-call" href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> Call Us Now</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php
	if ( 'pool-design' === $bpd_slug ) {
		get_template_part( 'parts/pool-design-hub' );
	} elseif ( 'services' === $bpd_slug ) {
		get_template_part( 'parts/services-hub' );
	} elseif ( 'service-areas' === $bpd_slug ) {
		get_template_part( 'parts/areas-hub' );
	} elseif ( 'pool-design' === $bpd_pslug ) {
		get_template_part( 'parts/pool-type-body' );
	} elseif ( array_key_exists( $bpd_slug, bpd_services_map() ) ) {
		get_template_part( 'parts/service-body' );
	} elseif ( $bpd_pslug && array_key_exists( $bpd_pslug, bpd_services_map() ) && array_key_exists( $bpd_slug, bpd_city_links() ) ) {
		// Child of a service page named after a city = service x city matrix page.
		get_template_part( 'parts/matrix-body' );
	} elseif ( array_key_exists( $bpd_slug, bpd_city_links() ) ) {
		get_template_part( 'parts/area-body' );
	} elseif ( 'thank-you' === $bpd_slug ) {
		get_template_part( 'parts/thankyou-body' );
	} elseif ( 'about' === $bpd_slug ) {
		get_template_part( 'parts/about-body' );
	} elseif ( 'testimonials' === $bpd_slug ) {
		get_template_part( 'parts/testimonials-body' );
	} elseif ( 'contact' === $bpd_slug ) {
		get_template_part( 'parts/contact-body' );
	} else {
		?>
		<section class="section">
			<div class="container">
				<div class="entry prose prose--rich">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
		<?php
		get_template_part( 'parts/cta-band' );
	}
	?>

<?php
endwhile;

get_footer();
