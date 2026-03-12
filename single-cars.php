<?php get_header(); ?>

    <section class="page-wrap">
        <div class="container">

            <?php if(have_posts()): while(have_posts()): the_post(); ?>
                <?php get_template_part('includes/section', 'cars'); ?>
            <?php endwhile; endif; ?>
        </div>
    </section>
    <hr>
    <p class="text-center">This is from single content</p>


<?php get_footer(); ?>