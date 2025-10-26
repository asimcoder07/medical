<?php get_header(); ?>



<!-- Breadcrumbs -->
<div class="breadcrumbs overlay">
    <div class="container">
        <div class="bread-inner">
            <div class="row">
                <div class="col-12">
                    <h2><?php the_title(); ?></h2>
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
<?php the_title(); ?>
<?php the_content(); ?>


<?php comments_template(); ?>


<?php get_footer(); ?>