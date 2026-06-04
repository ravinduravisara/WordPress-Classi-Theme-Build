<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-overlay"></div>

    <div class="container cta-content">
        <span class="section-small-title light-title">A Call To Action</span>
        <h2>Get Your Free Estimate Today!</h2>
        <a href="#contact" class="hero-btn green-btn">Get Started</a>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer">
    <div class="container footer-wrapper">

        <div class="footer-about">
            <div class="footer-logo">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo/logo.webp'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                </a>
            </div>
        </div>

        <div class="footer-column">
            <h3>Quick Links</h3>

            <?php
            wp_nav_menu(array(
                'theme_location' => 'footer_menu',
                'container' => false,
                'menu_class' => 'footer-menu',
                'fallback_cb' => false,
            ));
            ?>
        </div>

        <div class="footer-column">
            <h3>Services</h3>
            <ul class="footer-menu">
                <li><a href="#services">Tree Removal</a></li>
                <li><a href="#services">Tree Trimming and Pruning</a></li>
                <li><a href="#services">Stump Grinding</a></li>
                <li><a href="#services">Tree Emergency Response Services</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Contact Us</h3>
            <ul class="footer-menu">
                <li><a href="tel:7167140220">(716) 714-0220</a></li>
                <li><a href="mailto:sales@treeservicesbuffalony.com">sales@treeservicesbuffalony.com</a></li>
                <li>Buffalo, NY</li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
    <p>
    &copy; <?php echo date('Y'); ?>
    <a href="https://treeservicesbuffalony.com/" target="_blank" rel="noopener">
        Tree Services Buffalo NY
    </a>.
    All rights reserved.
</p>
    </div>
    <!-- Floating Chatbot -->
<div class="chatbot-widget">

    <button class="chatbot-toggle" id="chatbotToggle" aria-label="Open Chat">
        💬
    </button>

    <div class="chatbot-box" id="chatbotBox">

        <div class="chatbot-header">
            <div class="chatbot-avatar">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/chatbot/chat-avatar.webp'); ?>" alt="Chat Agent">
            </div>

            <h3>Have a question?</h3>

            <button class="chatbot-close" id="chatbotClose" aria-label="Close Chat">
                ×
            </button>
        </div>

        <div class="chatbot-body">

            <div class="chatbot-message-row">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/chatbot/chat-avatar.webp'); ?>" alt="Chat Agent">
                <div class="chatbot-message">
                    Enter your question below and a representative will get right back to you.
                </div>
            </div>

            <form class="chatbot-form" id="chatbotForm">

                <input type="text" id="chatName" placeholder="Name" required>

                <input type="tel" id="chatPhone" placeholder="Phone" required>

                <textarea id="chatMessage" placeholder="I want to know more" required></textarea>

                <label class="chatbot-consent">
                    <input type="checkbox" checked>
                    <span>
                        By submitting you agree to receive SMS or e-mails for the provided channel. Rates may be applied.
                    </span>
                </label>

                <button type="submit" class="chatbot-send">
                    Send <span>➤</span>
                </button>

            </form>

        </div>

        <div class="chatbot-footer">
            Powered by <span>KD Associates</span>
        </div>

    </div>

</div>
</footer>


<?php wp_footer(); ?>
</body>
</html>