<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Emmanuel_Portfolio
 */

get_header();
?>

<div class="site-content">
    
    <?php if ( is_home() && ! is_paged() ) : ?>
    <!-- Hero Section -->
    <section class="hero-section">
        <h2>🚀 Développeur Web en Reconversion</h2>
        <p class="lead">
            Bienvenue sur mon portfolio où je partage mes projets et mon parcours en développement web
        </p>
    </section>
    <?php endif; ?>

    <main id="primary" class="site-main">

        <?php if ( have_posts() ) : ?>

            <div class="articles-grid">
                <?php
                /* Start the Loop */
                while ( have_posts() ) :
                    the_post();
                    ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('article-card'); ?>>
                        
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="post-thumbnail">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="entry-content">
                            <div class="entry-meta">
                                <span class="posted-on">📅 <?php echo get_the_date(); ?></span>
                                <span class="byline">✍️ <?php the_author(); ?></span>
                            </div>
                            
                            <header class="entry-header">
                                <?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
                            </header>
                            
                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <a href="<?php echo esc_url( get_permalink() ); ?>" class="read-more">
                                Lire la suite →
                            </a>
                        </div>
                    </article>

                <?php endwhile; ?>
            </div>

            <?php
            the_posts_navigation();

        else :
            ?>
            <div class="hero-section">
                <h2>Aucun article pour le moment</h2>
                <p class="lead">Revenez bientôt pour découvrir mes projets !</p>
            </div>
            <?php
        endif;
        ?>

    </main>

</div>

<?php
get_footer();