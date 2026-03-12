<?php the_post_thumbnail('blog-large', ['class' => 'img-fluid mb-3']); ?>

<h1><?php the_title(); ?></h1>

<?php the_content(); ?>

<?php
	$fname = get_the_author_meta('first_name');
	$lname = get_the_author_meta('last_name');
?>
<p class="author small">Created by <?php echo "{$fname} {$lname}"; ?> at <?php echo get_the_date('d M Y H:i'); ?></p>

<!--	<p class="small">Tags: --><?php //the_tags('', ', ', ''); ?><!--</p>-->
<?php $tags = get_the_tags(); ?>
    <?php if ($tags): ?>
        <p class="small">Tags:
	<?php
	foreach ($tags as $tag) : ?>
		<a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
		   class="badge bg-primary" style="text-decoration: none">
			<?php echo esc_html($tag->name); ?>
		</a>
	<?php
	endforeach;
	?>
<?php endif; ?>

</p>


<?php $categories = get_the_category(); ?>
<?php if ($categories): ?>

    <p class="small">Categories:
        <?php foreach(get_the_category() as $cat): ?>
            <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" class="badge bg-primary" style="text-decoration: none">
                <?php echo esc_html($cat->name); ?>
            </a>
        <?php endforeach; ?>
    </p>
<?php endif; ?>

<!--	--><?php //comments_template(); ?>

<?php wp_link_pages([
		'before' => '<div class="page-links">Pages:',
		'after'  => '</div>',
		'link_before' => '<span>',
		'link_after'  => '</span>',
]); ?>
<hr>
<p class="text-center">This is from section blog content</p>

