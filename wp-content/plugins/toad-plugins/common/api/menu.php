<?php

// 导航栏的logo设置
// Basic security check to ensure that WordPress is running
if ( ! defined( 'ABSPATH' ) ) exit;

function logo_upload_menu_function(){   
  add_theme_page( '网站 Logo 设置', '网站 Logo 设置', 'administrator', 'add_logo','logo_upload_function');   
}   
add_action('admin_menu', 'logo_upload_menu_function');   

function add_favicon(){
    $logo_opt = get_option('website_logo');
    $logo_opt = is_array($logo_opt) ? $logo_opt : [];

    // 兼容两种结构：字符串 / ['src'=>...]
    $favicon = '';
    if (isset($logo_opt['favicon'])) {
        $favicon = is_array($logo_opt['favicon'])
            ? ($logo_opt['favicon']['src'] ?? '')
            : $logo_opt['favicon'];
    }
    $favicon = is_string($favicon) ? trim($favicon) : '';

    if ($favicon !== '') {
        $favicon = esc_url($favicon);
        echo '<link rel="icon" href="'.$favicon.'" type="image/x-icon" />' . "\n";
        echo '<link rel="shortcut icon" href="'.$favicon.'" type="image/x-icon" />' . "\n";
    }
}

// 设置网站图标
add_action( 'wp_head','add_favicon');
add_action('admin_head', 'add_favicon');





function logo_toolbar($wp_admin_bar) {

  $iconhtml=sprintf('<img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAX0AAAGBCAYAAACKKWEzAAAACXBIWXMAAAsTAAALEwEAmpwYAAAF0WlUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4gPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iQWRvYmUgWE1QIENvcmUgNS42LWMxNDUgNzkuMTYzNDk5LCAyMDE4LzA4LzEzLTE2OjQwOjIyICAgICAgICAiPiA8cmRmOlJERiB4bWxuczpyZGY9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkvMDIvMjItcmRmLXN5bnRheC1ucyMiPiA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIiB4bWxuczpzdEV2dD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL3NUeXBlL1Jlc291cmNlRXZlbnQjIiB4bWxuczpkYz0iaHR0cDovL3B1cmwub3JnL2RjL2VsZW1lbnRzLzEuMS8iIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIgeG1wOkNyZWF0b3JUb29sPSJBZG9iZSBQaG90b3Nob3AgQ0MgMjAxOSAoV2luZG93cykiIHhtcDpDcmVhdGVEYXRlPSIyMDIzLTAzLTIxVDA5OjU2OjExKzA4OjAwIiB4bXA6TWV0YWRhdGFEYXRlPSIyMDIzLTAzLTIxVDA5OjU2OjExKzA4OjAwIiB4bXA6TW9kaWZ5RGF0ZT0iMjAyMy0wMy0yMVQwOTo1NjoxMSswODowMCIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDo3Y2E5NzdmZC05OGYwLTYzNGEtYWIyZS02MmRjYjdhZjU3NmMiIHhtcE1NOkRvY3VtZW50SUQ9ImFkb2JlOmRvY2lkOnBob3Rvc2hvcDo5Zjc4OWZlNS04ZDZhLTM5NDItYTQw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">');
  $args = array(
      'id' => 'logo-toolbar',
      'title' => $iconhtml.__( 'Menu' ), 
      // 'href' => 'themes.php?page=add_logo', 
      'meta' => array(
          'class' => 'oxy-toolbar-item',
          'title' => 'Menu',
          
      )
  );
  $wp_admin_bar->add_node($args);

}

add_action('admin_bar_menu', 'logo_toolbar', 999); 


function logo_toolbar_link($wp_admin_bar) {
  $args = array(
      'id' => 'logo',
      'parent' => 'logo-toolbar',
      'title' => '网站 Logo 设置', 
      'href' => 'themes.php?page=add_logo', 
      // 'meta' => array(
      //     'class' => 'toad-teach', 
      //     'title' => 'From Toad Dev',
      //     'target'=> '_blank',
      // )
  );
  $wp_admin_bar->add_node($args);

}

add_action('admin_bar_menu', 'logo_toolbar_link', 999); 




function menus_set($wp_admin_bar) {
  $args = array(
      'id' => 'Menus',
      'title' => 'Menus', 
      'href' => 'nav-menus.php', 
      'parent' => 'logo-toolbar',
      'meta' => array(
          'target'=> '_blank',
      )
  );
  $wp_admin_bar->add_node($args);

}

add_action('admin_bar_menu', 'menus_set', 999); 



function logo_upload_function(){   
  /****处理数据********/  

  // 设置导航栏的logo上传
  if ( isset( $_POST['save_logo_wp_options'] ) ) { //save_logo_wp_options是先前输出的隐藏域   
      $new_option = $old_option = get_option('website_logo'); //获取老数据,新数据的值暂时和老数据一样   
      $new_option = $_POST['website_logo']; //获取提交的数据，新数据重新赋值   
      
     
      if ( $old_option != $new_option ) { //如果新老数据不一样，就说明更改了   
          update_option( 'website_logo', $new_option ); //更新上数据   
      }   
  }   

  $logo_arr = get_option('website_logo');


  /******处理数据*****/  
  echo '<h1>Logo设置</h1>';   
  echo '<form method="post">';   

  echo '<div class="logo-item">
            <h3>Favicon</h3>
            <img src="'.$logo_arr['favicon'].'" class="logo-images">
            
            <input type="text" size="60" value="'.$logo_arr['favicon'].'" name="website_logo[favicon]["src"]" class="url_input" id="logo_upload_input"/>
            <a id="logo_upload" class="logo_upload_button button" href="#" >上传</a>
           
        </div>';

  echo '<div class="logo-item">
          <h3>Logo</h3>
          <img src="'.$logo_arr['logo1'].'" class="logo-images">
          <input type="text" size="60" value="'.$logo_arr['logo1'].'" name="website_logo[logo1]["src"]" class="url_input" id="logo_upload_input"/>
          <a id="logo_upload" class="logo_upload_button button" href="#" >上传</a>
        </div>';

  echo '<div class="logo-item">
        <h3>Footer Logo</h3>
        <img src="'.$logo_arr['logo2'].'" class="logo-images">
        <input type="text" size="60" value="'.$logo_arr['logo2'].'" name="website_logo[logo2]["src"]" class="url_input" id="logo_upload_input"/>
        <a id="logo_upload" class="logo_upload_button button" href="#" >上传</a>
      </div>';




//   echo '<div class="logo-item">
//         <h3>logo 2</h3>
//         <img src="'.$logo_arr['logo2'].'" class="logo-images">
//         <input type="text" size="60" value="'.$logo_arr['logo2'].'" name="website_logo[logo2]["src"]" class="url_input" id="logo_upload2_input"/>
//         <a id="logo_upload2" class="logo_upload_button button" href="#" >上传</a>
//       </div>';


  echo '<p><input type="hidden" value="1" name="save_logo_wp_options"/>';   
  echo '<input type="submit" name="Submit" class="button-primary autowidth" value="保存设置" /></p>';   
  echo '</form>';   
  echo '<style>
          .logo-item{
              padding: 20px;

          }
          .logo-item h3{
              margin-top: 0;
          }
          .logo-item:first-child{
              margin-top: 40px;
          }
          .logo-item:nth-child(odd){
                 background: #fff;
             
          }
          .logo-images{
              max-width: 150px;
              display: block;
              margin-bottom: 10px;
          }
          .logo-item i{
            display: block;
            font-style: initial;
            margin-top: 5px;
          }
       </style>';   
     
  /******以下是添加的js****/  
  wp_enqueue_media(); //在设置页面需要加载媒体中心   
  ?>   
  <script>   
  jQuery(document).ready(function(){   
  var logo_upload_frame;   
  var value_id;   
  jQuery('.logo_upload_button').on('click',function(event){   
      value_id = jQuery( this ).attr('id');       
        that_=jQuery( this );
      event.preventDefault();   
      if( logo_upload_frame ){   
          logo_upload_frame.open();   
          return;   
      }   
      logo_upload_frame = wp.media({   
          title: 'Insert image',   
          button: {   
              text: 'Insert',   
          },   
          multiple: false   
      });   
      logo_upload_frame.on('select',function(){   
          attachment = logo_upload_frame.state().get('selection').first().toJSON();   
          that_.siblings('input').val(attachment.url).trigger('change');   
          // console.log(jQuery(this).siblings('input[name='+value_id+']'));
          // jQuery(this).siblings('input[name='+value_id+']').val(attachment.url).trigger('change');   
      });   
         
      logo_upload_frame.open();   
  });   
  });   
  </script>   
  <?php   
  /*****js******/  
}  


//添加导航
register_nav_menus(array(
      'top-menu' => 'Top Menu',
));





function get_nav_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
      // 输出树状结构的数组
	$menu_id = $locations[$location] ;
	$menu_object = wp_get_nav_menu_object($menu_id);
	$menu_items = wp_get_nav_menu_items($menu_object->term_id);

	_wp_menu_item_classes_by_context($menu_items);

	$menu = array();
	$submenus = array();

	foreach ($menu_items as $m) {
		$m->children = array();

		if (!$m->menu_item_parent) {
			$menu[$m->ID] = $m;
		} else {
			$submenus[$m->ID] = $m;

			if (isset($menu[$m->menu_item_parent])) {
				$menu[$m->menu_item_parent]->children[$m->ID] = &$submenus[$m->ID];
			} else {
				$submenus[$m->menu_item_parent]->children[$m->ID] = $submenus[$m->ID];
			}
		}
	}

	return $menu;
}

function processing_url($url){
            
  if(strstr($url, 'http') == false){
    // 判断是否有http字符出现，如果没有就添加上当前的协议部分
    $http_type = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';

    $news_url= $http_type.$_SERVER['HTTP_HOST'].$url;
   
  }else{
     $news_url=$url;
  }


  $news_url = substr($news_url,-1)!="/" ? $news_url."/" : $news_url;//判断最后一个字符是否是/如果不是就添加上

  
  return $news_url;
};


function get_terms_and_post($post_type,$limit){
    $terms = get_terms($post_type, 'orderby=menu_order&hide_empty=0&parent=0' ); 
    if($terms){
        $terms_list="";
        foreach($terms as $k1=>$v1){
          // 获取对应的分类
          $cur=$k1==0?"cur":'';
          $terms_list.='<li slug="'.$v1->slug.'" class="'.$cur.'"><a href="'.get_category_link($v1->term_id).'">'.$v1->name.'</a><svg t="1668078339023" class="icon" viewBox="0 0 1024 1024" version="1.1" p-id="2415" ><path d="M722.438 510.815c-0.246-0.246-0.513-0.454-0.766-0.69l-299.893-299.892c-14.231-14.24-37.291-14.24-51.529 0-14.241 14.231-14.241 37.291 0 51.529l274.851 274.859-274.849 274.851c-14.241 14.237-14.241 37.301 0 51.532 7.116 7.119 16.436 10.682 25.764 10.682 9.321 0 18.644-3.563 25.763-10.682l299.905-299.901c0.246-0.234 0.51-0.438 0.751-0.678 7.129-7.13 10.685-16.469 10.674-25.804 0.006-9.337-3.55-18.676-10.674-25.804z" p-id="2416"></path></svg></li>';
          $posts = query_posts('showposts='.$limit.'&post_type=toad_'.$post_type.'&'.$post_type.'='.$v1->slug );
        
          if($posts){
            
            $post_list.='<ul class="'.$cur.'" slug="'.$v1->slug.'" >';
            foreach($posts as $k2=>$post_item){
              $post_list.='<li>
                              <a href="'.get_the_permalink($post_item->ID).'" alt="'.$post_item->post_title.'">
                                  <div>
                                    <div class="img-wrap" style="background-image:url('.wp_get_attachment_image_src(get_post_thumbnail_id($post_item->ID),'full')[0].')">
                                    </div>
                                  </div>
                                  <h3>'.$post_item->post_title.'</h3>
                              </a>
                          </li>';
            }

            
            $post_list.="</ul>";
          }
          $terms_obj = '<ul class="nav-terms-list">'.$terms_list.'</ul>';
          
        }
        wp_reset_query();
        $terms_obj =$terms_obj.'<div class="nav-post-list">'.$post_list.'</div>';
      
    }

    return  $terms_obj;
}
        
        
        
function get_cat($post_type){
      $terms = get_terms($post_type, 'orderby=menu_order&hide_empty=0&parent=0' ); 
          $cat_list='<ul class="nav-cat-list">';
          if($terms){
              foreach($terms as $k=>$v){
                  $cur=$v->term_id==$current_cat_id?'cur':"";
                  $cat_list.='<li ><a class="'.$cur.'" href="'.get_term_link($v->term_id,$post_type).'" alt="'.$v->name.'">'.$v->name.'</a>';
                  $terms2 =get_terms('products', 'orderby=menu_order&hide_empty=0&parent='.$v->term_id ); 
                  if($terms2){
                      $cat_list.="<ul>";
                      foreach ($terms2 as $k2=>$v2){
                           $cur=$v2->term_id==$current_cat_id?'cur':"";
                          $cat_list.='<li ><a href="'.get_term_link($v2->term_id,$post_type).'" alt="'.$v2->name.'" class="'.$cur.'">'.$v2->name.'</a></li>';
                      }
                       $cat_list.="</ul>";
                  }
                  $cat_list.='</li>';
              }
          }
          $cat_list.='</ul>';

      return  $cat_list;
}

function return_logo($logo){

  $logo_src = get_option('website_logo')[$logo];
  return $logo_src;
}



function get_language(){
  if (!function_exists('trp_custom_language_switcher')) return '';
  if (!function_exists('cur_page_url')) return '';

  $language_arr = trp_custom_language_switcher();
  $language = ''; // 关键：初始化
  $current_url= cur_page_url();

  if($language_arr){
      foreach($language_arr as $k=>$v){
        $cur = ($v["current_page_url"] ?? '') == $current_url ? 'cur':'';
        $short = $v["short_language_name"] ?? '';
        $url = $v["current_page_url"] ?? '';

        if($short=="en"){
            $language.='<span class="menu_language-item"><a class="menu_language-link menu_language-default-link '.$cur.'" default__language="'.$url.'" >'.$short.'</a></span>';
        }else{
            $language.='<span class="menu_language-item"><a class="menu_language-link '.$cur.'" href="'.$url.'">'.$short.'</a></span>';
        }
      }
  }

  return '<div class="menu_language"><i class="menu_language-icon"></i>'.$language.'</div>';
}



add_shortcode('get_language', 'get_language');





function get_toads_nav($args=["style"=>"footer"]){

      // 返回menu数据
      $logo_opt = get_option('website_logo');
$logo_opt = is_array($logo_opt) ? $logo_opt : [];

$logo = '';
if (isset($logo_opt['logo1'])) {
    $logo = is_array($logo_opt['logo1'])
        ? ($logo_opt['logo1']['src'] ?? '')
        : $logo_opt['logo1'];
}
$logo = is_string($logo) ? trim($logo) : '';
$logo = $logo !== '' ? esc_url($logo) : '';

        //   $logo = get_option('website_logo')['logo1'];
          $menuLocations = get_nav_menu_locations();
     
          $menu_tree = get_nav_menu_tree( "top-menu" );

          // $menu_language_tree = get_nav_menu_tree( "language" );

          $home_url="";

          $nav_style = $args["style"];

      $language = function_exists('get_language') ? get_language() : '';

         
          $social_media = get_global_social_media(array('icon-bg'=>'#000'));


        
          if(isset( $menu_tree)){
           
             if($nav_style=="header"){
              $result='<div class="menu_head white-style">
                    <div class="container clear-float ">
                  <div class="menu-container ">
                    <div class="menu">
                    <div class="menu-mobile menu-close">
                      <div class=""> 
                          <a href="'.get_bloginfo('url').'" class="custom-logo-link" rel="home">
                          <img class="menu_img" src="'.$logo.'" alt="M-logo"/>
                          </a>    
                      </div>
                      
                      <button type="button" class="menu-navbar-toggle collapsed" aria-label="Nav-button">
                          <span class="icon-bar-container"> 
                          <span class="icon-bar icon-bar-top"></span> 
                          <span class="icon-bar icon-bar-middle"></span> 
                          <span class="icon-bar icon-bar-bottom"></span> 
                      </span> 
                      </button> 
                  </div>'.$language.'<ul>';  
                          // var_dump($menu_tree);
                          // print_r($menu_tree);
                        
              
                          foreach( $menu_tree as $k=>$v){   
                               $icon = empty($v->children) == true ? "": "<span></span>";
                              
                               if($v->classes[0]=="show-cat"){
                                  $result.='<li class="top"><a href="'.processing_url($v->url).'" class="top">'.$v->title.'<span></span></a><ul class="all-wrap ct-section-inner-wrap"><div>';
                                 
                                  
                                  $result.=get_cat($v->classes[1]).'</div></ul></li>';
     
                              
                                
                               }else if($v->classes[0]=="language"){
                                    // trp_custom_language_switcher()
                                   
                                      $result.='<li class="language top"><i></i>';
                                      
                                      // 使用wordpress 多语言插件的情况下
                                    
                                    
                                      if(function_exists('trp_custom_language_switcher')){
                                  
                                        
                                        $current_url= cur_page_url();
                                        $language = trp_custom_language_switcher();
                                        $language_list='';
                                        $cur = '';
                                     
                                          foreach( $language as $k =>$language_item){
                                            
                                            if($language_item["current_page_url"]== $current_url){
                                              $current_language = $language_item['language_name'];
                                              $cur = 'cur';
                                            
                                            
                                            }
                                           
                                          }
                                        
                                        $result.='<em>'.$current_language.'</em>';
                                      
                                      }
                                      
                                      
                                      
                                      $result.='</li>';
  
                                    
                                  
                               }else if($v->classes[0]=="search") {
                                    $result.='<li class="nav-search">
                                                  <span>
                                                  <svg t="1745830313269" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="1485" width="200" height="200"><path d="M456.5504 51.2a405.3504 405.3504 0 0 1 315.2384 660.1216l156.672 156.7744a42.6496 42.6496 0 0 1-55.9616 64.1536l-4.4032-3.7888-156.7744-156.672A405.3504 405.3504 0 1 1 456.4992 51.2z m0 85.3504a320 320 0 1 0 0 640 320 320 0 0 0 0-640z" fill="#ffffff" p-id="1486"></path></svg>
                                                  </span>
                                                  <div class="nav-search-wrap">
                                                  <div class="search-tool">
                                                      <input type="text" placeholder="Search" search-type="post">
                                                      <svg t="1665553497772" class="icon" viewBox="0 0 1024 1024" version="1.1" p-id="2395" width="400" height="400"><path d="M730.351308 804.961649c201.67103-116.434824 270.768358-374.309564 154.333535-575.980594S510.37528-41.787303 308.70425 74.64752 37.935891 448.957084 154.370715 650.628114s374.309564 270.768358 575.980593 154.333535z m-30.117647-52.165295C527.383957 852.591177 306.330833 793.360172 206.53601 620.510467S165.972192 226.607639 338.821897 126.812815s393.902828-40.563818 493.697652 132.285887 40.563818 393.902828-132.285888 493.697652z" p-id="2396"></path><path d="M410.081015 190.001934C266.365627 272.976052 213.103952 451.180594 292.313364 588.37532a30.117647 30.117647 0 0 0 52.165295-30.117647C282.300776 450.562422 324.652534 308.877817 440.198662 242.167229a30.117647 30.117647 0 0 0-30.117647-52.165295z" p-id="2397"></path><path d="M648.068366 782.914001m52.165295-30.117647l0 0q52.165295-30.117647 82.282942 22.047648l90.352942 156.495885q30.117647 52.165295-22.047648 82.282942l0 0q-52.165295 30.117647-82.282942-22.047648l-90.352941-156.495885q-30.117647-52.165295 22.047647-82.282942Z" p-id="2398"></path></svg>
                                                  </div>
                                                  </div>
                                              </li>';
                               }
                    else{
                               
                      $top_v = $v->url==""?'<span>'.$v->title.$icon.'</span>':'<a href="'.processing_url($v->url).'" ><text>'.$v->title.'</text>'.$icon.'</a>';
                        $result.='<li class="top">'.$top_v;
                              // 二级分类
                            
                              if($v->children){
                                if ($v->post_title == 'PRODUCTS') {
                                        $before_neirong = '';
                                        $is_first = true;
                                        $gga_content = '';
                                        
                                        foreach ($v->children as $v2) {
                                        $gga = ''; // 重置 $gga，确保每次循环开始时为空
                                        if ($v2->children) {
                                        $unique_class = 'sanji-' . $v2->ID;
                                        
                                        // 开始三级菜单的 ul 列表
                                        $gga .= '<ul class="sanji ' . $unique_class . ($is_first ? ' active' : '') . '">';
                                            foreach ($v2->children as $v3) {
                                                $img = wp_get_attachment_image_src((int)($v3->thumbnail_id ?? 0), 'full');
                                        $image_url = (is_array($img) && !empty($img[0])) ? $img[0] : '';

                                                $link_url = get_post_meta($v3->ID, '_menu_image_url', true); // 存储的点击链接
                                                $desc = esc_html($v3->post_content); // 描述文字
                                                $title = esc_html($v3->title);
                                                $link_url = !empty($link_url) ? $link_url : $v3->url; // ✅ fallback
                                                $gga .= '<li class="asdasd" data-image="' . esc_url($image_url) . '" data-link="' . esc_url($link_url) . '">
                                                    <a href="' . esc_url($link_url) . '" class="sanji-item-card" target="_blank">
                                                        <div class="card-img">
                                                            <img src="' . esc_url($image_url) . '" alt="' . $title . '">
                                                        </div>
                                                        <div class="card-content">
                                                            <div class="card-title">' . $title . '</div>
                                                            <div class="card-desc">' . $desc . '</div>
                                                        </div>
                                                    </a>
                                                </li>';
                                            }
                                            $gga .= '</ul>';

                                        $gga_content .= $gga; // 存储所有三级菜单内容
                                        }
                                        
                                        // 二级菜单项的 HTML 结构
                                        $has_children = !empty($v2->children);
                                        $unique_class = 'sanji-' . $v2->ID;
                                        
                                        $extra_class = $has_children ? 'has-sanji' : 'no-sanji';
                                        
                                        $before_neirong .= '<li class="Machining_li ' . $extra_class . '">
                                            <div class="Machining_li_div" data-target="' . $unique_class . '">
                                                    <a class="Machining_li_text" data-target="' . $unique_class . '" href="' . esc_url($v2->url) . '">' . esc_html($v2->title) . '</a>';
                                        
                                                    if ($has_children) {
                                                        $before_neirong .= '<span class="sanji-indicator"></span>'; // 示例图标
                                                    }
                                        
                                        $before_neirong .= '</div></li>';
                                        // 移动端三级菜单容器（隐藏，JS 控制显示）
                                        if ($has_children) {
                                            $gga = '<ul class="sanji-mobile ' . $unique_class . '" style="display: none;">';
                                            foreach ($v2->children as $v3) {
                                                // $image_url = wp_get_attachment_image_src($v3->thumbnail_id, 'full')[0];
                                                // $link_url = get_post_meta($v3->ID, '_menu_image_url', true);
                                        
                                                $gga .= '<li class="asdasd" data-image="' . esc_url($image_url) . '" data-link="' . esc_url($link_url) . '">
                                                            <a href="' . esc_url($v3->url) . '">
                                                                <div class="sanji-mobile-item">
                                                                    <div class="title">' . esc_html($v3->title) . '</div>
                                                                </div>
                                                            </a>
                                                         </li>';
                                            }
                                            $gga .= '</ul>';
                                            $before_neirong .= $gga;
                                        }
                                        
                                        $before_neirong .= '</li>';
                                        $is_first = false; // 只有第一个二级菜单是默认激活的
                                        }
                                        
                                        // 生成外部三级菜单容器的位置
                                        $result .= '<ul class="normal-sub capabilities_div" style="display: none;">
                                        <div class="capabilities_div_div">
                                            <div class="cnc_machining-div">
                                            <div class="cnc_machining-div-1">
                                                <div class="cnc_machining-contain">
                                                    ' . $before_neirong . '
                                                </div>
                                                    <div class="sanji-container"></div>
                                                </div>
                                            </div>
                                        </div>
                                        </ul>';
                                        
                                        // 输出所有三级菜单的内容，放在 sanji-container 容器中
                                        $result .= '<div class="all-sanji-menus" style="display: none;">' . $gga_content . '</div>';
                                        }

                                    else{
                                    $result.='<ul class="normal-sub" style="display: none;"><div class="">';
                                    foreach($v->children as $v2)
                                    {
                                      $result.= '<li><a href="'.$v2->url.'">'.$v2->title.'</a></li>';
                                    };
                                     $result.='</div></ul>';
                                  }
                                  } 
                                  
                          $result.='</li>';
                       }
                       
                     
                  }

            $result.='</ul>
            </div>
            </div>
            </div>
            </div>';
             }else if($nav_style=="footer"){
                foreach( $menu_tree as $k=>$v){   
                  $result.= '<li><a href="'.processing_url($v->url).'">'.$v->title.'</a></li>';
                }
             }
          
          }

    

          return $result; 
}
add_shortcode('get_toads_nav','get_toads_nav');


// 导航栏调取短代码
// [get_toads_nav style="header"]



?>