<footer>

<div class="container">

<div class="footer-widget">

<?php
if(is_active_sidebar('footer-widget')){
    dynamic_sidebar('footer-widget');
}
?>

</div>

<div class="social-links">

<?php if(get_theme_mod('facebook')) : ?>
<a href="<?php echo esc_url(get_theme_mod('facebook')); ?>">
Facebook
</a>
<?php endif; ?>

<?php if(get_theme_mod('linkedin')) : ?>
<a href="<?php echo esc_url(get_theme_mod('linkedin')); ?>">
LinkedIn
</a>
<?php endif; ?>

<?php if(get_theme_mod('instagram')) : ?>
<a href="<?php echo esc_url(get_theme_mod('instagram')); ?>">
Instagram
</a>
<?php endif; ?>

<?php if(get_theme_mod('twitter')) : ?>
<a href="<?php echo esc_url(get_theme_mod('twitter')); ?>">
Twitter
</a>
<?php endif; ?>

</div>

<p>
© <?php echo date('Y'); ?>
<?php bloginfo('name'); ?>
</p>

</div>

</footer>

<?php wp_footer(); ?>

</body>
</html>