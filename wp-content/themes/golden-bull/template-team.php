<?php
/**
 * Template Name: Our Team Page
 */
get_header(); ?>

<div class="team-page premium-style">
    <!-- PREMIUM HERO -->
    <section class="premium-catalog-hero light-hero">
        <div class="container">
            <div class="hero-content">
                <span class="category-pretitle">GOLDEN BULL</span>
                <h1 class="hero-main-title">Our <span>Team</span></h1>
                <div class="hero-divider"></div>
                <p class="hero-subtitle">Meet the visionary experts driving industrial excellence at Golden Bull.</p>
            </div>
        </div>
    </section>

    <!-- CEO SECTION -->
    <section class="ceo-leadership section-padding">
        <div class="container">
            <div class="ceo-grid-premium">
                <div class="ceo-visual">
                    <div class="ceo-image-wrap">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/salim.jpeg" alt="Salim T M - CEO">
                        <div class="image-accent-teal"></div>
                    </div>
                    <div class="ceo-badge-premium">
                        <h3>SALIM T M</h3>
                        <p>CHIEF EXECUTIVE OFFICER</p>
                    </div>
                </div>
                <div class="ceo-content-premium">
                    <span class="small-label">LEADERSHIP MESSAGE</span>
                    <h2 class="sub-title-premium">A Visionary Legacy of 30+ Years</h2>
                    <div class="intro-divider"></div>
                    <div class="ceo-message-box">
                        <p class="lead-quote">"At Golden Bull, our diverse and experienced team is our greatest strength. We lead with a passion for delivering exceptional customer experiences and a relentless commitment to quality."</p>
                    </div>
                    <p>A seasoned business leader with over three decades of experience driving strategic growth and innovation, Salim T M guides Golden Bull Building Materials LLC to new heights. Under his visionary leadership, we are poised to become the definitive standard for industrial tools in the Middle East.</p>
                    <div class="ceo-signature">
                        <span>Salim T M</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TEAM STATS -->
    <section class="team-stats-premium section-padding bg-dark">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">100+</span>
                    <span class="stat-label">Professionals</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">25+</span>
                    <span class="stat-label">Senior Experts</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">12+</span>
                    <span class="stat-label">Departments</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Operations</span>
                </div>
            </div>
        </div>
    </section>

    <!-- TEAM VALUES -->
    <section class="team-values-premium section-padding bg-black">
        <div class="container">
                <div class="filter-header-wrap bg-white mb-80" style="padding: 60px 0; border-bottom: 1px solid #eee;">
                    <div class="section-header-premium text-center" style="margin-bottom: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%;">
                        <span class="small-label" style="color: var(--primary-gold); display: block; letter-spacing: 4px; font-weight: 800; font-size: 13px; text-transform: uppercase; text-align: center; margin: 0 auto 10px auto;">OUR CULTURE</span>
                        <h2 class="section-title" style="color: #111111; font-weight: 950; text-transform: uppercase; display: block; text-align: center; margin: 0 auto; width: 100%; font-size: clamp(32px, 5vw, 42px); line-height: 1.2;">Values That Drive Us</h2>
                        <div class="premium-divider" style="width: 60px; height: 4px; background: var(--primary-gold); margin: 20px auto 0 auto;"></div>
                    </div>
                </div>
            
            <div class="values-grid-premium">
                <div class="value-card-premium" style="background-image: url('https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&q=80&w=800');">
                    <div class="card-overlay"></div>
                    <div class="card-content text-center">
                        <h3>Collaboration</h3>
                        <div class="card-line mx-auto"></div>
                        <p>United by a shared vision and seamless teamwork across every industrial department.</p>
                    </div>
                </div>
                
                <div class="value-card-premium" style="background-image: url('https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&q=80&w=800');">
                    <div class="card-overlay"></div>
                    <div class="card-content text-center">
                        <h3>Innovation</h3>
                        <div class="card-line mx-auto"></div>
                        <p>Driving continuous learning and revolutionary advancements in tool technology.</p>
                    </div>
                </div>
                
                <div class="value-card-premium" style="background-image: url('https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&q=80&w=800');">
                    <div class="card-overlay"></div>
                    <div class="card-content text-center">
                        <h3>Excellence</h3>
                        <div class="card-line mx-auto"></div>
                        <p>Unwavering commitment to world-class precision and industrial quality standards.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>



<?php get_footer(); ?>
