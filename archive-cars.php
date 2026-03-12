<?php get_header(); ?>

	<section class="page-wrap">
		<div class="container">
			<h1><?php echo post_type_archive_title(); ?></h1>
			<?php get_template_part('includes/section', 'archive'); ?>

			<!--			--><?php //previous_posts_link(); ?><!-- -->
			<!--			--><?php //next_posts_link(); ?>

			<?php
			global $wp_query;

			$big = 999999999; // need an unlikely integer

			echo paginate_links(array(
				'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
				'format' => '?paged=%#%',
				'current' => max(1, get_query_var('paged')),
				'total' => $wp_query->max_num_pages,
				'mid_size' => 2,       // pages around current
				'end_size' => 1,       // first & last pages
				'prev_text' => '« Prev',
				'next_text' => 'Next »',
			));
			?>

		</div>
	</section>
	A
<?php get_footer(); ?>