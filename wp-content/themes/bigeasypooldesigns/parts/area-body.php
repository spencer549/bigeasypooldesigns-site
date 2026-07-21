<?php
/**
 * Body for the 10 individual service-area (city) pages.
 * Stack: trust strip, localized prose + rail, services-in-city cards,
 * why-local band + stats, method, nearby cities, FAQ + schema,
 * testimonials, CTA band.
 *
 * @package bigeasypooldesigns
 */

$bpd_id     = get_the_ID();
$bpd_slug   = get_post_field( 'post_name', $bpd_id );
$bpd_cities = bpd_city_links();
$bpd_city   = isset( $bpd_cities[ $bpd_slug ] ) ? $bpd_cities[ $bpd_slug ] : get_the_title( $bpd_id );

/* Verified parish per city + a geography-safe flavor line, so the why-local
   band reads differently on every city page (near-dup headroom). */
$bpd_parish_map = array(
	'metairie'     => 'Jefferson',
	'mandeville'   => 'St. Tammany',
	'covington'    => 'St. Tammany',
	'madisonville' => 'St. Tammany',
	'slidell'      => 'St. Tammany',
	'hammond'      => 'Tangipahoa',
	'baton-rouge'  => 'East Baton Rouge',
	'gretna'       => 'Jefferson',
	'kenner'       => 'Jefferson',
	'laplace'      => 'St. John the Baptist',
	'st-rose'      => 'St. Charles',
);
$bpd_flavor_map = array(
	'metairie'     => 'Old Metairie oaks and lakefront Bucktown lots alike',
	'mandeville'   => 'Lakefront lots and mature oaks designed around, not against',
	'covington'    => 'Wooded lots planned with trees and root lines in mind',
	'madisonville' => 'Riverside properties with drainage planned first',
	'slidell'      => 'East St. Tammany subdivisions and larger lots alike',
	'hammond'      => 'In-town lots and acreage on the parish edges alike',
	'baton-rouge'  => 'Capital-area subdivisions and established neighborhoods alike',
	'gretna'       => 'Compact West Bank lots designed to the inch',
	'kenner'       => 'Established Jefferson Parish yards with mature trees',
	'laplace'      => 'River Parishes ground planned for from the first dig',
	'st-rose'      => 'Generous River Region lots with room to design big',
);
$bpd_parish = isset( $bpd_parish_map[ $bpd_slug ] ) ? $bpd_parish_map[ $bpd_slug ] : '';
$bpd_flavor = isset( $bpd_flavor_map[ $bpd_slug ] ) ? $bpd_flavor_map[ $bpd_slug ] : '';

/* Service cards: homepage service-row images (city hero banners are Pexels
   scenery, so nothing duplicates on the page). */
$bpd_svc_cards = array(
	'custom-pool-design' => bpd_up( '2023/12/swimming-pool-design.jpg' ),
	'inground-pool'      => bpd_up( '2022/11/Inground-Pool-Luxurious.jpg' ),
	'pool-remodel'       => bpd_up( '2022/11/Pool-Renovation-Done.jpg' ),
	'pool-renovation'    => bpd_up( '2022/11/Pool-renovation-Worker.jpg' ),
);

/* Sticky aside image beside the prose; differs from the city's Pexels hero
   banner and the 4 service-card images below. */
$bpd_aside_map = array(
	'metairie'     => array( 'img' => bpd_up( '2022/09/Pool-in-a-garden-Big-easy-pool-designs.jpg' ), 'alt' => 'Garden pool by Big Easy Pool Designs, inspiration for Metairie backyards' ),
	'mandeville'   => array( 'img' => bpd_up( '2023/12/pool-bar.jpg' ), 'alt' => 'Custom pool with swim-up bar seating, inspiration for Mandeville backyards' ),
	'covington'    => array( 'img' => bpd_up( '2023/10/diving-pool.jpg' ), 'alt' => 'Deep custom pool design, inspiration for Covington backyards' ),
	'madisonville' => array( 'img' => bpd_up( '2022/10/Swimming-pool-in-spa-resort-Big-Easy-Pool-Design.jpg' ), 'alt' => 'Resort-style pool by Big Easy Pool Designs, inspiration for Madisonville homes' ),
	'baton-rouge'  => array( 'img' => bpd_up( '2022/08/Architectural-Pool-Designs-in-New-Orleans-By-Big-Easy-Pool-Designs-1024x621.jpg' ), 'alt' => 'Architectural pool design by Big Easy Pool Designs, inspiration for Baton Rouge homes' ),
	'gretna'       => array( 'img' => bpd_up( '2022/08/Custom-Pool-Design-Home-1024x682.jpg' ), 'alt' => 'Custom pool and patio design, inspiration for Gretna backyards' ),
	'laplace'      => array( 'img' => bpd_up( '2023/12/jungle-ambiance-pool.jpg' ), 'alt' => 'Lush pool design with tropical planting, inspiration for LaPlace backyards' ),
	'slidell'      => array( 'img' => bpd_up( '2023/11/family-pool-slide.jpg' ), 'alt' => 'Family pool with slide, inspiration for Slidell backyards' ),
	'hammond'      => array( 'img' => bpd_up( '2024/01/tropical-theme.jpg' ), 'alt' => 'Tropical style pool design, inspiration for Hammond backyards' ),
	'kenner'       => array( 'img' => bpd_up( '2023/12/minimalist-pool.jpg' ), 'alt' => 'Clean-lined modern pool design, inspiration for Kenner backyards' ),
	'st-rose'      => array( 'img' => bpd_up( '2023/12/rustic-pool-design.jpg' ), 'alt' => 'Natural stone pool design, inspiration for St. Rose backyards' ),
);
$bpd_aside = isset( $bpd_aside_map[ $bpd_slug ] ) ? $bpd_aside_map[ $bpd_slug ] : null;

$bpd_faqs = array(
	array(
		'q' => 'Do you build pools in ' . $bpd_city . '?',
		'a' => 'Yes. ' . $bpd_city . ' is part of our service area, and the on-site design consultation there is free. We come to you, walk the property, and talk through what fits your yard.',
	),
	array(
		'q' => 'Do I need a permit to build a pool in ' . $bpd_city . '?',
		'a' => 'Pool construction requires permits in the parishes we serve, and we handle the paperwork as part of every build, so you never have to chase it.',
	),
	array(
		'q' => 'How do I get started?',
		'a' => 'Request your free consultation or call us. We visit your ' . $bpd_city . ' property, sketch the possibilities, and you see a complete design plan before construction begins.',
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

<section class="section--muted" style="padding:76px 0;">
	<div class="section-head">
		<span class="a-eyebrow">What We Build In <?php echo esc_html( $bpd_city ); ?></span>
		<h2>Pool services for <?php echo esc_html( $bpd_city ); ?> homeowners</h2>
	</div>
	<div class="a-bloggrid a-bloggrid--four">
		<?php foreach ( bpd_services_map() as $bpd_s_slug => $bpd_s_label ) : ?>
			<a class="a-bcard" href="<?php echo esc_url( home_url( '/' . $bpd_s_slug . '/' ) ); ?>">
				<?php if ( isset( $bpd_svc_cards[ $bpd_s_slug ] ) ) : ?>
					<img src="<?php echo esc_url( $bpd_svc_cards[ $bpd_s_slug ] ); ?>" alt="<?php echo esc_attr( $bpd_s_label . ' in ' . $bpd_city . ', LA' ); ?>" loading="lazy">
				<?php endif; ?>
				<div class="a-binner">
					<h3 style="font-size:18px;"><?php echo esc_html( $bpd_s_label ); ?></h3>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="inner-dark">
	<div class="inner-dark-grid">
		<div>
			<span class="a-eyebrow">Local To You</span>
			<h2>Your <?php echo esc_html( $bpd_city ); ?> pool team</h2>
			<p class="lead">From <?php echo esc_html( $bpd_city ); ?> across the <?php echo esc_html( $bpd_parish ); ?> Parish area, one crew handles design and construction, and every project starts the same way: on your property, for free.</p>
			<ul class="checklist checklist--light">
				<li>Free on-site design consultations in <?php echo esc_html( $bpd_city ); ?></li>
				<?php if ( $bpd_flavor ) : ?><li><?php echo esc_html( $bpd_flavor ); ?></li><?php endif; ?>
				<li>Parish permitting handled by our team</li>
				<li>Engineered around our soil and high water table</li>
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

<?php get_template_part( 'parts/method-steps' ); ?>

<section class="chip-band">
	<div class="section-head">
		<span class="a-eyebrow">Nearby Communities</span>
		<h2>Also building around <?php echo esc_html( $bpd_city ); ?></h2>
	</div>
	<div class="city-grid" style="padding:0 32px;">
		<?php
		foreach ( bpd_city_links() as $bpd_c_slug => $bpd_c_label ) :
			if ( $bpd_c_slug === $bpd_slug ) {
				continue;
			}
			?>
			<a class="city-card" href="<?php echo esc_url( home_url( '/' . $bpd_c_slug . '/' ) ); ?>">
				<i class="fa-solid fa-location-dot"></i>
				<span>Pool Design in <?php echo esc_html( $bpd_c_label ); ?></span>
				<span class="arr" aria-hidden="true">&#8594;</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="a-faq">
	<div class="a-faq-grid">
		<div>
			<div class="a-faq-head">
				<span class="a-eyebrow">Common Questions</span>
				<h2>Pool building in <?php echo esc_html( $bpd_city ); ?> FAQs</h2>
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

<?php get_template_part( 'parts/testimonials-strip' ); ?>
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
