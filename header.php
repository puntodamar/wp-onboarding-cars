<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>

    <?php wp_head(); ?>
</head>
<body style="height: 100vh;">

<header>
    <div class="container">
        <?php wp_nav_menu(array(
                'theme_location' => 'top-menu',
                'menu_class' => 'top-bar',
                'container' => false,
            )
        ); ?>
    </div>
</header>

<section class="row container-fluid h-100">
    <div class="col-lg-3" style="background-color: #111;">
        <?php get_search_form(); ?>
        <?php if(is_active_sidebar('page-sidebar')): ?>
            <?php dynamic_sidebar('page-sidebar'); ?>
        <?php endif; ?>

    </div>

    <div class="col-lg-9">



