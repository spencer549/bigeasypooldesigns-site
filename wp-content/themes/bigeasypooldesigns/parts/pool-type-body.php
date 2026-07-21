<?php
/**
 * Body for each of the 8 pool-type pages (children of /pool-design/).
 * Stack: trust strip, prose + rail, fit band + stats, method, FAQ + schema,
 * testimonials, CTA band.
 *
 * @package bigeasypooldesigns
 */

$bpd_id    = get_the_ID();
$bpd_slug  = get_post_field( 'post_name', $bpd_id );
$bpd_label = get_the_title( $bpd_id );
$bpd_lower = strtolower( $bpd_label );

/* Per-type fit points: generic pool-type traits, no client-specific claims. */
$bpd_fit_map = array(
	'above-ground-pool'          => array( 'The fastest way to get the family swimming', 'The easiest option on the budget', 'Works in yards where deep excavation is difficult', 'Can be finished with decking and landscaping' ),
	'architectural-pool'         => array( 'Designed as part of the home\'s architecture', 'Clean geometry and custom materials', 'A statement feature for modern homes', 'Pairs with structured landscaping and lighting' ),
	'infinity-pool'              => array( 'A vanishing edge that frames the view', 'Strongest with elevation or a backdrop worth framing', 'A showpiece for entertaining', 'Custom engineering on every build' ),
	'lap-pool'                   => array( 'Built for daily exercise at home', 'A long, narrow footprint that fits side yards', 'Simple lines and low visual clutter', 'Doubles as a cool-off pool for the family' ),
	'indoor-pool'                => array( 'Swim year-round, whatever the weather', 'Privacy and a controlled climate', 'Integrated with the home\'s structure and systems', 'Ventilation and humidity planned from the start' ),
	'recreational-swimming-pool' => array( 'Made for family weekends', 'Room for games, floats, and slides', 'Shallow zones for younger swimmers', 'Durable finishes built for heavy use' ),
	'spool'                      => array( 'A spa and pool in one footprint', 'Fits the small lots common in New Orleans', 'Jets and heating extend the season', 'Less water to maintain than a full-size pool' ),
	'kiddie-pool'                => array( 'Shallow depths for young swimmers', 'A safety-first layout from the design up', 'A compact footprint that leaves yard to play in', 'Works beside a larger pool or on its own' ),
);
$bpd_fit = isset( $bpd_fit_map[ $bpd_slug ] ) ? $bpd_fit_map[ $bpd_slug ] : array();

/* Sticky aside image beside the prose; each differs from the page's hero. */
$bpd_cdn       = bpd_up();
$bpd_aside_map = array(
	'above-ground-pool'          => array( 'img' => $bpd_cdn . '2023/12/rustic-pool-design.jpg', 'alt' => 'Backyard pool with natural stone surround' ),
	'architectural-pool'         => array( 'img' => $bpd_cdn . '2023/12/minimalist-pool.jpg', 'alt' => 'Minimalist rectangular pool with clean architectural lines' ),
	'infinity-pool'              => array( 'img' => $bpd_cdn . '2023/12/pool-with-view.jpg', 'alt' => 'Pool with an open view designed for the vanishing-edge effect' ),
	'lap-pool'                   => array( 'img' => $bpd_cdn . '2023/12/mediterranean-inspired-pool.jpg', 'alt' => 'Long pool with stone coping suited to steady swimming' ),
	'indoor-pool'                => array( 'img' => $bpd_cdn . '2023/12/pool-fountain.jpg', 'alt' => 'Pool with water feature in a controlled setting' ),
	'recreational-swimming-pool' => array( 'img' => $bpd_cdn . '2024/01/tropical-theme.jpg', 'alt' => 'Tropical themed recreational pool built for family fun' ),
	'spool'                      => array( 'img' => $bpd_cdn . '2023/12/jungle-ambiance-pool.jpg', 'alt' => 'Compact garden pool with lush tropical planting' ),
	'kiddie-pool'                => array( 'img' => $bpd_cdn . '2023/11/family-pool-slide.jpg', 'alt' => 'Family pool with slide built for young swimmers' ),
);
$bpd_aside = isset( $bpd_aside_map[ $bpd_slug ] ) ? $bpd_aside_map[ $bpd_slug ] : null;

$bpd_faqs = array(
	array(
		'q' => 'How much will my ' . $bpd_lower . ' project cost?',
		'a' => 'It depends on the size, the materials, and what your site needs for excavation and drainage. You get a written estimate after a free on-site consultation, before any work starts.',
	),
	array(
		'q' => 'Is the ' . $bpd_lower . ' the right fit for my yard?',
		'a' => "That's exactly what the free design consultation answers. We look at your lot, drainage, and how you'll use the space, then tell you honestly whether this style fits or another one serves you better.",
	),
	array(
		'q' => 'How long will the project take?',
		'a' => 'It depends on the design, permitting, and the weather. You get a written schedule at design approval, and the same crew sees it through to the final walkthrough.',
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

<?php if ( $bpd_fit ) : ?>
<section class="inner-dark">
	<div class="inner-dark-grid">
		<div>
			<span class="a-eyebrow">Is It Right For You?</span>
			<h2>When the <?php echo esc_html( $bpd_lower ); ?> makes sense</h2>
			<p class="lead">Every style has a best use. Here's where this one shines, and the free consultation settles it for your yard.</p>
			<ul class="checklist checklist--light">
				<?php foreach ( $bpd_fit as $bpd_point ) : ?>
					<li><?php echo esc_html( $bpd_point ); ?></li>
				<?php endforeach; ?>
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
<?php endif; ?>

<?php get_template_part( 'parts/method-steps' ); ?>

<section class="chip-band">
	<div class="section-head">
		<span class="a-eyebrow">Keep Exploring</span>
		<h2>Other pool types we build</h2>
	</div>
	<div class="city-grid" style="margin-top:0;padding:0 32px;">
		<?php
		foreach ( bpd_pool_types_map() as $bpd_o_slug => $bpd_o_label ) :
			if ( $bpd_o_slug === $bpd_slug ) {
				continue;
			}
			?>
			<a class="city-card" href="<?php echo esc_url( home_url( '/pool-design/' . $bpd_o_slug . '/' ) ); ?>">
				<i class="fa-solid fa-water-ladder"></i>
				<span><?php echo esc_html( $bpd_o_label ); ?></span>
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
