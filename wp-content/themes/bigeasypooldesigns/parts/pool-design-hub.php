<?php
/**
 * Pool Design hub (/pool-design/): prose + aside, petrol photo grid of all
 * 8 pool types, method, FAQ + schema, testimonials, CTA band.
 *
 * @package bigeasypooldesigns
 */

$bpd_hero_map = bpd_hero_map();

/* Short descriptors matching the homepage pool-type cards. */
$bpd_type_desc = array(
	'above-ground-pool'          => 'Budget-friendly and quick to install',
	'architectural-pool'         => 'Sharp lines and statement geometry',
	'infinity-pool'              => 'A vanishing edge that frames the view',
	'lap-pool'                   => 'Built for your daily swim',
	'indoor-pool'                => 'Swim in comfort, any season',
	'recreational-swimming-pool' => 'Made for family weekends',
	'spool'                      => 'A small-space spa and pool in one',
	'kiddie-pool'                => 'Shallow, safe, and splash-ready',
);

$bpd_faqs = array(
	array(
		'q' => 'How do I choose the right pool type?',
		'a' => "Start with how you'll use it: daily exercise points to a lap pool, family weekends to a recreational pool, a small courtyard to a spool. Then the lot has its say. At your free consultation we look at both and give you a straight recommendation.",
	),
	array(
		'q' => 'Can I mix features from different styles?',
		'a' => "Yes. These are starting points, not boxes. Custom design means a lap lane can end in a tanning ledge, or a family pool can carry architectural finishes. If it fits your yard, we can design it.",
	),
	array(
		'q' => 'What will my pool cost?',
		'a' => 'It depends on the style, the size, the materials, and your site. You get a written estimate after a free on-site consultation, before any work starts.',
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
		<aside class="content-aside">
			<div class="a-photo"><img src="<?php echo esc_url( bpd_up( '2024/01/square-pool.jpg' ) ); ?>" alt="Custom square pool designed by Big Easy Pool Designs" loading="lazy"></div>
		</aside>
	</div>
</section>

<section class="a-types" id="pooltypes">
	<div class="a-sechead">
		<span class="a-eyebrow">The Lineup</span>
		<h2>Eight styles, one design-first process</h2>
		<p>Pick a style to see who it fits, what it takes, and how we build it here.</p>
	</div>
	<div class="a-typegrid">
		<?php
		$bpd_i = 0;
		foreach ( bpd_pool_types_map() as $bpd_t_slug => $bpd_t_label ) :
			$bpd_i++;
			$bpd_short = str_replace( array( ' Pool', ' Swimming' ), '', $bpd_t_label );
			?>
			<a href="<?php echo esc_url( home_url( '/pool-design/' . $bpd_t_slug . '/' ) ); ?>">
				<?php if ( isset( $bpd_hero_map[ $bpd_t_slug ] ) ) : ?>
					<img src="<?php echo esc_url( $bpd_hero_map[ $bpd_t_slug ] ); ?>" alt="" loading="lazy">
				<?php endif; ?>
				<span class="a-tnum"><?php echo esc_html( str_pad( (string) $bpd_i, 2, '0', STR_PAD_LEFT ) ); ?></span>
				<div class="a-tinner">
					<h3><?php echo esc_html( $bpd_short ); ?></h3>
					<?php if ( isset( $bpd_type_desc[ $bpd_t_slug ] ) ) : ?>
						<p><?php echo esc_html( $bpd_type_desc[ $bpd_t_slug ] ); ?></p>
					<?php endif; ?>
				</div>
				<span class="a-tarrow" aria-hidden="true">&#8594;</span>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="a-types-ctas">
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/#startform' ) ); ?>">Plan My Pool</a>
		<a class="btn btn-ghost" href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> Call Us Now</a>
	</div>
</section>

<?php get_template_part( 'parts/method-steps' ); ?>

<section class="a-faq">
	<div class="a-faq-grid">
		<div>
			<div class="a-faq-head">
				<span class="a-eyebrow">Common Questions</span>
				<h2>Choosing your pool FAQs</h2>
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
