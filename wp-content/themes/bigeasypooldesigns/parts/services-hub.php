<?php
/**
 * Services hub (/services/): prose + aside, 4 service photo cards,
 * method, FAQ + schema, testimonials, CTA band.
 *
 * @package bigeasypooldesigns
 */

$bpd_svc_cards = array(
	'custom-pool-design' => array( 'img' => bpd_up( '2023/12/swimming-pool-design.jpg' ), 'd' => 'You see the full design before construction ever begins.' ),
	'inground-pool'      => array( 'img' => bpd_up( '2022/11/Inground-Pool-Luxurious.jpg' ), 'd' => 'Gunite, fiberglass, and vinyl liner builds matched to your yard.' ),
	'pool-remodel'       => array( 'img' => bpd_up( '2022/11/Pool-Renovation-Done.jpg' ), 'd' => 'A fresh look for pools that don\'t need a full rebuild.' ),
	'pool-renovation'    => array( 'img' => bpd_up( '2022/11/Pool-renovation-Worker.jpg' ), 'd' => 'Real repair for tile, liners, and equipment past their prime.' ),
);

$bpd_faqs = array(
	array(
		'q' => 'Which service do I need: remodel or renovation?',
		'a' => "If the pool works fine but looks dated, that's a remodel. If something is actually failing, a cracked shell, dying equipment, a leak, that's a renovation. Not sure? We inspect it for free and tell you plainly.",
	),
	array(
		'q' => 'Do you handle the permits?',
		'a' => 'Yes. We pull the parish permits for every project we build, as part of the job.',
	),
	array(
		'q' => 'How do I get started?',
		'a' => 'Request a free consultation or call us. We come to your property, walk the space with you, and you see a complete design plan and written scope before construction begins.',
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
			<div class="a-photo"><img src="<?php echo esc_url( bpd_up( '2022/08/Custom-Pool-Design-in-New-Orleans-By-Big-Easy-Pool-Designs-1024x678.jpg' ) ); ?>" alt="Custom pool designed and built in New Orleans by Big Easy Pool Designs" loading="lazy"></div>
		</aside>
	</div>
</section>

<section class="section--muted" style="padding:76px 0;">
	<div class="section-head">
		<span class="a-eyebrow">What We Do</span>
		<h2>Four ways we build your escape</h2>
	</div>
	<div class="a-bloggrid a-bloggrid--four">
		<?php foreach ( bpd_services_map() as $bpd_s_slug => $bpd_s_label ) : ?>
			<a class="a-bcard" href="<?php echo esc_url( home_url( '/' . $bpd_s_slug . '/' ) ); ?>">
				<?php if ( isset( $bpd_svc_cards[ $bpd_s_slug ] ) ) : ?>
					<img src="<?php echo esc_url( $bpd_svc_cards[ $bpd_s_slug ]['img'] ); ?>" alt="<?php echo esc_attr( $bpd_s_label . ' in New Orleans' ); ?>" loading="lazy">
				<?php endif; ?>
				<div class="a-binner">
					<h3 style="font-size:19px;"><?php echo esc_html( $bpd_s_label ); ?></h3>
					<?php if ( isset( $bpd_svc_cards[ $bpd_s_slug ] ) ) : ?>
						<p><?php echo esc_html( $bpd_svc_cards[ $bpd_s_slug ]['d'] ); ?></p>
					<?php endif; ?>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<?php get_template_part( 'parts/method-steps' ); ?>

<section class="a-faq">
	<div class="a-faq-grid">
		<div>
			<div class="a-faq-head">
				<span class="a-eyebrow">Common Questions</span>
				<h2>Pool services FAQs</h2>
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
