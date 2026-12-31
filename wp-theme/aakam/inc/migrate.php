<?php
/**
 * One-time content updates that come with a theme version.
 * Each step runs once (tracked in the aakam_content_version option) and only
 * changes the exact text it looks for, so edits made since are left alone.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	$done = (int) get_option( 'aakam_content_version', 0 );
	if ( $done < 150 ) {
		update_option( 'aakam_content_version', 150 ); // Set first so a slow request cannot run it twice.
		aakam_migrate_150();
	}
	if ( $done < 160 ) {
		update_option( 'aakam_content_version', 160 );
		aakam_migrate_160();
	}
}, 20 );

/**
 * 1.5.0: B2B Services first, HR Consulting becomes HRMS Software,
 * office address added, no help box on the Gallery page.
 */
function aakam_migrate_150() {
	// HR Consulting service becomes HRMS Software.
	$hr = aakam_find( 'hr-consulting', 'aakam_service' );
	if ( $hr ) {
		wp_update_post( array(
			'ID'         => $hr->ID,
			'post_title' => 'HRMS Software',
			'post_name'  => 'hrms-software',
		) );
		update_post_meta( $hr->ID, '_aakam_text', 'One easy system to manage employee records, attendance, leave, payroll and performance.' );
		update_post_meta( $hr->ID, '_aakam_items', "Employee records\nAttendance & leave\nPayroll processing\nPerformance tracking\nEmployee self-service" );
		update_post_meta( $hr->ID, '_aakam_cta', 'Book a demo' );
		update_post_meta( $hr->ID, '_aakam_icon', 'monitor' );
	}

	// Service order: B2B Services first.
	$order = array( 'b2b-services', 'recruitment-staffing', 'training-programs', 'hrms-software', 'business-operations', 'business-consulting' );
	foreach ( $order as $i => $slug ) {
		$s = aakam_find( $slug, 'aakam_service' );
		if ( $s ) {
			wp_update_post( array( 'ID' => $s->ID, 'menu_order' => $i + 1 ) );
		}
	}

	// Text in pages and FAQs.
	$replace = array(
		'Compliance-first HR consulting'                                    => 'Smart HRMS software',
		'Expert guidance on PF, ESI, labour law and HR policies.'           => 'One system for employee records, attendance, leave and payroll.',
		'recruitment, staffing, HR consulting, and business support services' => 'B2B services, recruitment, staffing, HRMS software and business support services',
		'Provide HR consulting and business support services'              => 'Provide HRMS software and business support services',
		'recruitment, training, HR consulting and business operations support' => 'B2B services, recruitment, training, HRMS software and business operations support',
		'providing Recruitment &amp; Staffing, Training &amp; Skill Development, HR Consulting and Business Operations Consulting services' => 'providing B2B Services, Recruitment &amp; Staffing, Training &amp; Skill Development, HRMS Software and Business Operations Consulting services',
		'<ul><li>Permanent Recruitment</li>'                               => '<ul><li>B2B Services</li><li>Permanent Recruitment</li>',
		'<li>HR Consulting</li>'                                           => '<li>HRMS Software</li>',
		'HR consultant preparing policy documents on a laptop'             => 'HR team managing employee records on a laptop',
		'>HR Consulting</figcaption>'                                      => '>HRMS Software</figcaption>',
		'+91 96294 02221</a><br>Chennai, Tamil Nadu, India</p>'            => '+91 96294 02221</a><br>5/6, Bharathi Salai, Andavar Nagar, Ramapuram, Chennai - 600089</p>',
	);
	$posts = get_posts( array(
		'post_type'      => array( 'page', 'aakam_faq' ),
		'post_status'    => array( 'publish', 'private' ),
		'posts_per_page' => -1,
	) );
	foreach ( $posts as $p ) {
		$new = strtr( $p->post_content, $replace );
		if ( $new !== $p->post_content ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_content' => $new ) );
		}
	}

	// Alt text of the gallery photo.
	$img = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_aakam_seed_file', 'meta_value' => 'gallery-hr-consulting.webp', 'posts_per_page' => 1 ) );
	if ( $img && 'HR consultant preparing policy documents on a laptop' === get_post_meta( $img[0]->ID, '_wp_attachment_image_alt', true ) ) {
		update_post_meta( $img[0]->ID, '_wp_attachment_image_alt', 'HR team managing employee records on a laptop' );
	}

	// No help box at the bottom of the Gallery page.
	$gallery = aakam_find( 'gallery', 'page' );
	if ( $gallery ) {
		update_post_meta( $gallery->ID, '_aakam_hide_cta', '1' );
	}

	// Site tagline (browser tab and search results).
	if ( 'Recruitment, Staffing, Training & HR Consulting in Chennai' === html_entity_decode( get_option( 'blogdescription' ) ) ) {
		update_option( 'blogdescription', 'B2B Services, Recruitment, Training & HRMS Software in Chennai' );
	}
}

/**
 * 1.6.0: only B2B, Recruitment and HRMS on the Home page,
 * and HRMS Software gets its new name.
 */
function aakam_migrate_160() {
	foreach ( array( 'training-programs', 'business-operations', 'business-consulting' ) as $slug ) {
		$s = aakam_find( $slug, 'aakam_service' );
		if ( $s ) {
			update_post_meta( $s->ID, '_aakam_hide_home', '1' );
		}
	}
	$hrms = aakam_find( 'hrms-software', 'aakam_service' );
	if ( $hrms && 'HRMS Software' === $hrms->post_title ) {
		wp_update_post( array( 'ID' => $hrms->ID, 'post_title' => 'HRMS | CRM | Operations Tracking Software' ) );
	}
}
