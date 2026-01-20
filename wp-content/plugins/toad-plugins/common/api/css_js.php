<?php


// 移除 WordPress 5.9 版本后通过 theme.json 设置的全局预设样式和SVG过滤器
function custom_wp_remove_global_css() {
      // 移除通过主题theme.json预设的内联样式(<style id="global-styles-inline-css">body{--wp--preset--color--black:#000000;--wp--preset--color……)
      remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
  
      // 移除渲染由 theme.json 提供的 SVG 过滤器
      remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' ); // WordPress 5.9.1之后版本
      //remove_action('wp_footer', 'wp_enqueue_global_styles', 1); // WordPress 5.9.0版本
  }
  add_action( 'after_setup_theme', 'custom_wp_remove_global_css' );


function add_css_js()
{
    // ✅ 只保留这一行，避免重复赋值
    $is_oxygen = is_admin() && !empty($_GET['ct_builder']);

    $css_arr = ['form','photoswipe','swiper.min','font','tool','common','theme'];
    $js_arr  = ['library','tool','theme','layer'];

    $addtion_css = [];
    $addtion_js  = [];

    if ($is_oxygen) {
        $remove_css = ['swiper.min'];
        $remove_js  = ['tool', 'theme'];

        $css_arr = array_merge(array_diff($css_arr, $remove_css), array_diff($remove_css, $css_arr));
        $js_arr  = array_merge(array_diff($js_arr,  $remove_js),  array_diff($remove_js,  $js_arr));

        $css_arr[] = "oxygen-css-in-edit-page";
    }

    /* PUBLIC */

    if (is_home() || is_front_page()) {
        $css_arr = array_merge($css_arr, $addtion_css);
        $js_arr  = array_merge($js_arr,  $addtion_js);
    }

    if (is_page()) {
        $addtion_css = [];
        $addtion_js  = [];
        $css_arr = array_merge($css_arr, $addtion_css);
        $js_arr  = array_merge($js_arr,  $addtion_js);
    }

    // ✅ PHP 8 安全：不要用 $cat_obj->taxonomy 直接取值
    $post_type = '';

    if (is_tax() || is_category() || is_tag()) {
        $term = get_queried_object();
        $post_type = ($term instanceof WP_Term) ? ($term->taxonomy ?? '') : '';
        $post_type = is_string($post_type) ? $post_type : '';
    } elseif (is_post_type_archive()) {
        $pt = get_query_var('post_type');
        $post_type = is_array($pt) ? (string)($pt[0] ?? '') : (string)$pt;
    } elseif (is_singular()) {
        $pt = get_post_type();
        $post_type = is_string($pt) ? $pt : '';
    }

    // ❌ 这一段必须删除/禁用，否则会再次触发 WP_Post_Type::$taxonomy
    // $cat_obj = get_queried_object();
    // if(!empty($cat_obj) && !is_null($cat_obj)){
    //     $post_type = $cat_obj->taxonomy;
    // };

    if (is_page()) {
        $addtion_css = [];
        $addtion_js  = [];
        $css_arr = array_merge($css_arr, $addtion_css);
        $js_arr  = array_merge($js_arr,  $addtion_js);
    }

    if (is_archive()) {
        $addtion_css = [];
        $addtion_js  = [];
        $css_arr = array_merge($css_arr, $addtion_css);
        $js_arr  = array_merge($js_arr,  $addtion_js);
    }

    if (is_single()) {
        $addtion_css = [];
        $addtion_js  = [];
        $css_arr = array_merge($css_arr, $addtion_css);
        $js_arr  = array_merge($js_arr,  $addtion_js);
    }

    $css_arr = array_merge($css_arr, $addtion_css);
    $js_arr  = array_merge($js_arr,  $addtion_js);

    add_kv($css_arr, $js_arr);
}
add_action('wp_enqueue_scripts', 'add_css_js');



// function add_animations(){

//     //   if(empty($_GET['ct_builder']))
//     //   {
//     //         wp_enqueue_style('headry', TOAD_ASSETS.'css/head.css','',time());
//     //   }
    
//     echo '<script>var ajaxurl="'.admin_url( 'admin-ajax.php').'" </script>';
     

// };

// add_action("wp_head", "add_animations");

// add css in admin pages
add_action('admin_head', function(){
    
      wp_enqueue_style('adminry', TOAD_ASSETS.'css/admin.css','',time());   
     
});





function add_kv($css_arr=[],$js_arr=[]){
      $assets_suffix='ry';
      if(!empty($css_arr))
      {
            foreach($css_arr as $v)
            {
                  wp_enqueue_style($v.$assets_suffix, TOAD_ASSETS.'css/'.$v.'.css','',time());
            }
      }
       if(!empty($js_arr)){
            foreach($js_arr as $v)
            {      

                  $js_path='js/'.$v;
                  if($v=='layer')
                  {
                        $js_path='layer/'.$v; 
                  }
                  wp_enqueue_script($v.$assets_suffix, TOAD_ASSETS. $js_path.'.js','',time(),true);

                  
            }
      }


}
 

function delete_styles() {
    
      //   处理其他插件不要的css
        global $wp_styles;
        wp_dequeue_style('classic-theme-styles');
        wp_dequeue_style('trp-language-switcher-style');
        wp_dequeue_style('contact-form-7');
      //   wp_dequeue_style('oxygen');
      //   wp_dequeue_style('oxygen-universal-styles-css');
      //   var_dump( $wp_styles->queue );
       
  
  }
  add_action( 'wp_print_styles', 'delete_styles' );