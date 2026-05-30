<?php get_header(); ?>

<!-- PREMIUM HERO SLIDER (SWIPER) -->
<section class="main-hero-slider">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <!-- Slide 1: P20S Share 360+ -->
            <div class="swiper-slide full-width-hero-slide"
                style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/ChatGPT%20Image%20May%2011,%202026,%2003_24_11%20PM.png');">
                <div class="hero-full-overlay"></div>
                <div class="container hero-content-container">
                    <div class="hero-slide-content center-content">
                        <div class="hero-pre-title" data-swiper-parallax="-200">GOLDEN BULL P20S SERIES</div>
                        <h2 class="hero-main-title" data-swiper-parallax="-400">SAME BATTERY<br><span>360+ TOOLS</span>
                        </h2>
                        <div class="hero-accent-bar mx-auto"></div>
                        <div class="hero-action justify-center" data-swiper-parallax="-600">
                            <a href="<?php echo get_post_type_archive_link('equipment'); ?>"
                                class="btn-primary-premium">VIEW COLLECTION</a>
                            <a href="<?php echo home_url('/contact-us'); ?>" class="btn-outline-white">GET QUOTE</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2: Brushless Power -->
            <div class="swiper-slide full-width-hero-slide"
                style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/ChatGPT%20Image%20May%2011,%202026,%2005_29_05%20PM.png');">
                <div class="hero-full-overlay"></div>
                <div class="container hero-content-container">
                    <div class="hero-slide-content">
                        <div class="hero-pre-title" data-swiper-parallax="-200">INNOVATIVE SERIES</div>
                        <h2 class="hero-main-title" data-swiper-parallax="-400">BRUSHLESS<br><span>POWER 20V</span></h2>
                        <div class="hero-accent-bar"></div>
                        <div class="hero-action" data-swiper-parallax="-600">
                            <a href="<?php echo get_post_type_archive_link('equipment'); ?>"
                                class="btn-primary-premium">LEARN MORE</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3: High Speed Grinding -->
            <div class="swiper-slide full-width-hero-slide"
                style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/ChatGPT%20Image%20May%2011,%202026,%2005_35_55%20PM.png');">
                <div class="hero-full-overlay"></div>
                <div class="container hero-content-container">
                    <div class="hero-slide-content">
                        <div class="hero-pre-title" data-swiper-parallax="-200">HEAVY DUTY PERFORMANCE</div>
                        <h2 class="hero-main-title" data-swiper-parallax="-400">HIGH SPEED<br><span>GRINDING</span></h2>
                        <div class="hero-accent-bar"></div>
                        <div class="hero-action" data-swiper-parallax="-600">
                            <a href="<?php echo get_post_type_archive_link('equipment'); ?>"
                                class="btn-primary-premium">EXPLORE NOW</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Add Navigation -->
        <div class="swiper-button-next hero-nav-next"></div>
        <div class="swiper-button-prev hero-nav-prev"></div>
        <!-- Add Pagination -->
        <div class="swiper-pagination hero-pagination"></div>
    </div>
</section>

<!-- FULL WIDTH CATEGORY SLIDER (SWIPER) -->
<section class="premium-categories-slider full-width-slider bg-white">
    <div class="swiper category-swiper">
        <div class="swiper-wrapper">
            <?php
            $categories = get_terms(array(
                'taxonomy' => 'equipment_category',
                'hide_empty' => false,
            ));

            if (!empty($categories) && !is_wp_error($categories)):
                foreach ($categories as $cat):
                    $icon = get_field('category_icon', 'equipment_category_' . $cat->term_id);
                    $link = get_term_link($cat);
                    ?>
                            <div class="swiper-slide">
                                <a href="<?php echo esc_url($link); ?>" class="cat-card-premium slider-style">
                                    <div class="cat-card-inner">
                                        <div class="cat-visual">
                                            <?php if ($icon): ?>
                                                    <img src="<?php echo esc_url($icon); ?>" alt="<?php echo esc_attr($cat->name); ?>">
                                            <?php else: ?>
                                                    <div class="cat-placeholder" style="font-size: 40px; opacity: 0.3;">🔧</div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="cat-info">
                                            <h3><?php echo esc_html($cat->name); ?></h3>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
    </div>
</section>



<!-- PREMIUM PRODUCT SHOWCASE -->
<section id="catalog" class="catalog-section bg-white">
    <div class="section-title-wrap" style="background: var(--primary-gold);">
        <div class="container">
            <div class="section-header-premium" style="padding: 60px 0 30px; margin-bottom: 0; background: var(--primary-gold);">
                <span class="premium-pre-title" style="color: #000000; font-weight: 800; letter-spacing: 4px;">FEATURED EQUIPMENT</span>
                <h2 class="premium-main-title" style="color: #000000; margin-bottom: 0;">INDUSTRIAL SHOWCASE</h2>
                <div class="premium-divider" style="background: #000000; margin-top: 20px;"></div>
            </div>
        </div>
    </div>

    <div class="section-content-wrap section-padding">
        <div class="container">

            <div class="premium-tool-grid">
                <?php
                $featured_products = get_field('featured_equipment', get_the_ID());

                $args = array(
                    'post_type' => 'equipment',
                    'posts_per_page' => 6
                );

                if ($featured_products) {
                    $args['post__in'] = $featured_products;
                    $args['orderby'] = 'post__in';
                    $args['posts_per_page'] = -1;
                }

                $query = new WP_Query($args);

                if ($query->have_posts()):
                    while ($query->have_posts()):
                        $query->the_post();
                        $model = get_field('model_number');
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
                                    </div>
                                </article>
                                <?php
                    endwhile;
                    wp_reset_postdata();
                else:
                    ?>
                        <p style="text-align:center; grid-column: 1 / -1;">No featured equipment found.</p>
                <?php endif; ?>
            </div>

            <div class="cta-center-wrap mt-80">
                <a href="<?php echo get_post_type_archive_link('equipment'); ?>" class="btn-premium-action">
                    <span>VIEW ALL EQUIPMENT</span>
                    <i class="arrow-icon">&rarr;</i>
                </a>
            </div>
        </div>
</section>


<!-- PREMIUM CONTAINED BANNER (FULL WIDTH) -->
<section class="contained-banner-area">
    <div class="banner-box-wrap"
        style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/Tool Motion.gif');">
        <div class="banner-overlay-gradient"></div>
        <div class="container">
            <div class="banner-text-inner">
                <h2 class="banner-series-title">20V SERIES</h2>
                <div class="banner-features">
                    <span class="feature-line">MORE POWERFUL</span>
                    <span class="feature-line">HIGHER EFFICIENCY</span>
                    <span class="feature-line">LONGER USING LIFE</span>
                </div>
                <div class="banner-action">
                    <a href="<?php echo get_post_type_archive_link('equipment'); ?>" class="btn-outline-gold">Learn
                        More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PREMIUM WELDING BANNER -->
<section class="contained-banner-area">
    <div class="banner-box-wrap"
        style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/detailed_parts_assembly.gif');">
        <div class="banner-overlay-gradient"></div>
        <div class="container">
            <div class="banner-text-inner">
                <h2 class="banner-series-title">WELDING SERIES</h2>
                <div class="banner-features">
                    <span class="feature-line">ULTIMATE PRECISION</span>
                    <span class="feature-line">INDUSTRIAL GRADE</span>
                    <span class="feature-line">IGBT TECHNOLOGY</span>
                </div>
                <div class="banner-action">
                    <a href="<?php echo get_post_type_archive_link('equipment'); ?>" class="btn-outline-gold">View
                        Series</a>
                </div>
            </div>
        </div>
    </div>
</section>






<!-- DUAL PREMIUM BANNERS -->
<section class="dual-premium-banners">
    <a href="<?php echo site_url('/about-us'); ?>" class="banner-half about-half">
        <div class="banner-bg"
            style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/banner1.png');"></div>
        <div class="banner-content">
            <h2>ABOUT US</h2>
            <p>Know more about us</p>
        </div>
    </a>
    <a href="#" class="banner-half global-half">
        <div class="banner-bg"
            style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/banner2.png');"></div>
        <div class="banner-content">
            <h2>GLOBAL LINKS</h2>
            <p>Join us and let's create future together</p>
        </div>
    </a>
</section>

<?php get_footer(); ?>