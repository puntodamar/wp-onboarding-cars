<?php get_header(); ?>

	<section class="page-wrap">
		<div class="container">
            <h1><?php echo single_cat_title(); ?></h1>
			<?php get_template_part('includes/section', 'archive'); ?>

			<?php previous_posts_link(); ?>
			<?php next_posts_link(); ?>

		</div>
	</section>

    <hr>
    <p class="text-center">This is a specific page for category-blog</p>

<?php get_footer(); ?>