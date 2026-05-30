<?php get_header(); ?>

<div class="equipment-archive-page premium-style">
    <!-- PREMIUM CATALOG HERO -->
    
    <section class="premium-catalog-hero light-hero">
        <div class="container">
            <div class="hero-content">
                <span class="category-pretitle">GOLDEN BULL</span>
                <h1 class="hero-main-title">Equipment <span>Catalog</span></h1>
                <div class="hero-divider"></div>
    </section>

    <section class="catalog-main section-padding bg-black">
        <div class="container">
            <?php
            // Analyze Product Names to create Keyword Filter with Counts
            $common_tool_types = array(
                'Drill' => '🌀', 'Hammer' => '🔨', 'Saw' => '🪚', 'Grinder' => '⚙️', 'Cutter' => '✂️', 
                'Impact' => '💥', 'Wrench' => '🔧', 'Blower' => '🌬️', 'Vacuum' => '🧹', 'Pump' => '💧', 
                'Auger' => '🌀', 'Trimmer' => '☘️', 'Mower' => '🚜', 'Generator' => '⚡', 'Compressor' => '🔋', 
                'Sander' => '📄', 'Planer' => '🪒'
            );
            
            $keyword_counts = array();
            $total_count = 0;

            $all_posts = new WP_Query(array(
                'post_type' => 'equipment',
                'posts_per_page' => -1,
            ));

            if ($all_posts->have_posts()) {
                while ($all_posts->have_posts()) {
                    $all_posts->the_post();
                    $title = get_the_title();
                    $total_count++;
                    foreach ($common_tool_types as $type => $icon) {
                        if (stripos($title, $type) !== false) {
                            $keyword_counts[$type] = isset($keyword_counts[$type]) ? $keyword_counts[$type] + 1 : 1;
                        }
                    }
                }
                wp_reset_postdata();
                ksort($keyword_counts);
            }

            if ($keyword_counts) : ?>
                <div class="filter-header-wrap bg-white mb-80" style="padding: 60px 0; border-bottom: 1px solid #eee;">
                    <div class="filter-header text-center">
                        <span class="small-label" style="color: #888;">BROWSE BY CATEGORY</span>
                        <h2 class="section-title" style="color: #000; font-weight: 950; text-transform: uppercase;">Select Your Tool Type</h2>
                        <div class="premium-divider mx-auto" style="width: 60px; height: 4px; background: var(--primary-gold); margin-top: 20px;"></div>
                    </div>
                </div>
                <div class="filter-tabs-premium" id="keyword-filter-tabs">
                    <button class="tab-btn-premium active" data-filter="all">
                        <span>Show All</span>
                        <span class="tab-count-badge"><?php echo $total_count; ?></span>
                    </button>
                    <?php foreach ($keyword_counts as $keyword => $count) : ?>
                        <button class="tab-btn-premium" data-filter="<?php echo esc_attr(strtolower($keyword)); ?>">
                            <span><?php echo esc_html($keyword); ?>s</span>
                            <span class="tab-count-badge"><?php echo $count; ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="premium-tool-grid" id="main-tool-grid">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        $model = get_field('model_number');
                        $card_title = get_the_title();
                        $card_keywords = array();
                        foreach ($common_tool_types as $type => $icon) {
                            if (stripos($card_title, $type) !== false) {
                                $card_keywords[] = strtolower($type);
                            }
                        }
                ?>
                <article class="premium-tool-card" data-keywords="<?php echo esc_attr(implode(',', $card_keywords)); ?>">
                    <div class="card-inner">
                        <div class="tool-visual-wrap">
                            <a href="<?php the_permalink(); ?>" class="visual-inner">
                                <?php if (has_post_thumbnail()) {
                                    the_post_thumbnail('large');
                                } else { ?>
                                    <div class="no-thumb">🔧</div>
                                <?php } ?>
                            </a>
                        </div>
                        <div class="tool-content-wrap">
                            <h3 class="tool-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <div class="tool-card-bottom-row">
                                <?php if ($model): ?>
                                    <div class="tool-card-model">
                                        <span class="model-tag">MODEL</span>
                                        <span class="model-val"><?php echo esc_html($model); ?></span>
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
                <?php
                    endwhile;

                    // PAGINATION
                    echo '<div class="premium-pagination">';
                    echo paginate_links(array(
                        'prev_text' => '&larr; Previous',
                        'next_text' => 'Next &rarr;',
                        'type'      => 'list',
                    ));
                    echo '</div>';

                else :
                ?>
                    <p class="no-results-msg">No products found in our current catalog.</p>
                <?php endif; ?>
            </div>

        </div>
    </section>
</div>

<?php get_footer(); ?>
