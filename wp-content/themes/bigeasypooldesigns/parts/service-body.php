<?php
/**
 * Body for the 4 top-level service pages (Custom Pool Design, Inground Pool,
 * Pool Remodel, Pool Renovation). Contractor stack: trust strip, prose + rail,
 * method, why band + stats, related services, cities served, FAQ + schema,
 * testimonials, CTA band.
 *
 * @package bigeasypooldesigns
 */

$bpd_id    = get_the_ID();
$bpd_slug  = get_post_field( 'post_name', $bpd_id );
$bpd_label = get_the_title( $bpd_id );
$bpd_lower = strtolower( $bpd_label );

/* Related-service cards: homepage service-row images (each differs from the
   corresponding page's own hero banner, and self is excluded on its page). */
$bpd_svc_cards = array(
	'custom-pool-design' => array( 'img' => bpd_up( '2023/12/swimming-pool-design.jpg' ), 'd' => 'You see the full design before construction ever begins.' ),
	'inground-pool'      => array( 'img' => bpd_up( '2022/11/Inground-Pool-Luxurious.jpg' ), 'd' => 'Gunite, fiberglass, and vinyl liner builds matched to your yard.' ),
	'pool-remodel'       => array( 'img' => bpd_up( '2022/11/Pool-Renovation-Done.jpg' ), 'd' => 'A fresh look for pools that don\'t need a full rebuild.' ),
	'pool-renovation'    => array( 'img' => bpd_up( '2022/11/Pool-renovation-Worker.jpg' ), 'd' => 'Real repair for tile, liners, and equipment past their prime.' ),
);

/* Sticky aside image beside the prose (sister-site content-bleed pattern);
   each differs from the page's hero, prose figure, and related-card images. */
$bpd_aside_map = array(
	'custom-pool-design' => array( 'img' => bpd_up( '2022/08/Custom-Pool-Design-Home-1024x682.jpg' ), 'alt' => 'Completed custom pool and patio designed by Big Easy Pool Designs' ),
	'inground-pool'      => array( 'img' => bpd_up( '2022/11/Inground-Pool-Luxurious-1024x682.jpg' ), 'alt' => 'Luxurious inground pool with spa by Big Easy Pool Designs' ),
	'pool-remodel'       => array( 'img' => bpd_up( '2022/10/Pool-Remodel-Deluxe-1024x682.jpg' ), 'alt' => 'Remodeled pool with new finishes by Big Easy Pool Designs' ),
	'pool-renovation'    => array( 'img' => bpd_up( '2022/10/Pool-Remodel-Service-1024x682.jpg' ), 'alt' => 'Renovated pool restored to service by Big Easy Pool Designs' ),
);
$bpd_aside = isset( $bpd_aside_map[ $bpd_slug ] ) ? $bpd_aside_map[ $bpd_slug ] : null;

$bpd_faqs = array(
	array(
		'q' => 'How much will my ' . $bpd_lower . ' project cost?',
		'a' => 'It depends on the size, the materials, and what your site needs for excavation and drainage. You get a written estimate after a free on-site consultation, before any work starts.',
	),
	array(
		'q' => 'How long will the project take?',
		'a' => 'It depends on the design, permitting, and the weather. You get a written schedule at design approval, and the same crew sees it through to the final walkthrough.',
	),
	array(
		'q' => "Can you build on South Louisiana's soil and water table?",
		'a' => "Yes, they're the first things we design around. Excavation, dewatering, and the structure itself are all engineered for our soil and high water table.",
	),
	array(
		'q' => 'Are you licensed and insured?',
		'a' => 'Yes. Big Easy Pool Designs is licensed and insured, and we handle the parish permits for every project we build.',
	),
);
?>

<div class="trust-strip">
	<ul>
		<li><i class="fa-solid fa-shield-halved"></i> Licensed &amp; Insured</li>
		<li><i class="fa-solid fa-star"></i> 5-Star Rated</li>
		<li><i class="fa-solid fa-file-signature"></i> Permits Handled</li>
		<li><i class="fa-solid fa-hand-holding-dollar"></i> Financing Available</li>
	</ul>
</div>

<section class="section">
	<div class="content-bleed">
		<div class="entry prose prose--rich">
			<?php the_content(); ?>
		</div>
		<?php if ( $bpd_aside ) : ?>
			<aside class="content-aside">
				<div class="a-photo"><img src="<?php echo esc_url( $bpd_aside['img'] ); ?>" alt="<?php echo esc_attr( $bpd_aside['alt'] ); ?>" loading="lazy"></div>
			</aside>
		<?php endif; ?>
	</div>
</section>

<?php get_template_part( 'parts/method-steps' ); ?>

<section class="inner-dark">
	<div class="inner-dark-grid">
		<div>
			<span class="a-eyebrow">Built for Louisiana</span>
			<h2>Why our pools last here</h2>
			<p class="lead">Heat, humidity, afternoon downpours, and a high water table. Every <?php echo esc_html( $bpd_lower ); ?> project starts from those facts.</p>
			<ul class="checklist checklist--light">
				<li>Complete design plan approved before construction begins</li>
				<li>Engineered around our soil and high water table</li>
				<li>Parish permitting handled by our team</li>
				<li>One in-house crew from first sketch to final walkthrough</li>
			</ul>
		</div>
		<div class="stat-grid">
			<div class="stat-cell"><b>200+</b><span>Projects completed</span></div>
			<div class="stat-cell"><b>50+</b><span>Team members</span></div>
			<div class="stat-cell"><b>12</b><span>Communities served</span></div>
			<div class="stat-cell"><b>100%</b><span>Licensed &amp; insured</span></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="section-head">
		<span class="a-eyebrow">More We Build</span>
		<h2>Explore our other services</h2>
	</div>
	<div class="a-bloggrid" style="padding:0;">
		<?php
		foreach ( bpd_services_map() as $bpd_r_slug => $bpd_r_label ) :
			if ( $bpd_r_slug === $bpd_slug || ! isset( $bpd_svc_cards[ $bpd_r_slug ] ) ) {
				continue;
			}
			$bpd_r_card = $bpd_svc_cards[ $bpd_r_slug ];
			?>
			<a class="a-bcard" href="<?php echo esc_url( home_url( '/' . $bpd_r_slug . '/' ) ); ?>">
				<img src="<?php echo esc_url( $bpd_r_card['img'] ); ?>" alt="<?php echo esc_attr( $bpd_r_label . ' in New Orleans' ); ?>" loading="lazy">
				<div class="a-binner">
					<h3><?php echo esc_html( $bpd_r_label ); ?></h3>
					<p><?php echo esc_html( $bpd_r_card['d'] ); ?></p>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="chip-band">
	<div class="section-head">
		<span class="a-eyebrow"><?php echo esc_html( $bpd_label ); ?> Near You</span>
		<h2>Across the New Orleans metro</h2>
	</div>
	<div class="city-grid" style="padding:0 32px;">
		<?php
		foreach ( bpd_city_links() as $bpd_c_slug => $bpd_c_label ) :
			$bpd_c_mx  = get_page_by_path( $bpd_slug . '/' . $bpd_c_slug );
			$bpd_c_url = ( $bpd_c_mx && 'publish' === $bpd_c_mx->post_status ) ? get_permalink( $bpd_c_mx ) : home_url( '/' . $bpd_c_slug . '/' );
			?>
			<a class="city-card" href="<?php echo esc_url( $bpd_c_url ); ?>">
				<i class="fa-solid fa-location-dot"></i>
				<span><?php echo esc_html( $bpd_label . ' in ' . $bpd_c_label ); ?></span>
				<span class="arr" aria-hidden="true">&#8594;</span>
			</a>
		<?php endforeach; ?>
		<a class="city-card" href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>">
			<i class="fa-solid fa-map"></i>
			<span>All Service Areas</span>
			<span class="arr" aria-hidden="true">&#8594;</span>
		</a>
	</div>
</section>

<section class="a-faq">
	<div class="a-faq-grid">
		<div>
			<div class="a-faq-head">
				<span class="a-eyebrow">Common Questions</span>
				<h2><?php echo esc_html( $bpd_label ); ?> FAQs</h2>
			</div>
			<?php foreach ( $bpd_faqs as $bpd_f ) : ?>
				<details>
					<summary><?php echo esc_html( $bpd_f['q'] ); ?></summary>
					<p><?php echo esc_html( $bpd_f['a'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
		<div class="a-photo"><img src="<?php echo esc_url( bpd_up( '2022/10/Landscape-architect-designs.jpg' ) ); ?>" alt="Pool design plans being drawn for a Louisiana backyard" loading="lazy"></div>
	</div>
</section>

<?php
$GLOBALS['bpd_testi_offset'] = ( 1 + 2 * (int) array_search( $bpd_slug, array_keys( bpd_services_map() ), true ) ) % 6;
get_template_part( 'parts/testimonials-strip' );
unset( $GLOBALS['bpd_testi_offset'] );
?>
<?php get_template_part( 'parts/cta-band' ); ?>

<?php
$bpd_faq_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array(),
);
foreach ( $bpd_faqs as $bpd_f ) {
	$bpd_faq_schema['mainEntity'][] = array(
		'@type'          => 'Question',
		'name'           => wp_strip_all_tags( $bpd_f['q'] ),
		'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $bpd_f['a'] ) ),
	);
}
echo '<script type="application/ld+json">' . wp_json_encode( $bpd_faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
