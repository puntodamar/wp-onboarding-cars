<?php
/* Template Name: Default Content
*/

?>

<?php get_header(); ?>

<section class="page-wrap">
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<div class="container">
			<?php get_template_part('includes/section', 'content'); ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
