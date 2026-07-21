<?php
/**
 * Big Easy Pool Designs theme engine.
 * Custom pool design and remodeling authority theme for the New Orleans metro.
 * Sonic-pattern architecture (Design A: Gulf Azure, resort editorial).
 *
 * @package bigeasypooldesigns
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Brand constants (single source of truth for NAP, cities, social).
 * Verified against the live bigeasypooldesigns.com schema + contact page.
 * No public street address (service-area business).
 * ---------------------------------------------------------------------- */
define( 'BPD_PHONE', '(504) 688-4066' );
define( 'BPD_TEL', '+15046884066' );
define( 'BPD_CITY', 'New Orleans' );
define( 'BPD_REGION', 'LA' );
define( 'BPD_HOURS', 'Monday to Friday, 8:00 AM to 5:00 PM' );

/**
 * Service-area cities, matched to the live site's real individual city pages.
 * Slug => label.
 */
function bpd_city_links() {
	return array(
		'metairie'     => 'Metairie',
		'mandeville'   => 'Mandeville',
		'covington'    => 'Covington',
		'madisonville' => 'Madisonville',
		'baton-rouge'  => 'Baton Rouge',
		'gretna'       => 'Gretna',
		'laplace'      => 'LaPlace',
		'slidell'      => 'Slidell',
		'hammond'      => 'Hammond',
		'kenner'       => 'Kenner',
		'st-rose'      => 'St. Rose',
	);
}

/**
 * Canonical top-level service list: slug => label. Matches the live site's
 * 4 real service pages (custom-pool-design, inground-pool, pool-remodel,
 * pool-renovation), not a synthetic list.
 */
function bpd_services_map() {
	return array(
		'custom-pool-design' => 'Custom Pool Design',
		'inground-pool'      => 'Inground Pool',
		'pool-remodel'       => 'Pool Remodel',
		'pool-renovation'    => 'Pool Renovation',
	);
}

/**
 * The 8 pool-type pages, children of the /pool-design/ hub. Matches the
 * live site's real /pool-design/ sub-page slugs exactly.
 */
function bpd_pool_types_map() {
	return array(
		'above-ground-pool'          => 'Above-Ground Pool',
		'architectural-pool'         => 'Architectural Pool',
		'infinity-pool'              => 'Infinity Pool',
		'lap-pool'                   => 'Lap Pool',
		'indoor-pool'                => 'Indoor Pool',
		'recreational-swimming-pool' => 'Recreational Swimming Pool',
		'spool'                      => 'Spool',
		'kiddie-pool'                => 'Kiddie Pool',
	);
}

/**
 * Service card images (homepage service rows; reused by the services-in-city
 * grids on city + matrix pages). Slug => uploads path via bpd_up().
 */
function bpd_service_cards() {
	return array(
		'custom-pool-design' => bpd_up( '2023/12/swimming-pool-design.jpg' ),
		'inground-pool'      => bpd_up( '2022/11/Inground-Pool-Luxurious.jpg' ),
		'pool-remodel'       => bpd_up( '2022/11/Pool-Renovation-Done.jpg' ),
		'pool-renovation'    => bpd_up( '2022/11/Pool-renovation-Worker.jpg' ),
	);
}

/**
 * Per-city aside image (sticky photo beside city-page prose; also the city
 * card on matrix pages). Differs from the city's Pexels hero banner and the
 * 4 service-card images.
 */
function bpd_city_aside_map() {
	return array(
		'metairie'     => array( 'img' => bpd_up( '2022/09/Pool-in-a-garden-Big-easy-pool-designs.jpg' ), 'alt' => 'Garden pool by Big Easy Pool Designs, inspiration for Metairie backyards' ),
		'mandeville'   => array( 'img' => bpd_up( '2023/12/pool-bar.jpg' ), 'alt' => 'Custom pool with swim-up bar seating, inspiration for Mandeville backyards' ),
		'covington'    => array( 'img' => bpd_up( '2023/10/diving-pool.jpg' ), 'alt' => 'Deep custom pool design, inspiration for Covington backyards' ),
		'madisonville' => array( 'img' => bpd_up( '2022/10/Swimming-pool-in-spa-resort-Big-Easy-Pool-Design.jpg' ), 'alt' => 'Resort-style pool by Big Easy Pool Designs, inspiration for Madisonville homes' ),
		'baton-rouge'  => array( 'img' => bpd_up( '2022/08/Architectural-Pool-Designs-in-New-Orleans-By-Big-Easy-Pool-Designs-1024x621.jpg' ), 'alt' => 'Architectural pool design by Big Easy Pool Designs, inspiration for Baton Rouge homes' ),
		'gretna'       => array( 'img' => bpd_up( '2022/08/Custom-Pool-Design-Home-1024x682.jpg' ), 'alt' => 'Custom pool and patio design, inspiration for Gretna backyards' ),
		'laplace'      => array( 'img' => bpd_up( '2023/12/jungle-ambiance-pool.jpg' ), 'alt' => 'Lush pool design with tropical planting, inspiration for LaPlace backyards' ),
		'slidell'      => array( 'img' => bpd_up( '2023/11/family-pool-slide.jpg' ), 'alt' => 'Family pool with slide, inspiration for Slidell backyards' ),
		'hammond'      => array( 'img' => bpd_up( '2024/01/tropical-theme.jpg' ), 'alt' => 'Tropical style pool design, inspiration for Hammond backyards' ),
		'kenner'       => array( 'img' => bpd_up( '2023/12/minimalist-pool.jpg' ), 'alt' => 'Clean-lined modern pool design, inspiration for Kenner backyards' ),
		'st-rose'      => array( 'img' => bpd_up( '2023/12/rustic-pool-design.jpg' ), 'alt' => 'Natural stone pool design, inspiration for St. Rose backyards' ),
	);
}

/**
 * Verified parish per city (single source; also used by matrix pages).
 */
function bpd_parish_map() {
	return array(
		'metairie'     => 'Jefferson',
		'mandeville'   => 'St. Tammany',
		'covington'    => 'St. Tammany',
		'madisonville' => 'St. Tammany',
		'slidell'      => 'St. Tammany',
		'hammond'      => 'Tangipahoa',
		'baton-rouge'  => 'East Baton Rouge',
		'gretna'       => 'Jefferson',
		'kenner'       => 'Jefferson',
		'laplace'      => 'St. John the Baptist',
		'st-rose'      => 'St. Charles',
	);
}

/**
 * Matrix (service x city) aside-photo pools, rotated by city index so the
 * 11 children of each service vary. None of these collide with images the
 * matrix template already places on the page (city-card aside images, the
 * 4 service-card photos, the FAQ motif, or the cta-band background).
 */
function bpd_matrix_asides() {
	return array(
		'custom-pool-design' => array(
			array( 'img' => bpd_up( '2023/10/pool-shape.jpg' ), 'alt' => 'Custom pool shape designed by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2024/01/square-pool.jpg' ), 'alt' => 'Clean-lined square pool designed by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2022/08/Architectural-Pool-in-New-Orleans-By-Big-Easy-Pool-Designs-1024x680.jpg' ), 'alt' => 'Architectural pool built in New Orleans by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2022/08/Custom-Pool-Design-in-New-Orleans-By-Big-Easy-Pool-Designs-1024x678.jpg' ), 'alt' => 'Custom pool designed and built by Big Easy Pool Designs' ),
		),
		'inground-pool'      => array(
			array( 'img' => bpd_up( '2022/11/Inground-Pool-Home.jpg' ), 'alt' => 'Inground pool behind a Louisiana home by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2023/11/backyard-family-pool.jpg' ), 'alt' => 'Backyard family pool built by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2023/12/pool-with-view.jpg' ), 'alt' => 'Inground pool with an open view by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2024/08/backyard-pool.jpg' ), 'alt' => 'Backyard inground pool by Big Easy Pool Designs' ),
		),
		'pool-remodel'       => array(
			array( 'img' => bpd_up( '2022/10/Pool-Remodel-Deluxe-1024x682.jpg' ), 'alt' => 'Remodeled pool with upgraded finishes by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2024/08/smal-pool-landscaping.jpg' ), 'alt' => 'Small pool with refreshed landscaping by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2023/12/pool-fountain.jpg' ), 'alt' => 'Pool remodel with a new fountain feature by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2023/12/mediterranean-inspired-pool.jpg' ), 'alt' => 'Mediterranean style pool remodel by Big Easy Pool Designs' ),
		),
		'pool-renovation'    => array(
			array( 'img' => bpd_up( '2024/12/gunitepool-under-construction.jpg' ), 'alt' => 'Gunite pool shell during renovation work by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2022/10/Pool-Remodel-Service-1024x682.jpg' ), 'alt' => 'Pool renovation work by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2024/01/small-pool.jpg' ), 'alt' => 'Renovated small pool ready to swim by Big Easy Pool Designs' ),
			array( 'img' => bpd_up( '2024/01/lap-pool.jpg' ), 'alt' => 'Renovated lap pool by Big Easy Pool Designs' ),
		),
	);
}

/**
 * Real social profiles, pulled from the live site footer / schema sameAs.
 */
function bpd_social_links() {
	return array(
		'Facebook'  => 'https://www.facebook.com/people/Big-Easy-Pool-Designs/100088442063832/',
		'Instagram' => 'https://www.instagram.com/bigeasypooldesigns/',
		'X'         => 'https://twitter.com/BEPoolDesigns',
		'LinkedIn'  => 'https://www.linkedin.com/company/big-easy-pool-designs/',
	);
}

/* -------------------------------------------------------------------------
 * Theme setup.
 * ---------------------------------------------------------------------- */
function bpd_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 60, 'width' => 220, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'bigeasypooldesigns' ),
		'footer'  => __( 'Footer Menu', 'bigeasypooldesigns' ),
	) );

	add_image_size( 'bpd-hero', 1920, 1080, true );
	add_image_size( 'bpd-card', 800, 600, true );
	add_image_size( 'bpd-wide', 1200, 675, true );
}
add_action( 'after_setup_theme', 'bpd_setup' );

/* -------------------------------------------------------------------------
 * Assets.
 * ---------------------------------------------------------------------- */
function bpd_assets() {
	$ver = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'bpd-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600&family=Archivo:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'bpd-fa', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1' );
	wp_enqueue_style( 'bpd-main', get_theme_file_uri( 'assets/css/main.css' ), array( 'bpd-fonts', 'bpd-fa' ), $ver );
	wp_enqueue_script( 'bpd-main', get_theme_file_uri( 'assets/js/main.js' ), array(), $ver, true );
	/* GHL (LeadConnector) embed resizer: auto-heights the inline banner and
	   contact form iframes. The popup iframe sizes via CSS instead. */
	wp_enqueue_script( 'bpd-ghl-embed', 'https://link.msgsndr.com/js/form_embed.js', array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'bpd_assets' );

/* -------------------------------------------------------------------------
 * Media map: attachment IDs recorded at import time so templates can pull
 * sideloaded photos by role without hardcoding IDs.
 * ---------------------------------------------------------------------- */
function bpd_media( $key ) {
	$map = get_option( 'bpd_media_map', array() );
	return ( is_array( $map ) && ! empty( $map[ $key ] ) ) ? (int) $map[ $key ] : 0;
}

function bpd_media_url( $key, $size = 'full' ) {
	$id = bpd_media( $key );
	return $id ? wp_get_attachment_image_url( $id, $size ) : '';
}

/* -------------------------------------------------------------------------
 * Brand logo: the client's real logo (media map key "logo"), untouched.
 * ---------------------------------------------------------------------- */
function bpd_logo( $variant = 'default', $height = 44 ) {
	$id  = 'light' === $variant ? bpd_media( 'logo_light' ) : bpd_media( 'logo' );
	if ( ! $id && 'light' === $variant ) {
		$id = bpd_media( 'logo' );
	}
	$url = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
	if ( ! $url ) {
		return '<span class="brand-word">Big Easy Pool Designs</span>';
	}
	return '<img class="brand-logo-img" src="' . esc_url( $url ) . '" alt="Big Easy Pool Designs" style="height:' . (int) $height . 'px;width:auto">';
}

/* -------------------------------------------------------------------------
 * Per-pool-type icon (Font Awesome, matches the approved homepage design).
 * ---------------------------------------------------------------------- */
function bpd_pool_type_icon( $slug ) {
	$map = array(
		'above-ground-pool'          => 'fa-water-ladder',
		'architectural-pool'         => 'fa-draw-polygon',
		'infinity-pool'              => 'fa-infinity',
		'lap-pool'                   => 'fa-ruler-horizontal',
		'indoor-pool'                => 'fa-house-chimney',
		'recreational-swimming-pool' => 'fa-sun',
		'spool'                      => 'fa-circle-dot',
		'kiddie-pool'                => 'fa-baby',
	);
	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'fa-water';
}

/* -------------------------------------------------------------------------
 * Real customer testimonials (verbatim, with real customer photos sideloaded
 * from the live bigeasypooldesigns.com testimonials).
 * ---------------------------------------------------------------------- */
function bpd_reviews() {
	/* 'q' is the short pull used by card strips; 'full' is the complete
	   verbatim review from the live site, shown on the Testimonials page. */
	return array(
		array(
			'img'  => bpd_media( 'review_ian' ),
			'q'    => 'The most beautiful pool we could have imagined.',
			'full' => 'I would like to thank Big Easy Pool Designs for creating the most beautiful pool we could have imagined. The amount of our swimming practice and spending time with family has increased dramatically. Thank you!',
			'n'    => 'Ian Gill',
		),
		array(
			'img'  => bpd_media( 'review_braxton' ),
			'q'    => 'Professional and on-time, and the workmanship was top notch.',
			'full' => 'We had a great experience with these guys. They were professional and on time, and the quality of their workmanship is top notch! I would absolutely recommend them to anyone looking for pool construction services in New Orleans.',
			'n'    => 'Braxton Morales',
		),
		array(
			'img'  => bpd_media( 'review_timothy' ),
			'q'    => '"Awesome company." Fast completion from start to finish.',
			'full' => 'We had a fabulous experience with Big Easy Pool Designs. The pool was completed extremely fast and the workers were always courteous, professional, and appeared to be working hard everyday. We love our beautiful new in-ground swimming pool! Awesome company!',
			'n'    => 'Timothy Fowler',
		),
		array(
			'img'  => bpd_media( 'review_nicholas' ),
			'q'    => 'Stunning, and exactly what I had hoped for.',
			'full' => 'Pool construction is a delicate process and Big Easy Pool Designs captured that with their work. Every step from design to finished product were taken seriously, making sure everything was done right. The pool they built was stunning and exactly what I had hoped for. Highly recommend Big Easy Pool Designs!',
			'n'    => 'Nicholas Porter',
		),
		array(
			'img'  => bpd_media( 'review_abigail' ),
			'q'    => 'Helpful and patient, and showed up every single day.',
			'full' => 'We love how our pool has turned out and frequently recommend Big Easy Pool Designs to anyone looking for a custom design. The team was always helpful, patient with all of my many questions throughout the build process (I had lots!), and showed up on time every single day without fail, even during inclement weather!',
			'n'    => 'Abigail Moore',
		),
		array(
			'img'  => bpd_media( 'review_eliana' ),
			'q'    => 'Super helpful designing our indoor pool from scratch.',
			'full' => 'We had a great experience with Big Easy Pool Designs. They were super helpful in helping us design an indoor swimming pool for our family, and their crew members are all very friendly even when my son has questions or concerns!',
			'n'    => 'Eliana Ward',
		),
	);
}

/* Local-uploads URL helper: dynamic base so nothing is domain-hardcoded
 * (resolves to the staging URL now, the production URL after cutover). */
function bpd_up( $p = '' ) {
	return trailingslashit( wp_get_upload_dir()['baseurl'] ) . $p;
}

/* -------------------------------------------------------------------------
 * Inner-page hero photo: featured image first, then a slug-mapped photo,
 * then a sitewide default. Photos are the client's real pool images plus
 * regional Pexels banners, all sideloaded into the local media library
 * (2026-07-21); CDN-era files keep their original year/month paths.
 * ---------------------------------------------------------------------- */
function bpd_hero_map() {
	$cdn = bpd_up();
	return array(
		/* Hub + blog pages. */
		'services'                   => $cdn . '2024/08/pool-landscape.jpg',
		'service-areas'              => $cdn . '2022/10/Swimming-pool-in-spa-resort-Big-Easy-Pool-Design.jpg',
		'blog'                       => $cdn . '2022/08/about-page-img-02.jpg',
		/* Services: each banner shows that service's work, none reused on the homepage. */
		'custom-pool-design'         => $cdn . '2026/07/banner-custom-pool-design.jpg',
		'inground-pool'              => $cdn . '2022/11/Inground-Pool-Home.jpg',
		'pool-remodel'               => $cdn . '2022/11/Pool-Renovation-TOols.jpg',
		'pool-renovation'            => $cdn . '2024/12/gunitepool-under-construction.jpg',
		/* Pool types. */
		'pool-design'                => $cdn . '2023/10/diving-pool.jpg',
		'above-ground-pool'          => $cdn . '2024/08/backyard-pool.jpg',
		'architectural-pool'         => $cdn . '2024/12/concrete-pool.jpg',
		'infinity-pool'              => $cdn . '2026/07/banner-infinity-pool.jpg',
		'lap-pool'                   => $cdn . '2024/01/lap-pool.jpg',
		'indoor-pool'                => $cdn . '2024/06/Depositphotos_7847611_L.jpg',
		'recreational-swimming-pool' => $cdn . '2026/07/banner-recreational-swimming-pool.jpg',
		'spool'                      => $cdn . '2024/01/small-pool.jpg',
		'kiddie-pool'                => $cdn . '2026/07/banner-kiddie-pool.jpg',
		/* Service-area cities: regional scenery matched to each city's geography. */
		'metairie'                   => $cdn . '2026/07/banner-metairie.jpg',
		'mandeville'                 => $cdn . '2026/07/banner-mandeville.jpg',
		'covington'                  => $cdn . '2026/07/banner-covington.jpg',
		'madisonville'               => $cdn . '2026/07/banner-madisonville.jpg',
		'baton-rouge'                => $cdn . '2026/07/banner-baton-rouge.jpg',
		'gretna'                     => $cdn . '2026/07/banner-gretna.jpg',
		'laplace'                    => $cdn . '2026/07/banner-laplace.jpg',
		'slidell'                    => $cdn . '2026/07/banner-slidell.jpg',
		'hammond'                    => $cdn . '2026/07/banner-hammond.jpg',
		'kenner'                     => $cdn . '2026/07/banner-kenner.jpg',
		'st-rose'                    => $cdn . '2026/07/banner-st-rose.jpg',
		/* Utility pages. */
		'about'                      => $cdn . '2024/01/square-pool.jpg',
		'contact'                    => $cdn . '2026/07/banner-contact.jpg',
		'testimonials'               => $cdn . '2026/07/banner-testimonials.jpg',
		'thank-you'                  => $cdn . '2026/07/banner-thank-you.jpg',
	);
}

function bpd_hero_photo() {
	if ( is_singular() && has_post_thumbnail() ) {
		return get_the_post_thumbnail_url( null, 'bpd-hero' );
	}
	$map  = bpd_hero_map();
	$slug = is_singular() ? get_post_field( 'post_name', get_the_ID() ) : '';
	if ( isset( $map[ $slug ] ) ) {
		return $map[ $slug ];
	}
	return bpd_up( '2024/08/pool-landscape.jpg' );
}

/* -------------------------------------------------------------------------
 * Navigation + inner-page helpers (page-tree driven, never drifts).
 * ---------------------------------------------------------------------- */
function bpd_children_of( $parent_slug ) {
	$parent = get_page_by_path( $parent_slug );
	if ( ! $parent ) {
		return array();
	}
	return get_posts( array(
		'post_type'   => 'page',
		'post_parent' => $parent->ID,
		'post_status' => 'publish',
		'numberposts' => -1,
		'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	) );
}

function bpd_page_kicker() {
	$k = get_post_meta( get_the_ID(), '_bpd_kicker', true );
	return $k ? $k : get_bloginfo( 'name' );
}

function bpd_register_meta() {
	register_post_meta( 'page', '_bpd_kicker', array(
		'show_in_rest' => true, 'single' => true, 'type' => 'string',
		'auth_callback' => function () { return current_user_can( 'edit_posts' ); },
	) );
}
add_action( 'init', 'bpd_register_meta' );

/* -------------------------------------------------------------------------
 * Category archives: thin duplicates of the blog index (2 categories over
 * 7 posts), so noindex them and keep them out of the core sitemap.
 * ---------------------------------------------------------------------- */
function bpd_robots_category( $robots ) {
	if ( is_category() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'bpd_robots_category' );

function bpd_sitemap_drop_category( $taxonomies ) {
	unset( $taxonomies['category'] );
	return $taxonomies;
}
add_filter( 'wp_sitemaps_taxonomies', 'bpd_sitemap_drop_category' );

/* -------------------------------------------------------------------------
 * SEO head output: schema (theme-owned, always) + meta/OG (yielded to an
 * SEO plugin if one is activated later).
 * ---------------------------------------------------------------------- */
function bpd_seo_logo() {
	if ( has_custom_logo() ) {
		$custom = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
		if ( $custom ) {
			return $custom;
		}
	}
	return bpd_media_url( 'logo' );
}

function bpd_seo_desc() {
	$default = 'Custom pool design company serving New Orleans and the surrounding metro: inground, lap, infinity, architectural, indoor, and family pool designs, plus pool remodeling and renovation.';
	$desc    = '';
	if ( is_front_page() ) {
		$desc = 'Custom pools designed and built for New Orleans. Design-first process, one crew from sketch to swim. Free design consultations across the metro.';
	} elseif ( is_home() ) {
		$desc = (string) get_post_field( 'post_excerpt', get_option( 'page_for_posts' ) );
	} elseif ( is_singular() ) {
		$desc = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', get_the_ID() ) ) ), 32, '' );
	}
	if ( '' === trim( (string) $desc ) ) {
		$desc = get_bloginfo( 'description' );
	}
	if ( '' === trim( (string) $desc ) ) {
		$desc = $default;
	}
	$desc = wp_strip_all_tags( $desc );
	if ( function_exists( 'mb_strlen' ) && mb_strlen( $desc ) > 160 ) {
		$desc = rtrim( mb_substr( $desc, 0, 157 ) ) . '...';
	}
	return $desc;
}

function bpd_seo_areas() {
	$areas = array( array( '@type' => 'City', 'name' => BPD_CITY . ', ' . BPD_REGION ) );
	foreach ( bpd_city_links() as $label ) {
		$areas[] = array( '@type' => 'City', 'name' => $label . ', ' . BPD_REGION );
	}
	return $areas;
}

/* Homepage FAQ: single source of truth for the on-page accordion and the
   FAQPage schema node. Answers stay fact-safe: no invented prices or
   timelines; permit and water-table claims mirror existing approved copy. */
function bpd_home_faqs() {
	return array(
		array(
			'q' => 'Gunite, fiberglass, or vinyl liner: which should I choose?',
			'a' => 'We build all three. Gunite gives you fully custom shapes, fiberglass installs faster with lower upkeep, and vinyl liner is the most budget-friendly. At your design consultation we match the shell to your yard, your plans, and your budget.',
		),
		array(
			'q' => 'How long does a pool build take?',
			'a' => 'It depends on the design, permitting, and the weather. What we promise: you get a written schedule at design approval, and the same crew sees it through from excavation to final walkthrough.',
		),
		array(
			'q' => 'Do I need a permit to build a pool?',
			'a' => 'Yes, pool construction in the parishes we serve requires permits. We handle the permitting as part of every build, so you never have to chase paperwork.',
		),
		array(
			'q' => "What about South Louisiana's high water table?",
			'a' => "It's the first thing we plan for. Excavation, dewatering, and the shell itself are engineered around our soil and water table, not against them.",
		),
		array(
			'q' => "Can you remodel a pool you didn't build?",
			'a' => 'Yes. New tile, resurfacing, decks, liners, and equipment. If the pool needs real repair, our renovation crew takes it from inspection to swim-ready.',
		),
		array(
			'q' => 'Do you offer financing?',
			'a' => "Yes, financing options are available. Ask during your free consultation and we'll walk you through what fits your project.",
		),
	);
}

function bpd_schema() {
	$name  = get_bloginfo( 'name' );
	$home  = home_url( '/' );
	$logo  = bpd_seo_logo();
	$areas = bpd_seo_areas();

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'GeneralContractor',
		'@id'        => $home . '#business',
		'name'       => $name,
		'url'        => $home,
		'telephone'  => BPD_TEL,
		'areaServed' => $areas,
		'address'    => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => BPD_CITY,
			'addressRegion'   => BPD_REGION,
			'addressCountry'  => 'US',
		),
		'description' => 'Custom pool design company serving New Orleans and the surrounding metro: inground, lap, infinity, architectural, indoor, and family pool designs, plus pool remodeling and renovation.',
		'priceRange'  => '$$',
		'openingHoursSpecification' => array(
			array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ), 'opens' => '08:00', 'closes' => '17:00' ),
		),
		'sameAs' => array_values( bpd_social_links() ),
	);
	if ( $logo ) {
		$schema['logo']  = $logo;
		$schema['image'] = $logo;
	}

	$website = array(
		'@type'     => 'WebSite',
		'@id'       => $home . '#website',
		'url'       => $home,
		'name'      => $name,
		'publisher' => array( '@id' => $home . '#business' ),
	);

	$graph = array( $schema, $website );

	if ( is_front_page() ) {
		foreach ( bpd_services_map() as $slug => $label ) {
			$graph[] = array(
				'@type'       => 'Service',
				'@id'         => $home . '#service-' . $slug,
				'name'        => $label,
				'serviceType' => $label,
				'url'         => $home . $slug . '/',
				'provider'    => array( '@id' => $home . '#business' ),
				'areaServed'  => $areas,
			);
		}
		foreach ( bpd_pool_types_map() as $slug => $label ) {
			$graph[] = array(
				'@type'       => 'Service',
				'@id'         => $home . '#pooltype-' . $slug,
				'name'        => $label,
				'serviceType' => $label,
				'url'         => $home . 'pool-design/' . $slug . '/',
				'provider'    => array( '@id' => $home . '#business' ),
				'areaServed'  => $areas,
			);
		}
		$faq_entities = array();
		foreach ( bpd_home_faqs() as $f ) {
			$faq_entities[] = array(
				'@type'          => 'Question',
				'name'           => $f['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $f['a'],
				),
			);
		}
		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $home . '#faq',
			'mainEntity' => $faq_entities,
		);
	}

	echo "\n<script type=\"application/ld+json\">" . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ) ) . "</script>\n";
}
add_action( 'wp_head', 'bpd_schema', 5 );

function bpd_og() {
	$name = get_bloginfo( 'name' );
	$home = home_url( '/' );
	$logo = bpd_seo_logo();
	$desc = bpd_seo_desc();

	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";

	if ( is_home() && ! is_front_page() ) {
		$bpd_blog_url = get_permalink( (int) get_option( 'page_for_posts' ) );
		if ( $bpd_blog_url ) {
			echo '<link rel="canonical" href="' . esc_url( $bpd_blog_url ) . '">' . "\n";
		}
	}

	$og_title = is_singular() ? get_the_title() : $name;
	$og_img   = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'bpd-wide' ) : $logo;
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $name ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $og_title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( is_singular() ? get_permalink() : $home ) . '">' . "\n";
	if ( $og_img ) {
		echo '<meta property="og:image" content="' . esc_url( $og_img ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'bpd_og', 5 );

add_action( 'wp_head', function () {
	if ( defined( 'SEOPRESS_VERSION' ) ) {
		remove_action( 'wp_head', 'bpd_og', 5 );
	}
}, 0 );

/* Thank You page: conversion tracking only, never indexed. */
add_action( 'wp_head', function () {
	if ( is_page( 'thank-you' ) ) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}
}, 1 );

/* -------------------------------------------------------------------------
 * Excerpt tidy + title separator (no dashes anywhere, house style).
 * ---------------------------------------------------------------------- */
function bpd_excerpt_more() { return '...'; }
add_filter( 'excerpt_more', 'bpd_excerpt_more' );

function bpd_title_separator() { return '|'; }
add_filter( 'document_title_separator', 'bpd_title_separator' );

/* -------------------------------------------------------------------------
 * Native lead form handler (no third-party CRM confirmed for this client,
 * so the form posts to admin-post and stores/emails the lead directly).
 * ---------------------------------------------------------------------- */
function bpd_handle_lead_form() {
	$name  = isset( $_POST['bpd_name'] ) ? sanitize_text_field( wp_unslash( $_POST['bpd_name'] ) ) : '';
	$phone = isset( $_POST['bpd_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['bpd_phone'] ) ) : '';
	$type  = isset( $_POST['bpd_pool_type'] ) ? sanitize_text_field( wp_unslash( $_POST['bpd_pool_type'] ) ) : '';
	$zip   = isset( $_POST['bpd_zip'] ) ? sanitize_text_field( wp_unslash( $_POST['bpd_zip'] ) ) : '';

	if ( $name && $phone ) {
		wp_insert_post( array(
			'post_type'   => 'bpd_lead',
			'post_title'  => $name . ', ' . $phone,
			'post_status' => 'publish',
			'meta_input'  => array( '_bpd_phone' => $phone, '_bpd_pool_type' => $type, '_bpd_zip' => $zip ),
		) );
		$admin_email = get_option( 'admin_email' );
		wp_mail( $admin_email, 'New Pool Design Lead: ' . $name, "Name: $name\nPhone: $phone\nPool type: $type\nZIP: $zip" );
	}
	wp_safe_redirect( home_url( '/thank-you/' ) );
	exit;
}
add_action( 'admin_post_nopriv_bpd_lead', 'bpd_handle_lead_form' );
add_action( 'admin_post_bpd_lead', 'bpd_handle_lead_form' );

function bpd_register_lead_cpt() {
	register_post_type( 'bpd_lead', array(
		'label'        => 'Leads',
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-email-alt',
		'supports'     => array( 'title' ),
	) );
}
add_action( 'init', 'bpd_register_lead_cpt' );
