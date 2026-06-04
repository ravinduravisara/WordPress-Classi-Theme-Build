<?php get_header(); ?>

<main>

    <!-- Hero Section -->
    <section class="hero" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero/hero.webp'); ?>');">
        <div class="hero-overlay"></div>

        <div class="container hero-content">
            <h1>Expert Tree Service in Buffalo, NY: Safe, Reliable, Local</h1>

            <div class="hero-buttons">
    <a href="#services" class="hero-btn green-btn">Our Services</a>
    <a href="tel:+123456789" class="hero-btn green-btn">Call Us Now</a>
</div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container about-wrapper">

            <div class="about-content">
                <span class="section-small-title">About Us</span>

                <h2>Why We’re Buffalo’s Top Choice for Tree Services</h2>

                <p>
                    <strong>Tree Services Buffalo</strong> is a leading provider of tree services in Buffalo, NY,
                    offering professional, dependable, and affordable solutions.
                </p>

                <p>
                    We assist homeowners and property managers in maintaining the safety, health, and aesthetics
                    of landscapes through safe removal of trees, professional pruning, and emergency storm cleanups.
                </p>

                <p class="about-highlight">
                    Experience the perfect balance of safety and beauty with Buffalo’s trusted tree care specialists!
                </p>
            </div>

            <div class="about-images">
                <img 
                    class="about-img about-img-small"
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/about/about2.webp'); ?>"
                    alt="Tree service worker"
                >

                <img 
                    class="about-img about-img-large"
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/about/about1.webp'); ?>"
                    alt="Tree cutting service"
                >
            </div>

        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">

            <div class="section-heading">
                <span class="section-small-title">Our Services</span>
                <h2>Our Buffalo, NY, Tree Services</h2>
            </div>

            <div class="services-grid">

                <div class="service-card">
                    <img 
                        class="service-img"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/service1.webp'); ?>"
                        alt="Tree Removal"
                    >

                    <h3>Tree Removal</h3>
                    <p>
                        Safe and efficient tree removal services for hazardous,
                        unwanted, or damaged trees around your property.
                    </p>
                </div>

                <div class="service-card">
                    <img 
                        class="service-img"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/service2.webp'); ?>"
                        alt="Tree Trimming and Pruning"
                    >

                    <h3>Tree Trimming and Pruning</h3>
                    <p>
                        Professional trimming and pruning to improve tree health,
                        appearance, and safety.
                    </p>
                </div>

                <div class="service-card">
                    <img 
                        class="service-img"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/service3.webp'); ?>"
                        alt="Stump Grinding"
                    >

                    <h3>Stump Grinding</h3>
                    <p>
                        Remove leftover stumps and make your outdoor space clean,
                        safe, and easier to maintain.
                    </p>
                </div>

                <div class="service-card">
                    <img 
                        class="service-img"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/service4.webp'); ?>"
                        alt="Tree Emergency Response Services"
                    >

                    <h3>Tree Emergency Response Services</h3>
                    <p>
                        Fast response for storm damage, fallen branches,
                        and dangerous tree situations.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-section">
        <div class="container why-wrapper">

            <div class="why-content">
                <span class="section-small-title light-title">Why Choose Us</span>

                <h2>Why Pick Tree Services Buffalo, NY?</h2>

                <div class="why-item">
                    <span class="why-icon">*</span>
                    <div>
                        <h3>Local Knowledge</h3>
                        <p>We are familiar with Buffalo’s neighborhoods, trees, and climate.</p>
                    </div>
                </div>

                <div class="why-item">
                    <span class="why-icon">*</span>
                    <div>
                        <h3>Licensed &amp; Insured</h3>
                        <p>Complete home safety and your peace of mind.</p>
                    </div>
                </div>

                <div class="why-item">
                    <span class="why-icon">*</span>
                    <div>
                        <h3>Transparent Pricing</h3>
                        <p>Accurate projections without unexpected costs.</p>
                    </div>
                </div>

                <div class="why-item">
                    <span class="why-icon">*</span>
                    <div>
                        <h3>Clean Worksites</h3>
                        <p>We take care of your property and leave it in a better state than when we arrived.</p>
                    </div>
                </div>
            </div>

            <div class="why-image-box">
                <img 
                    class="why-img"
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/why-choose-us/why.webp'); ?>"
                    alt="Tree service expert"
                >
            </div>

        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">

            <div class="section-heading">
                <span class="section-small-title">Contact</span>
                <h2>Got Any Questions on Mind?</h2>
                <p>We're Just a Call or Click Away!</p>
            </div>

            <div class="contact-cards">

                <div class="contact-card">
    <div class="contact-icon">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/icons/phone.svg'); ?>" alt="Phone">
    </div>
    <h3>Make a Call</h3>
    <p>
        <a href="tel:7167140220">(716) 714-0220</a>
    </p>
</div>

<div class="contact-card">
    <div class="contact-icon">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/icons/envelope.svg'); ?>" alt="Email">
    </div>
    <h3>Email Us</h3>
    <p>
        <a href="mailto:sales@treeservicesbuffalony.com">
            sales@treeservicesbuffalony.com
        </a>
    </p>
</div>

<div class="contact-card">
    <div class="contact-icon">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/icons/location-dot.svg'); ?>" alt="Location">
    </div>
    <h3>Visit a Office</h3>
    <p>Buffalo, NY</p>
</div>
            </div>

        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-form-section">
        <div class="container">

            <form class="contact-form" action="#" method="post">

                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name <span>*</span></label>
                        <input type="text" id="first_name" name="first_name" placeholder="First Name">
                    </div>

                    <div class="form-group">
                        <label for="last_name">Last Name <span>*</span></label>
                        <input type="text" id="last_name" name="last_name" placeholder="Last Name">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group phone-form-group">
                        <label for="phone">Phone</label>

                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            class="phone-field" 
                            placeholder="Phone"
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span>*</span></label>

                        <div class="input-icon-wrap">
                            <span class="input-icon">✉</span>
                            <input type="email" id="email" name="email" placeholder="Email">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="postal_code">Postal code</label>
                    <input type="text" id="postal_code" name="postal_code" placeholder="Postal Code">
                </div>

                <div class="form-group">
                    <label for="message">Additional Information</label>
                    <textarea id="message" name="message" placeholder="Message"></textarea>
                </div>

                <div class="form-checkbox">
                    <input type="checkbox" id="marketing_consent" name="marketing_consent">
                    <label for="marketing_consent">
                        I consent to receive marketing text message from Tree Services Buffalo Ny at the phone
                        number provided. Frequency may vary. Message &amp; data rates may apply.
                        Text HELP for assistance, reply STOP to opt out.
                    </label>
                </div>

                <div class="form-checkbox">
                    <input type="checkbox" id="non_marketing_consent" name="non_marketing_consent">
                    <label for="non_marketing_consent">
                        I consent to receive non-marketing text messages from Tree Services Buffalo Ny about
                        my order updates, appointment reminders etc. Message &amp; data rates may apply.
                    </label>
                </div>

                <div id="consentTermsMessage" class="consent-terms-message" hidden>
                    Please accept the terms and conditions
                </div>

                <button type="submit" class="form-submit-btn">
                    Submit
                </button>

                <div class="form-links">
                    <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Privacy Policy</a>
                    <span>|</span>
                    <a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>">Terms of Service</a>
                </div>

            </form>

        </div>
    </section>

</main>

<?php get_footer(); ?>