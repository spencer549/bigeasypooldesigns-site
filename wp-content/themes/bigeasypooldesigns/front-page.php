<?php
/**
 * Homepage: "Gulf Azure" (Design A) with the contractor-spine enhancement pass.
 * Conversion architecture: video hero + quote card, trust bar, work filmstrip,
 * service rows, difference band + why-us split, process, pool-type photo cards,
 * proof, coverage, FAQ, CTA banner, blog (auto-hides while empty), Instagram.
 *
 * @package bigeasypooldesigns
 */
get_header();

$bpd_reviews  = bpd_reviews();
$bpd_featured = array( $bpd_reviews[0], $bpd_reviews[5] );
$bpd_compact  = array_slice( $bpd_reviews, 1, 4 );

/* Pool-type card meta: descriptor + the same banner image each type's inner
   page uses (bpd_hero_photo map), so card and landing page match. */
$bpd_cdn        = bpd_up();
$bpd_type_cards = array(
	'above-ground-pool'          => array( 'd' => 'Budget-friendly and quick to install', 'img' => $bpd_cdn . '2024/08/backyard-pool.jpg' ),
	'architectural-pool'         => array( 'd' => 'Sharp lines and statement geometry', 'img' => $bpd_cdn . '2024/12/concrete-pool.jpg' ),
	'infinity-pool'              => array( 'd' => 'A vanishing edge that frames the view', 'img' => $bpd_cdn . '2026/07/banner-infinity-pool.jpg' ),
	'lap-pool'                   => array( 'd' => 'Built for your daily swim', 'img' => $bpd_cdn . '2024/01/lap-pool.jpg' ),
	'indoor-pool'                => array( 'd' => 'Swim in comfort, any season', 'img' => $bpd_cdn . '2024/06/Depositphotos_7847611_L.jpg' ),
	'recreational-swimming-pool' => array( 'd' => 'Made for family weekends', 'img' => $bpd_cdn . '2026/07/banner-recreational-swimming-pool.jpg' ),
	'spool'                      => array( 'd' => 'A small-space spa and pool in one', 'img' => $bpd_cdn . '2024/01/small-pool.jpg' ),
	'kiddie-pool'                => array( 'd' => 'Shallow, safe, and splash-ready', 'img' => $bpd_cdn . '2026/07/banner-kiddie-pool.jpg' ),
);
?>

<section class="a-hero">
	<video class="a-hero-video" autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( bpd_up( '2023/12/pool-with-view.jpg' ) ); ?>" aria-hidden="true">
		<source src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-pool-aerial.mp4' ) ); ?>" type="video/mp4">
	</video>
	<div class="a-hero-inner">
		<div class="a-hero-copy">
			<span class="a-eyebrow">Custom Pool Design &amp; Build &middot; New Orleans</span>
			<h1>Custom pools, <em>designed</em> &amp; built for New Orleans.</h1>
			<p>Designed around your lot, your view, and the way your family actually lives. One New Orleans team from the first sketch to the final walkthrough.</p>
			<div class="a-hero-ctas">
				<a class="btn btn-ghost" href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> Call Us Now</a>
			</div>
		</div>
		<form class="a-heroform" id="startform" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="bpd_lead">
			<h3>Get Your Free Design Consultation</h3>
			<p class="a-formsub">Tell us about your project. We reply within 1 business day.</p>
			<input type="text" name="bpd_name" placeholder="Full Name" aria-label="Full name" required>
			<input type="tel" name="bpd_phone" placeholder="Phone Number" aria-label="Phone number" required>
			<input type="text" name="bpd_zip" placeholder="ZIP Code" aria-label="ZIP code">
			<button type="submit" class="btn btn-primary">Plan My Pool</button>
			<p class="a-formfine">Free on-site consultation. No pressure, no obligation.</p>
		</form>
	</div>
	<div class="a-trust">
		<ul>
			<li><b>Licensed</b> &amp; insured</li>
			<li><b>5-star</b> rated</li>
			<li><b>200+</b> projects completed</li>
			<li><b>Permits</b> handled</li>
			<li><b>Financing</b> available</li>
			<li><b>Free</b> design consultations</li>
		</ul>
	</div>
</section>

<section class="a-film" id="thework">
	<div class="a-sechead">
		<span class="a-eyebrow">The Work</span>
		<h2>Backyards we've turned into destinations</h2>
		<p>Every one designed and built by our own crew, across the New Orleans metro.</p>
	</div>
	<div class="a-strip">
		<figure class="a-frame"><img src="<?php echo esc_url( bpd_up( '2023/12/jungle-ambiance-pool.jpg' ) ); ?>" alt="Lush garden pool with tropical planting" loading="lazy"><figcaption>Garden retreat</figcaption></figure>
		<figure class="a-frame"><img src="<?php echo esc_url( bpd_up( '2023/12/mediterranean-inspired-pool.jpg' ) ); ?>" alt="Mediterranean style pool with stone coping" loading="lazy"><figcaption>Mediterranean court</figcaption></figure>
		<figure class="a-frame"><img src="<?php echo esc_url( bpd_up( '2023/12/minimalist-pool.jpg' ) ); ?>" alt="Minimalist rectangular pool" loading="lazy"><figcaption>Minimalist lines</figcaption></figure>
		<figure class="a-frame"><img src="<?php echo esc_url( bpd_up( '2023/12/pool-bar.jpg' ) ); ?>" alt="Pool with swim-up bar seating" loading="lazy"><figcaption>Swim-up bar</figcaption></figure>
		<figure class="a-frame"><img src="<?php echo esc_url( bpd_up( '2023/11/family-pool-slide.jpg' ) ); ?>" alt="Family pool with slide" loading="lazy"><figcaption>Family splash</figcaption></figure>
		<figure class="a-frame"><img src="<?php echo esc_url( bpd_up( '2023/12/rustic-pool-design.jpg' ) ); ?>" alt="Rustic pool with natural stone" loading="lazy"><figcaption>Natural stone</figcaption></figure>
		<figure class="a-frame"><img src="<?php echo esc_url( bpd_up( '2024/01/tropical-theme.jpg' ) ); ?>" alt="Tropical themed pool" loading="lazy"><figcaption>Tropical escape</figcaption></figure>
		<figure class="a-frame"><img src="<?php echo esc_url( bpd_up( '2023/12/pool-fountain.jpg' ) ); ?>" alt="Pool with fountain feature" loading="lazy"><figcaption>Water features</figcaption></figure>
	</div>
</section>

<section class="a-services" id="whatwedo">
	<div class="a-sechead">
		<span class="a-eyebrow">What We Do</span>
		<h2>Four ways we build your escape</h2>
	</div>
	<div class="a-row">
		<div class="a-photo"><img src="<?php echo esc_url( bpd_up( '2023/12/swimming-pool-design.jpg' ) ); ?>" alt="Custom pool design" loading="lazy"></div>
		<div>
			<span class="a-eyebrow">01 &middot; Design First</span>
			<h3>Custom Pool Design</h3>
			<p>A pool designed around your lot, your view, and how your family actually uses the backyard. You see the full design before construction ever begins.</p>
			<a class="a-more" href="<?php echo esc_url( home_url( '/custom-pool-design/' ) ); ?>">Start with a design</a>
		</div>
	</div>
	<div class="a-row a-flip">
		<div class="a-photo"><img src="<?php echo esc_url( bpd_up( '2022/11/Inground-Pool-Luxurious.jpg' ) ); ?>" alt="Luxurious inground pool" loading="lazy"></div>
		<div>
			<span class="a-eyebrow">02 &middot; New Builds</span>
			<h3>Inground Pool</h3>
			<p>The most common pool built in New Orleans backyards. We build gunite, fiberglass, and vinyl liner inground pools, matched to your yard and your budget.</p>
			<a class="a-more" href="<?php echo esc_url( home_url( '/inground-pool/' ) ); ?>">Plan my build</a>
		</div>
	</div>
	<div class="a-row">
		<div class="a-photo"><img src="<?php echo esc_url( bpd_up( '2022/11/Pool-Renovation-Done.jpg' ) ); ?>" alt="Completed pool remodel" loading="lazy"></div>
		<div>
			<span class="a-eyebrow">03 &middot; Second Acts</span>
			<h3>Pool Remodel</h3>
			<p>New tile, a resurfaced shell, a rebuilt deck, or a new liner. For pools that need a fresh look, not a full rebuild.</p>
			<a class="a-more" href="<?php echo esc_url( home_url( '/pool-remodel/' ) ); ?>">Remodel my pool</a>
		</div>
	</div>
	<div class="a-row a-flip">
		<div class="a-photo"><img src="<?php echo esc_url( bpd_up( '2022/11/Pool-renovation-Worker.jpg' ) ); ?>" alt="Pool renovation in progress" loading="lazy"></div>
		<div>
			<span class="a-eyebrow">04 &middot; Full Revivals</span>
			<h3>Pool Renovation</h3>
			<p>Cracked tile, an aging liner, or equipment on its last leg. For pools that need real repair, not just a new look.</p>
			<a class="a-more" href="<?php echo esc_url( home_url( '/pool-renovation/' ) ); ?>">Renovate my pool</a>
		</div>
	</div>
</section>

<section class="a-diff">
	<p class="a-pull">Most pools around here are just poured. <b>Ours are designed.</b></p>
	<div class="a-cols">
		<div class="a-col"><h3>Design before dirt</h3><p>A complete custom design plan comes first, so you approve every line before a single shovel hits the ground.</p></div>
		<div class="a-col"><h3>One team, start to finish</h3><p>Design, permitting, construction, and walkthrough handled by the same crew. No handoffs, no finger-pointing.</p></div>
		<div class="a-col"><h3>Built for Louisiana</h3><p>Engineered for our soil, our water table, and our summers, with 200+ pools designed and built across the metro.</p></div>
	</div>
	<div class="a-why">
		<div class="a-photo"><img src="<?php echo esc_url( bpd_up( '2022/08/Custom-Pool-Design-in-New-Orleans-By-Big-Easy-Pool-Designs-1024x678.jpg' ) ); ?>" alt="Custom pool designed and built in New Orleans by Big Easy Pool Designs" loading="lazy"></div>
		<div>
			<span class="a-eyebrow">Why homeowners choose us</span>
			<h3>Built for Louisiana, backed by a plan</h3>
			<ul class="checklist checklist--light">
				<li>Complete design plan approved before construction begins</li>
				<li>Engineered around our soil and high water table</li>
				<li>Parish permitting handled by our team</li>
				<li>One in-house crew from first sketch to final walkthrough</li>
			</ul>
			<a class="a-more" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Meet the team behind the work</a>
		</div>
	</div>
</section>

<section class="a-process" id="process">
	<div class="a-sechead">
		<span class="a-eyebrow">How It Works</span>
		<h2>Concept to completion, in four steps</h2>
	</div>
	<div class="a-steps">
		<div class="a-step"><span class="a-num">1</span><h3>Free Consultation</h3><p>We walk your property and talk through how you'll use the space.</p></div>
		<div class="a-step"><span class="a-num">2</span><h3>Custom Design</h3><p>A full design plan, before construction starts.</p></div>
		<div class="a-step"><span class="a-num">3</span><h3>Permitting &amp; Build</h3><p>We handle permitting and manage the entire build.</p></div>
		<div class="a-step"><span class="a-num">4</span><h3>Final Walkthrough</h3><p>We walk the finished pool with you, then it's yours.</p></div>
	</div>
</section>

<section class="a-types" id="pooltypes">
	<div class="a-sechead">
		<span class="a-eyebrow">Pool Types</span>
		<h2>Whatever shape your Saturday takes</h2>
		<p>Eight styles we design and build across the metro. Pick yours to explore.</p>
	</div>
	<div class="a-typegrid">
		<?php
		$bpd_i = 0;
		foreach ( bpd_pool_types_map() as $bpd_slug => $bpd_label ) :
			$bpd_i++;
			$bpd_card  = isset( $bpd_type_cards[ $bpd_slug ] ) ? $bpd_type_cards[ $bpd_slug ] : null;
			$bpd_short = str_replace( array( ' Pool', ' Swimming' ), '', $bpd_label );
			?>
			<a href="<?php echo esc_url( home_url( '/pool-design/' . $bpd_slug . '/' ) ); ?>">
				<?php if ( $bpd_card ) : ?>
					<img src="<?php echo esc_url( $bpd_card['img'] ); ?>" alt="" loading="lazy">
				<?php endif; ?>
				<span class="a-tnum"><?php echo esc_html( str_pad( (string) $bpd_i, 2, '0', STR_PAD_LEFT ) ); ?></span>
				<div class="a-tinner">
					<h3><?php echo esc_html( $bpd_short ); ?></h3>
					<?php if ( $bpd_card ) : ?>
						<p><?php echo esc_html( $bpd_card['d'] ); ?></p>
					<?php endif; ?>
				</div>
				<span class="a-tarrow" aria-hidden="true">&#8594;</span>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="a-types-ctas">
		<a class="btn btn-primary" href="#startform">Plan My Pool</a>
		<a class="btn btn-ghost" href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> Call Us Now</a>
	</div>
</section>

<section class="a-proof" id="reviews">
	<div class="a-stats">
		<div class="a-stat"><b>200+</b><span>projects completed</span></div>
		<div class="a-stat"><b>50+</b><span>team members</span></div>
		<div class="a-stat"><b>12</b><span>communities served</span></div>
	</div>
	<div class="a-quotes-big">
		<?php foreach ( $bpd_featured as $bpd_r ) : ?>
			<div class="a-qb">
				<blockquote>&ldquo;<?php echo esc_html( trim( $bpd_r['q'], '"' ) ); ?>&rdquo;</blockquote>
				<div class="a-who">
					<?php if ( $bpd_r['img'] ) : ?>
						<img src="<?php echo esc_url( wp_get_attachment_image_url( $bpd_r['img'], 'thumbnail' ) ); ?>" alt="<?php echo esc_attr( $bpd_r['n'] ); ?>">
					<?php endif; ?>
					<div><b><?php echo esc_html( $bpd_r['n'] ); ?></b></div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<div class="a-quotes-sm">
		<?php foreach ( $bpd_compact as $bpd_r ) : ?>
			<div class="a-qs">
				<div class="a-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
				<p>&ldquo;<?php echo esc_html( trim( $bpd_r['q'], '"' ) ); ?>&rdquo;</p>
				<div class="a-who">
					<?php if ( $bpd_r['img'] ) : ?>
						<img src="<?php echo esc_url( wp_get_attachment_image_url( $bpd_r['img'], 'thumbnail' ) ); ?>" alt="<?php echo esc_attr( $bpd_r['n'] ); ?>">
					<?php endif; ?>
					<div><b><?php echo esc_html( $bpd_r['n'] ); ?></b></div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="a-cover" id="areas">
	<div class="a-sechead" style="margin-bottom:0;">
		<span class="a-eyebrow">Where We Build</span>
		<h2>Based in New Orleans, at home across the metro</h2>
	</div>
	<div class="map-embed">
		<iframe src="https://maps.google.com/maps?q=New+Orleans,+LA&z=9&output=embed" loading="lazy" allowfullscreen title="Big Easy Pool Designs service area map"></iframe>
	</div>
	<div class="a-cities">
		<span class="a-hq">New Orleans</span>
		<?php foreach ( bpd_city_links() as $bpd_slug => $bpd_label ) : ?>
			<a href="<?php echo esc_url( home_url( '/' . $bpd_slug . '/' ) ); ?>"><?php echo esc_html( $bpd_label ); ?></a>
		<?php endforeach; ?>
	</div>
</section>

<section class="a-faq" id="faq">
	<div class="a-faq-grid">
		<div>
			<div class="a-faq-head">
				<span class="a-eyebrow">Good Questions</span>
				<h2>Answers before you build</h2>
			</div>
			<?php foreach ( bpd_home_faqs() as $bpd_f ) : ?>
				<details>
					<summary><?php echo esc_html( $bpd_f['q'] ); ?></summary>
					<p><?php echo esc_html( $bpd_f['a'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
		<div class="a-photo"><img src="<?php echo esc_url( bpd_up( '2022/10/Swimming-pool-in-spa-resort-Big-Easy-Pool-Design.jpg' ) ); ?>" alt="Resort-style swimming pool by Big Easy Pool Designs" loading="lazy"></div>
	</div>
</section>

<section class="a-action" id="consult">
	<div class="a-action-cta">
		<span class="a-eyebrow">Free Design Consultation</span>
		<h2>Begin with a conversation.</h2>
		<p class="a-lede">We'll walk your property, talk through how you want to use the space, and sketch the possibilities. No pressure, no obligation.</p>
		<div class="a-ctas">
			<a class="btn btn-primary" href="#startform">Plan My Pool</a>
			<a class="btn btn-ghost" href="tel:<?php echo esc_attr( BPD_TEL ); ?>"><i class="fa-solid fa-phone"></i> Call Us Now</a>
		</div>
	</div>
</section>

<?php
$bpd_recent = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $bpd_recent->have_posts() ) :
	?>
	<section class="a-blog" id="blog">
		<div class="a-sechead">
			<span class="a-eyebrow">From the Studio</span>
			<h2>Pool guides for South Louisiana</h2>
			<p>Straight answers on designing, building, and keeping a pool in our climate.</p>
		</div>
		<div class="a-bloggrid">
			<?php
			while ( $bpd_recent->have_posts() ) :
				$bpd_recent->the_post();
				?>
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
		<div class="a-morewrap"><a class="btn btn-outline" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Read the Blog</a></div>
	</section>
	<?php
	wp_reset_postdata();
endif;
?>

<section class="a-ig" id="instagram">
	<div class="a-sechead">
		<span class="a-eyebrow">On Instagram</span>
		<h2>Follow the latest builds</h2>
		<p>Fresh projects from around the New Orleans metro.</p>
	</div>
	<div class="a-ig-wrap">
		<script src="https://elfsightcdn.com/platform.js" async></script>
		<div class="elfsight-app-eb184f53-5da4-4e30-8c2f-46e330f427ed" data-elfsight-app-lazy></div>
	</div>
</section>

<?php get_footer(); ?>
