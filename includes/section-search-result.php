<?php if(have_posts() ): while(have_posts()) : the_post(); ?>

	<div class="card mb-3">
		<div class="card-body d-flex justify-content-center align-items-center">

			<div class="me-4 flex-shrink-0" style="width:300px;height:200px;">

				<?php if(has_post_thumbnail()): ?>
					<?php the_post_thumbnail(
						'blog-large',
						['class' => 'img-fluid w-100 h-100', 'style' => 'object-fit:cover;']
					); ?>
				<?php else: ?>
					<div class="bg-secondary w-100 h-100"></div>
				<?php endif; ?>

			</div>



			<div class="blog-content">
				<div class="text-sm-start">
					<?php the_excerpt(); ?>
				</div>
				<hr>
				<span class="small">Tags:
					<?php
					$tags = get_the_tags();

					if ($tags) :
						foreach ($tags as $tag) : ?>
							<a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
							   class="badge bg-primary" style="text-decoration: none">
								<?php echo esc_html($tag->name); ?>
							</a>
						<?php
						endforeach;
					endif;
					?>
				</span>


				<p class="small">Categories:
					<?php foreach(get_the_category() as $cat): ?>
						<a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" class="badge bg-primary" style="text-decoration: none">
							<?php echo esc_html($cat->name); ?>
						</a>
					<?php endforeach; ?>
				</p>
				<a href="<?php the_permalink(); ?>" class="btn btn-primary">Read More</a>

			</div>

		</div>


	</div>
<?php endwhile; else:  ?>
	There are no results for your query
<?php endif; ?>

<hr>
<p class="text-center">This is from section archive</p>
