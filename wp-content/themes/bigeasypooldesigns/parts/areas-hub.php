<?php
/**
 * Service Areas hub (/service-areas/): prose beside a sticky coverage map,
 * petrol photo grid of all 10 cities, method, testimonials, CTA band.
 *
 * @package bigeasypooldesigns
 */

$bpd_hero_map = bpd_hero_map();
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
			<div class="map-embed" style="height:520px;">
				<iframe src="https://maps.google.com/maps?q=New+Orleans,+LA&z=9&output=embed" loading="lazy" allowfullscreen title="Big Easy Pool Designs service area map" style="height:100%;"></iframe>
			</div>
		</aside>
	</div>
</section>

<section class="a-types" id="communities">
	<div class="a-sechead">
		<span class="a-eyebrow">Where We Build</span>
		<h2>Eleven communities, one crew</h2>
		<p>Pick your city for local details, or call us. If you're near one of these, you're in our service area.</p>
	</div>
	<div class="a-typegrid">
		<?php
		$bpd_i = 0;
		foreach ( bpd_city_links() as $bpd_c_slug => $bpd_c_label ) :
			$bpd_i++;
			?>
			<a href="<?php echo esc_url( home_url( '/' . $bpd_c_slug . '/' ) ); ?>">
				<?php if ( isset( $bpd_hero_map[ $bpd_c_slug ] ) ) : ?>
					<img src="<?php echo esc_url( $bpd_hero_map[ $bpd_c_slug ] ); ?>" alt="" loading="lazy">
				<?php endif; ?>
				<span class="a-tnum"><?php echo esc_html( str_pad( (string) $bpd_i, 2, '0', STR_PAD_LEFT ) ); ?></span>
				<div class="a-tinner">
					<h3><?php echo esc_html( $bpd_c_label ); ?></h3>
					<p>Pool design &amp; construction in <?php echo esc_html( $bpd_c_label ); ?>, LA</p>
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
<?php get_template_part( 'parts/testimonials-strip' ); ?>
<?php get_template_part( 'parts/cta-band' ); ?>
