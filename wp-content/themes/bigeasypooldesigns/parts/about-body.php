<?php
/**
 * About page: "Editorial Story" treatment (user-picked direction A,
 * 2026-07-17). Standard banner hero renders in page.php with the
 * editorial headline; this part carries the sections below it.
 *
 * @package bigeasypooldesigns
 */

/* Verbatim excerpt from Nicholas Porter's review (full text on /testimonials/). */
$bpd_pull_q = 'Every step from design to finished product were taken seriously, making sure everything was done right. The pool they built was stunning and exactly what I had hoped for.';
$bpd_pull_n = 'Nicholas Porter';
?>
<section class="ed-spread">
	<div class="container">
		<div class="ed-cols">
			<?php the_content(); ?>
		</div>
	</div>
</section>

<section class="ed-steps">
	<div class="container">
		<span class="eyebrow">How We Work</span>
		<h2>From consultation to cannonball</h2>
		<div class="ed-step"><div class="num">01</div><div><h3>Schedule a consultation</h3><p>We ask about your needs and preferences, then visit your home to take measurements and assess the space before anything else happens.</p></div></div>
		<div class="ed-step"><div class="num">02</div><div><h3>Design your pool</h3><p>We work with you on a design that fits your needs and budget, including a 3D model of your future pool, so you see it before we start construction.</p></div></div>
		<div class="ed-step"><div class="num">03</div><div><h3>Construction</h3><p>Once you approve the design, one team carries the project through excavation, construction, and the final walkthrough.</p></div></div>
	</div>
</section>

<section class="ed-statband">
	<div class="container">
		<div class="ed-statrow">
			<div><strong>200+</strong><span>Projects Completed</span></div>
			<div><strong>50+</strong><span>Team Members</span></div>
			<div><strong>12</strong><span>Communities Served</span></div>
		</div>
	</div>
</section>

<section class="ed-pull">
	<div class="ed-pull-inner">
		<span class="ed-pull-mark" aria-hidden="true">&ldquo;</span>
		<blockquote><?php echo esc_html( $bpd_pull_q ); ?></blockquote>
		<div class="ed-pull-who"><span class="stars" aria-label="5 star review">&#9733;&#9733;&#9733;&#9733;&#9733;</span><?php echo esc_html( $bpd_pull_n ); ?></div>
		<a class="ed-pull-link" href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>">Read all client reviews</a>
	</div>
</section>

<?php get_template_part( 'parts/cta-band' ); ?>
