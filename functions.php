<?php
function doctor_d()
{
    $labels=array(
        'name'=>'doctor',
     );
    $args=array(
        'labels'=>$labels,
        'public'=>true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments')
     );
    register_post_type('doc',$args);
}
add_action('init','doctor_d');

function medicine()
{
    $labels=array(
        'name'=>'medicine',
     ); 
    $args=array(
        'labels'=>$labels,
        'public'=>true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments')
     );
    register_post_type('medicine',$args);
}
add_action('init','medicine');




function Menu(){
    register_nav_menus(
        array(
            'header-menu'=>('Top Menu'),
            'footer-menu'=>('Footer Menu')
        )
    );
}
add_action('init','Menu');


function report ()
{
    $labels=array(
        'name'=>'report',
     );
    $args=array(
        'labels'=>$labels,
        'public'=>true
     );
    register_post_type('report',$args);
}
add_action('init','report');
function Blog()
{
    $labels=array(
        'name'=>'blog',
     );
    $args=array(
        'labels'=>$labels,
        'public'=>true
     );
    register_post_type('blog',$args);
}
add_action('init','Blog');

?>
<?php
// Enable custom logo support
function mytheme_custom_logo_setup() {
    add_theme_support('custom-logo', array(
        'height'      => 100, // Logo height in pixels
        'width'       => 300, // Logo width in pixels
        'flex-height' => true, // Allow flexible height
        'flex-width'  => true, // Allow flexible width
    ));
}
add_action('after_setup_theme', 'mytheme_custom_logo_setup');

// Display the custom logo in your theme
function mytheme_display_logo() {
    if (function_exists('the_custom_logo') && has_custom_logo()) {
        the_custom_logo();
    } else {
        // Fallback: Site title if no logo is set
        echo '<h1>' . get_bloginfo('name') . '</h1>';
    }
}
?>
<?php
add_theme_support('post-thumbnails');
?>

<?php
add_theme_support('doctor-thumbnails');
?>