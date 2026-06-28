<?php get_header(); ?>

<main class="site-main article-page">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <header class="article-header">
            <span class="label">STRATEGY &bull; MAY 2026 &bull; 6 MIN READ</span>
            <h1><?php the_title(); ?></h1>
            <p class="author">By <?php the_author(); ?> — <?php echo esc_html(get_post_meta(get_the_ID(), 'author_title', true) ?: 'Strategy Lead'); ?></p>
        </header>

        <div class="article-lead">
            <div class="article-hero-image">
                <div class="hero-image-placeholder">
                    <span>1240 x 540 article-hero.jpg</span>
                </div>
            </div>
        </div>

        <article class="article-content">
            <?php the_content(); ?>
            <blockquote class="pull-quote">
                "The brands that endure are rarely the ones in the biggest hurry."
            </blockquote>
        </article>

    <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>