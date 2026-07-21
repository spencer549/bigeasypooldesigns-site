<?php
/**
 * Blog index (posts page).
 *
 * @package bigeasypooldesigns
 */

get_header();

$bpd_blog_page = get_post( get_option( 'page_for_posts' ) );
$bpd_hero_map  = bpd_hero_map();
$bpd_sub       = $bpd_blog_page && $bpd_blog_page->post_excerpt ? $bpd_blog_page->post_excerpt : 'Straight answers on designing, building, and keeping a pool in South Louisiana.';
?>

<section class="hero hero--plain">
	<div class="hero-bg"><img src="<?php echo esc_url( $bpd_hero_map['blog'] ); ?>" alt="" aria-hidden="true" fetchpriority="high"></div>
	<div class="container hero-grid">
		<div class="hero-copy">
			<nav class="breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span class="sep" aria-hidden="true">/</span>
				<span class="current">Blog</span>
			</nav>
			<h1><?php echo esc_html( $bpd_blog_page ? get_the_title( $bpd_blog_page ) : 'Blog' ); ?></h1>
			<p class="hero-sub"><?php echo esc_html( $bpd_sub ); ?></p>
		</div>
	</div>
</section>

<?php get_template_part( 'parts/blog-cards' ); ?>
<?php get_template_part( 'parts/cta-band' ); ?>

<?php get_footer(); ?>
