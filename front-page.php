<?php
/**
 * Front Page Template
 * 
 * Displays the homepage with hero section, services, work grid, and CTA
 */
get_header();
?>

<main class="site-main">

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <span class="label">Brand & Digital Studio &mdash; Est. 2018</span>
            <h1>We build brands that <em>move.</em></h1>
            <p>Strategy, identity and websites for companies with momentum &mdash; designed and built under one roof.</p>

            <div class="hero-actions">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn-primary">
                    <?php esc_html_e('Start a project', 'meridian'); ?>
                </a>
                <a href="#work" class="btn-outline">
                    <?php esc_html_e('View our work', 'meridian'); ?>
                </a>
            </div>

            <div class="hero-clients">
                <span>Northwind</span>
                <span>Atlas</span>
                <span>Lumen</span>
                <span>Field Notes</span>
            </div>
        </div>

        <div class="hero-image-wrapper">
            <div class="hero-image-placeholder">
                <span>1440&times;980 &middot; hero.jpg</span>
            </div>

            <div class="hero-stat-card">
                <span class="stat-number">120+</span>
                <span class="stat-text">brands shaped since 2018</span>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="home-services">
        <div class="section-header">
            <h2><?php esc_html_e('Four ways we help brands grow', 'meridian'); ?></h2>
            <span class="label">WHAT WE DO</span>
        </div>

        <div class="services-list services-list--rows">
            <div class="service-item service-item--row">
                <div class="service-copy">
                    <span class="service-number">01</span>
                    <h3><?php esc_html_e('Brand Strategy', 'meridian'); ?></h3>
                    <p><?php esc_html_e('Positioning, naming, messaging and the story that holds it together.', 'meridian'); ?></p>
                </div>
                <div class="service-image service-image--small"></div>
            </div>

            <div class="service-item service-item--row">
                <div class="service-copy">
                    <span class="service-number">02</span>
                    <h3><?php esc_html_e('Identity Design', 'meridian'); ?></h3>
                    <p><?php esc_html_e('Logo systems, type, colour and the rules that keep them consistent.', 'meridian'); ?></p>
                </div>
                <div class="service-image service-image--small"></div>
            </div>

            <div class="service-item service-item--row">
                <div class="service-copy">
                    <span class="service-number">03</span>
                    <h3><?php esc_html_e('Web Design & Build', 'meridian'); ?></h3>
                    <p><?php esc_html_e('Sites that load fast, read clearly and convert — designed and built in-house.', 'meridian'); ?></p>
                </div>
                <div class="service-image service-image--small"></div>
            </div>

            <div class="service-item service-item--row">
                <div class="service-copy">
                    <span class="service-number">04</span>
                    <h3><?php esc_html_e('Content & Motion', 'meridian'); ?></h3>
                    <p><?php esc_html_e('Art direction, photography and motion that gives the brand a pulse.', 'meridian'); ?></p>
                </div>
                <div class="service-image service-image--small"></div>
            </div>
        </div>
    </section>

    <!-- Work Section -->
    <section id="work" class="home-work">
        <div class="work-grid">
            <div class="work-item">
                <div class="work-image-placeholder">640 x 440</div>
                <div class="work-meta">
                    <h3>Northwind</h3>
                    <span>Identity &middot; Web</span>
                </div>
            </div>

            <div class="work-item">
                <div class="work-image-placeholder">640 x 440</div>
                <div class="work-meta">
                    <h3>Atlas Coffee</h3>
                    <span>Brand &middot; Packaging</span>
                </div>
            </div>

            <div class="work-item">
                <div class="work-image-placeholder">640 x 440</div>
                <div class="work-meta">
                    <h3>Lumen Health</h3>
                    <span>Strategy &middot; Web</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="home-cta">
        <h2><?php esc_html_e('Have a project in mind?', 'meridian'); ?></h2>
        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn-primary">
            <?php esc_html_e('Start a project →', 'meridian'); ?>
        </a>
    </section>

</main>

<?php get_footer(); ?>