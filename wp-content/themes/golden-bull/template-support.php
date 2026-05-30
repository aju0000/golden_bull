<?php
/**
 * Template Name: Support Page
 */
get_header(); ?>

<div class="support-page premium-style">
    <!-- PREMIUM HERO -->
    
    <section class="premium-catalog-hero light-hero">
        <div class="container">
            <div class="hero-content">
                <span class="category-pretitle">GOLDEN BULL</span>
                <h1 class="hero-main-title">Support <span>Hub</span></h1>
                <div class="hero-divider"></div>
    </section>

    <!-- SUPPORT HUB -->
    <section class="support-hub section-padding">
        <div class="container">
                <div class="filter-header-wrap bg-white mb-80" style="padding: 60px 0; border-bottom: 1px solid #eee;">
                    <div class="section-header-premium text-center" style="margin-bottom: 0;">
                        <span class="small-label" style="color: #888;">SERVICE ECOSYSTEM</span>
                        <h2 class="section-title" style="color: #000; font-weight: 950; text-transform: uppercase;">Support Hub</h2>
                        <div class="premium-divider mx-auto" style="width: 60px; height: 4px; background: var(--primary-gold); margin-top: 20px;"></div>
                    </div>
                </div>

            <div class="hub-grid-premium">
                <div class="hub-item-new"
                    style="background-image: url('https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&q=80&w=800');">
                    <div class="hub-item-overlay"></div>
                    <div class="hub-item-content">
                        <h3>Manuals & Warranty</h3>
                        <p>Access detailed technical specifications and manage your equipment coverage.</p>
                        <a href="#" class="premium-btn-outline">DOWNLOAD CENTER</a>
                    </div>
                </div>

                <div class="hub-item-new"
                    style="background-image: url('https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&q=80&w=800');">
                    <div class="hub-item-overlay"></div>
                    <div class="hub-item-content">
                        <h3>Technical Service</h3>
                        <p>Connect with expert technicians for precision repairs and maintenance visits.</p>
                        <a href="#" class="premium-btn-outline">BOOK A SERVICE</a>
                    </div>
                </div>

                <div class="hub-item-new highlight-emergency"
                    style="background-image: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&q=80&w=800');">
                    <div class="hub-item-overlay-emergency"></div>
                    <div class="hub-item-content">
                        <h3>Emergency Contact</h3>
                        <p>Critical failure? Our rapid response team is available 24/7 for your operation.</p>
                        <a href="tel:+" class="premium-btn-red">CALL EXPERTS NOW</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION (PREMIUM CONSISTENCY) -->
    <section class="about-faq-premium section-padding bg-black">
        <div class="container">
                <div class="filter-header-wrap bg-white mb-80" style="padding: 60px 0; border-bottom: 1px solid #eee;">
                    <div class="section-header-premium text-center" style="margin-bottom: 0;">
                        <span class="small-label" style="color: #888;">KNOWLEDGE BASE</span>
                        <h2 class="section-title" style="color: #000; font-weight: 950; text-transform: uppercase;">Common Support Queries</h2>
                        <div class="premium-divider mx-auto" style="width: 60px; height: 4px; background: var(--primary-gold); margin-top: 20px;"></div>
                    </div>
                </div>
            <div class="faq-grid-premium">
                <div class="faq-card-premium">
                    <div class="faq-number">01</div>
                    <div class="faq-content">
                        <h3>How do I register my product for warranty?</h3>
                        <p>Provide your serial number through our portal within 30 days of purchase for full
                            professional coverage and priority support.</p>
                    </div>
                    <div class="faq-accent"></div>
                </div>
                <div class="faq-card-premium">
                    <div class="faq-number">02</div>
                    <div class="faq-content">
                        <h3>Where can I find replacement parts?</h3>
                        <p>Genuine Golden Bull parts are available via our authorized centers and our global logistics
                            network for guaranteed compatibility.</p>
                    </div>
                    <div class="faq-accent"></div>
                </div>
                <div class="faq-card-premium">
                    <div class="faq-number">03</div>
                    <div class="faq-content">
                        <h3>Do you offer on-site training?</h3>
                        <p>Yes, our industrial safety specialists offer on-site operational training for all heavy-duty
                            machinery to ensure safe and efficient use.</p>
                    </div>
                    <div class="faq-accent"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA BANNER -->
    <section class="support-cta-banner section-padding"
        style="background-image: url('https://images.unsplash.com/photo-1540202403-b7bad6445981?auto=format&fit=crop&q=80&w=1920');">
        <div class="banner-overlay"></div>
        <div class="container">
            <div class="cta-content-premium text-center">
                <h2>Still Need Technical Advice?</h2>
                <p>Our engineering support team is ready to analyze your project requirements.</p>
                <a href="<?php echo site_url('/contact'); ?>" class="premium-cta-link">CONNECT WITH AN ENGINEER
                    &rarr;</a>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>