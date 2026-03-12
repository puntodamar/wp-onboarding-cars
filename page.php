<?php get_header(); ?>

<section class="page-wrap">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <?php get_template_part('includes/section', 'blog-content'); ?>
    </div>
</section>

<hr>
This is from page content

<?php get_footer(); ?>