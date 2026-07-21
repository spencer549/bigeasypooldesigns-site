<?php
/**
 * Thank-you page (lead form redirect target). Noindexed via functions.php.
 *
 * @package bigeasypooldesigns
 */
?>
<section class="section thankyou-body">
	<div class="container" style="text-align:center;">
		<div class="check-badge"><i class="fa-solid fa-check"></i></div>
		<h2>Thanks, we got your request.</h2>
		<p>A member of our team will call you back within one business day. If it's urgent, call us directly.</p>
		<a class="btn btn-primary" href="tel:<?php echo esc_attr( BPD_TEL ); ?>">Call <?php echo esc_html( BPD_PHONE ); ?></a>
		<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/pool-design/' ) ); ?>">Explore Pool Types</a>
	</div>
</section>
