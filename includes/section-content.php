<?php if(have_posts() ): while(have_posts()) : the_post(); ?>
	<?php the_content(); ?>

	<hr>
	This is from section content
<?php endwhile; else: endif; ?>
