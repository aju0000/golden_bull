<?php get_header(); ?>

<div class="product-detail-page premium-style bg-light-premium">
    <div class="container">
        <?php while(have_posts()): the_post(); 
            // Fetch ACF Fields
            $name = get_field('product_name') ?: get_the_title();
            $model = get_field('model_number');
            $cat = get_field('product_category');
            $main_image = get_field('product_image');
            $gallery = get_field('product_gallery');
            $short_desc = get_field('short_description');
            $long_desc = get_field('description');
            $specs = get_field('specifications');
            
            // Technical Individual Fields
            $voltage = get_field('voltage');
            $power = get_field('power_input');
            $speed = get_field('no_load_speed');
            $torque = get_field('torque');
            $battery = get_field('battery_capacity');
            $drill_dia = get_field('drill_diameter');
            $impact_rate = get_field('impact_rate');
            $max_cut_depth = get_field('max_cutting_depth');
            $max_cut_cap = get_field('max_cutting_capacity');
            $drilling_wood = get_field('drilling_capacity_wood');
            $drilling_steel = get_field('drilling_capacity_steel');
            $drilling_alu = get_field('drilling_capacity_aluminium');
            
            $weight = get_field('weight');
            $price = get_field('price');
            
            // Buttons
            $wa_number = get_field('whatsapp_number') ?: 'YOUR_DEFAULT_NUMBER';
            $btn_text = get_field('enquiry_button_text') ?: 'ENQUIRE VIA WHATSAPP';
            $catalog = get_field('download_catalog');
        ?>
        
        <!-- BREADCRUMB -->
        <nav class="premium-breadcrumb">
            <a href="<?php echo site_url('/equipment'); ?>">CATALOG</a>
            <span class="sep">&rarr;</span>
            <span class="curr"><?php echo esc_html($name); ?></span>
        </nav>

        <article class="product-main-card">
            <div class="product-layout-grid">
                <!-- VISUALS -->
                <div class="product-visuals">
                    <div class="main-image-premium">
                        <?php 
                        $img_url = '';
                        if (is_array($main_image) && isset($main_image['url'])) {
                            $img_url = $main_image['url'];
                        } elseif (is_string($main_image)) {
                            $img_url = $main_image;
                        }

                        if ($img_url): ?>
                            <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($name); ?>" id="main-prod-img">
                        <?php elseif(has_post_thumbnail()): ?>
                            <?php the_post_thumbnail('large', ['id' => 'main-prod-img']); ?>
                        <?php else: ?>
                            <div class="placeholder-visual">🔧</div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if($gallery): ?>
                    <div class="gallery-strip-premium">
                        <?php foreach($gallery as $img): 
                            $thumb_url = is_array($img) ? $img['sizes']['thumbnail'] : $img;
                            $full_url = is_array($img) ? $img['url'] : $img;
                        ?>
                            <div class="gallery-thumb" onclick="document.getElementById('main-prod-img').src='<?php echo esc_url($full_url); ?>'">
                                <img src="<?php echo esc_url($thumb_url); ?>" alt="Gallery Image">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- INFO -->
                <div class="product-details-info">
                    <div class="product-header-premium">
                        <div class="cat-tag-wrap">
                            <span class="premium-tag"><?php echo esc_html(strtoupper($cat ?: 'Industrial Tool')); ?></span>
                        </div>
                        <h1 class="product-main-title"><?php echo esc_html($name); ?></h1>
                        <?php if($model): ?>
                            <div class="model-badge-premium">
                                <span class="lbl">MODEL</span>
                                <span class="val"><?php echo esc_html($model); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="product-tabs-premium">
                        <div class="tab-triggers">
                            <button class="tab-trigger active" data-target="overview">OVERVIEW</button>
                            <?php if($long_desc || get_the_content()): ?>
                                <button class="tab-trigger" data-target="description">DESCRIPTION</button>
                            <?php endif; ?>
                            <?php 
                            $specs_text = get_field('specifications_text');
                            $specs_rich = get_field('specifications_rich');
                            if($specs || $voltage || $power || $torque || $battery || $specs_text || $specs_rich): ?>
                                <button class="tab-trigger" data-target="technical">SPECIFICATIONS</button>
                            <?php endif; ?>
                        </div>

                        <div class="tab-content-wrap">
                            <div id="overview" class="tab-panel active">
                                <?php if($short_desc): ?>
                                    <p class="product-short-p"><?php echo esc_html($short_desc); ?></p>
                                <?php endif; ?>
                                <div class="quick-highlights">
                                    <?php if($voltage): ?><div class="highlight-pill"><span>VOLTAGE:</span> <?php echo esc_html($voltage); ?></div><?php endif; ?>
                                    <?php if($power): ?><div class="highlight-pill"><span>POWER:</span> <?php echo esc_html($power); ?></div><?php endif; ?>
                                    <?php if($weight): ?><div class="highlight-pill"><span>WEIGHT:</span> <?php echo esc_html($weight); ?></div><?php endif; ?>
                                </div>
                            </div>

                            <div id="description" class="tab-panel">
                                <div class="premium-wysiwyg">
                                    <?php 
                                    if($long_desc) echo wpautop($long_desc);
                                    else the_content();
                                    ?>
                                </div>
                            </div>

                            <div id="technical" class="tab-panel">
                                <table class="premium-specs-table">
                                    <tbody>
                                        <?php 
                                        // 1. Render CPT specific specifications first
                                        if($voltage): ?><tr><td>Voltage</td><td><?php echo esc_html($voltage); ?></td></tr><?php endif; ?>
                                        <?php if($power): ?><tr><td>Power Input</td><td><?php echo esc_html($power); ?></td></tr><?php endif; ?>
                                        <?php if($speed): ?><tr><td>No Load Speed</td><td><?php echo esc_html($speed); ?></td></tr><?php endif; ?>
                                        <?php if($torque): ?><tr><td>Max Torque</td><td><?php echo esc_html($torque); ?></td></tr><?php endif; ?>
                                        <?php if($battery): ?><tr><td>Battery Capacity</td><td><?php echo esc_html($battery); ?></td></tr><?php endif; ?>
                                        <?php if($drill_dia): ?><tr><td>Drill Diameter</td><td><?php echo esc_html($drill_dia); ?></td></tr><?php endif; ?>
                                        <?php if($impact_rate): ?><tr><td>Impact Rate</td><td><?php echo esc_html($impact_rate); ?></td></tr><?php endif; ?>
                                        <?php if($max_cut_depth): ?><tr><td>Max Cutting Depth</td><td><?php echo esc_html($max_cut_depth); ?></td></tr><?php endif; ?>
                                        <?php if($max_cut_cap): ?><tr><td>Max Cutting Capacity</td><td><?php echo esc_html($max_cut_cap); ?></td></tr><?php endif; ?>
                                        <?php if($drilling_wood): ?><tr><td>Drilling Capacity (Wood)</td><td><?php echo esc_html($drilling_wood); ?></td></tr><?php endif; ?>
                                        <?php if($drilling_steel): ?><tr><td>Drilling Capacity (Steel)</td><td><?php echo esc_html($drilling_steel); ?></td></tr><?php endif; ?>
                                        <?php if($drilling_alu): ?><tr><td>Drilling Capacity (Aluminium)</td><td><?php echo esc_html($drilling_alu); ?></td></tr><?php endif; ?>
                                        <?php if($weight): ?><tr><td>Weight</td><td><?php echo esc_html($weight); ?></td></tr><?php endif; ?>
                                        
                                        <?php 
                                        // 2. Render Repeater Specifications if defined
                                        if($specs): ?>
                                            <?php foreach($specs as $row): 
                                                if(empty($row['spec_label'])) continue;
                                            ?>
                                            <tr>
                                                <td><?php echo esc_html($row['spec_label']); ?></td>
                                                <td><?php echo esc_html($row['spec_value']); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>

                                        <?php 
                                        // 3. Render Copy/Paste Text Specifications if defined
                                        $specs_text = get_field('specifications_text');
                                        if($specs_text):
                                            $lines = preg_split('/\r\n|\r|\n/', $specs_text);
                                            foreach($lines as $line):
                                                $line = trim($line);
                                                if(empty($line)) continue;
                                                
                                                $has_separator = false;
                                                $label = '';
                                                $value = '';
                                                
                                                // Check if it has a colon or pipe separator
                                                if(strpos($line, ':') !== false) {
                                                    $parts = explode(':', $line, 2);
                                                    $label = trim($parts[0]);
                                                    $value = trim($parts[1]);
                                                    $has_separator = true;
                                                } elseif(strpos($line, '|') !== false) {
                                                    $parts = explode('|', $line, 2);
                                                    $label = trim($parts[0]);
                                                    $value = trim($parts[1]);
                                                    $has_separator = true;
                                                }
                                                
                                                if($has_separator): ?>
                                                    <tr>
                                                        <td><?php echo esc_html($label); ?></td>
                                                        <td><?php echo esc_html($value); ?></td>
                                                    </tr>
                                                <?php else: 
                                                    // Headings (e.g. --- MOTOR --- or Motor Settings)
                                                    $cleaned_heading = preg_replace('/^[\s*\-#\[\]\(=_]+|[\s*\-#\[\]\)=_]+$/', '', $line);
                                                    if(empty($cleaned_heading)) continue;
                                                    ?>
                                                    <tr class="specs-group-heading">
                                                        <td colspan="2"><?php echo esc_html(trim($cleaned_heading)); ?></td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>

                                <?php 
                                $specs_rich = get_field('specifications_rich');
                                if($specs_rich): ?>
                                    <div class="premium-specs-rich-content">
                                        <?php echo $specs_rich; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="product-actions-premium">
                        <?php if($wa_number): ?>
                        <a href="https://wa.me/<?php echo esc_attr($wa_number); ?>?text=I'm interested in <?php echo urlencode($name . ' [' . $model . ']'); ?>" target="_blank" class="premium-wa-btn">
                            <span class="icon">💬</span>
                            <span><?php echo esc_html($btn_text); ?></span>
                        </a>
                        <?php endif; ?>
                        
                        <?php if($catalog): ?>
                            <a href="<?php echo esc_url($catalog['url']); ?>" class="premium-catalog-btn" download>
                                <span class="icon">📄</span>
                                <span>DOWNLOAD DATASHEET</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </article>
        <?php endwhile; ?>

        <!-- RELATED PRODUCTS -->
        <?php
        $terms = get_the_terms(get_the_ID(), 'equipment_category');
        if($terms):
            $term_ids = wp_list_pluck($terms, 'term_id');
            $related_args = array(
                'post_type' => 'equipment',
                'posts_per_page' => 4,
                'post__not_in' => array(get_the_ID()),
                'tax_query' => array(
                    array('taxonomy' => 'equipment_category', 'field' => 'term_id', 'terms' => $term_ids),
                ),
            );
            $related_query = new WP_Query($related_args);
            
            if($related_query->have_posts()): ?>
                <section class="premium-related-section section-padding">
                    <div class="section-header-premium text-center mb-80">
                        <span class="small-label">INDUSTRIAL RANGE</span>
                        <h2 class="section-title">Related Equipment</h2>
                        <div class="teal-underline mx-auto"></div>
                    </div>
                    <div class="premium-tool-grid">
                        <?php while($related_query->have_posts()): $related_query->the_post(); 
                            $rel_model = get_field('model_number');
                        ?>
                        <article class="premium-tool-card">
                            <div class="card-inner">
                                <div class="tool-visual-wrap">
                                    <a href="<?php the_permalink(); ?>" class="visual-inner">
                                        <?php if (has_post_thumbnail()) the_post_thumbnail('large'); else echo '<div class="no-thumb">🔧</div>'; ?>
                                    </a>
                                </div>
                                <div class="tool-content-wrap">
                                    <h3 class="tool-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <div class="tool-card-bottom-row">
                                        <?php if($rel_model): ?>
                                            <div class="tool-card-model">
                                                <span class="model-tag">MODEL</span>
                                                <span class="model-val"><?php echo esc_html($rel_model); ?></span>
                                            </div>
                                        <?php else: ?>
                                            <div></div>
                                        <?php endif; ?>
                                        <a href="<?php the_permalink(); ?>" class="premium-view-btn-inline">VIEW DETAILS</a>
                                    </div>
                                </div>
                                <div class="card-bottom-accent"></div>
                            </div>
                        </article>
                        <?php endwhile; ?>
                    </div>
                </section>
            <?php 
                wp_reset_postdata();
            endif;
        endif; ?>
    </div>
</div>

<?php get_footer(); ?>
