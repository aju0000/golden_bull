<?php
/**
 * Template Name: Brands Page
 */
get_header(); ?>



<div class="brands-page premium-style bg-black">
    <!-- PREMIUM HERO -->
    <section class="premium-catalog-hero brands-hero light-hero">
        <div class="container">
            <div class="hero-content">
                <span class="category-pretitle">GLOBAL PARTNERS</span>
                <h1 class="hero-main-title">Our <span>Premium</span><br>Brands</h1>
                <div class="hero-divider"></div>
                <p class="hero-subtitle">Discover our exclusive network of global manufacturing partners committed to excellence and industrial innovation.</p>
            </div>
        </div>
    </section>



    <section class="brands-section section-padding">
        <div class="container">
            <div class="brands-grid-premium">
                <?php
                $brands = get_terms(array(
                    'taxonomy' => 'brand',
                    'hide_empty' => false,
                ));

                if (!empty($brands) && !is_wp_error($brands)) :
                    foreach ($brands as $brand) :
                        $logo = get_field('brand_logo', 'brand_' . $brand->term_id);
                ?>
                <div class="brand-card-premium">
                    <a href="<?php echo esc_url(get_term_link($brand)); ?>" class="brand-link">
                        <div class="brand-logo-container">
                            <?php if ($logo) : ?>
                                <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($brand->name); ?>" class="brand-logo-img">
                            <?php else : ?>
                                <div class="brand-name-fallback"><?php echo esc_html($brand->name); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="brand-info-overlay">
                            <h3 class="brand-card-title"><?php echo esc_html($brand->name); ?></h3>
                            <div class="brand-divider"></div>
                            <span class="brand-cta">EXPLORE PRODUCTS</span>
                        </div>
                    </a>
                </div>
                <?php
                    endforeach;
                else :
                    echo '<p class="no-brands-msg">Our partner network is currently being updated. Please check back soon.</p>';
                endif;
                ?>
            </div>
        </div>
    </section>
</div>



<?php get_footer(); ?>
