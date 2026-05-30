<?php get_header(); ?>

<div class="premium-general-page premium-style">

    <section class="premium-catalog-hero simple-hero light-hero">
        <div class="container">
            <div class="hero-content">
                <span class="category-pretitle">GOLDEN BULL</span>
                <h1 class="hero-main-title"><?php single_post_title(); ?></h1>
                <div class="hero-divider"></div>
            </div>
        </div>
    </section>

<style>
    .premium-catalog-hero.light-hero {
        background: #fff;
        padding: 100px 0 60px;
        min-height: auto;
        color: #111;
        border-bottom: 1px solid #eee;
    }

    .light-hero .hero-overlay {
        display: none;
    }

    .light-hero .category-pretitle {
        color: #888;
    }

    .light-hero .hero-main-title {
        color: #000;
    }

    .light-hero .hero-divider {
        background: var(--primary-gold);
    }
</style>

    <section class="general-content section-padding bg-white">
        <div class="container">
            <div class="content-card-premium">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        the_content();
                    endwhile;
                else :
                    echo '<p class="text-center">No content found in this section.</p>';
                endif;
                ?>
            </div>
        </div>
    </section>
</div>

<style>
    .premium-general-page {
        background: #ffffff;
    }

    .simple-hero {
        min-height: 400px;
        height: 50vh;
    }

    .content-card-premium {
        background: #ffffff;
        padding: 60px;
        border-radius: 20px;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.05);
        line-height: 1.8;
        color: #444444;
        border: 1px solid #eeeeee;
    }

    .content-card-premium h2 {
        color: #111111;
        margin: 40px 0 20px;
        font-weight: 900;
    }

    .content-card-premium p {
        margin-bottom: 20px;
    }
</style>

<?php get_footer(); ?>
