<?php
/* Template Name: Blog */
?>

<?php get_header(); ?>

<!-- Breadcrumbs -->
<div class="breadcrumbs overlay">
    <div class="container">
        <div class="bread-inner">
            <div class="row">
                <div class="col-12">
                    <h2>Blog</h2>
                    <ul class="bread-list">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                        <li><i class="icofont-simple-right"></i></li>
                        <li class="active">Blog</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<!-- Start Blog Area -->
<section class="blog section" id="blog">
    <div class="container">

        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2><?php the_title(); ?></h2>
                    

                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/section-img.png" alt="Section Image">
                     
                </div>
            </div>
        </div>

        <div class="row">
            <?php
            $args = array(
                'post_type'      => array('doctors',),
                'orderby'        => 'date',
                'order'          => 'DESC',
                'posts_per_page' => -1,
            );
            
            $the_query = new WP_Query($args);

            if ($the_query->have_posts()) :
                while ($the_query->have_posts()) :
                    $the_query->the_post();
            ?>
            <div class="col-lg-4 col-md-6 col-12">
                <!-- Single Blog -->
                <div class="single-news">
                    <div class="news-head">
                        <?php the_post_thumbnail('full'); ?>
                    </div>
                    <div class="news-body">
                        <div class="news-content">
                            <div class="date"><?php echo get_the_date(); ?></div>
                            <h2>
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <p class="text">
                                <?php echo esc_html(wp_trim_words(get_the_excerpt(), 10, '...')); ?>
                                <a href="<?php the_permalink(); ?>">Read More...</a>    
                            </p>
                        </div>
                    </div>
                </div>
                <!-- End Single Blog -->
            </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>No posts found.</p>';
            endif;
            ?>
        </div>
    </div>
</section>
<!-- End Blog Area -->

<?php get_footer();?>