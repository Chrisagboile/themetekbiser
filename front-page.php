<?php get_header(); ?>

<section class="hero">

<div class="container">

<h1><?php bloginfo('name'); ?></h1>

<p><?php bloginfo('description'); ?></p>

</div>

</section>


<section class="section">

<div class="container">

<?php

$page = get_page_by_path('about');

if($page){

echo '<h2>'.$page->post_title.'</h2>';

echo apply_filters(
    'the_content',
    $page->post_content
);

}

?>

</div>

</section>


<section class="section">

<div class="container">

<h2>Our Services</h2>

<?php

$services = new WP_Query([
    'post_type'=>'page',
    'posts_per_page'=>6,
    'post_parent'=>0,
    'orderby'=>'menu_order',
    'order'=>'ASC'
]);

if($services->have_posts()) :

while($services->have_posts()) :

$services->the_post();

?>

<div class="service-item">

<h3>
<a href="<?php the_permalink(); ?>">
<?php the_title(); ?>
</a>
</h3>

<?php the_excerpt(); ?>

</div>

<?php

endwhile;

wp_reset_postdata();

endif;

?>

</div>

</section>


<section class="section">

<div class="container">

<h2>Contact Us</h2>

<?php

$form_shortcode =
get_theme_mod(
    'contact_form_shortcode'
);

if($form_shortcode){

echo do_shortcode(
    $form_shortcode
);

}else{

echo '<p>Please configure a form shortcode from the Customizer.</p>';

}

?>

</div>

</section>

<?php get_footer(); ?>