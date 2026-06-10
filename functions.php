<?php

function tekbiserv_theme_setup(){

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    register_nav_menus([
        'primary' => __('Primary Menu', 'tekbiserv')
    ]);

}
add_action('after_setup_theme','tekbiserv_theme_setup');


function tekbiserv_assets(){

    wp_enqueue_style(
        'tekbiserv-style',
        get_stylesheet_uri()
    );

}
add_action('wp_enqueue_scripts','tekbiserv_assets');


function tekbiserv_widgets(){

    register_sidebar([
        'name' => 'Footer Widget',
        'id' => 'footer-widget',
        'before_widget' => '',
        'after_widget' => '',
    ]);

}
add_action('widgets_init','tekbiserv_widgets');


/*
|--------------------------------------------------------------------------
| Customizer Settings
|--------------------------------------------------------------------------
*/

function tekbiserv_customize($wp_customize){

    $wp_customize->add_section('tekbiserv_social',[
        'title'=>'Social Media'
    ]);

    $socials = [
        'facebook',
        'twitter',
        'linkedin',
        'instagram',
        'youtube'
    ];

    foreach($socials as $social){

        $wp_customize->add_setting($social);

        $wp_customize->add_control(
            $social,
            [
                'label'=> ucfirst($social).' URL',
                'section'=>'tekbiserv_social',
                'type'=>'url'
            ]
        );
    }

    /*
    Contact Form Section
    */

    $wp_customize->add_section('tekbiserv_forms',[
        'title'=>'Forms'
    ]);

    $wp_customize->add_setting('contact_form_shortcode');

    $wp_customize->add_control(
        'contact_form_shortcode',
        [
            'label'=>'Contact Form Shortcode',
            'section'=>'tekbiserv_forms',
            'type'=>'text'
        ]
    );
}

add_action(
    'customize_register',
    'tekbiserv_customize'
);