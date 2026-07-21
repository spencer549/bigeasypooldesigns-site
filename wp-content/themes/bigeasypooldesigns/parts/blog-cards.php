<?php
/**
 * Blog listing card grid + pagination (home.php and archive.php).
 *
 * @package bigeasypooldesigns
 */
?>
<section class="a-blog a-blogindex">
	<?php if ( have_posts() ) : ?>
		<div class="a-bloggrid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<a class="a-bcard" href="<?php the_permalink(); ?>">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'medium_large', array( 'alt' => esc_attr( get_the_title() ), 'loading' => 'lazy' ) ); ?>
					<?php endif; ?>
					<div class="a-binner">
						<span class="a-bdate"><?php echo esc_html( get_the_date() ); ?></span>
						<h3><?php the_title(); ?></h3>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					</div>
				</a>
			<?php endwhile; ?>
		</div>
		<div class="a-pagination"><?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?></div>
	<?php else : ?>
		<div class="a-sechead"><p>No posts yet. Check back soon.</p></div>
	<?php endif; ?>
</section>
