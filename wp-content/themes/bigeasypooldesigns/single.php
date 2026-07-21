<?php
/**
 * Single blog post: flat petrol hero (breadcrumb, category, title, date),
 * two-column body (article w/ lead featured image + sticky aside: quote CTA
 * and popular guides), related-posts strip, CTA band. Mirrors the fleet
 * post architecture (bigeasypatios single.php) in Gulf Azure idiom.
 *
 * @package bigeasypooldesigns
 */

get_header();

while ( have_posts() ) :
	the_post();
	$bpd_pid = get_the_ID();
	$bpd_cat = wp_strip_all_tags( get_the_category_list( ', ' ) );
	?>
	<article>
		<section class="hero hero--plain">
			<div class="container hero-grid">
				<div class="hero-copy">
					<nav class="breadcrumb" aria-label="Breadcrumb">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
						<span class="sep" aria-hidden="true">/</span>
						<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">Blog</a>
						<span class="sep" aria-hidden="true">/</span>
						<span class="current"><?php echo esc_html( wp_trim_words( get_the_title(), 8 ) ); ?></span>
					</nav>
					<span class="a-eyebrow"><?php echo esc_html( $bpd_cat ? $bpd_cat : 'Pool Guides' ); ?></span>
					<h1><?php the_title(); ?></h1>
					<span class="post-meta"><i class="fa-regular fa-clock"></i> <?php echo esc_html( get_the_date() ); ?></span>
				</div>
			</div>
		</section>

		<section class="section">
			<div class="container two-col">
				<div class="entry prose prose--rich">
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="post-feat"><?php the_post_thumbnail( 'large', array( 'alt' => esc_attr( get_the_title() ), 'fetchpriority' => 'high' ) ); ?></figure>
					<?php endif; ?>
					<?php the_content(); ?>
				</div>
				<aside class="rail">
					<div class="rail-card">
						<h3>Get Your Free Quote</h3>
						<p>Planning a pool, a remodel, or a renovation? We come out, walk the yard, and you see a complete design plan before construction begins.</p>
						<a class="btn btn-primary btn-block" href="<?php echo esc_url( home_url( '/contact/#startform' ) ); ?>">Plan My Pool</a>
						<a class="btn btn-outline btn-block" href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> Call Us Now</a>
					</div>
					<?php
					$bpd_popular = new WP_Query(
						array(
							'posts_per_page'      => 5,
							'post__not_in'        => array( $bpd_pid ),
							'ignore_sticky_posts' => true,
							'no_found_rows'       => true,
						)
					);
					if ( $bpd_popular->have_posts() ) :
						?>
						<div class="rail-card">
							<h4>Popular Guides</h4>
							<ul class="rail-list">
								<?php while ( $bpd_popular->have_posts() ) : $bpd_popular->the_post(); ?>
									<li><a href="<?php the_permalink(); ?>"><i class="fa-solid fa-arrow-right"></i> <?php the_title(); ?></a></li>
								<?php endwhile; ?>
							</ul>
						</div>
						<?php
					endif;
					wp_reset_postdata();
					?>
				</aside>
			</div>
		</section>

		<?php
		$bpd_related = new WP_Query(
			array(
				'posts_per_page'      => 3,
				'post__not_in'        => array( $bpd_pid ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => 'rand',
			)
		);
		if ( $bpd_related->have_posts() ) :
			?>
			<section class="section--muted" style="padding:76px 0;">
				<div class="section-head">
					<span class="a-eyebrow">Keep Reading</span>
					<h2>More from the blog</h2>
				</div>
				<div class="a-bloggrid">
					<?php while ( $bpd_related->have_posts() ) : $bpd_related->the_post(); ?>
						<a class="a-bcard" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large', array( 'alt' => esc_attr( get_the_title() ), 'loading' => 'lazy' ) ); ?>
							<?php endif; ?>
							<div class="a-binner">
								<span class="a-bdate"><?php echo esc_html( get_the_date() ); ?></span>
								<h3><?php the_title(); ?></h3>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
							</div>
						</a>
					<?php endwhile; ?>
				</div>
			</section>
			<?php
			wp_reset_postdata();
		endif;
		?>
	</article>

	<?php get_template_part( 'parts/cta-band' ); ?>
	<?php
endwhile;

get_footer();
