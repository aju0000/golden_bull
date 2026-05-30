<?php
require_once('wp-load.php');

function create_page_if_not_exists($title, $slug, $template) {
    $page = get_page_by_path($slug);
    if (!$page) {
        $page_id = wp_insert_post(array(
            'post_title'    => $title,
            'post_name'     => $slug,
            'post_status'   => 'publish',
            'post_type'     => 'page',
        ));
        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', $template);
            echo "Created page: $title ($slug) with template $template\n";
        } else {
            echo "Error creating page: $title\n";
        }
    } else {
        echo "Page already exists: $title ($slug). Updating template.\n";
        update_post_meta($page->ID, '_wp_page_template', $template);
    }
}

// Create the pages
create_page_if_not_exists('Our Team', 'our-team', 'template-team.php');
create_page_if_not_exists('Company Profile', 'company-profile', 'template-company.php');

?>
