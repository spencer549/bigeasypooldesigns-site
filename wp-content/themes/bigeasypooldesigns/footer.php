<?php
/**
 * Footer: NAP, services, pool types, cities, hours, socials, mobile call bar.
 *
 * @package bigeasypooldesigns
 */
?>
</main><!-- #content -->

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<a class="brand footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Big Easy Pool Designs home">
					<?php echo bpd_logo( 'light', 44 ); ?>
				</a>
				<p>Beyond pools, we design experiences. Custom pool design and remodeling for the greater New Orleans area.</p>
				<p>
					<i class="fa-regular fa-clock"></i> <?php echo esc_html( BPD_HOURS ); ?><br>
					<a href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> <?php echo esc_html( BPD_PHONE ); ?></a>
				</p>
				<ul class="footer-social" aria-label="Social profiles">
					<?php foreach ( bpd_social_links() as $bpd_sn => $bpd_su ) : ?>
						<li><a href="<?php echo esc_url( $bpd_su ); ?>" rel="noopener" target="_blank" aria-label="<?php echo esc_attr( 'Big Easy Pool Designs on ' . $bpd_sn ); ?>"><?php echo esc_html( $bpd_sn ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4>Services</h4>
				<ul>
					<?php foreach ( bpd_services_map() as $bpd_slug => $bpd_label ) : ?>
						<li><a href="<?php echo esc_url( home_url( '/' . $bpd_slug . '/' ) ); ?>"><?php echo esc_html( $bpd_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4>Pool Types</h4>
				<ul>
					<?php foreach ( bpd_pool_types_map() as $bpd_slug => $bpd_label ) : ?>
						<li><a href="<?php echo esc_url( home_url( '/pool-design/' . $bpd_slug . '/' ) ); ?>"><?php echo esc_html( $bpd_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4>Service Areas</h4>
				<ul>
					<li>New Orleans, LA</li>
					<?php foreach ( bpd_city_links() as $bpd_slug => $bpd_label ) : ?>
						<li><a href="<?php echo esc_url( home_url( '/' . $bpd_slug . '/' ) ); ?>"><?php echo esc_html( $bpd_label ); ?>, LA</a></li>
					<?php endforeach; ?>
				</ul>
				<p style="margin-top:1rem;">
					<a class="btn btn-primary" href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> Call Us Now</a>
				</p>
			</div>
		</div>

		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Big Easy Pool Designs. Licensed &amp; insured. Serving the New Orleans metro.</span>
			<span class="footer-legal"><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a> &middot; <a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>">Terms</a></span>
		</div>
	</div>
</footer>

<div class="mobile-callbar">
	<a href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> Call Us Now</a>
	<a href="<?php echo esc_url( is_front_page() ? '#startform' : home_url( '/contact/#startform' ) ); ?>"><i class="fa-solid fa-check"></i> Plan My Pool</a>
</div>

<?php if ( ! is_page( 'contact' ) ) : ?>
<!-- Lead popup modal (GHL form, fleet pattern per bigeasypatios). The iframe
     and form_embed.js load on first open only, so pages carry zero GHL form
     weight until a CTA click. -->
<div id="bpd-lead-modal" class="bpd-modal-overlay" aria-hidden="true">
	<div class="bpd-modal" role="dialog" aria-modal="true" aria-label="Request your free consultation">
		<button type="button" class="bpd-modal-close" aria-label="Close form">&times;</button>
		<iframe src="about:blank"
			data-src="https://api.leadconnectorhq.com/widget/form/2PVJfi5XsrY0TQPqOrWN?notrack=true"
			class="bpd-modal-iframe"
			id="inline-2PVJfi5XsrY0TQPqOrWN"
			data-layout="{'id':'INLINE'}"
			data-trigger-type="alwaysShow"
			data-activation-type="alwaysActivated"
			data-deactivation-type="neverDeactivate"
			data-form-name="BPD Popup Form"
			data-height="600"
			data-layout-iframe-id="inline-2PVJfi5XsrY0TQPqOrWN"
			data-form-id="2PVJfi5XsrY0TQPqOrWN"
			title="Free design consultation form"
			loading="eager"></iframe>
	</div>
</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
