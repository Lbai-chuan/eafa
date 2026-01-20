<?php
use ToadCore\ToadCategory;
//Breadcrumb
function breadcrumb(){

    /**
     * 面包屑[breadcrumb]
     */
    $post_type = get_post_type();

    // ✅ PHP8：get_object_taxonomies 可能返回空数组
    $page_taxonomy = get_object_taxonomies($post_type);
    if (!is_array($page_taxonomy)) $page_taxonomy = [];

    $output = '<div class="breadcrumb-wrap"><div class="t-p-breadcrumb swiper-container">';
    $output .= '<ol class="t-breadcrumb swiper-wrapper"><li class="swiper-slide"><a href="'.get_bloginfo('url').'">Home</a><span>>></span></li>';

    if(is_archive()){

        // ✅ PHP8：get_queried_object 可能为 null / 类型不同
        $qo = get_queried_object();

        // 你原逻辑：!strpos(...,"My ") 这里 PHP8 不报错但逻辑可能错（0 会被当 false）
        // ✅ 仅做“等价安全写法”，不改你的意图：没找到“My ”才进入
        $label = '';
        if (is_object($qo) && isset($qo->label) && is_string($qo->label)) {
            $label = $qo->label;
        }

        if ( ($label === '' || strpos($label, "My ") === false) && is_tax() == false ){

            // ✅ 只有在 label 存在时才做 str_ireplace，避免 property warning
            $custom_tax_name = $label !== '' ? str_ireplace("My ", "", $label) : '';

            if($custom_tax_name!=""){
                $output.='<li class="swiper-slide"><a href="'.get_bloginfo('url').'/'.str_ireplace("s", "", $custom_tax_name).'/">'. $custom_tax_name.'</a></li>';
            }else{
                // ✅ slug/name 判空
                $slug = (is_object($qo) && isset($qo->slug) && is_string($qo->slug)) ? $qo->slug : '';
                $name = (is_object($qo) && isset($qo->name) && is_string($qo->name)) ? $qo->name : '';
                $output.='<li class="swiper-slide"><a href="'.get_bloginfo('url').'/'. $slug .'/">'. $name .'</a></li>';
            }
        }

        if( is_tax() ) {

            if( $post_type != 'post' ) {

                $cat_obj = get_queried_object();

                // ✅ PHP8：taxonomy / term_id 只有在 WP_Term 才有
                $its_taxonomy = '';
                $cat_id = 0;
                if ($cat_obj instanceof WP_Term) {
                    $its_taxonomy = $cat_obj->taxonomy ?? '';
                    $cat_id = isset($cat_obj->term_id) ? (int)$cat_obj->term_id : 0;
                }

                $layer_deep = [];
                $layer_deep_temp = [];

                // 你原逻辑：如果有 taxonomy 就用第一个
                if(count($page_taxonomy)>0){
                    $its_taxonomy = (string)$page_taxonomy[0];
                }

                // ✅ 只有 taxonomy 和 cat_id 都有效才调用
                if ($its_taxonomy !== '' && $cat_id > 0) {
                    return_cat_layers($cat_id, $its_taxonomy, $layer_deep);
                    if (is_array($layer_deep)) {
                        $layer_deep = array_reverse($layer_deep);
                    } else {
                        $layer_deep = [];
                    }

                    $layer_deep_temp = [];

                    foreach ($layer_deep as $k=>$v){
                        // ✅ 防止 $v 结构不完整
                        $v_name = is_array($v) && isset($v["name"]) ? $v["name"] : '';
                        $v_url  = is_array($v) && isset($v["url"])  ? $v["url"]  : '';

                        if($v_name !== '' && !in_array($v_name, $layer_deep_temp)){
                            array_push($layer_deep_temp, $v_name);
                            $arrow  =  ($v == end($layer_deep)) ? '' : '<span>>></span>';
                            $output .= '<li class="swiper-slide "><a href="'.$v_url.'">'.$v_name.'</a>'.$arrow.' </li>';
                        }
                    }
                }
            }
        }

    } elseif (is_tag()){

        // 你原逻辑里这里引用了 $v['url']（未定义）会报错
        // ✅ 最小修复：不改变展示，仅把链接换成当前 tag 链接（避免 Undefined variable）
        $tag_obj = get_queried_object();
        $tag_link = ($tag_obj instanceof WP_Term) ? get_term_link($tag_obj) : '';
        $output .= '<li class="swiper-slide"><a href="'.esc_url($tag_link).'">'.single_tag_title('', false).'</a></li>';

    } elseif (is_page() && is_singular()){

        $output .= '<li class="swiper-slide"><a href="'.get_permalink().'">'.get_the_title().'</a></li>';

    } elseif (!is_page() && is_singular()){

        // ✅ PHP8：get_the_category() 可能为空，访问 [0] 会报 Undefined array key 0
        $cats0 = get_the_category();
        $taxonomy = '';
        if (is_array($cats0) && !empty($cats0) && isset($cats0[0]) && is_object($cats0[0]) && isset($cats0[0]->taxonomy)) {
            $taxonomy = (string)$cats0[0]->taxonomy;
        }

        if($taxonomy=="category"){
            $output .= '<li class="swiper-slide"><a href="'.get_permalink().'">'.get_the_title().'</a></li>';
        } else {

            global $post;
            // ✅ PHP8：补齐 $post_id，避免 Undefined variable $post_id
            $post_id = isset($post->ID) ? (int)$post->ID : get_the_ID();

            // 你原逻辑：$post_type 取 queried_object()->post_type（但单篇时 queried_object 可能不是你想的）
            // ✅ 不改输出，只做判空
            $qo = get_queried_object();
            if (is_object($qo) && isset($qo->post_type) && is_string($qo->post_type)) {
                $post_type = $qo->post_type;
            }

            $taxonomies = get_object_taxonomies($post_type);
            if (!is_array($taxonomies)) $taxonomies = [];

            // ✅ PHP8：get_the_terms 可能返回 false/null/WP_Error
            $categories = (!empty($taxonomies)) ? get_the_terms($post_id, $taxonomies[0]) : false;

            if (is_array($categories) && !empty($categories) && isset($categories[0]) && $categories[0] instanceof WP_Term) {

                $cat_id = (int)$categories[0]->term_id;

                $layer_deep = [];
                $layer_deep_temp = [];

                return_cat_layers($cat_id, $taxonomies[0], $layer_deep);

                if (is_array($layer_deep)) {
                    $layer_deep = array_reverse($layer_deep);
                } else {
                    $layer_deep = [];
                }

                foreach ($layer_deep as $k=>$v){

                    $v_name = is_array($v) && isset($v["name"]) ? $v["name"] : '';
                    $v_url  = is_array($v) && isset($v["url"])  ? $v["url"]  : '';

                    if($v_name !== '' && !in_array($v_name, $layer_deep_temp)){
                        array_push($layer_deep_temp, $v_name);
                        $output .= '<li class="swiper-slide "><a href="'.$v_url.'">'.$v_name.'</a><span>>></span></li>';
                    }
                }
            }

            // 保持你原逻辑：最终追加标题
            $output .= '<li class="swiper-slide "><a href="'.get_permalink().'">'.get_the_title().'</a></li>';
        }

    }
// ===== PHP8 兜底：仅当最终结果缺失频道第一级时才补齐（避免详情页重复）=====
$__pt = get_post_type();
$__slug = '';

if (is_string($__pt) && $__pt !== '' && $__pt !== 'post' && $__pt !== 'page') {
    // 兼容：toad_products / toad_projects ...
    $__slug = str_replace('toad_', '', $__pt);
    // 你的一级 URL 习惯：products -> product
    $__slug = rtrim($__slug, 's');
}

// 仅在这些页面类型才可能需要补齐一级频道
$__need_channel = ($__slug !== '') && (is_singular() || is_post_type_archive() || is_tax() || is_archive());

if ($__need_channel) {
    // 更可靠的“已存在判断”：检测是否已经输出过指向该频道的链接
    // 例如 href=".../product/" 或 href=".../product"
    $pattern = '#href=["\'][^"\']*/' . preg_quote($__slug, '#') . '/?["\']#i';

    if (!preg_match($pattern, $output)) {
        // 补齐一级频道（展示格式与你原来一致）
        // 判断当前是否已经有“后续内容”（例如文章标题、分类名等）
$has_next = false;

// 如果是详情页，肯定还有文章标题
if (is_singular() && !is_page()) {
    $has_next = true;
}

// 如果是 taxonomy/archive，通常还有当前 term
if (is_tax() || is_category() || is_tag()) {
    $has_next = true;
}

// 根据是否有后续内容决定是否加 >
$arrow = $has_next ? '<span>>></span>' : '';

$output .= '<li class="swiper-slide"><a href="'.get_bloginfo('url').'/'.$__slug.'/">'.$__slug.'</a>'.$arrow.'</li>';

    }
}

    $output .= '</ol>';
    $output .= '</div></div>';

    return $output;
}
add_shortcode('breadcrumb', 'breadcrumb');



 

function index_get_post_list($arrs=["post_type"=>"news","numberposts"=>5,"style"=>"default"]){
    /**
     * 获取频道文章
     * [index_get_post_list post_type="news" numberposts=5 style="default"]
     * numberposts:文章个数
     * post_type 除了post 剩下的都要加toad_进行判断
     * style 这个是可以多个样式
     *  */ 


    $post_type= $arrs["post_type"]== "news"?"post": "toad_".$arrs["post_type"];
    $style=$arrs["style"];
    $numberposts = $arrs["numberposts"];

    $posts = get_posts( "post_type='.$post_type.'&numberposts=".$numberposts );   

    if ($style == "first") {
        if ($posts && !empty($posts[0])) {
            $v = $posts[0]; // 获取第一篇文章
            $item = '<li class="index-news__item">
                                    <time class="index-news__item-time-1">
                                        <span>'.get_the_time('d',$v->ID).'</span>
                                        <span>'.get_the_time('F',$v->ID).'</span>
                                        <span>,'.get_the_time('Y',$v->ID).'</span>
                                    </time>
                            <a class="index-news__item-link" href="' . get_the_permalink($v->ID) . '">
                            <div class="index-news__img1">
                                <img class="index-news__img" src="'.wp_get_attachment_image_src(get_post_thumbnail_id($v->ID),'full')[0].'" alt="'.$v->post_title.'">
                            </div>
                            <div class="index-news__text-wrap">
                                <h3 class="index-news__text-title text-ov2">' . $v->post_title . '</h3>
                                <text class="index-news__text-excerpt text-ov3">' . $v->post_excerpt . '</text>
                            </div>
                            </a>
                        </li>';
        }
    }
    if ($style == "second") {
        if ($posts && count($posts) >= 3) {
            $v2 = $posts[1]; // 获取第二篇文章
            $v3 = $posts[2]; // 获取第三篇文章
            $v4 = $posts[3]; // 获取第三篇文章
            $item = '<ul class="index-news__wrapper_second">
                        <li class="index-news__item">
                                    <time class="index-news__item-time-1">
                                        <span>'.get_the_time('d',$v2->ID).'</span>
                                        <span>'.get_the_time('F',$v2->ID).'</span>
                                        <span>,'.get_the_time('Y',$v2->ID).'</span>
                                    </time>
                            <a class="index-news__item-link index-news__item-link1" href="' . get_the_permalink($v2->ID) . '">
                            <div class="index-news__img1">
                                <img class="index-news__img" src="'.wp_get_attachment_image_src(get_post_thumbnail_id($v2->ID),'full')[0].'" alt="'.$v2->post_title.'">
                            </div>
                            <div class="index-news__text-wrap">
                                <h3 class="index-news__text-title text-ov2">' . $v2->post_title . '</h3>
                                <text class="index-news__text-excerpt text-ov3">' . $v2->post_excerpt . '</text>
                            </div>
                            </a>
                        </li>
                        <li class="index-news__item">
                                    <time class="index-news__item-time-1">
                                        <span>'.get_the_time('d',$v3->ID).'</span>
                                        <span>'.get_the_time('F',$v3->ID).'</span>
                                        <span>,'.get_the_time('Y',$v3->ID).'</span>
                                    </time>
                            <a class="index-news__item-link index-news__item-link1" href="' . get_the_permalink($v3->ID) . '">
                            <div class="index-news__img1">
                                <img class="index-news__img" src="'.wp_get_attachment_image_src(get_post_thumbnail_id($v3->ID),'full')[0].'" alt="'.$v3->post_title.'">
                            </div>
                            <div class="index-news__text-wrap">
                                <h3 class="index-news__text-title text-ov2">' . $v3->post_title . '</h3>
                                <text class="index-news__text-excerpt text-ov3">' . $v3->post_excerpt . '</text>
                            </div>
                            </a>
                        </li>
                        <li class="index-news__item">
                                    <time class="index-news__item-time-1">
                                        <span>'.get_the_time('d',$v4->ID).'</span>
                                        <span>'.get_the_time('F',$v4->ID).'</span>
                                        <span>,'.get_the_time('Y',$v4->ID).'</span>
                                    </time>
                            <a class="index-news__item-link index-news__item-link1" href="' . get_the_permalink($v4->ID) . '">
                            <div class="index-news__img1">
                                <img class="index-news__img" src="'.wp_get_attachment_image_src(get_post_thumbnail_id($v4->ID),'full')[0].'" alt="'.$v4->post_title.'">
                            </div>
                            <div class="index-news__text-wrap">
                                <h3 class="index-news__text-title text-ov2">' . $v4->post_title . '</h3>
                                <text class="index-news__text-excerpt text-ov3">' . $v4->post_excerpt . '</text>
                            </div>
                            </a>
                        </li>
                    </ul>';
        }
    }
    if( $post_type =="post" ){
       
        if($style=="default"){
            if ($posts) {
    $item = "";
    foreach ($posts as $k => $v) {

        // 获取文章分类
        $terms = get_the_terms($v->ID, 'category');
        $cat_name = '';

        if (!empty($terms) && !is_wp_error($terms)) {
            $cat_name = $terms[0]->name; // 第一个分类
        }

        $thumb = wp_get_attachment_image_src(get_post_thumbnail_id($v->ID), 'full');
        $img   = $thumb ? $thumb[0] : '';

        $item .= '
        <li class="index-news__item">
            <a class="index-news__item-link" href="' . get_permalink($v->ID) . '">
                <div class="index-news__img-wrap">
                    <div class="index-news__img" style="background-image:url(' . esc_url($img) . ')"></div>
                </div>
                <div class="index-news__text-wrap">
                    <div class="index-news__text-wrap-in">
                        <text>' . esc_html($cat_name) . '</text>
                        <time class="index-news__item-time">' . get_the_time('F j, Y', $v->ID) . '</time>
                    </div>
                    <h3 class="index-news__text-title text-ov3">' . esc_html($v->post_title) . '</h3>
                </div>
            </a>
        </li>';
    }
}

        }
    
        if($style=="news-list"){
          
            if($posts){
                $item="";
                foreach($posts as $k=>$v){
                    $item.='<li class="news-list-featured__item">
                                <a class="news-list-featured__item-link" href="'.get_the_permalink($v->ID).'">
                                    <div class="news-list-featured__img-wrap">
                                        <div class="news-list-featured__img" style="background-image:url('.wp_get_attachment_image_src(get_post_thumbnail_id($v->ID),'full')[0].')"></div>
                                    </div>
                                    <div class="news-list-featured__text-wrap">
                                        <h3 class="news-list-featured__text-title text-ov2">'.$v->post_title.'</h3>
                                    <time class="index-news__item-time-1">
                                        <span>'.get_the_time('d',$v->ID).'</span>
                                        <span>'.get_the_time('F',$v->ID).'</span>
                                        <span>,'.get_the_time('Y',$v->ID).'</span>
                                    </time>
                                    </div>
                                    
                                </a>
                                
                            </li>';
                    } 
                
                
            }
        }
      
    }
//   <time class="index-products__item-time">'.get_the_time('F j, Y').'</time>
//   <h3 class="index-products__text-title text-ov1">'.$v->post_title.'</h3>

    if($post_type =="toad_products"&&$style=="default"){
        if($posts){
            $item = '';
            foreach($posts as $k=>$v){
                   
                $item.='<li class="index-products__item swiper-slide">
                            <a class="index-products__item-link" href="'.get_the_permalink($v->ID).'">
    
                                <div class="index-products__img-wrap">
                                    
                                    <img class="index-products__img" src="'.wp_get_attachment_image_src(get_post_thumbnail_id($v->ID),'full')[0].'" alt="'.$v->post_title.'">
                                </div>
    
                                <div class="index-products__text-wrap">
                                <div class="index-products__text-excerpt text-ov3">'.$v->post_excerpt.'</div>
                               
                                </div>
                                
                            </a>
                            
                        </li>';
            } 
            $item='<div class="swiper-container index-products-swiper"><ul class="swiper-wrapper">'.$item.'</ul><div class="swiper-scrollbar"></div></div>';
        }

    }
    if($post_type =="toad_cases"){
     
        if($style=="default"){
        if($posts){
            $item = '';
            foreach($posts as $k=>$v){
                $item.='<a  class="home-page-li swiper-slide" href="'.get_the_permalink($v->ID).'">
                                    <div style="background-image: url('.wp_get_attachment_image_src(get_post_thumbnail_id($v->ID),'full')[0].')" class="cases-img">
                                       <div class="cases-location">'.get_post_meta($v->ID,'toad_location',true).'</div>
                                       <div class="cases-jiantou"></div>
                                    </div>
                                    <div class="home-page-div">
                                        <h3 class="home-page-h3">'.$v->post_title.'</h3>
                                        <div class="cases-time">'.get_post_meta($v->ID,'toad_timeline',true).'</div>
                                    </div>
                        </a>';
                } 
                $item='<div class="swiper-container index-cases-swiper"><ul class="swiper-wrapper">'.$item.'</ul></div>';
        }
    }elseif($style=="detail"){
        $item.='<div class="swiper-container latest_application__swiper"><ul class="swiper-wrapper">';
        foreach($posts as $k=>$v){
            $item.='<li class="products-terms__item swiper-slide">
                        <a class="latest_applications__item-link" href="'.get_the_permalink($v->ID).'">

                                <img class="latest-terms__img" src="'.wp_get_attachment_image_src(get_post_thumbnail_id($v->ID),'full')[0].'" alt="'.$v->post_title.'">

                        <div class="index-applications__text-wrap">
                        <h3 class="index-applications__text-excerpt text-ov3">'.$v->post_title.'</h3>
                        <div class="index-applications__text-used">Product used:'.get_post_custom($v->ID)["toad_extra-type"][0].'</div>
                        </div>
                        </a>
                    </li>';
            } 
            $item.='</ul>
                         <div class="swiper-pagination"></div>
                        </div>';
    }elseif($style=="products_swiper"){
        foreach($posts as $k=>$v){
            $item.='<a class="product-list__img-link" 
                href="'.get_the_permalink(get_the_ID()).'"
                title="'.get_the_title().'">
            <img src="'.wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()),'full')[0].'" 
                  alt="'.get_the_title().'" class="product-list__img"></a>
                 
            <a class="product-list__title-link"
			      href="'.get_the_permalink(get_the_ID()).'"
                  title="'.get_the_title().'"> 
               <h3 class="product-list__title">'.get_the_title().'</h3></a> 
            <div class="product-list__size-wrap">Size: <span class="product-list__size">'.get_post_meta(get_the_ID(),'toad_size',true).'</span></div>';
            } 
    }
    }
    return $item;
}

add_shortcode('index_get_post_list','index_get_post_list');


function get_rand_post($atts = []){

    // ✅ 用 shortcode_atts 合并默认值，避免 Undefined array key
    $args = shortcode_atts([
        "post_type"    => "products",
        "numberposts"  => 6,
        "style"        => "default",
    ], $atts, "get_rand_post");

    $post_type    = (string) ($args["post_type"] ?? "products");
    $post_style   = (string) ($args["style"] ?? "default");
    $numberposts  = (int)    ($args["numberposts"] ?? 6);

    $query_args = [
        'numberposts' => $numberposts,
        'offset'      => 0,
        'orderby'     => 'rand',
        'post_type'   => ($post_type === "news") ? "post" : ('toad_'.$post_type),
    ];

    $posts = get_posts($query_args);
    $post_list = "";

    if (empty($posts) || is_null($posts)) {
        return $post_list;
    }

    switch ($post_type) {

        case "applications":
            $post_list .= '<div class="swiper-container applications-rand__swiper-container"><ul class="swiper-wrapper applications-rand__swiper-wrapper">';
            foreach ($posts as $v) {

                $thumb = wp_get_attachment_image_src(get_post_thumbnail_id($v->ID), 'full');
                $thumb_url = (is_array($thumb) && !empty($thumb[0])) ? $thumb[0] : '';

                $post_list .= '<li class="applications-rand__item swiper-slide">
                    <a href="'.esc_url(get_permalink($v->ID)).'" title="'.esc_attr(get_the_title($v->ID)).'" class="applications-list__link">';

                if ($thumb_url !== '') {
                    $post_list .= '<img src="'.esc_url($thumb_url).'" class="applications-list__img" alt="'.esc_attr(get_the_title($v->ID)).'">';
                }

                $post_list .= '<h3 class="applications-list__title">'.esc_html(get_the_title($v->ID)).'</h3>
                    </a>
                </li>';
            }
            $post_list .= '</ul></div>';
            break;

        case "products":
            foreach ($posts as $v) {

                $thumb = wp_get_attachment_image_src(get_post_thumbnail_id($v->ID), 'full');
                $thumb_url = (is_array($thumb) && !empty($thumb[0])) ? $thumb[0] : '';

                $post_list .= '<li class="products-list__item1">
                    <a href="'.esc_url(get_permalink($v->ID)).'" class="products-list__link1" title="'.esc_attr(get_the_title($v->ID)).'">
                        <div class="products-list__img-wrap1">';

                if ($thumb_url !== '') {
                    $post_list .= '<img src="'.esc_url($thumb_url).'" class="products-list__img1" alt="'.esc_attr(get_the_title($v->ID)).'">';
                }

                $post_list .= '</div>
                        <h3 class="products-detail__title1">'.esc_html(get_the_title($v->ID)).'</h3>
                    </a>
                </li>';
            }
            break;

        case "news":
            foreach ($posts as $v) {

                $thumb = wp_get_attachment_image_src(get_post_thumbnail_id($v->ID), 'full');
                $thumb_url = (is_array($thumb) && !empty($thumb[0])) ? $thumb[0] : '';

                $post_list .= '<a class="news-list__item-link" href="'.esc_url(get_permalink($v->ID)).'">';

                if ($thumb_url !== '') {
                    $post_list .= '<img class="news-list__img" src="'.esc_url($thumb_url).'" alt="'.esc_attr(get_the_title($v->ID)).'">';
                }

                $post_list .= '<div class="news-list_div">
                        <h4 class="news-list__text-title text-ov3">'.esc_html(get_the_title($v->ID)).'</h4>
                        <div class="news-list_div_div">
                            <time class="news-list__item-time">
                                <span>'.esc_html(get_the_time('F', $v->ID)).'</span>
                                <span>'.esc_html(get_the_time('d', $v->ID)).'</span>
                                <span>,'.esc_html(get_the_time('Y', $v->ID)).'</span>
                            </time>
                            <div class="news-list_icon"></div>
                        </div>
                    </div>
                </a>';
            }
            break;

        default:
            $post_list = "No data";
            break;
    }

    return $post_list;
}
add_shortcode('get_rand_post','get_rand_post');



function get_top_post($args=["post_type"=>"products","numberposts"=>6,"style"=>"default"]){
 // 获取指定的频道的置顶文章 [get_top_post post_type="products" numberposts=10]
   $post_type=$args["post_type"];
   $post_style=$args["style"];
   $numberposts=$args["numberposts"];

   $arry= array(
    'numberposts'     => $numberposts,
    'offset'          => 0,
    'post__in' => get_option('sticky_posts'), //只取置顶的文章
    'post_type' => $post_type =="news"?"post":'toad_'.$post_type,
);
$posts = get_posts( $arry);
$post_list="";



if(!empty($posts)&&!is_null($posts)){
    switch ($post_type)
    {


        case "products":

            if($post_style=="default"){
                $post_list.='<div class="products_top_list swiper-container"><ul class="swiper-wrapper">';
                foreach($posts as $k=>$v){
                    $post_list.='<li class="products-list__item swiper-slide">
                                            <a href="'.get_the_permalink($v->ID).'" class="products-list__link" title="'.get_the_title($v->ID).'">
                                            <div class="products-index__text-content">
                                                <img src="'.wp_get_attachment_image_src(get_post_thumbnail_id( $v->ID),'full')[0].'" class="products-list__img" alt="'.get_the_title($v->ID).'">
                                                <h3 class="applications-list__title">'.get_the_title($v->ID).'</h3>
                                                <div class="products-list__excerpt text-ov3">'.get_the_excerpt( $v->ID).'</div>
                                            </div>
                                    </a>
                                </li>';
                }

                $post_list.='</ul>
                                <div class="products-top-swiper-button-wrap">
                                    <div class="factorylines2__prev"></div>
                                    <div class="factorylines2__next"></div>
                                </div>
                </div>';

            }
            if($post_style=="news-detail"){

            }
            
           
            break;

            case "applications":


            
                $post_list.='';
                foreach($posts as $k=>$v){
    
                    $product_img_arr =get_post_meta( $v->ID, 'toad_product_images', false)[0];
                    
                    $post_list.='<li class="applications-top-list__item" >
                                    <a href="'.get_the_permalink($v->ID).'" 
                                    class="applications-top-list__link" title="'.get_the_title($v->ID).'"
                                    style="background-image:url('.wp_get_attachment_image_src(get_post_thumbnail_id( $v->ID),'full')[0].')"
                                    >
                                        <h3 class="applications-top-list__title">'.get_the_title($v->ID).'</h3>
                                    </a>
                                </li>';
                }
    
                $post_list.='';
    
                break;


            
        default:
           $post_list="No data";

    }
}



return $post_list;
}
add_shortcode('get_top_post','get_top_post');


function get_hot_post($args=["post_type"=>"products","numberposts"=>6,"style"=>"default"]){

    
    $post_type=$args["post_type"];
    $post_style=$args["style"];
    $numberposts=$args["numberposts"];
    $arry= array(
        'numberposts'     => $numberposts,
        'offset'          => 0,
        'post_type' => $post_type =="news"?"post":'toad_'.$post_type,
        'meta_query'=>array(
            array(
                'key'=>'hot_products',
                'value'=>1
                )
            ) 
    );
    $posts = get_posts( $arry);

    $post_list="";
  



    if(!empty($posts)&&!is_null($posts)){
        switch ($post_type)
        {


            case "products":

                if($post_style=="default"){
                    $post_list.='<ul class="products-list__index">';
                    foreach($posts as $k=>$v){

                        $product_img_arr =get_post_meta( $v->ID, 'toad_product_images', false)[0];
                        
                        $post_list.='<li class="products-list__item" >
                                        <a href="'.get_permalink( $v->ID).'" class="products-list__link" title="'.get_the_title( $v->ID).'">
                                                <div class="products-list__img-wrap">
                                                <img src="'.wp_get_attachment_image_src(get_post_thumbnail_id( $v->ID),'full')[0].'" class="products-list__img" alt="'.get_the_title($v->ID).'">
                                                </div>
                                                <div class="products-list__text-content">
                                                        <h3 class="products-list__title">'.get_the_title( $v->ID).'</h3>
                                                    <div class="products-list__excerpt text-ov3">'.get_the_excerpt( $v->ID).'</div>
                                                    <div class="products-list__more">>> More Details</div>
                                                </div>
                                        </a>
                                    </li>';
                    }

                    $post_list.='</ul>';

                }
                break;

            


                
            default:
            $post_list="No data";

        }
    }



    return $post_list;

}
add_shortcode('get_hot_post','get_hot_post');




function get_post_custom_fields($args=["custom_fields"=>"toad_gallery_field","type"=>"gallary","custom_style"=>"default"]){
    global $post;

    $custom_fields_name = $args["custom_fields"] ?? 'toad_gallery_field';
    $custom_fields_type = $args["custom_type"] ?? ($args["type"] ?? 'gallary'); // 兼容你写的 type/custom_type
    $custom_style       = $args["custom_style"] ?? 'default';

    $post_id = isset($post->ID) ? (int)$post->ID : 0;
    if ($post_id <= 0) return '';

    $custom_fields_value = get_post_meta($post_id, $custom_fields_name);

    $custom_fields_list = "";

    switch ($custom_fields_type) {

        case "gallary":

            $gallary_item = "";
            $gallary_thumbnail = "";

            // ✅ 初始化，避免 Undefined variable
            $product_details_thumbnail = "";
            $product_details_img = "";

            // default-details
            if ($custom_style === "default-details" && !empty($custom_fields_value) && !empty($custom_fields_value[0]) && is_array($custom_fields_value[0])) {

                foreach ($custom_fields_value[0] as $k => $v) {
                    $img = wp_get_attachment_image_src($v, 'full');
                    $url = (is_array($img) && !empty($img[0])) ? $img[0] : '';

                    if ($url === '') continue;

                    $gallary_item .= '<li class="swiper-slide"><div style="background-image:url('.esc_url($url).')"></div></li>';
                    $gallary_thumbnail .= '<li class="swiper-slide"><div style="background-image:url('.esc_url($url).')"></div></li>';
                }

                if ($gallary_item !== '') {
                    $custom_fields_list .= '<div class="gallary-wrap '.$custom_style.'-gallary">
                        <div class="swiper-gallary">
                            <div class="swiper-container">
                                <ul class="swiper-wrapper">'.$gallary_item.'</ul>
                            </div>
                        </div>
                        <div class="thumbnail-wrap">
                            <div class="btn button-prev swiper-button-prev"></div>
                            <div class="thumbnail-swiper-wrap">
                                <div class="swiper-thumbnail swiper-container">
                                    <ul class="swiper-wrapper">'.$gallary_thumbnail.'</ul>
                                </div>
                            </div>
                            <div class="btn button-next swiper-button-next"></div>
                        </div>
                    </div>';
                }
            }

            // left
            if ($custom_style === "left" && !empty($custom_fields_value) && !empty($custom_fields_value[0]) && is_array($custom_fields_value[0])) {

                foreach ($custom_fields_value[0] as $k => $v) {

                    $img = wp_get_attachment_image_src($v, 'full');
                    $url = (is_array($img) && !empty($img[0])) ? $img[0] : '';

                    if ($url === '') continue;

                    $product_details_thumbnail .= '<li class="swiper-slide gallary-style-1__thumbnail-item" img-index="'.esc_attr($k).'">
                        <div style="background-image:url('.esc_url($url).')" class="gallary-style-1__thumbnail-img"></div>
                    </li>';

                    $product_details_img .= '<li class="swiper-slide gallary-style-1__big-img-item" img-index="'.esc_attr($k).'">
                        <img src="'.esc_url($url).'" class="gallary-style-1__big-img" alt="">
                    </li>';
                }

                if ($product_details_thumbnail !== '' && $product_details_img !== '') {

                    $product_details_thumbnail = '<div class="gallary-style-1__thumbnail-wrap">
                        <span class="button-prev gallary-button swiper-button-prev"></span>
                        <div class="swiper-container">
                            <ul class="swiper-wrapper">'.$product_details_thumbnail.'</ul>
                        </div>
                        <span class="button-next gallary-button swiper-button-next"></span>
                    </div>';

                    $product_details_img = '<div class="gallary-style-1__big-wrap">
                        <div class="swiper-container">
                            <ul class="swiper-wrapper">'.$product_details_img.'</ul>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>';

                    $custom_fields_list = '<div class="gallary-style-1">'.$product_details_thumbnail.$product_details_img.'</div>';
                }
            }

            break;

        default:
            // no-op
            break;
    }

    return $custom_fields_list;
}

add_shortcode('get_post_custom_fields','get_post_custom_fields');





function get_terms_cat($args = [])
{
    $post_type  = $args["post_type"] ?? '';
    $post_style = $args["post_style"] ?? '';

    // 获取顶级 terms
    $taxonomy = ($post_type === "news") ? "category" : $post_type;
    $terms = get_terms($taxonomy, 'orderby=menu_order&hide_empty=0&parent=0');

    // 当前查询对象（可能不是 WP_Term）
    $current_cat_obj_info = get_queried_object();
    $current_cat_id = 0;
    $current_cat_name = '';

    if ($current_cat_obj_info instanceof WP_Term) {
        $current_cat_id = (int)($current_cat_obj_info->term_id ?? 0);

        $raw_name = $current_cat_obj_info->name ?? '';
        $raw_name = is_string($raw_name) ? $raw_name : '';

        $current_cat_name = (strpos($raw_name, 'toad_') === 0)
            ? str_replace('toad_', '', $raw_name)
            : $raw_name;
    }

    $cat_list = '';

    if (!empty($terms) && !is_wp_error($terms)) {

        switch ($post_type) {

            case "products":

                if ($post_style == "footer") {
                    foreach ($terms as $v) {
                        $cat_list .= ' <a class="footer-link" href="' . esc_url(get_term_link($v->term_id, $post_type)) . '" alt="' . esc_attr($v->name) . '">' . esc_html($v->name) . '</a>';
                    }

                } elseif ($post_style == "index-terms") {

                    foreach ($terms as $v) {
                        $img = get_term_meta($v->term_id, 'toad_extra-image', true);
                        $img = is_string($img) ? $img : '';

                        $cat_list .= '<li class="products-terms__item swiper-slide">
                                        <a href="' . esc_url(get_term_link($v->term_id, $post_type)) . '" alt="' . esc_attr($v->name) . '"
                                           style="background-image:url(' . esc_url($img) . ')"
                                           class="products-terms__img"
                                        >
                                            <h3 class="products-terms__text">' . esc_html($v->name) . '</h3>
                                            <div class="index-applications__img-mask"></div>
                                        </a>
                                      </li>';
                    }

                    $cat_list = '<div class="swiper-container products-terms__swiper">
                                    <ul class="swiper-wrapper">' . $cat_list . '</ul>
                                    <div class="swiper-scrollbar products-terms__swiper-scrollbar"></div>
                                 </div>';

                } elseif ($post_style == "products-swiper") {

                    foreach ($terms as $v) {
                        $img = get_term_meta($v->term_id, 'toad_extra-image', true);
                        $img = is_string($img) ? $img : '';

                        $cat_list .= '<li class="type_products_swiper_item">
                                        <a href="' . esc_url(get_term_link($v->term_id, $post_type)) . '" alt="' . esc_attr($v->name) . '" class="products-type__link">
                                           <div class="products-type__img-wrap">
                                             <img src="' . esc_url($img) . '" alt="' . esc_attr($v->name) . '" class="products-type__img largen_img">
                                           </div>
                                           <div class="products-type_div">
                                             <h3 class="products-type__h3">' . esc_html($v->name) . '</h3>
                                             <text class="products-type_text">' . esc_html($v->description) . '</text>
                                             <span class="btn-style-3">view more</span>
                                           </div>
                                        </a>
                                      </li>';
                    }

                } elseif ($post_style == "footer1") {

                    foreach ($terms as $v) {
                        $cat_list .= ' <a class="applications-link" href="' . esc_url(get_term_link($v->term_id, $post_type)) . '" alt="' . esc_attr($v->name) . '">' . esc_html($v->name) . '</a>';
                    }
                }

                break;

            case "applications":
                if ($post_style == "footer") {
                    foreach ($terms as $v) {
                        $cat_list .= ' <a class="applications-link" href="' . esc_url(get_term_link($v->term_id, $post_type)) . '" alt="' . esc_attr($v->name) . '">' . esc_html($v->name) . '</a>';
                    }
                }
                break;

            default:
                $cat_list = "No data";
        }

    } else {
        $cat_list = "<h3>No data</h3>";
    }

    return $cat_list;
}
add_shortcode('get_terms_cat', 'get_terms_cat');





function post_previous_next(){

    // 文章上一篇下一篇[post_previous_next]
    $categories = get_the_category();

    $post_type  = get_queried_object()->post_type;
    $taxonomies = get_object_taxonomies($post_type);

    $post_type = $categories[0]->taxonomy =="category"?"news":$taxonomies[0];
 
    $cat_flag = empty(get_categories(array('type'  => 'toad_'.$post_type,'taxonomy' => $post_type )));

    if($post_type=="news"){
       
     
        $previous_post = get_previous_post_link("%link",'PREVIOUS POST',true);
        $next_post = get_next_post_link('%link','NEST POST',true);
    }elseif($cat_flag){
         // 如果自定义类别没有下面的分类的话是get_next_post_link(),get_previous_post_link()这两个函数是获取不到值的
         $next_post = '<a href="'.get_the_permalink(get_next_post()->ID).'" rel="next">NEST POST</a>';
         $previous_post = '<a href="'.get_the_permalink(get_previous_post()->ID).'" rel="prev">PREVIOUS POST</a>';
        
    }else{
        $previous_post = get_next_post_link("%link",'PREVIOUS POST',true);
        $next_post = get_previous_post_link("%link",'NEST POST',true);
    }

   
    if(get_previous_post()==""&&get_next_post()==""){

        // 只有一篇的时候
        $next_post = '<div>NEST POST</div>';
        $previous_post = '<div>PREVIOUS POST</div>';
       
        
    }elseif(get_next_post()==""){
       
        $next_post = '<div>NEST POST</div>';
      

    }elseif(get_previous_post()==""){
        $previous_post = '<div>PREVIOUS POST</div>';
    }
    return '<div class="pre-and-next-style">'.$previous_post.$next_post.'</div>';


}
// 调用上一篇和下一篇新闻的短代码[post_previous_next]
add_shortcode('post_previous_next','post_previous_next');


// 返回全局数据
function get_global_info($info){

    // 和oxygen一起调用全局数据
    $info = get_option('toad_toad_store')[$info];
   
    if($info == "toad_extra-tellphone"|| $info == "toad_extra-email"){
       
        $tel_arr =explode(',',$global_info);
        if( $tel_arr ){
             $global_info='';
             $tag = $info=="toad_extra-tellphone"?'tel':'mailto';
             foreach( $tel_arr as $k=>$v) {
                 // var_dump(count($tel_arr),$k);
                 $division= count($tel_arr) -1 == $k ?'':' / ';
                 
                 $global_info.='<a href="'.$tag.':'.$v.'">'.$v.$division.'</a>';
             }
        }
     }
    return $info;
}

function get_global_info_shortcode($info_obj = []){

    // ✅ 兼容 WP shortcode 调用：$info_obj 是 $atts
    $info_obj = is_array($info_obj) ? $info_obj : [];

    // ✅ 给默认值，避免 Undefined array key
    $atts = shortcode_atts([
        'info'   => '',
        'social' => '',
    ], $info_obj, 'get_global_info_shortcode');

    $info   = (string)($atts['info'] ?? '');
    $social = (string)($atts['social'] ?? '');

    if ($info === '') {
        return '';
    }

    $global_info = get_global_info($info);

    // 电话 / 邮箱：可能返回空/null，先转字符串再 explode
    if ($info === "toad_extra-tellphone" || $info === "toad_extra-email") {

        $global_info = is_string($global_info) ? $global_info : '';
        $tel_arr = array_filter(array_map('trim', explode(',', $global_info)));

        if (!empty($tel_arr)) {
            $out = '';
            $tag = ($info === "toad_extra-tellphone") ? 'tel' : 'mailto';

            foreach ($tel_arr as $k => $v) {
                $division = ($k === array_key_last($tel_arr)) ? '' : '<i> / </i>';
                $out .= '<span><a href="' . esc_attr($tag) . ':' . esc_attr($v) . '" title="' . esc_attr($tag) . ':' . esc_attr($v) . '">' . esc_html($v) . '</a>' . $division . '</span>';
            }

            return $out;
        }

        return '';
    }

    // 社媒：global_info 可能不是数组，要先判断
    if ($info === "social_media") {

        if (!is_array($global_info) || $social === '') {
            return '';
        }

        foreach ($global_info as $v) {
            $title = isset($v['title']) ? (string)$v['title'] : '';
            if (strtolower($title) === strtolower($social)) {
                $link = isset($v['link']) ? (string)$v['link'] : '';
                if ($link === '') return '';
                return '<a href="' . esc_url($link) . '" title="' . esc_attr($title) . '">' . esc_html($link) . '</a>';
            }
        }

        return '';
    }

    // 默认：直接返回（如果是数组就转空，避免前端输出 Array）
    return is_string($global_info) ? $global_info : '';
}
add_shortcode('get_global_info_shortcode', 'get_global_info_shortcode');




function get_global_social_media($info_obj=[]){

    /***
     *  输出社媒主页
        调用:[get_global_social_media icon-bg="#000"]  
        正常方法调用:get_global_social_media(array('icon-bg'=>'#000')) 
        icon-bg 传颜色值
    */ 

   
    $global_info = get_option('toad_toad_store')['social_media'];
    $icon_bg_color = $info_obj!="" &&$info_obj["icon-bg"]!="" ? $info_obj["icon-bg"]:'';

    $social_media = array(
        "facebook"=> array(
            'icon_svg'=>'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4NCjwhLS0gR2VuZXJhdG9yOiBBZG9iZSBJbGx1c3RyYXRvciAyNS4xLjAsIFNWRyBFeHBvcnQgUGx1Zy1JbiAuIFNWRyBWZXJzaW9uOiA2LjAwIEJ1aWxkIDApICAtLT4NCjxzdmcgdmVyc2lvbj0iMS4xIiBpZD0i5Zu+5bGCXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4Ig0KCSB2aWV3Qm94PSIwIDAgMzAwIDMwMCIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgMzAwIDMwMDsiIHhtbDpzcGFjZT0icHJlc2VydmUiPg0KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4NCgkuc3Qwe2ZpbGw6I0IyQTFBMTt9DQoJLnN0MXtmaWxsLXJ1bGU6ZXZlbm9kZDtjbGlwLXJ1bGU6ZXZlbm9kZDtmaWxsOiNGRkZGRkY7fQ0KPC9zdHlsZT4NCjxnPg0KCTxwYXRoIGNsYXNzPSJzdDEiIGQ9Ik0yMjIuMSwyOS44Yy00LjUtMC42LTIwLTEuOC0zOC0xLjhjLTM3LjcsMC02My42LDIwLjItNjMuNiw1Ny4zdjMySDc3Ljl2NDMuNGg0Mi41VjI3Mmg1MS4xVjE2MC43aDQyLjQNCgkJbDYuNS00My40aC00OC45Vjg5LjZjMC0xMi41LDMuOC0yMS4xLDI0LjQtMjEuMWgyNi4yVjI5Ljh6Ii8+DQo8L2c+DQo8L3N2Zz4NCg==',
        ),

        "youtube"=> array(
            'icon_svg'=>'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4NCjwhLS0gR2VuZXJhdG9yOiBBZG9iZSBJbGx1c3RyYXRvciAyNS4xLjAsIFNWRyBFeHBvcnQgUGx1Zy1JbiAuIFNWRyBWZXJzaW9uOiA2LjAwIEJ1aWxkIDApICAtLT4NCjxzdmcgdmVyc2lvbj0iMS4xIiBpZD0i5Zu+5bGCXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4Ig0KCSB2aWV3Qm94PSIwIDAgMzAwIDMwMCIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgMzAwIDMwMDsiIHhtbDpzcGFjZT0icHJlc2VydmUiPg0KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4NCgkuc3Qwe2ZpbGw6I0IyQTFBMTt9DQoJLnN0MXtmaWxsOiNGRkZGRkY7fQ0KPC9zdHlsZT4NCjxwYXRoIGNsYXNzPSJzdDEiIGQ9Ik0yNzIuMiw3OS42QzI3OCwxMDIuNCwyNzgsMTUwLDI3OCwxNTBzMCw0Ny42LTUuOSw3MC40Yy0zLjMsMTIuNi0xMi44LDIyLjUtMjQuOCwyNS45DQoJYy0yMS45LDYuMS05Ny4zLDYuMS05Ny4zLDYuMXMtNzUuNCwwLTk3LjMtNi4xYy0xMi4xLTMuNC0yMS42LTEzLjMtMjQuOC0yNS45QzIyLDE5Ny42LDIyLDE1MCwyMiwxNTBzMC00Ny42LDUuOC03MC40DQoJQzMxLjEsNjcsNDAuNiw1Nyw1Mi43LDUzLjdjMjEuOS02LjEsOTcuMy02LjEsOTcuMy02LjFzNzUuNSwwLDk3LjMsNi4xQzI1OS40LDU3LjEsMjY4LjksNjcsMjcyLjIsNzkuNnogTTEyNC40LDE5NC44bDc2LjgtNDQuOA0KCWwtNzYuOC00NC44QzEyNC40LDEwNS4yLDEyNC40LDE5NC44LDEyNC40LDE5NC44eiIvPg0KPC9zdmc+DQo=',
        ),
        "twitter"=>array(
            'icon_svg'=>'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4NCjwhLS0gR2VuZXJhdG9yOiBBZG9iZSBJbGx1c3RyYXRvciAyNS4xLjAsIFNWRyBFeHBvcnQgUGx1Zy1JbiAuIFNWRyBWZXJzaW9uOiA2LjAwIEJ1aWxkIDApICAtLT4NCjxzdmcgdmVyc2lvbj0iMS4xIiBpZD0i5Zu+5bGCXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4Ig0KCSB2aWV3Qm94PSIwIDAgMzAwIDMwMCIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgMzAwIDMwMDsiIHhtbDpzcGFjZT0icHJlc2VydmUiPg0KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4NCgkuc3Qwe2ZpbGw6I0IyQTFBMTt9DQoJLnN0MXtmaWxsLXJ1bGU6ZXZlbm9kZDtjbGlwLXJ1bGU6ZXZlbm9kZDtmaWxsOiNGRkZGRkY7fQ0KPC9zdHlsZT4NCjxnPg0KCTxwYXRoIGNsYXNzPSJzdDEiIGQ9Ik0yODIsNjguMWMtOS43LDQuMy0yMC4yLDcuMi0zMS4xLDguNWMxMS4zLTYuOCwxOS44LTE3LjQsMjMuOC0zMGMtMTAuNiw2LjMtMjIuMywxMC44LTM0LjQsMTMuMQ0KCQljLTIwLjQtMjEuOS01NC43LTIzLTc2LjYtMi42Yy0xNC4yLDEzLjMtMjAuMiwzMy4xLTE1LjcsNTJjLTQzLjYtMi4yLTg0LjEtMjIuOC0xMTEuNy01Ni42QzMxLjUsNjAuOSwyOSw3MC4zLDI5LDc5LjkNCgkJYzAsMTguMSw5LDM1LDI0LjEsNDUuMWMtOC42LTAuMy0xNy0yLjYtMjQuNS02Ljh2MC43YzAsMjUuOCwxOC4yLDQ4LDQzLjUsNTMuMWMtOCwyLjItMTYuNCwyLjUtMjQuNSwwLjkNCgkJYzcuMSwyMi4xLDI3LjQsMzcuMiw1MC42LDM3LjZjLTE5LjIsMTUuMS00Mi45LDIzLjItNjcuMywyMy4yYy00LjMsMC04LjYtMC4yLTEyLjktMC43YzI0LjgsMTUuOSw1My42LDI0LjQsODMuMSwyNC4zDQoJCWM5OS43LDAsMTU0LjItODIuNiwxNTQuMi0xNTQuMmMwLTIuMy0wLjEtNC43LTAuMi03QzI2NS42LDg4LjUsMjc0LjgsNzksMjgyLDY4LjEiLz4NCjwvZz4NCjwvc3ZnPg0K',

        ),
        "linkedin"=> array(
            'icon_svg'=>'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4NCjwhLS0gR2VuZXJhdG9yOiBBZG9iZSBJbGx1c3RyYXRvciAyNS4xLjAsIFNWRyBFeHBvcnQgUGx1Zy1JbiAuIFNWRyBWZXJzaW9uOiA2LjAwIEJ1aWxkIDApICAtLT4NCjxzdmcgdmVyc2lvbj0iMS4xIiBpZD0i5Zu+5bGCXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4Ig0KCSB2aWV3Qm94PSIwIDAgMzAwIDMwMCIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgMzAwIDMwMDsiIHhtbDpzcGFjZT0icHJlc2VydmUiPg0KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4NCgkuc3Qwe2ZpbGw6I0IyQTFBMTt9DQoJLnN0MXtmaWxsLXJ1bGU6ZXZlbm9kZDtjbGlwLXJ1bGU6ZXZlbm9kZDtmaWxsOiNGRkZGRkY7fQ0KPC9zdHlsZT4NCjxnPg0KCTxwYXRoIGNsYXNzPSJzdDEiIGQ9Ik0yNzMuNCwyNzMuMmgtNTEuMXYtODBjMC0xOS4xLTAuMy00My42LTI2LjYtNDMuNmMtMjYuNiwwLTMwLjcsMjAuOC0zMC43LDQyLjN2ODEuNGgtNTEuMVYxMDguNmg0OXYyMi41aDAuNw0KCQljNi44LTEyLjksMjMuNS0yNi42LDQ4LjQtMjYuNmM1MS44LDAsNjEuNCwzNC4xLDYxLjQsNzguNFYyNzMuMkwyNzMuNCwyNzMuMnogTTU2LjMsODYuMWMtMTYuNCwwLTI5LjctMTMuMy0yOS43LTI5LjcNCgkJczEzLjMtMjkuNywyOS43LTI5LjdzMjkuNywxMy4zLDI5LjcsMjkuN1M3Mi43LDg2LjEsNTYuMyw4Ni4xeiBNMzAuNywxMDguNmg1MS4ydjE2NC41SDMwLjdWMTA4LjZ6Ii8+DQo8L2c+DQo8L3N2Zz4NCg==',

        ),

        "pinterest"=> array(
            'icon_svg'=>'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4NCjwhLS0gR2VuZXJhdG9yOiBBZG9iZSBJbGx1c3RyYXRvciAyNS4xLjAsIFNWRyBFeHBvcnQgUGx1Zy1JbiAuIFNWRyBWZXJzaW9uOiA2LjAwIEJ1aWxkIDApICAtLT4NCjxzdmcgdmVyc2lvbj0iMS4xIiBpZD0i5Zu+5bGCXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4Ig0KCSB2aWV3Qm94PSIwIDAgMzAwIDMwMCIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgMzAwIDMwMDsiIHhtbDpzcGFjZT0icHJlc2VydmUiPg0KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4NCgkuc3Qwe2ZpbGw6I0IyQTFBMTt9DQoJLnN0MXtmaWxsLXJ1bGU6ZXZlbm9kZDtjbGlwLXJ1bGU6ZXZlbm9kZDtmaWxsOiNGRkZGRkY7fQ0KPC9zdHlsZT4NCjxnPg0KCTxwYXRoIGNsYXNzPSJzdDEiIGQ9Ik0zOS4xLDExMi4xYzAsMjEuMSw5LDUxLjksMzMuOCw1OC45YzAuOSwwLjIsMi4xLDAuNSwyLjksMC41YzUuNywwLDktMTQuOCw5LTE5YzAtNS0xMy43LTE1LjYtMTMuNy0zNi41DQoJCWMwLTQzLjIsMzUuMy03My45LDgxLjEtNzMuOWMzOS4zLDAsNjguNCwyMC44LDY4LjQsNTljMCwyOC42LTEyLjMsODIuMS01Mi4yLDgyLjFjLTE0LjQsMC0yNi43LTkuNy0yNi43LTIzLjYNCgkJYzAtMjAuMywxNS4zLTQwLDE1LjMtNjFjMC0xMi43LTcuOC0yMy4xLTIyLjQtMjMuMWMtMTkuOCwwLTMxLjksMjAuNy0zMS45LDM2LjljMCw5LDEuMiwxOSw1LjYsMjcuM2MtOCwzMS45LTI0LjMsNzkuNS0yNC4zLDExMi40DQoJCWMwLDEwLjIsMS42LDIwLjIsMi42LDMwLjNsMS42LDEuNmwyLjQtMC44YzI5LjEtMzcuMSwyOC4xLTQ0LjQsNDEuMi05Mi45YzcuMSwxMi42LDI1LjUsMTkuNCw0MCwxOS40YzYxLjMsMCw4OC45LTU1LjcsODguOS0xMDUuOA0KCQljMC01My40LTQ5LjUtODguMi0xMDMuOS04OC4yQzk3LjcsMTUuOCwzOS4xLDUyLjUsMzkuMSwxMTIuMXoiLz4NCjwvZz4NCjwvc3ZnPg0K',

        ),
        "whatsapp"=> array(
            'icon_svg'=> 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4NCjwhLS0gR2VuZXJhdG9yOiBBZG9iZSBJbGx1c3RyYXRvciAyNS4xLjAsIFNWRyBFeHBvcnQgUGx1Zy1JbiAuIFNWRyBWZXJzaW9uOiA2LjAwIEJ1aWxkIDApICAtLT4NCjxzdmcgdmVyc2lvbj0iMS4xIiBpZD0i5Zu+5bGCXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4Ig0KCSB2aWV3Qm94PSIwIDAgMzAwIDMwMCIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgMzAwIDMwMDsiIHhtbDpzcGFjZT0icHJlc2VydmUiPg0KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4NCgkuc3Qwe2ZpbGw6I0IyQTFBMTt9DQoJLnN0MXtmaWxsOiNGRkZGRkY7fQ0KPC9zdHlsZT4NCjxwYXRoIGNsYXNzPSJzdDEiIGQ9Ik0xNDkuOSwyOC40Yy02Ny44LDAtMTIyLDU1LjQtMTIyLDEyMmMwLDI2LDcuOSw1MC44LDIyLjYsNzEuMmwtMTEuMywzMi44Yy0xLjEsMi4zLDAsNC41LDEuMSw2LjgNCgljMy40LDEuMSw1LjYsMi4zLDcuOSwxLjFsMzUtMTEuM2M1NS40LDM3LjMsMTMxLjEsMjIuNiwxNjguNC0zMi44czIyLjYtMTMxLjEtMzMuOS0xNjguNEMxOTcuMywzNi4zLDE3My42LDI4LjQsMTQ5LjksMjguNHoNCgkgTTIxOS45LDIwMC4xYy00LjUsOS0xMy42LDE1LjgtMjMuNywxNi45Yy02LjgsMS4xLTE0LjcsMi4zLTQyLjktOWMtMjQuOS0xMi40LTQ1LjItMzAuNS02MS01My4xYy03LjktMTAuMi0xMy42LTIyLjYtMTQuNy0zNi4yDQoJYzAtMTEuMyw0LjUtMjEuNSwxMi40LTI5LjRjMy40LTMuNCw3LjktNC41LDEyLjQtNC41aDQuNWMzLjQsMCw1LjYsMCw3LjksNS42YzIuMyw1LjYsMTAuMiwyMy43LDExLjMsMjZjMS4xLDIuMywxLjEsNC41LDEuMSw2LjgNCgljLTEuMSwyLjMtMi4zLDQuNS00LjUsNS42Yy0xLjEsMi4zLTMuNCwzLjQtNS42LDUuNnMtMy40LDQuNS0xLjEsNy45YzUuNiw5LDEyLjQsMTYuOSwxOS4yLDIzLjdjNy45LDcuOSwxOC4xLDEzLjYsMjguMiwxOC4xDQoJYzMuNCwxLjEsNi44LDEuMSw5LTEuMWMzLjQtMy40LDYuOC03LjksOS0xMi40YzIuMy0zLjQsNS42LTQuNSw5LTIuM2MzLjQsMS4xLDIwLjMsMTAuMiwyMy43LDExLjNjMy40LDIuMyw1LjYsMi4zLDYuOCw0LjUNCglDMjIyLjIsMTg4LjgsMjIyLjIsMTk0LjUsMjE5LjksMjAwLjF6Ii8+DQo8L3N2Zz4NCg==',

        ),
        "instagram"=> array(
            'icon_svg'=> 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4NCjwhLS0gR2VuZXJhdG9yOiBBZG9iZSBJbGx1c3RyYXRvciAyNS4xLjAsIFNWRyBFeHBvcnQgUGx1Zy1JbiAuIFNWRyBWZXJzaW9uOiA2LjAwIEJ1aWxkIDApICAtLT4NCjxzdmcgdmVyc2lvbj0iMS4xIiBpZD0i5Zu+5bGCXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4Ig0KCSB2aWV3Qm94PSIwIDAgMzAwIDMwMCIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgMzAwIDMwMDsiIHhtbDpzcGFjZT0icHJlc2VydmUiPg0KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4NCgkuc3Qwe2ZpbGw6I0IyQTFBMTt9DQoJLnN0MXtmaWxsOiNGRkZGRkY7fQ0KPC9zdHlsZT4NCjxwYXRoIGNsYXNzPSJzdDEiIGQ9Ik0xNTAsMjcuN2MzMy4yLDAsMzcuNCwwLjEsNTAuNCwwLjdjMTMsMC42LDIxLjksMi43LDI5LjcsNS43YzguMSwzLjEsMTQuOSw3LjMsMjEuNywxNC4xDQoJYzYuMiw2LjEsMTEsMTMuNSwxNC4xLDIxLjdjMyw3LjgsNS4xLDE2LjcsNS43LDI5LjdjMC42LDEzLDAuNywxNy4yLDAuNyw1MC40cy0wLjEsMzcuNC0wLjcsNTAuNGMtMC42LDEzLTIuNywyMS45LTUuNywyOS43DQoJYy0zLjEsOC4yLTcuOSwxNS42LTE0LjEsMjEuN2MtNi4xLDYuMi0xMy41LDExLTIxLjcsMTQuMWMtNy44LDMtMTYuNyw1LjEtMjkuNyw1LjdjLTEzLDAuNi0xNy4yLDAuNy01MC40LDAuN3MtMzcuNC0wLjEtNTAuNC0wLjcNCgljLTEzLTAuNi0yMS45LTIuNy0yOS43LTUuN2MtOC4yLTMuMS0xNS42LTcuOS0yMS43LTE0LjFjLTYuMi02LjEtMTEtMTMuNS0xNC4xLTIxLjdjLTMtNy44LTUuMS0xNi43LTUuNy0yOS43DQoJYy0wLjYtMTMtMC43LTE3LjItMC43LTUwLjRzMC4xLTM3LjQsMC43LTUwLjRzMi43LTIxLjksNS43LTI5LjdjMy4xLTguMiw3LjktMTUuNiwxNC4xLTIxLjdjNi4xLTYuMiwxMy41LTExLDIxLjctMTQuMQ0KCWM3LjgtMywxNi43LTUuMSwyOS43LTUuN0MxMTIuNiwyNy44LDExNi44LDI3LjcsMTUwLDI3Ljd6IE0xNTAsODguOGMtMzMuOCwwLTYxLjIsMjcuNC02MS4yLDYxLjJzMjcuNCw2MS4yLDYxLjIsNjEuMmMwLDAsMCwwLDAsMA0KCWMzMy44LDAsNjEuMi0yNy40LDYxLjItNjEuMkMyMTEuMiwxMTYuMiwxODMuOCw4OC44LDE1MCw4OC44eiBNMjI5LjUsODUuOGMwLTguNC02LjgtMTUuMy0xNS4zLTE1LjNjLTguNCwwLTE1LjMsNi44LTE1LjMsMTUuMw0KCXM2LjgsMTUuMywxNS4zLDE1LjNDMjIyLjcsMTAxLjEsMjI5LjUsOTQuMiwyMjkuNSw4NS44eiBNMTUwLDExMy4zYzIwLjMsMCwzNi43LDE2LjQsMzYuNywzNi43cy0xNi40LDM2LjctMzYuNywzNi43DQoJcy0zNi43LTE2LjQtMzYuNy0zNi43UzEyOS43LDExMy4zLDE1MCwxMTMuM3oiLz4NCjwvc3ZnPg0K',

        )
        
    );

    if ($global_info != "") {

    // PHP 8 兼容：必须先初始化
    $global_item = '';

    foreach ($global_info as $k => $item) {

        $title = $item['title'] ?? '';

        $icon_bg = ($item['image'] ?? '') === ''
            ? '<span class="social-media__icon" style="background-image:url(' . ($social_media[strtolower($title)]['icon_svg'] ?? '') . ')"></span>'
            : '<img src="' . ($item['image'] ?? '') . '" class="social-media__icon"/>';

        $global_item .=
            '<li class="social-media__item">
                <a href="' . ($item['link'] ?? '#') . '"
                   class="social-media__link"
                   style="background-color:' . ($icon_bg_color ?? '') . '"
                   title="' . esc_attr(strtolower($title)) . '">
                    ' . $icon_bg . '
                </a>
             </li>';
    }

    $global_info = '<ul class="social-media-list">' . $global_item . '</ul>';
}


    return $global_info;

}

add_shortcode('get_global_social_media','get_global_social_media');








function yt_shortcode_function( $atts = array() ) 
{
    // set up default parameters
     // 设置youtube视频第一次只加载图片，视频点击后才加载
    // [youtube_video id="6vJAS0clFK8"]
    extract(shortcode_atts(array(
        'id'    => 'test'
    ), $atts));
    
    return '<div class="youtube-video-container">
               <div class="youtube-video__wrap">
                    <img class="youtube-video__img" 
                         src="https://img.youtube.com/vi/'. $id .'/maxresdefault.jpg" 
                         iframe-src="https://www.youtube.com/embed/'. $id .'?autoplay=1"
                         alt="Youtube video Cover image">
                    <div class="youtube-video__icon">
                    
                    </div>
                </div>
            </div>';
}

add_shortcode('youtube_video', 'yt_shortcode_function');




// 调用标签
function get_the_post_tags($tags=[]){


    /*
    ** [get_the_post_tags  tags="all" style="list"]    获取全部的
        [get_the_post_tags  tags="" style="post"]      获取当前某一篇的tags
        tags="all" 所有的tag
        tags=""    当前文章的tags
        style="list" 这个样式和结构自己设置
    */
   
    $style = $tags["style"];
    $tags  = $tags["tags"] =="all"? get_tags():get_the_tags();

	
   
	if($tags){
        switch ($style)
        {
            case "list":
                // <h2 class="quick-links-title"></h2>
                $tag_list='<ul class="tags-list news-tag-wrap">';
                foreach ( $tags as $tag ) {
            
                    // $tag_link = get_tag_link( $tag->term_id );
                    $tag_list.= '<li><a href="/?tag='.$tag->slug.'">'.$tag->name.'</a></li>';

                }
                $tag_list.="</ul>";

            break;

            case "post":
                $tag_list='<ul class="tags-list">';
                
                foreach ( $tags as $tag ) {
                    $cur =  $tag == end($tags)?'':',';
                    $tag_list.= '<li class="news-detail-tags__item"><a href="/?tag='.$tag->slug.'" class="news-detail-content-tags__link">'.$tag->name.'</a>'.$cur.'</li>';
                }
                
                $tag_list.='</ul>';
                break;

            default:
                    $post_list="No data";

        }



	}
	return $tag_list;
}

add_shortcode('get_the_post_tags', 'get_the_post_tags');


function products_list_cat_info() {
    $custom_tax_name = strpos(get_queried_object()->name, 'toad_') == 0 ? str_replace('toad_', "", get_queried_object()->name) : get_queried_object()->name;
    $products_list_cat_info = '';

    if ($custom_tax_name != "products") {
        $category_id = get_queried_object()->term_id;
        $category_term_meta = get_term_meta($category_id);

        $category_info = $category_term_meta["toad_category-info"][0];
        $category_img = $category_term_meta["toad_extra-image"][0];

        $parent = get_term_by('id', $category_id, 'products');
        $parent_id = $parent->parent == 0 ? $category_id : $parent->parent;

        $all_cur = $parent_id == $category_id ? 'cur' : '';

        $terms = get_terms('products', 'orderby=menu_order&hide_empty=0&parent=' . $parent_id);
        $terms_item = '';

        if ($terms) {
            foreach ($terms as $k => $v) {
                $cur = $v->term_id == $category_id ? 'cur' : '';

                $terms_item .= '<li class="swiper-slide category-terms__item">
                                    <a href="' . get_term_link($v->term_id, 'products') . '"
                                       alt="' . $v->name . '"
                                       title="' . $v->name . '"
                                       class="category-terms__link ' . $cur . '"
                                    >' . $v->name . '</a>
                                </li>';
            }

            $terms_list = '<div class="swiper-container category-terms">
                                <ul class="swiper-wrapper category-terms__ul">
                                    <li class="swiper-slide category-terms__item">
                                        <a href="' . get_term_link($parent_id, 'products') . '"
                                        alt="' . $parent->name . '"
                                        title="' . $parent->name . '"
                                        class="category-terms__link ' . $all_cur . '"
                                        >All</a>
                                    </li>' . $terms_item . '
                                </ul>
                            </div>';
        }

        $category_img = '<div class="category-info__img-wrap"><img src="' . $category_img . '" alt="' . get_queried_object()->name . '" class="category-info__img"></div>';
        $category_info = '<div class="category-info__info-wrap">
                            <h2 class="category-info__category-name">' . get_queried_object()->name . '</h2>
                            <div class="category-info__info">
                                <h3 class="category-info__advertising-slogan">' . $category_term_meta["toad_advertising-slogan"][0] . '</h3>
                                ' . wpautop($category_info) . '
                            </div>
                            <a href="' . get_permalink(135) . '" class="btn-style-2 category-info__btn">' . get_the_title(135) . '</a>
                        </div>';

        $products_list_cat_info = '<div class="category-info">
                                      <div class="category-info__content">
                                          ' . $category_info . '
                                      </div>
                                      ' . $category_img . '
                                  </div>
                                  ' . $terms_list;

        return $products_list_cat_info;
    }
}
add_shortcode('products_list_cat_info', 'products_list_cat_info');

// 获取博客分类
function ry_get_top_category($args = []) {
    $post_type = get_post_type();
    $page_taxonomy = !empty(get_object_taxonomies($post_type)) ? get_object_taxonomies($post_type)[0] : false;

    if (!$page_taxonomy) {
        return '<div class="error">未找到分类法</div>';
    }

    $terms = get_terms([
        'taxonomy'   => $page_taxonomy,
        'orderby'    => 'term_order',
        'hide_empty' => false,
        'parent'     => 0,
    ]);

    if (is_wp_error($terms) || empty($terms)) {
        return '<div class="error">分类获取失败</div>';
    }

    $cat_arr = []; // 确保不误过滤分类
    $result = '';

    if (isset($args['type']) && $args['type'] == 'home') {
        $result = '<div class="swiper-container youlike  youlike-swiper home_youlike"><div class="swiper-wrapper">';

        foreach ($terms as $v) {
            if (!in_array($v->term_id, $cat_arr)) {
                $img_url = function_exists('z_taxonomy_image_url') ? z_taxonomy_image_url($v->term_id) : "";
                $result .= '<div class="swiper-slide youlike-item">
                    <a href="' . get_term_link($v->term_id, $page_taxonomy) . '">
                        <p class="youlike-item-p">' . esc_html($v->name) . '</p>
                        <div class="youlike-item-img"><img src="' . esc_url($img_url) . '"/></div>
                    </a>
                </div>';
            }
        }

        $result .= '</div><div class="swiper-pagination"></div>
            <div class="rj_buttom">
                <div class="iconfont icon-jiantou1 next"></div>
                <div class="iconfont icon-jiantou2 prev"></div>
            </div>
        </div>';
    } else {
        $result = '<div class="rj_product">';

        foreach ($terms as $v) {
    if (!in_array($v->term_id, $cat_arr)) {
        $img_url = function_exists('z_taxonomy_image_url') ? z_taxonomy_image_url($v->term_id) : "";

        $result .= '<div class="rj_news_product_item">
            <a href="' . get_term_link($v->term_id, $page_taxonomy) . '" class="rj_news_product_item_a">
                <h3 class="rj_news_product_item_h3 SenBold-font">' . ($v->name === 'Blog' ? 'ALL' : esc_html($v->name)) . '<em class="iconfont icon-yuanquankong">(' . intval($v->count) . ')</em></h3>
            </a>
        </div>';
    }
}


        $result .= '</div>';
    }

    return $result;
}

if (!defined('OXYGEN_IFRAME')) { 
    add_shortcode('get_top_category', 'ry_get_top_category');
}

function them_get_cat_banner($type="post"){
    $cat_obj =new ToadCategory();
    // var_dump($cat_obj);
    switch($type["type"])
    {
         case "news-details":
            // 详情页面
            $category = get_the_category();//默认获取当前所属分类
            $term_id= $category[0]->term_id;
            $cat_img  = $cat_obj->return_cat_paras($term_id,true)["toad_banner"][0];

            global $post;
            $post_id=$post->ID;
            $post_banner= get_post_meta( $post_id, 'toad_banner_images', true);/*获取当前文章的banner*/

            $cat_img = $post_banner == '' ?  $cat_img :  $post_banner;/*如果当前文章有banner就要当前文章的banner否则就要分类的banner*/
        
            if($cat_img){
              echo'<script>
                      document.querySelector(".news-details-banner").style.backgroundImage="url('.$cat_img.')";

                    </script>';
            }
          break;
          case "products":
            // 分类页面
            $category = get_queried_object();//默认获取当前所属分类
            $term_id  = $category->term_id;
            $cat_img  = $cat_obj->return_cat_paras($term_id,true)["toad_banner"][0];
        //   var_dump($cat_img);
            if($cat_img){
              echo'<script>
                      document.querySelector(".product-list-banner").style.backgroundImage="url('.$cat_img.')";
  
                    </script>';
            }
          break;
    }

}
add_shortcode('them_get_cat_banner', 'them_get_cat_banner');

// 将以下代码添加到主题的 functions.php 或代码片段插件中
function custom_woocommerce_breadcrumb_shortcode() {
    ob_start();
    if (function_exists('woocommerce_breadcrumb')) {
        woocommerce_breadcrumb();
    }
    return ob_get_clean();
}
add_shortcode('woo_breadcrumb', 'custom_woocommerce_breadcrumb_shortcode');