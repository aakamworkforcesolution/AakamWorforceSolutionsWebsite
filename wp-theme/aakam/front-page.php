<?php
/**
 * Home page. Top section is edited in Appearance → Customize → Aakam settings.
 * The "Why Aakam" part is the Home page's own content (Pages → Home).
 * Services, blog posts and FAQs come from their own menus in the dashboard.
 */

if ( 'posts' === get_option( 'show_on_front' ) ) {
	// The home page is set to show latest posts: use the blog layout instead.
	get_template_part( 'home' );
	return;
}

get_header();

?>
<section class="hero-full">
<div class="hero-full-grid">
<div>
<?php if ( aakam_opt( 'hero_badge' ) ) : ?><span class="hero-badge"><?php echo esc_html( aakam_opt( 'hero_badge' ) ); ?></span><?php endif; ?>
<h1><?php echo esc_html( aakam_opt( 'hero_before' ) ); ?> <span class="gold"><?php echo esc_html( aakam_opt( 'hero_gold' ) ); ?></span> <?php echo esc_html( trim( aakam_opt( 'hero_after' ) ) ); ?></h1>
<?php if ( aakam_opt( 'hero_lead' ) ) : ?><p class="lead"><?php echo esc_html( aakam_opt( 'hero_lead' ) ); ?></p><?php endif; ?>
<div class="btn-row">
<?php if ( aakam_opt( 'hero_btn1' ) ) : ?><a class="btn btn-gold" href="<?php echo esc_url( aakam_link( aakam_opt( 'hero_btn1_url' ) ) ); ?>"><?php echo esc_html( aakam_opt( 'hero_btn1' ) ); ?></a><?php endif; ?>
<?php if ( aakam_opt( 'hero_btn2' ) ) : ?><a class="btn btn-ghost" href="<?php echo esc_url( aakam_link( aakam_opt( 'hero_btn2_url' ) ) ); ?>"><?php echo esc_html( aakam_opt( 'hero_btn2' ) ); ?></a><?php endif; ?>
</div>
</div>
</div>
</section>

<?php
$services = array_filter( aakam_get_services(), function ( $s ) {
	return '1' !== get_post_meta( $s->ID, '_aakam_hide_home', true );
} );
if ( $services ) :
?>
<section class="container section">
<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:baseline;justify-content:space-between;margin-bottom:20px">
<h2 class="h2"><?php esc_html_e( 'Our core services', 'aakam' ); ?></h2><a href="<?php echo esc_url( aakam_page_url( 'services' ) ); ?>" style="font-weight:800;text-decoration:none"><?php esc_html_e( 'All services →', 'aakam' ); ?></a>
</div>
<div class="grid grid-3">
<?php foreach ( $services as $s ) { aakam_service_card( $s ); } ?>
</div>
</section>
<?php endif; ?>

<?php
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) :
		?>
<section class="container section entry-content">
		<?php the_content(); ?>
</section>
		<?php
	endif;
endwhile;

$latest = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
if ( $latest->have_posts() ) :
	?>
<section class="container section">
<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:baseline;justify-content:space-between;margin-bottom:20px">
<h2 class="h2"><?php esc_html_e( 'Latest from our blog', 'aakam' ); ?></h2><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>" style="font-weight:800;text-decoration:none"><?php esc_html_e( 'All articles →', 'aakam' ); ?></a>
</div>
<div class="grid grid-3">
	<?php
	while ( $latest->have_posts() ) {
		$latest->the_post();
		aakam_post_card();
	}
	wp_reset_postdata();
	?>
</div>
</section>
<?php endif; ?>

<section class="container section">
<div class="grid grid-3">
<a class="tile tile-white" href="<?php echo esc_url( aakam_page_url( 'gallery' ) ); ?>" style="text-decoration:none;display:flex;flex-direction:column;gap:10px;min-height:170px"><span class="eyebrow"><?php esc_html_e( 'Gallery', 'aakam' ); ?></span><span style="font-size:24px;font-weight:800;color:#4A0F1E"><?php esc_html_e( 'See our services in action', 'aakam' ); ?></span><span style="margin-top:auto;font-weight:800"><?php esc_html_e( 'View gallery →', 'aakam' ); ?></span></a>
<a class="tile tile-white" href="<?php echo esc_url( aakam_page_url( 'about' ) ); ?>" style="text-decoration:none;display:flex;flex-direction:column;gap:10px;min-height:170px"><span class="eyebrow"><?php esc_html_e( 'About us', 'aakam' ); ?></span><span style="font-size:24px;font-weight:800;color:#4A0F1E"><?php esc_html_e( 'Our story, mission and values', 'aakam' ); ?></span><span style="margin-top:auto;font-weight:800"><?php esc_html_e( 'Read more →', 'aakam' ); ?></span></a>
<a class="tile tile-wine" href="<?php echo esc_url( aakam_page_url( 'contact' ) ); ?>" style="text-decoration:none;display:flex;flex-direction:column;gap:10px;min-height:170px"><span class="eyebrow" style="color:#845A00"><?php esc_html_e( 'Contact', 'aakam' ); ?></span><span style="font-size:24px;font-weight:800;color:#4A0F1E"><?php esc_html_e( 'Have a role to fill?', 'aakam' ); ?></span><span style="margin-top:auto;font-weight:800;color:#845A00"><?php esc_html_e( 'Get in touch →', 'aakam' ); ?></span></a>
</div>
</section>

<?php
$faqs = aakam_faq_section();

// Structured data: organisation + FAQ, for Google.
$ld = array(
	array(
		'@context'  => 'https://schema.org',
		'@type'     => 'EmploymentAgency',
		'name'      => get_bloginfo( 'name' ),
		'url'       => home_url( '/' ),
		'logo'      => AAKAM_URI . '/assets/images/logo-name.webp',
		'telephone' => aakam_tel(),
		'email'     => aakam_opt( 'email' ),
		'address'   => array( '@type' => 'PostalAddress', 'streetAddress' => '5/6, Bharathi Salai, Andavar Nagar, Ramapuram', 'addressLocality' => 'Chennai', 'postalCode' => '600089', 'addressRegion' => 'Tamil Nadu', 'addressCountry' => 'IN' ),
		'areaServed' => 'IN',
		'sameAs'    => array_values( array_filter( array( aakam_opt( 'linkedin' ), aakam_opt( 'instagram' ) ) ) ),
	),
);
if ( $faqs ) {
	$ld[] = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array_map( function ( $f ) {
			return array(
				'@type'          => 'Question',
				'name'           => get_the_title( $f ),
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $f->post_content ) ) ) ),
			);
		}, $faqs ),
	);
}
foreach ( $ld as $item ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $item, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

get_footer();
