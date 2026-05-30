<?php
/**
 * Golden Bull CSV Importer for Equipments
 */

// Add Admin Menu
function gb_add_import_menu() {
    add_submenu_page(
        'edit.php?post_type=equipment',
        'Import CSV',
        'Import CSV',
        'manage_options',
        'gb-import-csv',
        'gb_import_csv_page'
    );
}
add_action('admin_menu', 'gb_add_import_menu');

// Admin Page Content
function gb_import_csv_page() {
    ?>
    <div class="wrap">
        <h1>Bulk Import Equipments</h1>
        <p>Upload a CSV file to import products. Download a <a href="<?php echo get_template_directory_uri(); ?>/sample-import.csv">sample CSV here</a>.</p>
        
        <?php
        if (isset($_POST['gb_import_nonce']) && wp_verify_nonce($_POST['gb_import_nonce'], 'gb_import_action')) {
            gb_handle_csv_upload();
        }
        ?>

        <form method="post" enctype="multipart/form-data">
            <?php wp_nonce_field('gb_import_action', 'gb_import_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="csv_file">Select CSV File</label></th>
                    <td><input type="file" name="csv_file" id="csv_file" accept=".csv" required></td>
                </tr>
            </table>
            <?php submit_button('Start Import'); ?>
        </form>
    </div>
    <?php
}

// Handle CSV Upload and Processing
function gb_handle_csv_upload() {
    if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] != 0) {
        echo '<div class="error"><p>Please upload a valid CSV file.</p></div>';
        return;
    }

    $file = $_FILES['csv_file']['tmp_name'];
    $handle = fopen($file, "r");

    if ($handle === FALSE) {
        echo '<div class="error"><p>Could not open the file.</p></div>';
        return;
    }

    // Read header row
    $header = fgetcsv($handle);
    $count = 0;
    $updated = 0;

    while (($data = fgetcsv($handle)) !== FALSE) {
        // Map data (adjust indices based on your CSV structure)
        $product_name    = isset($data[0]) ? $data[0] : '';
        $model_number    = isset($data[1]) ? $data[1] : '';
        $category        = isset($data[2]) ? $data[2] : '';
        $short_desc      = isset($data[3]) ? $data[3] : '';
        $description     = isset($data[4]) ? $data[4] : '';
        $image_url       = isset($data[5]) ? $data[5] : '';
        $gallery_urls    = isset($data[6]) ? explode(',', $data[6]) : [];
        $voltage         = isset($data[7]) ? $data[7] : '';
        $power           = isset($data[8]) ? $data[8] : '';
        $speed           = isset($data[9]) ? $data[9] : '';
        $torque          = isset($data[10]) ? $data[10] : '';
        $battery         = isset($data[11]) ? $data[11] : '';
        $weight          = isset($data[12]) ? $data[12] : '';
        $price           = isset($data[13]) ? $data[13] : '';
        $specs_text      = isset($data[14]) ? $data[14] : '';

        if (empty($product_name)) continue;

        // Check if post exists by model number or title
        $existing_post = get_posts(array(
            'post_type'  => 'equipment',
            'meta_key'   => 'model_number',
            'meta_value' => $model_number,
            'posts_per_page' => 1
        ));

        $post_id = 0;
        if ($existing_post) {
            $post_id = $existing_post[0]->ID;
            wp_update_post(array(
                'ID'           => $post_id,
                'post_title'   => $product_name,
                'post_content' => $description,
            ));
            $updated++;
        } else {
            $post_id = wp_insert_post(array(
                'post_type'    => 'equipment',
                'post_title'   => $product_name,
                'post_content' => $description,
                'post_status'  => 'publish'
            ));
            $count++;
        }

        if ($post_id) {
            // Update ACF Fields
            update_field('product_name', $product_name, $post_id);
            update_field('model_number', $model_number, $post_id);
            update_field('product_category', strtolower($category), $post_id);
            update_field('short_description', $short_desc, $post_id);
            update_field('description', $description, $post_id);
            update_field('voltage', $voltage, $post_id);
            update_field('power_input', $power, $post_id);
            update_field('no_load_speed', $speed, $post_id);
            update_field('torque', $torque, $post_id);
            update_field('battery_capacity', $battery, $post_id);
            update_field('weight', $weight, $post_id);
            update_field('price', $price, $post_id);
            update_field('specifications_text', $specs_text, $post_id);

            // Handle Taxonomy (Equipment Category)
            if (!empty($category)) {
                $term = term_exists($category, 'equipment_category');
                if (!$term) {
                    $term = wp_insert_term($category, 'equipment_category');
                }
                if (!is_wp_error($term)) {
                    wp_set_object_terms($post_id, (int)$term['term_id'], 'equipment_category');
                }
            }

            // Handle Image Upload from URL
            if (!empty($image_url)) {
                $attach_id = gb_upload_image_from_url($image_url, $post_id);
                if ($attach_id) {
                    set_post_thumbnail($post_id, $attach_id);
                    update_field('product_image', $attach_id, $post_id);
                }
            }

            // Handle Gallery
            if (!empty($gallery_urls)) {
                $gallery_ids = [];
                foreach ($gallery_urls as $g_url) {
                    $g_url = trim($g_url);
                    if (empty($g_url)) continue;
                    $g_id = gb_upload_image_from_url($g_url, $post_id);
                    if ($g_id) $gallery_ids[] = $g_id;
                }
                update_field('product_gallery', $gallery_ids, $post_id);
            }
        }
    }

    echo '<div class="updated"><p>Successfully imported ' . $count . ' and updated ' . $updated . ' products.</p></div>';
    fclose($handle);
}

// Helper function to upload image from URL
function gb_upload_image_from_url($url, $post_id) {
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/media.php');
    require_once(ABSPATH . 'wp-admin/includes/image.php');

    $tmp = download_url($url);
    if (is_wp_error($tmp)) return false;

    $file_array = array(
        'name'     => basename($url),
        'tmp_name' => $tmp
    );

    $id = media_handle_sideload($file_array, $post_id);

    if (is_wp_error($id)) {
        @unlink($file_array['tmp_name']);
        return false;
    }

    return $id;
}
