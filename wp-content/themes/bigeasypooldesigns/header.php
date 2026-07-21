<?php
/**
 * Header: utility bar + brand bar with the real logo, page-tree-driven nav.
 *
 * @package bigeasypooldesigns
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content">Skip to content</a>

<div class="util-strip">
	<div class="container">
		<span class="util-lic"><i class="fa-solid fa-shield-halved"></i> Licensed &amp; Insured</span>
		<span class="util-hours"><i class="fa-regular fa-clock"></i> <?php echo esc_html( BPD_HOURS ); ?></span>
		<span class="util-phone"><i class="fa-solid fa-phone"></i> <a href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><?php echo esc_html( BPD_PHONE ); ?></a></span>
	</div>
</div>

<header class="site-header">
	<div class="container header-bar">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Big Easy Pool Designs home">
			<?php echo bpd_logo( 'default', 46 ); ?>
		</a>

		<nav class="nav-primary" aria-label="Primary">
			<ul class="menu">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>

				<li class="menu-item-has-children">
					<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a>
					<ul class="sub-menu">
						<?php foreach ( bpd_services_map() as $bpd_slug => $bpd_label ) : ?>
							<li><a href="<?php echo esc_url( home_url( '/' . $bpd_slug . '/' ) ); ?>"><?php echo esc_html( $bpd_label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</li>

				<li class="menu-item-has-children">
					<a href="<?php echo esc_url( home_url( '/pool-design/' ) ); ?>">Pool Types</a>
					<ul class="sub-menu">
						<?php foreach ( bpd_pool_types_map() as $bpd_slug => $bpd_label ) : ?>
							<li><a href="<?php echo esc_url( home_url( '/pool-design/' . $bpd_slug . '/' ) ); ?>"><?php echo esc_html( $bpd_label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</li>

				<li class="menu-item-has-children">
					<a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>">Service Areas</a>
					<ul class="sub-menu">
						<?php foreach ( bpd_city_links() as $bpd_slug => $bpd_label ) : ?>
							<li><a href="<?php echo esc_url( home_url( '/' . $bpd_slug . '/' ) ); ?>"><?php echo esc_html( $bpd_label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</li>

				<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
				<li><a href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>">Testimonials</a></li>
				<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></li>
				<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
			</ul>
		</nav>

		<div class="header-cta">
			<a class="header-phone" href="tel:<?php echo esc_attr( BPD_TEL ); ?>">
				<i class="fa-solid fa-phone"></i><span><?php echo esc_html( BPD_PHONE ); ?></span>
			</a>
			<a class="btn btn-primary header-quote" href="<?php echo esc_url( is_front_page() ? '#startform' : home_url( '/contact/#startform' ) ); ?>">Plan My Pool</a>
			<button class="nav-toggle" aria-label="Open menu" aria-expanded="false">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
			</button>
		</div>
	</div>
</header>

<main id="content">
