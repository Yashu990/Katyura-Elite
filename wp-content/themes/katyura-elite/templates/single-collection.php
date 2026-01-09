<?php
/**
 * Single Collection Template
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

get_template_part( 'templates/header' );

while ( have_posts() ) : the_post();
    $price = get_post_meta( get_the_ID(), '_collection_price', true );
    $limited = get_post_meta( get_the_ID(), '_collection_limited_edition', true );
    $availability = katyura_elite_get_collection_availability();
    $terms = get_the_terms( get_the_ID(), 'collection_category' );
    ?>
    
    <!-- Breadcrumbs -->
    <?php katyura_elite_breadcrumbs(); ?>
    
    <!-- Single Collection -->
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-collection-article' ); ?>>
        
        <!-- Collection Header -->
        <section class="collection-header section">
            <div class="container">
                <div class="collection-header-grid">
                    
                    <!-- Collection Image -->
                    <div class="collection-image-section" data-aos="fade-right">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="collection-main-image">
                                <?php the_post_thumbnail( 'katyura-collection', array( 'class' => 'collection-img' ) ); ?>
                                <?php echo katyura_elite_get_collection_badge(); ?>
                            </div>
                        <?php else : ?>
                            <div class="collection-main-image" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); height: 600px;"></div>
                        <?php endif; ?>
                        
                        <!-- Additional images gallery (if available) -->
                        <?php
                        // You can add gallery here using ACF or custom fields
                        ?>
                    </div>
                    
                    <!-- Collection Info -->
                    <div class="collection-info-section" data-aos="fade-left">
                        
                        <?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
                            <span class="collection-category-label">
                                <?php echo esc_html( $terms[0]->name ); ?> <?php _e( 'Collection', 'katyura-elite' ); ?>
                            </span>
                        <?php endif; ?>
                        
                        <h1 class="collection-title"><?php the_title(); ?></h1>
                        
                        <div class="collection-meta-info">
                            <?php if ( $price ) : ?>
                                <div class="meta-item">
                                    <span class="meta-label"><?php _e( 'Price:', 'katyura-elite' ); ?></span>
                                    <span class="meta-value price"><?php echo esc_html( $price ); ?></span>
                                </div>
                            <?php else : ?>
                                <div class="meta-item">
                                    <span class="meta-label"><?php _e( 'Price:', 'katyura-elite' ); ?></span>
                                    <span class="meta-value"><?php _e( 'Available upon request', 'katyura-elite' ); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="meta-item">
                                <span class="meta-label"><?php _e( 'Availability:', 'katyura-elite' ); ?></span>
                                <span class="meta-value availability"><?php echo esc_html( $availability ); ?></span>
                            </div>
                            
                            <?php if ( $limited ) : ?>
                                <div class="meta-item">
                                    <span class="meta-label"><?php _e( 'Edition:', 'katyura-elite' ); ?></span>
                                    <span class="meta-value limited"><?php _e( 'Limited Edition', 'katyura-elite' ); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="collection-description">
                            <?php the_content(); ?>
                        </div>
                        
                        <div class="collection-features">
                            <h3><?php _e( 'Features:', 'katyura-elite' ); ?></h3>
                            <ul>
                                <li><i class="fas fa-check"></i> <?php _e( 'Handcrafted by master artisans', 'katyura-elite' ); ?></li>
                                <li><i class="fas fa-check"></i> <?php _e( 'Premium luxury fabrics', 'katyura-elite' ); ?></li>
                                <li><i class="fas fa-check"></i> <?php _e( 'Custom fit available', 'katyura-elite' ); ?></li>
                                <li><i class="fas fa-check"></i> <?php _e( 'Bespoke alterations included', 'katyura-elite' ); ?></li>
                            </ul>
                        </div>
                        
                        <div class="collection-actions">
                            <a href="<?php echo esc_url( home_url( '/bespoke' ) ); ?>" class="btn btn-primary">
                                <i class="fas fa-calendar"></i> <?php _e( 'Request Private Consultation', 'katyura-elite' ); ?>
                            </a>
                            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-secondary">
                                <i class="fas fa-envelope"></i> <?php _e( 'Contact Us', 'katyura-elite' ); ?>
                            </a>
                        </div>
                        
                        <div class="collection-share">
                            <span><?php _e( 'Share:', 'katyura-elite' ); ?></span>
                            <div class="share-buttons">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( get_permalink() ); ?>" target="_blank" class="share-btn">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="https://pinterest.com/pin/create/button/?url=<?php echo urlencode( get_permalink() ); ?>&media=<?php echo urlencode( get_the_post_thumbnail_url() ); ?>&description=<?php echo urlencode( get_the_title() ); ?>" target="_blank" class="share-btn">
                                    <i class="fab fa-pinterest"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode( get_permalink() ); ?>&text=<?php echo urlencode( get_the_title() ); ?>" target="_blank" class="share-btn">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </div>
                        </div>
                        
                    </div>
                    
                </div>
            </div>
        </section>
        
        <!-- Related Collections -->
        <?php
        if ( $terms && ! is_wp_error( $terms ) ) :
            $related_args = array(
                'post_type'      => 'collection',
                'posts_per_page' => 4,
                'post__not_in'   => array( get_the_ID() ),
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'collection_category',
                        'field'    => 'term_id',
                        'terms'    => $terms[0]->term_id,
                    ),
                ),
            );
            
            $related_query = new WP_Query( $related_args );
            
            if ( $related_query->have_posts() ) :
                ?>
                <section class="related-collections section">
                    <div class="container">
                        <div class="section-header" data-aos="fade-up">
                            <h2 class="section-title"><?php _e( 'Related Collections', 'katyura-elite' ); ?></h2>
                            <p class="section-subtitle"><?php _e( 'You May Also Like', 'katyura-elite' ); ?></p>
                        </div>
                        
                        <div class="featured-grid">
                            <?php
                            $delay = 100;
                            while ( $related_query->have_posts() ) : $related_query->the_post();
                                ?>
                                <div class="featured-item" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( $delay ); ?>">
                                    <div class="featured-image-wrapper">
                                        <?php if ( has_post_thumbnail() ) : ?>
                                            <div class="featured-image" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( null, 'katyura-collection' ) ); ?>');"></div>
                                        <?php else : ?>
                                            <div class="featured-image" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);"></div>
                                        <?php endif; ?>
                                        <?php echo katyura_elite_get_collection_badge(); ?>
                                    </div>
                                    <div class="featured-info">
                                        <h3 class="featured-title"><?php the_title(); ?></h3>
                                        <?php echo katyura_elite_get_collection_categories(); ?>
                                        <div class="featured-actions">
                                            <a href="<?php the_permalink(); ?>" class="btn btn-text"><?php _e( 'View Details', 'katyura-elite' ); ?></a>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                $delay += 100;
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </div>
                </section>
                <?php
            endif;
        endif;
        ?>
        
    </article>
    
    <?php
endwhile;

get_template_part( 'templates/footer' );
