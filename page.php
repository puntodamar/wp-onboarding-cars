<?php get_header(); ?>

<section class="page-wrap">
    <div class="container">

        <h1><?php the_title(); ?></h1>
        <?php get_template_part('includes/section', 'content'); ?>
    </div>
</section>
<hr>
<p class="text-center">This is from page content</p>
<?php get_footer(); ?>
