<?php
/**
 * Compact 3-card testimonials strip, reused across inner pages.
 *
 * @package bigeasypooldesigns
 */
/* Rotation-aware: pages set $GLOBALS['bpd_testi_offset'] so neighboring
   pages show different review triples (rendered near-dup headroom). */
$bpd_all_reviews = bpd_reviews();
$bpd_testi_off   = isset( $GLOBALS['bpd_testi_offset'] ) ? abs( (int) $GLOBALS['bpd_testi_offset'] ) % count( $bpd_all_reviews ) : 0;
$bpd_reviews     = array_slice( array_merge( $bpd_all_reviews, $bpd_all_reviews ), $bpd_testi_off, 3 );
?>
<section class="section">
	<div class="container">
		<div class="section-head"><h2>What Our Clients Say</h2></div>
		<div class="testi-row">
			<?php foreach ( $bpd_reviews as $bpd_r ) : ?>
				<div class="testi-card">
					<div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
					<p class="q">"<?php echo esc_html( $bpd_r['q'] ); ?>"</p>
					<div class="who">
						<?php if ( $bpd_r['img'] ) : ?>
							<img src="<?php echo esc_url( wp_get_attachment_image_url( $bpd_r['img'], 'thumbnail' ) ); ?>" alt="<?php echo esc_attr( $bpd_r['n'] ); ?>">
						<?php endif; ?>
						<strong><?php echo esc_html( $bpd_r['n'] ); ?></strong>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
