<?php
/**
 * Shared 4-step method band + CTA pair (service, pool-type, and city bodies).
 * City/parish pages set $GLOBALS['bpd_steps_city'] / ['bpd_steps_parish'] so
 * the band localizes instead of repeating identically site-wide.
 *
 * @package bigeasypooldesigns
 */
$bpd_ms_city   = isset( $GLOBALS['bpd_steps_city'] ) ? (string) $GLOBALS['bpd_steps_city'] : '';
$bpd_ms_parish = isset( $GLOBALS['bpd_steps_parish'] ) ? (string) $GLOBALS['bpd_steps_parish'] : '';
?>
<section class="section--muted" style="padding:76px 0;">
	<div class="section-head">
		<span class="a-eyebrow">How It Works</span>
		<h2>From first sketch to first swim</h2>
	</div>
	<div class="a-steps">
		<div class="a-step"><span class="a-num">1</span><h3>Free Consultation</h3><p>We walk your <?php echo $bpd_ms_city ? esc_html( $bpd_ms_city ) . ' ' : ''; ?>property and talk through how you'll use the space.</p></div>
		<div class="a-step"><span class="a-num">2</span><h3>Custom Design</h3><p>A full design plan, before construction starts.</p></div>
		<div class="a-step"><span class="a-num">3</span><h3>Permitting &amp; Build</h3><p>We handle <?php echo $bpd_ms_parish ? esc_html( $bpd_ms_parish ) . ' Parish permitting' : 'permitting'; ?> and manage the entire build.</p></div>
		<div class="a-step"><span class="a-num">4</span><h3>Final Walkthrough</h3><p>We walk the finished pool with you, then it's yours.</p></div>
	</div>
	<div class="inner-ctas">
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/#startform' ) ); ?>">Plan My Pool</a>
		<a class="btn btn-call" href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> Call Us Now</a>
	</div>
</section>
