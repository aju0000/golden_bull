<?php
/**
 * Template Name: Contact Page
 */
get_header(); ?>

<div class="contact-page premium-style">
    <!-- PREMIUM HERO -->
    </section>

    <!-- CONTACT MAIN GRID -->
    <section class="contact-main section-padding">
        <div class="container">
            <div class="contact-grid-premium">
                <!-- INFO SIDE -->
                <div class="contact-details-premium">
                    <div class="section-label">GET IN TOUCH</div>
                    <h2 class="sub-title-premium">Industrial Expertise<br>At Your Service</h2>
                    <div class="intro-divider"></div>
                    <p class="lead-text">Golden Bull is more than a supplier—we are your strategic partner in the UAE
                        industrial landscape.</p>

                    <div class="details-list-premium">
                        <div class="detail-item">
                            <div class="item-icon">📍</div>
                            <div class="item-text">
                                <strong>Headquarters</strong>
                                <p>Golden Bull Building Materials LLC<br>Dubai Industrial City, Phase 2, UAE</p>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="item-icon">📞</div>
                            <div class="item-text">
                                <strong>Technical Support</strong>
                                <p>+971 (0) 4 XXX XXXX<br>+971 (0) 5 XXXXXXX</p>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="item-icon">✉️</div>
                            <div class="item-text">
                                <strong>Email Enquiries</strong>
                                <p>sales@goldenbull.ae<br>technical@goldenbull.ae</p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-visual-premium"
                        style="background-image: url('https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&q=80&w=800');">
                        <div class="visual-overlay"></div>
                        <div class="visual-content">
                            <span>24/7 TECHNICAL ASSISTANCE</span>
                        </div>
                    </div>
                </div>

                <!-- FORM SIDE -->
                <div class="contact-form-side">
                    <div class="form-premium-card">
                        <div class="form-header-premium">
                            <h3>SEND ENQUIRY</h3>
                            <p>Submit your requirements for a priority technical response.</p>
                        </div>
                        <form action="#" class="premium-form-wrap">
                            <div class="form-row-2">
                                <div class="form-input-group">
                                    <label>Full Name</label>
                                    <input type="text" placeholder="John Doe" required>
                                </div>
                                <div class="form-input-group">
                                    <label>Email Address</label>
                                    <input type="email" placeholder="john@company.com" required>
                                </div>
                            </div>
                            <div class="form-input-group">
                                <label>Company / Organization</label>
                                <input type="text" placeholder="Enter company name">
                            </div>
                            <div class="form-input-group">
                                <label>Inquiry Type</label>
                                <select required>
                                    <option value="" disabled selected>Select Category</option>
                                    <option>Bulk Project Quotation</option>
                                    <option>Technical Product Support</option>
                                    <option>Maintenance & Spare Parts</option>
                                    <option>Become a Distributor</option>
                                </select>
                            </div>
                            <div class="form-input-group">
                                <label>Message / Requirements</label>
                                <textarea rows="5" placeholder="How can we help your project?"></textarea>
                            </div>
                            <button type="submit" class="submit-btn-premium">
                                <span>INITIALIZE REQUEST</span>
                                <span class="btn-arrow">&rarr;</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FULL WIDTH MAP -->
    <section class="map-section-premium">
        <div class="map-wrapper">
            <div class="floating-address-card">
                <span class="live-status">OFFICE IS OPEN</span>
                <h3>Visit our Showroom</h3>
                <p>DIC Phase 2, Golden Bull Bldg,<br>Dubai, United Arab Emirates</p>
                <div class="address-footer">
                    <a href="#" class="directions-btn">GET DIRECTIONS</a>
                    <span class="distance">8km from DIC Entrance</span>
                </div>
            </div>
            <div class="map-placeholder-premium">
                <div class="map-grid-overlay"></div>
                <div class="map-interaction-prompt">CLICK TO ACTIVATE INTERACTIVE MAP</div>
            </div>
        </div>
    </section>
</div>



<?php get_footer(); ?>