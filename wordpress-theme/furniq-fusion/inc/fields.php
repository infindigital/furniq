<?php
/**
 * Every text, image, number and link that can be edited in Appearance → Customize,
 * with its default. Field ids of version 1 are kept, so earlier edits carry over.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

/*
 * Section id => panel, title, fields.
 * Field id   => label, type (text|html|url|image|number), default.
 */
$furniq_schema = array(
	'home_s1'        => array(
		'Home page',
		'1. Hero',
		array(
			'home_hero_slide1'   => array( 'Hero photo', 'image', 'img/hero-living-room.webp' ),
			'home_8076838'       => array( 'Small line above the heading', 'text', 'Premium Furniture Collection' ),
			'home_63883482'      => array( 'Heading', 'text', 'Designed for Better Living' ),
			'home_5a9e2438'      => array( 'Text', 'html', '<p>Thoughtfully crafted furniture that blends comfort, durability and timeless design.</p>' ),
			'home_71b7ba56_text' => array( 'Button text', 'text', 'Explore Collections' ),
			'home_71b7ba56_link' => array( 'Button link', 'url', 'shop' ),
			'home_help_title'    => array( 'WhatsApp line: title', 'text', 'Need help choosing?' ),
			'home_help_text'     => array( 'WhatsApp line: text', 'text', 'Message us on WhatsApp' ),
		),
	),
	'home_s7'        => array(
		'Home page',
		'2. Four promises',
		array(
			'home_63f3694e' => array( 'Heading (read by screen readers and Google)', 'text', 'What Makes Furniq Fusion Different' ),
			'home_5128d901' => array( 'Promise 1: title', 'text', 'Premium Craftsmanship' ),
			'home_1b3a8dc3' => array( 'Promise 1: text', 'html', '<p>Quality materials, built to last</p>' ),
			'home_752628b0' => array( 'Promise 2: title', 'text', 'Modern Designs' ),
			'home_117b5364' => array( 'Promise 2: text', 'html', '<p>Tailored for today’s homes</p>' ),
			'home_33d8033'  => array( 'Promise 3: title', 'text', 'Customized Solutions' ),
			'home_35b288f2' => array( 'Promise 3: text', 'html', '<p>Suited to your unique needs</p>' ),
			'home_34132da5' => array( 'Promise 4: title', 'text', 'Trusted Service' ),
			'home_33e51664' => array( 'Promise 4: text', 'html', '<p>From selection to installation</p>' ),
		),
	),
	'home_s3'        => array(
		'Home page',
		'3. Shop by category',
		array(
			'home_792e2405'             => array( 'Heading', 'text', 'Shop by Category' ),
			'home_57a57579_text'        => array( 'Link text', 'text', 'View all furniture' ),
			'home_d9f6a57_front_title'  => array( 'Sofa: title', 'text', 'Sofa' ),
			'home_d9f6a57_description'  => array( 'Sofa: text', 'text', 'Designed for everyday living' ),
			'home_cat_sofa_photo'       => array( 'Sofa: photo', 'image', 'img/cat-sofa.webp' ),
			'home_c600074_front_title'  => array( 'Dining table: title', 'text', 'Dining Table' ),
			'home_c600074_description'  => array( 'Dining table: text', 'text', 'For memorable gatherings' ),
			'home_cat_dining_photo'     => array( 'Dining table: photo', 'image', 'img/cat-dining.webp' ),
			'home_58028dcf_front_title' => array( 'Cot: title', 'text', 'Cot' ),
			'home_58028dcf_description' => array( 'Cot: text', 'text', 'Crafted for restful sleep' ),
			'home_cat_cot_photo'        => array( 'Cot: photo', 'image', 'img/cat-cot.webp' ),
			'home_4686833a_front_title' => array( 'Wardrobe: title', 'text', 'Wardrobe' ),
			'home_4686833a_description' => array( 'Wardrobe: text', 'text', 'Smart, elegant storage' ),
			'home_cat_wardrobe_photo'   => array( 'Wardrobe: photo', 'image', 'img/cat-wardrobe.webp' ),
			'home_23e92f2d_front_title' => array( 'Chair: title', 'text', 'Chair' ),
			'home_23e92f2d_description' => array( 'Chair: text', 'text', 'Comfortable seating' ),
			'home_cat_chair_photo'      => array( 'Chair: photo', 'image', 'img/cat-chair.webp' ),
			'home_e108168_front_title'  => array( 'Blinds & curtains: title', 'text', 'Blinds & Curtains' ),
			'home_e108168_description'  => array( 'Blinds & curtains: text', 'text', 'Privacy and style' ),
			'home_cat_curtains_photo'   => array( 'Blinds & curtains: photo', 'image', 'img/cat-curtains.webp' ),
			'home_58281c91_front_title' => array( 'Fusion: title', 'text', 'Fusion' ),
			'home_58281c91_description' => array( 'Fusion: text', 'text', 'Unique pieces for interiors' ),
			'home_cat_fusion_photo'     => array( 'Fusion: photo', 'image', 'img/cat-decor.webp' ),
			'home_d656e49_front_title'  => array( 'Glass work: title', 'text', 'Glass Work' ),
			'home_d656e49_description'  => array( 'Glass work: text', 'text', 'Custom glass solutions' ),
			'home_cat_glass_photo'      => array( 'Glass work: photo', 'image', 'img/cat-glass.webp' ),
		),
	),
	'home_s5'        => array(
		'Home page',
		'4. Two large banners',
		array(
			'home_feature_photo' => array( 'Large banner: photo', 'image', 'img/feature-lounge-chair.webp' ),
			'home_1bda9c56'      => array( 'Large banner: heading', 'text', 'Crafted To Complement Modern Homes' ),
			'home_4492e422'      => array( 'Large banner: text', 'html', '<p>Functional, sophisticated furniture for inviting spaces that reflect your personality and lifestyle.</p>' ),
			'home_7c40df78_text' => array( 'Large banner: button text', 'text', 'Shop Now' ),
			'home_7c40df78_link' => array( 'Large banner: button link', 'url', 'shop' ),
			'home_dining_photo'  => array( 'Small banner: photo', 'image', 'img/feature-dining.webp' ),
			'home_dining_title'  => array( 'Small banner: heading', 'text', 'Dining Room Essentials' ),
			'home_dining_text'   => array( 'Small banner: text', 'text', 'Tables and chairs for memorable gatherings.' ),
			'home_dining_link'   => array( 'Small banner: link', 'url', 'term:product_cat:dining-table' ),
		),
	),
	'home_s2'        => array(
		'Home page',
		'5. About band',
		array(
			'home_story_photo'     => array( 'Photo', 'image', 'img/story-cane-chair.webp' ),
			'home_3e0e8842'        => array( 'Heading', 'text', 'Build The Foundation Of Modern Living' ),
			'home_741c7440'        => array( 'Text', 'html', '<p>At Furniq Fusion, we believe furniture is more than décor. It shapes the way you live, relax, and connect.</p>' ),
			'home_6680d706_text'   => array( 'Button text', 'text', 'Read More' ),
			'home_6680d706_link'   => array( 'Button link', 'url', 'page:about' ),
			'home_6ef6d4c4_number' => array( 'Number 1', 'number', '500' ),
			'home_6ef6d4c4_suffix' => array( 'Number 1: sign after it', 'text', '+' ),
			'home_6ef6d4c4_title'  => array( 'Number 1: label', 'text', 'Happy Customers' ),
			'home_1d845325_number' => array( 'Number 2', 'number', '100' ),
			'home_1d845325_suffix' => array( 'Number 2: sign after it', 'text', '+' ),
			'home_1d845325_title'  => array( 'Number 2: label', 'text', 'Furniture Designs' ),
		),
	),
	'home_s4'        => array(
		'Home page',
		'6. Featured products',
		array(
			'home_4a8c0fb'      => array( 'Heading', 'text', 'Featured Products' ),
			'home_products_all' => array( 'Link text', 'text', 'View all' ),
			'home_custom_photo' => array( 'Side banner: photo', 'image', 'img/custom-wardrobe.webp' ),
			'home_custom_title' => array( 'Side banner: heading', 'text', 'Made To Fit Your Space' ),
			'home_custom_text'  => array( 'Side banner: text', 'text', 'Selected pieces can be customized in size, material and finish.' ),
			'home_custom_btn'   => array( 'Side banner: button text (opens the enquiry form)', 'text', 'Ask for a custom piece' ),
		),
	),
	'home_s6'        => array(
		'Home page',
		'7. Room photos',
		array(
			'home_ba10ced'       => array( 'Heading', 'text', 'Explore Our Furniture Collection' ),
			'home_rooms_text'    => array( 'Text', 'text', 'Room ideas for living, dining and sleeping.' ),
			'home_396b6982_text' => array( 'Link text', 'text', 'View More' ),
			'home_396b6982_link' => array( 'Link', 'url', 'page:about' ),
			'home_48e57a0c_img1' => array( 'Photo 1', 'image', 'img/room-05.webp' ),
			'home_48e57a0c_img2' => array( 'Photo 2', 'image', 'img/room-11.webp' ),
			'home_48e57a0c_img3' => array( 'Photo 3', 'image', 'img/room-01.webp' ),
			'home_48e57a0c_img4' => array( 'Photo 4', 'image', 'img/room-04.webp' ),
		),
	),
	'header_s2'      => array(
		'Header',
		'Header',
		array(
			'header_3a987311_text' => array( 'WhatsApp button text', 'text', 'Whatsapp us' ),
		),
	),
	'footer_s1'      => array(
		'Footer',
		'Footer',
		array(
			'footer_about'         => array( 'Text under the logo', 'text', 'Furniture, blinds, curtains and glass work for modern homes.' ),
			'footer_e08c67b'       => array( 'Links heading', 'text', 'Quick Links' ),
			'footer_c5480a1'       => array( 'Categories heading', 'text', 'Categories' ),
			'footer_340119f'       => array( 'Contact heading', 'text', 'Need help?' ),
			'footer_c706fed'       => array( 'Opening hours', 'html', 'Monday – Saturday: 8:00 am – 4:00 pm<br> Sunday: 9:00 am – 5:00 pm' ),
			'footer_2f38ce9'       => array( 'Copyright line', 'html', '<p>Copyright © 2026 Furniq Fusion Furniture – All Rights Reserved.</p>' ),
			'footer_57a436f_image' => array( 'Payment logos', 'image', 'img/payments.png' ),
		),
	),
	'popup_s1'       => array(
		'Enquiry popup',
		'Enquiry form',
		array(
			'popup_d454741' => array( 'Heading', 'text', 'Enquiry Form' ),
			'popup_text'    => array( 'Text', 'text', 'Tell us what you are looking for and we will get back to you.' ),
		),
	),
	'about_s1'       => array(
		'About page',
		'1. Top',
		array(
			'about_54680a51'   => array( 'Page heading', 'text', 'About Furniq Fusion' ),
			'about_head_photo' => array( 'Photo', 'image', 'img/head-about.webp' ),
		),
	),
	'about_s2'       => array(
		'About page',
		'2. Who we are',
		array(
			'about_3f777d0b'        => array( 'Heading', 'text', 'Creating Beautiful Spaces Through Quality Furniture' ),
			'about_528c4d1'         => array( 'Text', 'html', '<p>Furniq Fusion is dedicated to bringing comfort, style, and functionality into modern homes. We offer thoughtfully crafted furniture collections that combine premium materials, timeless design, and exceptional craftsmanship. From living rooms and dining spaces to bedrooms and window furnishings, every piece is designed to enhance everyday living.</p>' ),
			'about_7a4e89ab_number' => array( 'Number 1', 'number', '500' ),
			'about_7a4e89ab_suffix' => array( 'Number 1: sign after it', 'text', '+' ),
			'about_7a4e89ab_title'  => array( 'Number 1: label', 'text', 'Happy Customers' ),
			'about_1c7338c_number'  => array( 'Number 2', 'number', '100' ),
			'about_1c7338c_suffix'  => array( 'Number 2: sign after it', 'text', '+' ),
			'about_1c7338c_title'   => array( 'Number 2: label', 'text', 'Furniture Collections' ),
			'about_76b067c6_text'   => array( 'Button text', 'text', 'Explore Collection' ),
			'about_76b067c6_link'   => array( 'Button link', 'url', 'shop' ),
			'about_21f841c8_image'  => array( 'Photo', 'image', 'img/hero-living-room.webp' ),
		),
	),
	'about_s3'       => array(
		'About page',
		'3. Vision and mission',
		array(
			'about_5ba9f8c8_image' => array( 'Photo', 'image', 'img/cat-sofa.webp' ),
			'about_8c071dd'        => array( 'Heading', 'text', 'Designing Homes That Feel Comfortable And Inspiring' ),
			'about_2bfe6099'       => array( 'Vision: title', 'text', 'Vision' ),
			'about_6ffb2618'       => array( 'Vision: text', 'html', '<p>To become a trusted furniture brand known for timeless design, dependable quality, and spaces that enhance everyday living.</p>' ),
			'about_48c77175'       => array( 'Mission: title', 'text', 'Mission' ),
			'about_4d4c02f8'       => array( 'Mission: text', 'html', '<p>To create thoughtfully designed furniture that blends comfort, quality, and style, helping people build homes that feel functional, beautiful, and lasting.</p>' ),
		),
	),
	'about_s4'       => array(
		'About page',
		'4. Photo gallery',
		array(
			'about_8670618'      => array( 'Heading', 'text', 'Explore Our Furniture Collection' ),
			'about_b8797b2_text' => array( 'Link text', 'text', 'Shop Now' ),
			'about_b8797b2_link' => array( 'Link', 'url', 'shop' ),
		),
	),
	'blog_s1'        => array(
		'Blog page',
		'1. Top',
		array(
			'blog_325c92ab'   => array( 'Page heading', 'text', 'Blogs' ),
			'blog_intro'      => array( 'Text', 'text', 'Ideas and advice for furnishing your home.' ),
			'blog_head_photo' => array( 'Photo', 'image', 'img/head-blog.webp' ),
		),
	),
	'blog_s2'        => array(
		'Blog page',
		'2. Posts',
		array(
			'blog_2dc8027d' => array( 'Heading', 'text', 'News & Announcements' ),
		),
	),
	'faq_s1'         => array(
		'FAQ page',
		'1. Top',
		array(
			'faq_page_title' => array( 'Page heading', 'text', 'Frequently Asked Questions' ),
			'faq_498bdf2e'   => array( 'Text', 'html', '<p>Find answers to common questions about our furniture collections, customization options, delivery services, and more.</p>' ),
			'faq_head_photo' => array( 'Photo', 'image', 'img/head-faq.webp' ),
		),
	),
	'faq_s2'         => array(
		'FAQ page',
		'2. Questions',
		array(
			'faq_q1' => array( 'Question 1', 'text', 'What types of furniture do you offer?' ),
			'faq_a1' => array( 'Answer 1', 'html', '<p>We offer a wide range of furniture including sofas, dining tables, beds, wardrobes, chairs, TV units, coffee tables, blinds, curtains, and other home furnishing solutions designed for modern living.</p>' ),
			'faq_q2' => array( 'Question 2', 'text', 'Do you provide customized furniture solutions?' ),
			'faq_a2' => array( 'Answer 2', 'html', '<p>Yes. We can help customize selected furniture pieces based on your preferred dimensions, materials, finishes, and design requirements to suit your space perfectly.</p>' ),
			'faq_q3' => array( 'Question 3', 'text', 'Do you offer delivery and installation services?' ),
			'faq_a3' => array( 'Answer 3', 'html', '<p>Yes. We provide delivery and professional installation services to ensure your furniture is assembled and placed correctly for a hassle-free experience.</p>' ),
			'faq_q4' => array( 'Question 4', 'text', 'What materials are used in your furniture?' ),
			'faq_a4' => array( 'Answer 4', 'html', '<p>Our furniture is crafted using quality wood, engineered wood, premium upholstery, durable fabrics, glass, and other carefully selected materials to ensure durability and style.</p>' ),
			'faq_q5' => array( 'Question 5 (optional)', 'text', '' ),
			'faq_a5' => array( 'Answer 5', 'html', '' ),
			'faq_q6' => array( 'Question 6 (optional)', 'text', '' ),
			'faq_a6' => array( 'Answer 6', 'html', '' ),
		),
	),
	'contact_s1'     => array(
		'Contact page',
		'1. Top',
		array(
			'contact_44fc511'    => array( 'Page heading', 'text', 'Contact Us' ),
			'contact_intro'      => array( 'Text', 'text', 'Ask about a product, a custom size or a delivery.' ),
			'contact_head_photo' => array( 'Photo', 'image', 'img/head-contact.webp' ),
		),
	),
	'contact_s4'     => array(
		'Contact page',
		'2. Details and form',
		array(
			'contact_16d7361' => array( 'Form heading', 'text', 'Get in Touch' ),
			'contact_0518b58' => array( 'Address: label', 'text', 'Address' ),
			'contact_cb5b13c' => array( 'Address (the map appears when this is filled in)', 'html', '' ),
			'contact_b29ea9f' => array( 'Email: label', 'text', 'Email Us' ),
			'contact_fffaaba' => array( 'Phone: label', 'text', 'Telephone' ),
			'contact_6c4c1ac' => array( 'Hours: label', 'text', 'Working Hours' ),
		),
	),
	'archive_s1'     => array(
		'Shop page',
		'Top',
		array(
			'archive_title' => array( 'Page heading', 'text', 'Shop' ),
			'archive_text'  => array( 'Text', 'text', 'Browse the collection, then send an enquiry for price, sizes and finishes.' ),
		),
	),
	'product_s1'     => array(
		'Single product page',
		'Product page',
		array(
			'product_0613622_text'   => array( 'Enquiry button text', 'text', 'Enquire Now' ),
			'product_c0f3bb0_text'   => array( 'WhatsApp button text', 'text', 'Whatsapp Us' ),
			'product_related_title'  => array( 'Related products: heading', 'text', 'You may also like' ),
		),
	),
	'furniq_contact' => array(
		'Contact & social',
		'Contact details & social links',
		array(
			'phone'                 => array( 'Phone number', 'text', '+91 6361896366' ),
			'email'                 => array( 'Email', 'text', 'info@furniqfusion.com' ),
			'email_footer'          => array( 'Email shown in the footer and on the contact page', 'text', 'furniqfusion@gmail.com' ),
			'whatsapp_number'       => array( 'WhatsApp number (with country code)', 'text', '916361896366' ),
			'whatsapp_message'      => array( 'WhatsApp: message already typed for the customer', 'text', 'Hello Furniq Fusion Furniture, ' ),
			'product_whatsapp_link' => array( 'WhatsApp link on product pages (empty = a chat that names the product)', 'url', 'https://wa.link/runf92' ),
			'facebook'              => array( 'Facebook link', 'url', 'https://www.facebook.com/profile.php?id=100063745702502' ),
			'instagram'             => array( 'Instagram link', 'url', 'https://www.instagram.com/furniq_fusion' ),
			'twitter'               => array( 'X (Twitter) link (hidden when empty)', 'url', '#' ),
			'linkedin'              => array( 'LinkedIn link (hidden when empty)', 'url', '#' ),
			'form_recipient'        => array( 'Send form enquiries to (empty = site admin email)', 'text', '' ),
		),
	),
);

for ( $furniq_i = 1; $furniq_i <= 11; $furniq_i++ ) {
	$furniq_schema['about_s4'][2][ 'about_ea1d361_img' . $furniq_i ] = array( 'Photo ' . $furniq_i, 'image', sprintf( 'img/room-%02d.webp', $furniq_i ) );
}

$furniq_out      = array(
	'fields'   => array(),
	'sections' => array(),
);
$furniq_priority = 1;
foreach ( $furniq_schema as $furniq_sid => $furniq_section ) {
	$furniq_out['sections'][ $furniq_sid ] = array(
		'panel'    => $furniq_section[0],
		'title'    => $furniq_section[1],
		'priority' => $furniq_priority++,
	);
	$furniq_n = 10;
	foreach ( $furniq_section[2] as $furniq_id => $furniq_field_def ) {
		$furniq_out['fields'][ $furniq_id ] = array(
			'section'  => $furniq_sid,
			'label'    => $furniq_field_def[0],
			'type'     => $furniq_field_def[1],
			'default'  => $furniq_field_def[2],
			'priority' => $furniq_n++,
		);
	}
}

return $furniq_out;
