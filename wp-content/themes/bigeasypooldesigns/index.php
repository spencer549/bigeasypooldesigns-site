<?php
/**
 * Fallback template.
 *
 * @package bigeasypooldesigns
 */
get_header();
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<div class="entry prose">
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</div>
		<?php endwhile; else : ?>
			<p>Nothing found.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
