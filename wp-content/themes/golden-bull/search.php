<?php get_header(); ?>

<div class="search-results-page premium-style">

    <!-- CINEMATIC SEARCH HERO -->
    <section class="premium-catalog-hero search-hero light-hero">
        <div class="container">
            <div class="hero-content">
                <span class="category-pretitle">SEARCH RESULTS</span>
                <h1 class="hero-main-title">Query: <span>"<?php echo get_search_query(); ?>"</span></h1>
                <div class="hero-divider"></div>
                <p class="hero-subtitle">
                    <?php 
                    global $wp_query;
                    $count = $wp_query->found_posts;
                    echo $count . ' ' . ($count == 1 ? 'item' : 'items') . ' found matching your search criteria.';
                    ?>
                </p>
            </div>
        </div>
    </section>

    <section class="catalog-main section-padding bg-black">
        <div class="container">
            <?php if (have_posts()) : ?>
                <div class="premium-tool-grid">
                    <?php while (have_posts()) : the_post(); 
                        $post_type = get_post_type();
                        $model = ($post_type === 'equipment') ? get_field('model_number') : '';
                    ?>
                    <article class="premium-tool-card">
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
                                    <?php if($model): ?>
                                        <div class="tool-card-model">
                                            <span class="model-tag">MODEL</span>
                                            <span class="model-val"><?php echo esc_html($model); ?></span>
                                        </div>
                                    <?php elseif($post_type !== 'equipment'): ?>
                                        <div class="tool-card-model">
                                            <span class="model-tag">TYPE</span>
                                            <span class="model-val"><?php echo strtoupper($post_type); ?></span>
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

                <!-- PREMIUM PAGINATION -->
                <div class="premium-pagination">
                    <?php
                    echo paginate_links(array(
                        'prev_text' => '&larr; Previous',
                        'next_text' => 'Next &rarr;',
                        'type'      => 'list',
                    ));
                    ?>
                </div>

            <?php else : ?>
                <!-- BEAUTIFUL NO RESULTS STATE -->
                <div class="no-results-premium">
                    <div class="no-results-icon">🔍</div>
                    <h2 class="no-results-title">NO RESULTS FOUND</h2>
                    <p class="no-results-desc">We couldn't find anything matching your search term. Try adjusting your keywords or browse our popular categories below.</p>
                    
                    <div class="search-retry-wrap">
                        <?php get_search_form(); ?>
                    </div>

                    <div class="suggested-categories">
                        <h3>POPULAR CATEGORIES</h3>
                        <div class="suggestion-grid">
                            <?php
                            $popular_cats = get_terms(array(
                                'taxonomy' => 'equipment_category',
                                'number' => 4,
                                'orderby' => 'count',
                                'order' => 'DESC'
                            ));
                            if (!empty($popular_cats) && !is_wp_error($popular_cats)) :
                                foreach ($popular_cats as $cat) :
                                    $icon = get_field('category_icon', 'equipment_category_' . $cat->term_id);
                            ?>
                                <a href="<?php echo get_term_link($cat); ?>" class="suggest-item">
                                    <?php if ($icon): ?>
                                        <img src="<?php echo esc_url($icon); ?>" alt="<?php echo esc_attr($cat->name); ?>">
                                    <?php else: ?>
                                        <span>🛠️</span>
                                    <?php endif; ?>
                                    <span><?php echo esc_html($cat->name); ?></span>
                                </a>
                            <?php 
                                endforeach;
                            endif; 
                            ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php get_footer(); ?>
