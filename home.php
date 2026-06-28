<?php get_header(); ?>

<main class="site-main">
    <div class="journal-header" id="all">
        <h1>Journal</h1>
        <ul class="category-filter">
            <li><a href="#all" class="active">All</a></li>
            <li><a href="#strategy">Strategy</a></li>
            <li><a href="#process">Process</a></li>
            <li><a href="#build">Build</a></li>
            <li><a href="#craft">Craft</a></li>
        </ul>
    </div>

    <section class="featured-post" id="strategy">
        <div class="featured-image-placeholder">
            <span>760 x 460 featured.jpg</span>
        </div>
        <div class="featured-content">
            <span class="label">FEATURED &bull; STRATEGY</span>
            <h2>The case for slower brands</h2>
            <p>Why the brands that endure are rarely the ones in the biggest hurry — and how to build for the long game.</p>
            <div class="post-meta">MAY 2026 &bull; 6 MIN READ</div>
        </div>
    </section>

    <section class="journal-grid">
        <div class="journal-card journal-card--preview" id="strategy">
            <div class="journal-image-placeholder"></div>
            <div>
                <span class="label">STRATEGY</span>
                <h3>The case for slower brands</h3>
                <div class="post-meta">May 2026 &bull; 6 min</div>
            </div>
        </div>

        <div class="journal-card" id="process">
            <div class="journal-image-placeholder"></div>
            <span class="label">PROCESS</span>
            <h3>Design systems that actually scale</h3>
            <div class="post-meta">Apr 2026 &bull; 9 min</div>
        </div>

        <div class="journal-card" id="build">
            <div class="journal-image-placeholder"></div>
            <span class="label">BUILD</span>
            <h3>What we learned shipping 40 sites</h3>
            <div class="post-meta">Mar 2026 &bull; 5 min</div>
        </div>

        <div class="journal-card" id="craft">
            <div class="journal-image-placeholder"></div>
            <span class="label">CRAFT</span>
            <h3>Minimal craft notes and process stories</h3>
            <div class="post-meta">Jun 2026 &bull; 4 min</div>
        </div>
    </section>
</main>

<?php get_footer(); ?>