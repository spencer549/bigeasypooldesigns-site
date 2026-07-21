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
$bpd_svc_idx   = (int) array_search( $bpd_svc_slug, array_keys( $bpd_services ), true );
$bpd_pools     = bpd_matrix_asides();
$bpd_aside     = null;
if ( isset( $bpd_pools[ $bpd_svc_slug ] ) ) {
	$bpd_pool  = $bpd_pools[ $bpd_svc_slug ];
	$bpd_aside = $bpd_pool[ $bpd_city_idx % count( $bpd_pool ) ];
}

/* Variant mixer: hand-crafted permutation chosen so any two same-service
   pages that share a post_content paragraph variant (city indexes 3, 6, or
   9 apart) never ALSO align on the template blocks below. */
$bpd_perm = array( 0, 1, 2, 1, 2, 3, 2, 3, 4, 3, 4 );
$bpd_mix  = $bpd_perm[ $bpd_city_idx % 11 ];

/* Service-specific checklist line for the local band. */
$bpd_svc_checks = array(
	'custom-pool-design' => 'Complete design plan approved before construction',
	'inground-pool'      => 'Gunite, fiberglass, and vinyl liner builds',
	'pool-remodel'       => 'Tile, resurfacing, decking, and equipment updates',
	'pool-renovation'    => 'Inspection-first scopes with written pricing',
);

/* FAQ bank: 4 questions per service (2 shown, rotated), plus permit and
   getting-started questions in 3 phrasings each. All interpolated, so every
   service x city page reads differently and same-service siblings rarely
   share FAQ text. Claims mirror approved copy only (permits, water table,
   shell types, inspection-first, financing). */
$bpd_svc_faqs = array(
	'custom-pool-design' => array(
		array(
			'q' => 'What does custom pool design include in ' . $bpd_city . '?',
			'a' => 'The complete plan: shape, depths, materials, equipment, and how the pool sits on your lot. You review the full design before construction begins, so what gets built in ' . $bpd_city . ' is exactly what you approved.',
		),
		array(
			'q' => 'Can you design around an existing patio or landscaping?',
			'a' => 'Yes. A lot of yards in ' . $bpd_city . ' come with something worth keeping, a patio, mature trees, or an outdoor kitchen, and the design works with it instead of tearing it out.',
		),
		array(
			'q' => 'How long does the design phase take?',
			'a' => "It moves at the pace of decisions, yours and ours. The site visit comes first, then drawings, then revisions until it's right. You approve the final plan before anything is scheduled for construction.",
		),
		array(
			'q' => 'Can the design include a spa, tanning ledge, or outdoor kitchen?',
			'a' => 'Yes. Spas, ledges, water features, fire features, and the hardscape around them can all go into the plan. Designing them together from the start beats bolting them on later.',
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
		array(
			'q' => 'Do you handle the excavation and the concrete work?',
			'a' => 'Yes. One in-house crew runs the whole build: layout, excavation, plumbing, shell, tile, coping, and decking, with one point of contact from start to finish.',
		),
		array(
			'q' => "What's included in the written estimate?",
			'a' => 'The full scope: the shell, equipment, decking, and the site work it takes to build on your lot. The price holds because the plan is settled before construction starts.',
		),
	),
	'pool-remodel'       => array(
		array(
			'q' => 'What can a pool remodel change?',
			'a' => 'Tile, resurfacing, coping, decking, liners, lighting, and equipment. If the structure is sound, a remodel gives your ' . $bpd_city . ' pool a new look without the cost of a full rebuild.',
		),
		array(
			'q' => "Can you remodel a pool you didn't build?",
			'a' => 'Yes. Most remodels we take on are pools someone else built years ago, and ' . $bpd_city . ' is no exception to how we work: inspection first, then the update priced in writing.',
		),
		array(
			'q' => 'Can I remodel in phases?',
			'a' => 'Yes. Plenty of remodels split into stages: surfaces and tile first, decking or equipment later. We scope each phase in writing so you can plan the budget around it.',
		),
		array(
			'q' => 'Will a remodel lower my operating costs?',
			'a' => "Updated pumps, filters, and lighting typically run more efficiently than equipment from a decade ago. We'll show you the options and what each one changes before you commit.",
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
		array(
			'q' => 'How do you find a leak?',
			'a' => 'With an inspection, not guesswork. We check the shell, the fittings, and the plumbing runs, and the written scope tells you what we found and what it takes to fix it.',
		),
		array(
			'q' => 'Is it worth renovating an older pool?',
			'a' => 'Often, yes. If the shell is sound, renovation usually costs meaningfully less than demolition and a new build. The inspection gives you the real answer for your pool.',
		),
	),
);
$bpd_permit_faqs = array(
	array(
		'q' => 'Do I need a permit for this work in ' . $bpd_city . '?',
		'a' => 'Pool construction and major pool work require permits in the parishes we serve, ' . $bpd_city . ' included. We handle the ' . $bpd_parish . ' Parish paperwork as part of every project, so you never have to chase it.',
	),
	array(
		'q' => 'Who pulls the permits in ' . $bpd_city . '?',
		'a' => 'We do. This kind of work is permitted through ' . $bpd_parish . ' Parish, the paperwork is ours to handle, and it\'s built into every ' . $bpd_city . ' project from the start.',
	),
	array(
		'q' => 'What about permits in ' . $bpd_city . '?',
		'a' => 'In ' . $bpd_city . ', that means ' . $bpd_parish . ' Parish permits, and pulling them is part of our job, not yours. The scope goes in writing and the permitting runs alongside it.',
	),
);
$bpd_start_faqs = array(
	array(
		'q' => 'How do I get started in ' . $bpd_city . '?',
		'a' => 'Request your free consultation or call us. We visit your ' . $bpd_city . ' property, talk through the ' . $bpd_svc_low . ' you have in mind, and you get a clear plan and a written price before any work starts.',
	),
	array(
		'q' => "What's the first step in " . $bpd_city . '?',
		'a' => 'Call or send the form. The consultation happens at your ' . $bpd_city . ' place, costs nothing, and ends with you knowing exactly what ' . $bpd_svc_low . ' would look like on your lot.',
	),
	array(
		'q' => 'How does a ' . $bpd_city . ' project kick off?',
		'a' => 'Book the free consultation. We come to you in ' . $bpd_city . ', look at the actual yard, and follow up with a plan and a written price, not a rough guess.',
	),
);
$bpd_bank  = isset( $bpd_svc_faqs[ $bpd_svc_slug ] ) ? $bpd_svc_faqs[ $bpd_svc_slug ] : array();
$bpd_pick1 = $bpd_mix % 4;
$bpd_pick2 = ( $bpd_pick1 + 1 + 2 * ( $bpd_svc_idx % 2 ) ) % 4; // spacing 1 or 3, never 2: a full-set collision needs spacing 2
$bpd_faqs  = array( $bpd_bank[ $bpd_pick1 ], $bpd_bank[ $bpd_pick2 ] );
$bpd_faqs[] = $bpd_permit_faqs[ ( $bpd_mix + 1 ) % 3 ];
$bpd_faqs[] = $bpd_start_faqs[ ( $bpd_mix + $bpd_svc_idx + 2 ) % 3 ];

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
			<?php
			$bpd_local_leads = array(
				'One in-house crew covers ' . $bpd_city . ' and the ' . $bpd_parish . ' Parish area, and every project starts the same way: on your property, for free.',
				'From ' . $bpd_city . ' across ' . $bpd_parish . ' Parish, the crew that starts your project is the crew that finishes it, and the first visit is always free.',
				'We treat ' . $bpd_city . ' like home turf: one local crew, ' . $bpd_parish . ' Parish permitting handled, and a free consultation to get things moving.',
			);
			?>
			<p class="lead"><?php echo esc_html( $bpd_local_leads[ ( $bpd_mix + $bpd_svc_idx ) % 3 ] ); ?></p>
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

<?php
$GLOBALS['bpd_steps_city']   = $bpd_city;
$GLOBALS['bpd_steps_parish'] = $bpd_parish;
get_template_part( 'parts/method-steps' );
unset( $GLOBALS['bpd_steps_city'], $GLOBALS['bpd_steps_parish'] );
?>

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
		<a class="city-card" href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>">
			<i class="fa-solid fa-map"></i>
			<span>All Service Areas</span>
			<span class="arr" aria-hidden="true">&#8594;</span>
		</a>
		<a class="city-card" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">
			<i class="fa-solid fa-water-ladder"></i>
			<span>All Pool Services</span>
			<span class="arr" aria-hidden="true">&#8594;</span>
		</a>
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

<?php
$GLOBALS['bpd_testi_offset'] = ( $bpd_perm[ $bpd_city_idx % 11 ] + $bpd_svc_idx ) % 6;
get_template_part( 'parts/testimonials-strip' );
unset( $GLOBALS['bpd_testi_offset'] );
get_template_part( 'parts/cta-band' );
?>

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
