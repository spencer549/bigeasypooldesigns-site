<?php
/**
 * Category, tag, and date archives.
 *
 * @package bigeasypooldesigns
 */

get_header();

$bpd_hero_map = bpd_hero_map();
?>

<section class="hero hero--plain">
	<div class="hero-bg"><img src="<?php echo esc_url( $bpd_hero_map['blog'] ); ?>" alt="" aria-hidden="true" fetchpriority="high"></div>
	<div class="container hero-grid">
		<div class="hero-copy">
			<nav class="breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span class="sep" aria-hidden="true">/</span>
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">Blog</a>
			</nav>
			<h1><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
		</div>
	</div>
</section>

<?php get_template_part( 'parts/blog-cards' ); ?>
<?php get_template_part( 'parts/cta-band' ); ?>

<?php get_footer(); ?>
