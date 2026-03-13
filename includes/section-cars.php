<h1><?php the_title(); ?></h1>

<?php the_post_thumbnail('blog-large', ['class' => 'img-fluid mb-3']); ?>

<?php
//    $color = get_post_meta(get_the_ID(), 'Color', true);
//    $registration = get_post_meta(get_the_ID(), 'Registration', true);
//?>
<!--<p>Color: --><?php //echo $color ? $color : 'Not Available'; ?><!--</p>-->
<!--<p>Registration: --><?php //echo $registration ? $registration : 'Not Available'; ?><!-- </p>-->

<p>Color : <?php the_field('color'); ?></p>
<p>Registration : <?php the_field('registration'); ?></p>
<hr>
<?php the_content(); ?>



<hr>
<p class="text-center">This is from section cars content</p>

