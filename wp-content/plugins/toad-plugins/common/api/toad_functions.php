<?php

use ToadCore\ToadDB;
use ToadCore\ToadOptionsFields;
use ToadCore\ToadWebp;
// use ToadCore\ToadMenu;



// 注册菜单
// $menu_obj=new ToadMenu();
// $menu_obj->register_menu();

function cur_page_url()
{
    $pageURL = 'http';
    if ($_SERVER["HTTPS"] == "on")
    {
      $pageURL .= "s";
    }
      $pageURL .= "://";
    if ($_SERVER["SERVER_PORT"] != "80" && $_SERVER["SERVER_PORT"] != "443")
    {
      $pageURL .= $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . $_SERVER["REQUEST_URI"];
    }
    else
    {
      $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
    }
    // $pageURL = str_replace(':443','', $pageURL);//带证书会直接输出了
    return $pageURL;
}



// 递归类别层级
// 递归层级
function return_cat_layers($cat_id,$taxonomy,&$my_result=[]){
    
       
      if($cat_id)
       {
       $cat_obj=[];
       $this_cat=get_term($cat_id,$taxonomy);
       $parent_cat_id= $this_cat->parent;
       $cat_obj['id']=$cat_id;
       $cat_obj['name']=$this_cat->name;
       $cat_obj['url']=get_term_link($cat_id, $taxonomy);
    //   如果类别和自定义类别相同
      if($cat_obj['name']!=$taxonomy){
        array_push($my_result,$cat_obj);
      };
    
       if($parent_cat_id>0)
       {   
           return_cat_layers($parent_cat_id,$taxonomy,$my_result);
       }
       
       }
          //   判断是否存在根引导
       $flag=false;
       foreach ($my_result as $v){
            $flag=$v['name']==$taxonomy?true:false;
             if($flag)
            {
                break;
            }
       }
       if(!$flag)
       {
           
           $result_arr=array_push($my_result,["id"=>0,'name'=>rtrim($taxonomy,'s') ,'url'=>"/".rtrim($taxonomy,'s')]);
       }
      
       
       return  $result_arr;
       
   
}

// 页面父级路径递归函数
function return_page_layers($page_id, &$result = []) {
    if (!$page_id) return;

    $page = get_post($page_id);

    if ($page && $page->post_parent && $page->post_parent != $page->ID) {
        return_page_layers($page->post_parent, $result);
    }

    $result[] = [
        'id' => $page->ID,
        'name' => get_the_title($page),
        'url' => get_permalink($page),
    ];
}

function go_to_footer() {

    // PHP 8: 防止 Undefined array key
    $is_oxygen = !empty($_GET['ct_builder']);

    if (!$is_oxygen) {

        $home_url = get_bloginfo('url');

        // PHP 8: 防止 option 不是数组
        $toad_store = get_option(PARA_PREFIX . "toad_store");
        $toad_store = is_array($toad_store) ? $toad_store : [];
        $whatsapp = $toad_store[PARA_PREFIX . 'whatsapp'] ?? '';
        $whatsapp = is_string($whatsapp) ? $whatsapp : '';

        $cat_obj_info = get_queried_object();

        if (get_post_type() !== "page") {

            $taxonomy = is_object($cat_obj_info) ? ($cat_obj_info->taxonomy ?? null) : null;

            if ($taxonomy === null) {
                $pt = get_post_type();
                $pt = is_string($pt) ? $pt : '';
                $pt2 = str_ireplace("toad_", "", $pt);
                $search_post_type = ($pt2 === "post") ? 'news' : $pt2;
            } else {
                $search_post_type = $taxonomy;
            }

        } else {
            $search_post_type = "news";
        }

        $go_to_footer = '<div class="top-tool">
                            <span class="go-page-top"></span>
                            <span class="language-btn"></span>
                            <span class="search-btn"></span>';

        if ($whatsapp !== '') {
            $go_to_footer .= '<a class="whatsapp" href="https://api.whatsapp.com/send?phone=' . esc_attr($whatsapp) . '" target="_blank"></a>';
        }

        $go_to_footer .= '<a class="go-home-page" href="' . esc_url($home_url) . '"></a>
                          <div class="sidebar-search-wrap">
                              <div class="close"></div>
                              <div class="search-tool sidebar-search search-tool-m">
                                  <input type="text" placeholder="Search" search-type="' . esc_attr($search_post_type) . '">
                                  <svg t="1665553497772" class="icon" viewBox="0 0 1024 1024" version="1.1" p-id="2395" width="400" height="400"><path d="M730.351308 804.961649c201.67103-116.434824 270.768358-374.309564 154.333535-575.980594S510.37528-41.787303 308.70425 74.64752 37.935891 448.957084 154.370715 650.628114s374.309564 270.768358 575.980593 154.333535z m-30.117647-52.165295C527.383957 852.591177 306.330833 793.360172 206.53601 620.510467S165.972192 226.607639 338.821897 126.812815s393.902828-40.563818 493.697652 132.285887 40.563818 393.902828-132.285888 493.697652z" p-id="2396"></path><path d="M410.081015 190.001934C266.365627 272.976052 213.103952 451.180594 292.313364 588.37532a30.117647 30.117647 0 0 0 52.165295-30.117647C282.300776 450.562422 324.652534 308.877817 440.198662 242.167229a30.117647 30.117647 0 0 0-30.117647-52.165295z" p-id="2397"></path><path d="M648.068366 782.914001m52.165295-30.117647l0 0q52.165295-30.117647 82.282942 22.047648l90.352942 156.495885q30.117647 52.165295-22.047648 82.282942l0 0q-52.165295 30.117647-82.282942-22.047648l-90.352941-156.495885q-30.117647-52.165295 22.047647-82.282942Z" p-id="2398"></path></svg>
                              </div>
                          </div>
                       </div>';

        echo $go_to_footer;
    }

    // 语言模块（PHP 8: 初始化 $language，避免 Undefined variable）
    if (function_exists('trp_custom_language_switcher') && function_exists('cur_page_url')) {

        $language_arr = trp_custom_language_switcher();
        $current_url = cur_page_url();
        $language = '';

        if (is_array($language_arr)) {
            foreach ($language_arr as $v) {
                if (!is_array($v)) continue;

                $page_url = $v["current_page_url"] ?? '';
                $short = $v["short_language_name"] ?? '';

                $page_url = is_string($page_url) ? $page_url : '';
                $short = is_string($short) ? $short : '';

                $cur = ($page_url === $current_url) ? 'cur' : '';

                if ($short === "en") {
                    $language .= '<a class="m-language__link menu_language-default-link ' . esc_attr($cur) . '" default__language="' . esc_attr($page_url) . '">' . esc_html($short) . '</a>';
                } else {
                    $language .= '<a class="m-language__link ' . esc_attr($cur) . '" href="' . esc_url($page_url) . '">' . esc_html($short) . '</a>';
                }
            }
        }

        if ($language !== '') {
            echo '<section class="m-language"><h3 class="m-language__title">Language</h3><div class="m-language__wrap">' . $language . '</div></section>';
        }
    }
}
add_action('wp_footer', 'go_to_footer');








// hide admin bar
add_filter("show_admin_bar", "hide_admin_bar");
function hide_admin_bar($flag) {
return false;
}






// 增加置顶文章作为表头
add_action( 'add_meta_boxes', 'toad_add_book_boxtwo' );
function toad_add_book_boxtwo(){
add_meta_box( 'toad_book_stickytwo', 'Sticky This', 'toad_book_stickytwo', 'page', 'side', 'high' );
};
function toad_book_stickytwo(){ 
?>
<input id="super-sticky" name="sticky" type="checkbox" value="sticky" <?php checked( is_sticky() ); ?> />
<label for="super-sticky" class="selectit">Stick This One</label>
<?php
}



/**
 * Add link to Admin Bar.
 */

if (!function_exists( 'toad_custom_toolbar_link' )):
 
    function toad_custom_toolbar_link($wp_admin_bar) {
    $args = array(
        'id'    => 'toad-teach',
        'title' => 'TOAD-Public 1.4',
        'href'  => 'https://toadtech.cloud/',
        'meta'  => array(
            'class'  => 'toad-teach',
            'title'  => 'From Toad Dev',
            'target' => '_blank',
        ),
    );

    $wp_admin_bar->add_node($args);
}


add_action('admin_bar_menu', 'toad_custom_toolbar_link', 999); 
endif;







// Disable the administration email address verification (new in 5.3) 
// action=confirm_admin_email
add_filter( 'admin_email_check_interval', '__return_zero' );


add_filter( 'mce_buttons', 'pre_code_add_button' );
function pre_code_add_button( $buttons ) {
    $buttons[] = 'clear_inline_style';
    return $buttons;
}
add_filter( 'mce_external_plugins', 'pre_code_add_javascript' );
function pre_code_add_javascript( $plugin_array ) {
 
	$plugin_array['clear_inline_style'] = TOAD_CORE_ASSETS.'/js/'.'/tinymce-plugin.js';

  
	return $plugin_array;
}




function site_structure() {
    $prefix="toads";

    $route_tree=array();
    $classes_add = array();
 
    if((is_home()||is_front_page())){
        
        $page_id=get_queried_object_id();
        $classes_add = $prefix.'_page_home-page_id-'.$page_id;

        $route_tree["posts_type"]="page";
        $route_tree["page_name"]="home-page";
        $route_tree["page_id"]=$page_id;
        
    }
    if(is_search()){
       

        $post_type=$_GET['post_type'];
        $keywrod=$_GET['s'];
        $classes_add = $prefix.'_search_type-'.$post_type.'_keywrod-'.$keywrod."-0";

        $route_tree["page_type"]="search-page";
        $route_tree["keywrod"]=$keywrod;
    }
    if (is_archive()) {

    $archive_name = single_cat_title('', false);

    // PHP8：archive 页面可能没有 $post（null）
    global $post;
    $id = 0;
    if (isset($post) && is_object($post) && isset($post->ID)) {
        $id = (int) $post->ID;
    }

    $qo = get_queried_object(); // 当前查询对象：WP_Term / WP_Post_Type / null

    if ($archive_name == "") {
        // 说明在总的列表页面（post type archive）
        // 原逻辑用 labels->all_items / labels->archives，这里加上对象存在判断
        if ($qo && isset($qo->labels)) {
            $archive_name = $qo->labels->all_items ?? '';
            $route_tree["posts_type"] = str_replace('All ', '', ($qo->labels->archives ?? ''));
        } else {
            $archive_name = '';
            $route_tree["posts_type"] = '';
        }

        $route_tree["page_type"]   = "archive";
        // 这里原来用 $id（来自 $post->ID），在 archive 页不可靠，改用 queried object id 兜底
        // WP_Post_Type 通常没有 ID；所以用 0 或 get_queried_object_id()
        $qid = function_exists('get_queried_object_id') ? (int)get_queried_object_id() : 0;
        $route_tree["archives_id"] = $qid ?: $id;
        $route_tree["archives"]    = "all";

        // class 里的 id 也要一致
        $id = $route_tree["archives_id"];

    } else {
        // 当前的分类/标签/自定义分类列表页
        // term_taxonomy_id 不是所有对象都有，做兼容
        if ($qo && isset($qo->term_taxonomy_id)) {
            $id = (int) $qo->term_taxonomy_id;
        } elseif ($qo && isset($qo->term_id)) {
            $id = (int) $qo->term_id;
        } else {
            $id = function_exists('get_queried_object_id') ? (int)get_queried_object_id() : 0;
        }

        $route_tree["page_type"]  = "archive";

        // taxonomy 也要判空
        $taxonomy = ($qo && isset($qo->taxonomy)) ? $qo->taxonomy : '';

        if ($taxonomy === "category") {
            $route_tree["posts_type"]  = "news";
            $route_tree["archives_id"] = $id;
            $route_tree["archives"]    = "news";
            $route_tree["slug"]        = ($qo && isset($qo->slug)) ? $qo->slug : '';
        } else {
            $archive_term_name = ($qo && isset($qo->name)) ? $qo->name : $archive_name;
            $archive_name = $taxonomy . '_' . $archive_term_name;

            $route_tree["posts_type"]  = $taxonomy;
            $route_tree["archives_id"] = $id;
            $route_tree["archives"]    = $archive_term_name;
            $route_tree["slug"]        = ($qo && isset($qo->slug)) ? $qo->slug : '';
        }
    }

    $archive_name = strtolower(str_replace(' ', '-', (string)$archive_name));
    $classes_add  = $prefix . '_archive_' . $archive_name . '_id-' . $id;
}

    if(is_single()){
        // 详情页面
        $post_object=get_queried_object();
        $post_type=$post_object->post_type;
        
        $url=$_SERVER["REQUEST_URI"];
        // var_dump($post_object);

        global $post;
        $post_id=$post->ID;
        // var_dump($post_id);
        // toads_page_about-us_id-71
        if($post_type=="post"){
            $classes_add = $prefix.'_news-details_news-details_id-'.$post_id;

            $route_tree["posts_type"]    =   "news_details";
            $route_tree["archives_id"]   =    $post_id;
            $route_tree["archives"]      =   "news";
            $route_tree["slug"]      =   $post_object->post_name;
           

        }else{
            
          
            $categories_tree="";
       
            $url=explode('/',  $url);
          
            foreach($url as $k=>$v){
             
               
                if($v!=""){
                     $categories_tree.=$v.'_';
 
                }
            }
            $post_info=get_term_by( 'slug', $url[2], str_replace('toad_','',$post_type));

            $route_tree["posts_type"]    =   str_replace('toad_','',$post_type).'_details';
            $route_tree["posts_id"]    =     $post_id;

            if(count($url)==5){
                 // 有些类别是没有分类的没有分类的话路由层级就少多一层
               
                
                $route_tree["archives_id"]   =   $post_info->term_id;
                $route_tree["archives"]      =   $post_info->name;
                $route_tree["slug"]      =   $post_object->post_name;

            }else {
       
               
                $route_tree["archives"]      =   str_replace('toad_','',$post_type);
                $route_tree["slug"]      =   $post_object->post_name;
            }
           
           
        


            $classes_add = $prefix.'_'.$url[1].'-details_'.$categories_tree.'id-'.$post_id;
        }
       
    
    }

    if(is_page()&&!is_front_page()){
    
        $page_name=get_queried_object()->post_title;
        $page_id=get_queried_object_id();
        $page_name=strtolower(str_replace(' ','-',$page_name));

        $classes_add = $prefix.'_page_'.$page_name.'_id-'.$page_id;
        
        $route_tree["posts_type"]    =   "page";
        $route_tree["page_id"]   =   $page_id;
        $route_tree["page_name"]     =  $page_name;

    }
    
    if(is_404()){
        $classes_add = $prefix.'_page_404page';

        $route_tree["posts_type"]="page";
        $route_tree["page_name"]="404page";
    }
    

	return [$classes_add,$route_tree];
}

add_filter('body_class',function($classes){
    array_push($classes,site_structure()[0]);
    return $classes;
});

add_action( 'wp_footer','get_route_tree');

function get_route_tree() {
    $route_tree = site_structure()[1];
    echo '<script>var route_tree='.json_encode($route_tree).'</script>';
}


// 调用分类标题get_cat_info 参数名填name
function get_cat_info($arr=[]){
    /**
     * 调用当前分类信息：比如说分类名称，分类特殊字段等
     * 
     */
    
    $cat_name="";
    switch ($arr){
        case "name":
         
            $custom_tax_name = strpos(get_queried_object()->name,'toad_') == 0 ? str_replace('toad_',"",get_queried_object()->name) : get_queried_object()->name;
            
            return $custom_tax_name;

            break;
    
        case "bigName":
         
            $custom_tax_name = strpos(get_queried_object()->name,'toad_') == 0 ? str_replace('toad_',"",get_queried_object()->name) : get_queried_object()->name;
                
            return ucfirst($custom_tax_name);
    
            break;
        
            default:
            $post_list="No data";
    }
   
    return $cat_name;
}

// 禁用自定义类别的快速编辑这框架配上快速编辑，谁用谁知道......
add_filter( 'post_row_actions', 'remove_row_actions', 10, 1 );
add_filter( 'tag_row_actions', 'remove_row_actions', 10, 1 );
add_filter( 'taxonomy_row_actions', 'remove_row_actions', 10, 1 );
function remove_row_actions( $actions )
{
    
    if( get_post_type() != 'post' )
        unset( $actions['inline hide-if-no-js'] );
    return $actions;
}





function cmp_do_output_buffer() {
    ob_start();
}
add_action('init', 'cmp_do_output_buffer');
function not_details_page(){
    
    $not_details_post_type=['faqs','downloads','certificates','videos'];
    $post_type =  str_ireplace("toad_", "",get_post_type());
    global $post;
    if(!is_page()&&is_singular()){
        foreach($not_details_post_type as $k=>$v){
            if($post_type == $v){
               
                $terms_id = wp_get_post_terms($post->ID,$post_type)[0];
                if(count(get_categories(array('type'  => 'toad_'.$post_type,'taxonomy' => $post_type )))!=0){
                   
                    wp_redirect(get_category_link($terms_id)); 
                    exit();
                }else{
                    $slug = str_ireplace("s", "", $v);
                    wp_redirect(get_bloginfo('url').'/'.$slug); 
                    exit();
                }
            }
        }
    }
   
}
add_action( 'wp_head', 'not_details_page' );


function return_to_language_list(){

    // ✅ 关键：无条件初始化，PHP 8 不会 Undefined
    $language_list = '';

    if(function_exists('trp_custom_language_switcher') && function_exists('cur_page_url')){

        $language = trp_custom_language_switcher();
        $current_url = cur_page_url();

        if (is_array($language)) {
            foreach($language as $language_item){

                if (!is_array($language_item)) continue;

                $page_url = $language_item["current_page_url"] ?? '';
                $short    = $language_item["short_language_name"] ?? '';
                $name     = $language_item["language_name"] ?? '';

                $page_url = is_string($page_url) ? $page_url : '';
                $short    = is_string($short) ? $short : '';
                $name     = is_string($name) ? $name : '';

                $cur = ($page_url === $current_url) ? "cur" : "";

                if($short === "en"){
                    $language_list .= '<li class="'.esc_attr($cur).'">
                        <a default__language="'.esc_attr($page_url).'" class="menu_language-default-link">'.esc_html($name).'</a>
                    </li>';
                } else {
                    $language_list .= '<li class="'.esc_attr($cur).'">
                        <a href="'.esc_url($page_url).'">'.esc_html($name).'</a>
                    </li>';
                }
            }
        }
    }

    // ✅ 输出 HTML（不要用 echo + 赋值覆盖变量）
    $html = '<div class="language-list">
                <div class="ct-section-inner-wrap">
                    <div>
                        <h4>Language<i class="closes"></i></h4>
                        <ul>'.$language_list.'</ul>
                    </div>
                </div>
            </div>';

    echo $html;
}

add_action('wp_footer','return_to_language_list');


function axb() {
    $current_category = get_queried_object();
    
    if ($current_category && property_exists($current_category, 'parent')) {
        if ($current_category->parent == 0) {
            return 1;
        } else {
            return 1;
            // 如果有更多级别的分类，可以继续在这里添加相应的判断
        }
    } else {
        return 0;
    }
}

function toad_register_tag_taxonomy() {

    $labels = array(
        'name'                       => 'tag',      // 后台显示名称
        'singular_name'              => 'tag',
        'search_items'               => 'Search tag',
        'popular_items'              => 'Popular tag',
        'all_items'                  => 'All tag',
        'edit_item'                  => 'Edit tag',
        'update_item'                => 'Update tag',
        'add_new_item'               => 'Add New tag',
        'new_item_name'              => 'New tag Name',
        'separate_items_with_commas' => 'Separate tags with commas',
        'add_or_remove_items'        => 'Add or remove tags',
        'choose_from_most_used'      => 'Choose from the most used tags',
        'menu_name'                  => 'tag',
    );

    $args = array(
        'hierarchical'          => false,              // ★ 设为 false = 和标签一样没层级
        'labels'                => $labels,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'update_count_callback' => '_update_post_term_count',
        'query_var'             => true,
        'show_in_rest'          => true,              // 支持 Gutenberg / REST
        'rewrite'               => array( 'slug' => 'tag' ),
    );

    // 挂到你的自定义频道 toad_products 上
    register_taxonomy( 'tag', array( 'toad_cases' ), $args );
}
add_action( 'init', 'toad_register_tag_taxonomy' );

// // 注册“页面分类”分类法
// function register_page_category_taxonomy() {
//     register_taxonomy('page_category', 'page', [
//         'label'             => '页面分类',
//         'labels'            => [
//             'name'              => '页面分类',
//             'singular_name'     => '页面分类',
//             'search_items'      => '搜索页面分类',
//             'all_items'         => '所有页面分类',
//             'parent_item'       => '父级页面分类',
//             'parent_item_colon' => '父级页面分类：',
//             'edit_item'         => '编辑页面分类',
//             'update_item'       => '更新页面分类',
//             'add_new_item'      => '添加新的页面分类',
//             'new_item_name'     => '新页面分类名称',
//             'menu_name'         => '页面分类',
//         ],
//         'hierarchical'      => true,
//         'public'            => true,
//         'show_ui'           => true,
//         'show_in_menu'      => true,
//         'show_in_nav_menus' => true,
//         'show_tagcloud'     => false,
//         'show_in_quick_edit'=> true,
//         'show_admin_column' => true,
//         'rewrite'           => ['slug' => 'page-category'],
//     ]);
    
// }
// add_action('init', 'register_page_category_taxonomy');


