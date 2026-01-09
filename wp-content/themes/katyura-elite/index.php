<?php
/**
 * The main template file
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

get_template_part('templates/header');
?>

<!-- Page Content -->
<main class="main-content">
    <div class="container">
        <div class="content-area">

            <?php if (have_posts()): ?>

                <?php while (have_posts()):
                    the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                        <?php if (has_post_thumbnail()): ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('large'); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <header class="entry-header">
                            <h2 class="entry-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <div class="entry-meta">
                                <span class="posted-on">
                                    <?php echo get_the_date(); ?>
                                </span>
                                <span class="byline">
                                    <?php _e('by', 'katyura-elite'); ?>
                                    <?php the_author(); ?>
                                </span>
                            </div>
                        </header>

                        <div class="entry-content">
                            <?php the_excerpt(); ?>
                            <a href="<?php the_permalink(); ?>" class="btn btn-text">
                                <?php _e('Read More', 'katyura-elite'); ?>
                            </a>
                        </div>

                    </article>

                <?php endwhile; ?>

                <?php katyura_elite_pagination(); ?>

            <?php else: ?>

                <div class="no-results">
                    <h2>
                        <?php _e('Nothing Found', 'katyura-elite'); ?>
                    </h2>
                    <p>
                        <?php _e('Sorry, no posts matched your criteria.', 'katyura-elite'); ?>
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </div>
</main>

<?php
get_template_part('templates/footer');
