<?php
/**
 * Contact page: "Editorial Story" treatment (user-picked direction A,
 * 2026-07-17). Standard banner hero renders in page.php with the
 * editorial headline; this part carries the copy + form split, the
 * what-happens-next steps, facts band, and a client pull quote.
 *
 * Form is the native bpd_lead admin-post handler, unchanged: no
 * third-party CRM confirmed for this client.
 *
 * @package bigeasypooldesigns
 */

/* Verbatim excerpt from Braxton Morales' review (full text on /testimonials/). */
$bpd_pull_q = 'They were professional and on time, and the quality of their workmanship is top notch! I would absolutely recommend them to anyone looking for pool construction services in New Orleans.';
$bpd_pull_n = 'Braxton Morales';
?>
<section class="cf-split">
	<div class="cf-copy">
		<span class="eyebrow">Free Design Consultation</span>
		<h2>Tell us about your project</h2>
		<div class="ed-lede">
			<?php the_content(); ?>
		</div>
		<ul class="cf-checklist">
			<li>Free on-site design consultation</li>
			<li>Custom design plan before construction begins</li>
			<li>One team, start to finish</li>
			<li>Financing options available</li>
		</ul>
		<p class="ed-cred"><strong><a href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> <?php echo esc_html( BPD_PHONE ); ?></a></strong> · Mon to Fri, 8:00 am to 5:00 pm · New Orleans, LA</p>
	</div>
	<div class="cf-formside" id="startform">
		<div class="cf-form">
			<h3>Start Your Pool Design</h3>
			<p>We'll follow up within one business day.</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="bpd_lead">
				<input type="text" name="bpd_name" placeholder="Full Name" required>
				<input type="tel" name="bpd_phone" placeholder="Phone Number" required>
				<select name="bpd_pool_type">
					<option value="">Pool Type Interested In</option>
					<?php foreach ( bpd_services_map() as $bpd_label ) : ?>
						<option value="<?php echo esc_attr( $bpd_label ); ?>"><?php echo esc_html( $bpd_label ); ?></option>
					<?php endforeach; ?>
					<?php foreach ( bpd_pool_types_map() as $bpd_label ) : ?>
						<option value="<?php echo esc_attr( $bpd_label ); ?>"><?php echo esc_html( $bpd_label ); ?></option>
					<?php endforeach; ?>
				</select>
				<input type="text" name="bpd_zip" placeholder="ZIP Code">
				<button type="submit" class="btn btn-primary btn-block">Request My Free Consultation</button>
			</form>
		</div>
	</div>
</section>

<section class="ed-steps cf-steps">
	<div class="container">
		<span class="eyebrow">What Happens Next</span>
		<h2>Three steps to your design plan</h2>
		<div class="ed-step"><div class="num">01</div><div><h3>We follow up within one business day</h3><p>We review what you sent and call you back to talk through your project, your space, and your budget.</p></div></div>
		<div class="ed-step"><div class="num">02</div><div><h3>Free on-site consultation</h3><p>We visit your home, take measurements, and assess the space before recommending anything.</p></div></div>
		<div class="ed-step"><div class="num">03</div><div><h3>Your design plan</h3><p>You get a complete design plan, including a 3D model of your future pool, before construction begins.</p></div></div>
	</div>
</section>

<section class="cf-facts">
	<div class="container">
		<div class="cf-factrow">
			<div><span>Phone</span><strong><a href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><?php echo esc_html( BPD_PHONE ); ?></a></strong><small>Talk to the team directly</small></div>
			<div><span>Hours</span><strong>Mon to Fri · 8 am to 5 pm</strong><small>Closed Saturday and Sunday</small></div>
			<div><span>Service Area</span><strong>New Orleans metro</strong><small>12 communities across the region</small></div>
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
