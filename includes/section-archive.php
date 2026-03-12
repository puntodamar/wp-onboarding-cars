<?php if(have_posts() ): while(have_posts()) : the_post(); ?>

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-center align-items-center">

            <div class="me-4 flex-shrink-0" style="width:300px;height:200px;">

                <?php if(has_post_thumbnail()): ?>
                    <?php the_post_thumbnail(
                            'blog-small',
                            ['class' => 'img-fluid w-100 h-100', 'style' => 'object-fit:cover;']
                    ); ?>
                <?php else: ?>
                    <div class="bg-secondary w-100 h-100"></div>
                <?php endif; ?>

            </div>

            <div class="blog-content">
                <?php the_excerpt(); ?>
                <a href="<?php the_permalink(); ?>" class="btn btn-primary">Read More</a>
            </div>

        </div>
    </div>
    <hr>
    <p class="text-center">This is from section archive</p>
<?php endwhile; else: endif; ?>
