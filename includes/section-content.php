<?php if(have_posts() ): while(have_posts()) : the_post(); ?>
	<?php the_content(); ?>

	<hr>
	<p class="text-center">This is from section content</p>
<?php endwhile; else: endif; ?>
