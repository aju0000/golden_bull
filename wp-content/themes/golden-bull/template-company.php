<?php
/**
 * Template Name: Company Profile Page
 */
get_header(); ?>


<div class="company-page premium-style bg-black-industrial">

    <!-- CINEMATIC HERO -->
    <section class="premium-catalog-hero company-hero light-hero">
        <div class="container">
            <div class="hero-content">
                <span class="category-pretitle">CORPORATE PROFILE</span>
                <h1 class="hero-main-title">Excellence &<br><span>Innovation</span></h1>
                <div class="hero-divider"></div>
                <p class="hero-subtitle">Golden Bull Building Materials LLC builds upon a 25-year legacy of industry leadership in the Middle East.</p>
            </div>
        </div>
    </section>



    <!-- OUR LEGACY -->
    <section id="legacy" class="section-padding bg-black">
        <div class="container">
            <div class="ceo-grid-premium">
                <div class="ceo-visual" data-aos="fade-right">
                    <div class="ceo-image-wrap">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/banner1.png" alt="Our Legacy">
                        <div class="image-overlay-premium"></div>
                    </div>
                    <div class="ceo-badge-premium">
                        <h3>25+ Years</h3>
                        <p>OF INDUSTRY EXPERIENCE</p>
                    </div>
                </div>
                <div class="ceo-content-premium" data-aos="fade-left">
                    <span class="small-label">ESTABLISHED EXCELLENCE</span>
                    <h2 class="sub-title-premium">Our Legacy</h2>
                    <div class="intro-divider"></div>
                    <div class="ceo-message-box">
                        <p class="lead-quote">Golden Bull Building Materials LLC serves the Middle East’s growing power tools market with an unwavering commitment to quality.</p>
                    </div>
                    <p>Fortune Group of Companies is a dynamic multinational conglomerate with a diverse portfolio of businesses operating under various brands across India, Qatar, and the UAE.</p>
                    <ul class="check-list-modern-dark">
                        <li><span>✓</span> Quality in par with major tool brands</li>
                        <li><span>✓</span> Exceptional after-sales service network</li>
                        <li><span>✓</span> Widest range of tools products</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- VISION & MISSION -->
    <section id="vision-mission" class="section-padding bg-dark-industrial">
        <div class="container">
            <div class="values-grid-premium">
                <div class="value-card-premium" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/banner2.png');">
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <div class="card-line"></div>
                        <h3>Our Vision</h3>
                        <p>To be a leading multinational company recognized for excellence and innovation across multiple sectors, making a significant impact in the Middle Eastern market.</p>
                    </div>
                </div>
                <div class="value-card-premium" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/banner1.png');">
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <div class="card-line"></div>
                        <h3>Our Mission</h3>
                        <p>To design, develop, and distribute superior products that enhance productivity, efficiency, and safety. We strive to exceed expectations in every sector we serve.</p>
                    </div>
                </div>
                <div class="value-card-premium" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/hero-bg.jpg');">
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <div class="card-line"></div>
                        <h3>Core Values</h3>
                        <p>Integrity, quality, and innovation are the pillars of our success, driving us to deliver world-class solutions to our global partners.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- EXPERTISE -->
    <section id="expertise" class="section-padding bg-black">
        <div class="container">
            <div class="ceo-grid-premium reversed">
                <div class="ceo-content-premium" data-aos="fade-right">
                    <span class="small-label">INDUSTRIAL MASTERY</span>
                    <h2 class="sub-title-premium">Our Expertise</h2>
                    <div class="intro-divider"></div>
                    <p>At Golden Bull, our unwavering focus is on delivering exceptional tools and equipment, supported by a commitment to quality and innovation.</p>
                    <div class="stats-grid-simple">
                        <div class="stat-item">
                            <span class="stat-number">100%</span>
                            <span class="stat-label">Quality Assured</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">24/7</span>
                            <span class="stat-label">Service Support</span>
                        </div>
                    </div>
                    <a href="<?php echo esc_url(home_url('/equipment')); ?>" class="premium-wa-btn" style="background: var(--primary-gold); color: #000; margin-top: 40px; display: inline-flex; width: auto; padding: 15px 40px;">
                        EXPLORE CATALOG
                    </a>
                </div>
                <div class="ceo-visual" data-aos="fade-left">
                    <div class="ceo-image-wrap">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/banner2.png" alt="Expertise">
                        <div class="image-overlay-premium"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>



<?php get_footer(); ?>
