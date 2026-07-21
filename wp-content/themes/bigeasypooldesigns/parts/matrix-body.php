<?php
/**
 * Matrix page body (service x city). Renders for children of the 4 service
 * pages whose slug is a known city (e.g. /pool-remodel/metairie/). Service
 * comes from the parent, city from this page's slug. Engine pattern from the
 * bigeasypatios matrix; body vocabulary is Gulf Azure.
 *
 * @package bigeasypooldesigns
 */

$bpd_id       = get_the_ID();
$bpd_parent   = get_post_parent( $bpd_id );
$bpd_svc_slug = $bpd_parent ? $bpd_parent->post_name : '';
$bpd_services = bpd_services_map();
$bpd_svc      = isset( $bpd_services[ $bpd_svc_slug ] ) ? $bpd_services[ $bpd_svc_slug ] : 'Pool Design';
$bpd_svc_low  = strtolower( $bpd_svc );
$bpd_slug     = get_post_field( 'post_name', $bpd_id );
$bpd_cities   = bpd_city_links();
$bpd_city     = isset( $bpd_cities[ $bpd_slug ] ) ? $bpd_cities[ $bpd_slug ] : get_the_title( $bpd_id );
$bpd_parishes = bpd_parish_map();
$bpd_parish   = isset( $bpd_parishes[ $bpd_slug ] ) ? $bpd_parishes[ $bpd_slug ] : '';

/* Aside photo: per-service pool rotated by city position, so siblings vary. */
$bpd_city_idx  = (int) array_search( $bpd_slug, array_keys( $bpd_cities ), true );
$bpd_pools     = bpd_matrix_asides();
$bpd_aside     = null;
if ( isset( $bpd_pools[ $bpd_svc_slug ] ) ) {
	$bpd_pool  = $bpd_pools[ $bpd_svc_slug ];
	$bpd_aside = $bpd_pool[ $bpd_city_idx % count( $bpd_pool ) ];
}

/* Service-specific checklist line for the local band. */
$bpd_svc_checks = array(
	'custom-pool-design' => 'Complete design plan approved before construction',
	'inground-pool'      => 'Gunite, fiberglass, and vinyl liner builds',
	'pool-remodel'       => 'Tile, resurfacing, decking, and equipment updates',
	'pool-renovation'    => 'Inspection-first scopes with written pricing',
);

/* FAQ bank: 2 service questions + permit + getting started, all interpolated
   so every service x city page reads differently. Claims mirror approved
   copy only (permits, water table, shell types, inspection-first). */
$bpd_svc_faqs = array(
	'custom-pool-design' => array(
		array(
			'q' => 'What does custom pool design include in ' . $bpd_city . '?',
			'a' => 'The complete plan: shape, depths, materials, equipment, and how the pool sits on your lot. You review the full design before construction begins, so what gets built in ' . $bpd_city . ' is exactly what you approved.',
		),
		array(
			'q' => 'Can you design around an existing patio or landscaping?',
			'a' => 'Yes. Plenty of ' . $bpd_city . ' projects start with something worth keeping, a patio, mature trees, or an outdoor kitchen, and the design works with it instead of tearing it out.',
		),
	),
	'inground-pool'      => array(
		array(
			'q' => 'Gunite, fiberglass, or vinyl liner for my ' . $bpd_city . ' pool?',
			'a' => 'We build all three. Gunite is fully custom, fiberglass installs faster with lower upkeep, and vinyl liner is the most budget-friendly. At your free consultation we match the shell to your yard and your budget.',
		),
		array(
			'q' => 'How does the water table affect an inground pool here?',
			'a' => "It shapes every dig in South Louisiana, and it's the first thing we plan for. Excavation, dewatering, and the shell itself are engineered around the ground conditions on your " . $bpd_city . ' lot, not against them.',
		),
	),
	'pool-remodel'       => array(
		array(
			'q' => 'What can a pool remodel change?',
			'a' => 'Tile, resurfacing, coping, decking, liners, lighting, and equipment. If the structure is sound, a remodel gives your ' . $bpd_city . ' pool a new look without the cost of a full rebuild.',
		),
		array(
			'q' => "Can you remodel a pool you didn't build?",
			'a' => 'Yes. Most remodels we take on in ' . $bpd_city . ' are pools someone else built years ago. We start with an inspection, then price the update in writing.',
		),
	),
	'pool-renovation'    => array(
		array(
			'q' => 'What separates renovation from remodeling?',
			'a' => 'Renovation is repair: failing tile, worn liners, cracked surfaces, and equipment past its prime. Remodeling is cosmetic. If your ' . $bpd_city . ' pool has real problems, renovation brings it back to swim-ready.',
		),
		array(
			'q' => 'My pool has been sitting unused. Can it be saved?',
			'a' => 'Usually, yes. We inspect the shell, plumbing, and equipment first, then give you a written scope for bringing it back rather than guessing.',
		),
	),
);
$bpd_faqs = isset( $bpd_svc_faqs[ $bpd_svc_slug ] ) ? $bpd_svc_faqs[ $bpd_svc_slug ] : array();
$bpd_faqs[] = array(
	'q' => 'Do I need a permit for this work in ' . $bpd_city . '?',
	'a' => 'Pool construction and major pool work require permits in the parishes we serve, ' . $bpd_city . ' included. We handle the ' . $bpd_parish . ' Parish paperwork as part of every project, so you never have to chase it.',
);
$bpd_faqs[] = array(
	'q' => 'How do I get started in ' . $bpd_city . '?',
	'a' => 'Request your free consultation or call us. We visit your ' . $bpd_city . ' property, talk through the ' . $bpd_svc_low . ' you have in mind, and you get a clear plan and a written price before any work starts.',
);

/* Cross-links: the other 3 services in THIS city + the city's own page. */
$bpd_svc_cards  = bpd_service_cards();
$bpd_city_aside = bpd_city_aside_map();
$bpd_more_here  = array();
foreach ( $bpd_services as $bpd_os_slug => $bpd_os_label ) {
	if ( $bpd_os_slug === $bpd_svc_slug ) {
		continue;
	}
	$bpd_sib = get_page_by_path( $bpd_os_slug . '/' . $bpd_slug );
	$bpd_more_here[] = array(
		'label' => $bpd_os_label,
		'url'   => ( $bpd_sib && 'publish' === $bpd_sib->post_status ) ? get_permalink( $bpd_sib ) : home_url( '/' . $bpd_os_slug . '/' ),
		'img'   => isset( $bpd_svc_cards[ $bpd_os_slug ] ) ? $bpd_svc_cards[ $bpd_os_slug ] : '',
		'alt'   => $bpd_os_label . ' in ' . $bpd_city . ', LA',
	);
}
$bpd_more_here[] = array(
	'label' => 'All Pool Work in ' . $bpd_city,
	'url'   => home_url( '/' . $bpd_slug . '/' ),
	'img'   => isset( $bpd_city_aside[ $bpd_slug ] ) ? $bpd_city_aside[ $bpd_slug ]['img'] : '',
	'alt'   => isset( $bpd_city_aside[ $bpd_slug ] ) ? $bpd_city_aside[ $bpd_slug ]['alt'] : 'Pool design in ' . $bpd_city . ', LA',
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

<section class="inner-dark">
	<div class="inner-dark-grid">
		<div>
			<span class="a-eyebrow">Local To You</span>
			<h2><?php echo esc_html( $bpd_svc ); ?>, handled in <?php echo esc_html( $bpd_city ); ?></h2>
			<p class="lead">One in-house crew covers <?php echo esc_html( $bpd_city ); ?> and the <?php echo esc_html( $bpd_parish ); ?> Parish area, and every project starts the same way: on your property, for free.</p>
			<ul class="checklist checklist--light">
				<li>Free on-site consultations in <?php echo esc_html( $bpd_city ); ?></li>
				<?php if ( isset( $bpd_svc_checks[ $bpd_svc_slug ] ) ) : ?><li><?php echo esc_html( $bpd_svc_checks[ $bpd_svc_slug ] ); ?></li><?php endif; ?>
				<li><?php echo esc_html( $bpd_parish ); ?> Parish permitting handled by our team</li>
				<li>Engineered around our soil and high water table</li>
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

<section class="section--muted" style="padding:76px 0;">
	<div class="section-head">
		<span class="a-eyebrow">More In <?php echo esc_html( $bpd_city ); ?></span>
		<h2>Other pool work we handle in <?php echo esc_html( $bpd_city ); ?></h2>
	</div>
	<div class="a-bloggrid a-bloggrid--four">
		<?php foreach ( $bpd_more_here as $bpd_mh ) : ?>
			<a class="a-bcard" href="<?php echo esc_url( $bpd_mh['url'] ); ?>">
				<?php if ( $bpd_mh['img'] ) : ?>
					<img src="<?php echo esc_url( $bpd_mh['img'] ); ?>" alt="<?php echo esc_attr( $bpd_mh['alt'] ); ?>" loading="lazy">
				<?php endif; ?>
				<div class="a-binner">
					<h3 style="font-size:18px;"><?php echo esc_html( $bpd_mh['label'] ); ?></h3>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="chip-band">
	<div class="section-head">
		<span class="a-eyebrow">Nearby Communities</span>
		<h2><?php echo esc_html( $bpd_svc ); ?> around <?php echo esc_html( $bpd_city ); ?></h2>
	</div>
	<div class="city-grid" style="padding:0 32px;">
		<?php
		foreach ( $bpd_cities as $bpd_c_slug => $bpd_c_label ) :
			if ( $bpd_c_slug === $bpd_slug ) {
				continue;
			}
			$bpd_c_sib = get_page_by_path( $bpd_svc_slug . '/' . $bpd_c_slug );
			$bpd_c_url = ( $bpd_c_sib && 'publish' === $bpd_c_sib->post_status ) ? get_permalink( $bpd_c_sib ) : home_url( '/' . $bpd_c_slug . '/' );
			?>
			<a class="city-card" href="<?php echo esc_url( $bpd_c_url ); ?>">
				<i class="fa-solid fa-location-dot"></i>
				<span><?php echo esc_html( $bpd_svc . ' in ' . $bpd_c_label ); ?></span>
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
				<h2><?php echo esc_html( $bpd_svc ); ?> in <?php echo esc_html( $bpd_city ); ?> FAQs</h2>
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

$bpd_svc_schema = array(
	'@context'    => 'https://schema.org',
	'@type'       => 'Service',
	'@id'         => get_permalink( $bpd_id ) . '#service',
	'name'        => get_the_title( $bpd_id ),
	'serviceType' => $bpd_svc,
	'url'         => get_permalink( $bpd_id ),
	'provider'    => array( '@id' => home_url( '/' ) . '#business' ),
	'areaServed'  => array( array( '@type' => 'City', 'name' => $bpd_city . ', ' . BPD_REGION ) ),
);
echo '<script type="application/ld+json">' . wp_json_encode( $bpd_svc_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
