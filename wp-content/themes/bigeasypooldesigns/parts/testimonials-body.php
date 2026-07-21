<?php
/**
 * Testimonials page: "Editorial Story" treatment (user-picked direction A,
 * 2026-07-17). Standard banner hero renders in page.php with the
 * editorial headline; this part carries the featured review + editorial
 * list of the full verbatim reviews.
 *
 * @package bigeasypooldesigns
 */

$bpd_reviews  = bpd_reviews();
$bpd_featured = null;
$bpd_rest     = array();
foreach ( $bpd_reviews as $bpd_r ) {
	if ( null === $bpd_featured && 'Abigail Moore' === $bpd_r['n'] ) {
		$bpd_featured = $bpd_r;
		continue;
	}
	$bpd_rest[] = $bpd_r;
}
?>
<?php if ( $bpd_featured ) : ?>
	<section class="tq-feature">
		<div class="tq-feature-inner">
			<?php if ( $bpd_featured['img'] ) : ?>
				<img src="<?php echo esc_url( wp_get_attachment_image_url( $bpd_featured['img'], 'medium' ) ); ?>" alt="<?php echo esc_attr( $bpd_featured['n'] ); ?>">
			<?php endif; ?>
			<div>
				<blockquote>&ldquo;<?php echo esc_html( $bpd_featured['full'] ); ?>&rdquo;</blockquote>
				<div class="tq-who"><span class="stars" aria-label="5 star review">&#9733;&#9733;&#9733;&#9733;&#9733;</span> <?php echo esc_html( $bpd_featured['n'] ); ?></div>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="tq-list">
	<div class="container">
		<?php foreach ( $bpd_rest as $bpd_r ) : ?>
			<div class="tq-item">
				<?php if ( $bpd_r['img'] ) : ?>
					<img src="<?php echo esc_url( wp_get_attachment_image_url( $bpd_r['img'], 'thumbnail' ) ); ?>" alt="<?php echo esc_attr( $bpd_r['n'] ); ?>">
				<?php else : ?>
					<span></span>
				<?php endif; ?>
				<div>
					<blockquote>&ldquo;<?php echo esc_html( $bpd_r['full'] ); ?>&rdquo;</blockquote>
					<div class="tq-who"><?php echo esc_html( $bpd_r['n'] ); ?> <span class="stars" aria-label="5 star review">&#9733;&#9733;&#9733;&#9733;&#9733;</span></div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<?php get_template_part( 'parts/cta-band' ); ?>
