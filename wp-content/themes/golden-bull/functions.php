<?php
// functions.php
function golden_bull_scripts()
{
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;700;900&display=swap', false);
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0');
    wp_enqueue_style('golden-bull-style', get_stylesheet_uri(), array(), time());

    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.0', true);
    wp_enqueue_script('golden-bull-main', get_template_directory_uri() . '/js/main.js', array('swiper-js'), '1.1', true);
}
add_action('wp_enqueue_scripts', 'golden_bull_scripts');

function golden_bull_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'golden-bull'),
        'footer' => __('Footer Menu', 'golden-bull')
    ));
}
add_action('after_setup_theme', 'golden_bull_setup');

// Register Equipment Custom Post Type
// Note: User says they already have Equipment post type, 
// so we only register if not exists or use the existing one.
// But we need the taxonomy for our templates.
function golden_bull_register_post_types()
{
    if (!post_type_exists('equipment')) {
        register_post_type('equipment', array(
            'labels' => array(
                'name' => 'Equipments',
                'singular_name' => 'Equipment',
                'add_new' => 'Add New Equipment',
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
            'menu_icon' => 'dashicons-hammer',
            'rewrite' => array('slug' => 'equipments')
        ));
    }

    if (!taxonomy_exists('equipment_category')) {
        register_taxonomy('equipment_category', 'equipment', array(
            'labels' => array(
                'name' => 'Equipment Categories',
                'singular_name' => 'Equipment Category'
            ),
            'public' => true,
            'hierarchical' => true,
            'show_admin_column' => true,
        ));
    }

    if (!taxonomy_exists('brand')) {
        register_taxonomy('brand', 'equipment', array(
            'labels' => array(
                'name' => 'Brands',
                'singular_name' => 'Brand'
            ),
            'public' => true,
            'hierarchical' => true,
            'show_admin_column' => true,
            'rewrite' => array('slug' => 'brand')
        ));
    }
}
add_action('init', 'golden_bull_register_post_types', 20);

// Register ACF fields for Equipments (requires ACF plugin to be active)
if (function_exists('acf_add_local_field_group')) {
    acf_add_local_field_group(array(
        'key' => 'group_golden_bull_equipment_details',
        'title' => 'Equipment Details (ACF)',
        'fields' => array(
            array(
                'key' => 'field_equipment_acf_image',
                'label' => 'Product Image',
                'name' => 'product_image',
                'type' => 'image',
                'return_format' => 'url',
                'preview_size' => 'medium',
                'library' => 'all',
            ),
            array(
                'key' => 'field_equipment_acf_description',
                'label' => 'Product Description',
                'name' => 'product_description',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 1,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'equipment',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
    ));

    // Category Icon field
    acf_add_local_field_group(array(
        'key' => 'group_equipment_category_details',
        'title' => 'Category Details',
        'fields' => array(
            array(
                'key' => 'field_category_icon',
                'label' => 'Category Icon',
                'name' => 'category_icon',
                'type' => 'image',
                'return_format' => 'url',
                'preview_size' => 'thumbnail',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'taxonomy',
                    'operator' => '==',
                    'value' => 'equipment_category',
                ),
            ),
        ),
    ));

    // Brand Logo field
    acf_add_local_field_group(array(
        'key' => 'group_brand_details',
        'title' => 'Brand Details',
        'fields' => array(
            array(
                'key' => 'field_brand_logo',
                'label' => 'Brand Logo',
                'name' => 'brand_logo',
                'type' => 'image',
                'return_format' => 'url',
                'preview_size' => 'thumbnail',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'taxonomy',
                    'operator' => '==',
                    'value' => 'brand',
                ),
            ),
        ),
    ));

    // Homepage Featured Products
    acf_add_local_field_group(array(
        'key' => 'group_homepage_settings',
        'title' => 'Homepage Settings',
        'fields' => array(
            array(
                'key' => 'field_homepage_featured_equipment',
                'label' => 'Select Products to Show on Home Page',
                'name' => 'featured_equipment',
                'type' => 'post_object',
                'post_type' => array(
                    0 => 'equipment',
                ),
                'instructions' => 'Select the products you want to display in the catalog section on the front page.',
                'required' => 0,
                'multiple' => 1,
                'return_format' => 'id',
                'ui' => 1,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'page',
                ),
            ),
        ),
    ));
}

// Register ACF fields for Top Promo Bar on the Home (Front) Page
if (function_exists('acf_add_local_field_group')) {
    acf_add_local_field_group(array(
        'key' => 'group_theme_header_settings',
        'title' => 'Header Settings',
        'fields' => array(
            array(
                'key' => 'field_header_promo_bar_active',
                'label' => 'Show Promo Bar',
                'name' => 'show_promo_bar',
                'type' => 'true_false',
                'ui' => 1,
                'default_value' => 1,
            ),
            array(
                'key' => 'field_header_promo_text',
                'label' => 'Promo Bar Text',
                'name' => 'promo_bar_text',
                'type' => 'text',
                'default_value' => 'Save Up to 50% Off',
                'conditional_logic' => array(
                    array(
                        array(
                            'field' => 'field_header_promo_bar_active',
                            'operator' => '==',
                            'value' => '1',
                        ),
                    ),
                ),
            ),
            array(
                'key' => 'field_header_promo_link',
                'label' => 'Promo Bar Link',
                'name' => 'promo_bar_link',
                'type' => 'url',
                'default_value' => '#',
                'conditional_logic' => array(
                    array(
                        array(
                            'field' => 'field_header_promo_bar_active',
                            'operator' => '==',
                            'value' => '1',
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
    ));
}



// Set product limit per page to enable pagination
function gb_enable_equipment_pagination($query)
{
    if (!is_admin() && $query->is_main_query()) {
        if (is_post_type_archive('equipment') || is_tax('equipment_category')) {
            $query->set('posts_per_page', 2);
        }
    }
}
add_action('pre_get_posts', 'gb_enable_equipment_pagination');

// CSV Importer
require_once get_template_directory() . '/importer.php';
