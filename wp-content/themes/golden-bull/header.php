<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <header class="site-header">
        <div class="header-left">
            <div class="site-branding">
                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                    <?php if (has_custom_logo()) {
                        the_custom_logo();
                    } else { ?>
                        <h1 class="site-title" style="color:#000;">GOLDEN BULL</h1>
                    <?php } ?>
                </a>
            </div>
        </div>
        <div class="header-right">
            <div class="top-bar">
                <div class="top-bar-content">
                    <div class="header-search">
                        <form role="search" method="get" class="search-form"
                            action="<?php echo esc_url(home_url('/')); ?>">
                            <input type="search" class="search-field" placeholder="Search..."
                                value="<?php echo get_search_query(); ?>" name="s" />
                            <button type="submit" class="search-submit">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </button>
                        </form>
                    </div>
                    <div class="header-lang">
                        <span class="lang-icon">EN</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bottom-bar">
                <nav class="main-navigation">
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">HOME</a></li>
                        <li><a href="<?php echo esc_url(home_url('/about-us')); ?>">ABOUT</a></li>
                        <li><a href="<?php echo esc_url(home_url('/our-team')); ?>">OUR TEAM</a></li>
                        <li class="menu-item-has-children mega-menu">
                            <a href="<?php echo esc_url(get_post_type_archive_link('equipment')); ?>">PRODUCT</a>
                            <div class="sub-menu-wrap">
                                <ul class="sub-menu">
                                    <?php
                                    $categories = get_terms(array('taxonomy' => 'equipment_category', 'hide_empty' => false));
                                    if (!empty($categories) && !is_wp_error($categories)) {
                                        foreach ($categories as $cat) {
                                            $icon = get_field('category_icon', $cat);
                                            echo '<li><a href="' . esc_url(get_term_link($cat)) . '">';
                                            if ($icon) {
                                                echo '<img src="' . esc_url($icon) . '" alt="' . esc_attr($cat->name) . '" class="cat-menu-icon">';
                                            } else {
                                                echo '<div class="cat-menu-icon-placeholder">🔧</div>';
                                            }
                                            echo '<span class="cat-menu-name">' . esc_html($cat->name) . '</span>';
                                            echo '</a></li>';
                                        }
                                    }
                                    ?>
                                </ul>
                            </div>
                        </li>
                        <li><a href="<?php echo esc_url(home_url('/support')); ?>">SUPPORT</a></li>
                        <li><a href="#">SERVICES</a></li>
                        <li><a href="<?php echo esc_url(home_url('/contact-us')); ?>">CONTACT</a></li>
                    </ul>
                </nav>
            </div>
        </div>
        <button class="mobile-menu-toggle" aria-label="Toggle navigation">
            <span class="hamburger-bar line-1"></span>
            <span class="hamburger-bar line-2"></span>
            <span class="hamburger-bar line-3"></span>
        </button>
    </header>
    <main class="site-main">