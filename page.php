<?php get_header(); ?>

<main class="inner-page-main">
    <section class="inner-page-section">
        <div class="container">

            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>

                    <article class="inner-page-content">

                        <h1 class="inner-page-title">
                            <?php the_title(); ?>
                        </h1>

                        <div class="inner-page-body">
                            <?php the_content(); ?>
                        </div>

                    </article>

                <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </section>
</main>

<?php get_footer(); ?>