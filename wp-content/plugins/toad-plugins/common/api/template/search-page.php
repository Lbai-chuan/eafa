<?php

    // 分割路由
    $cur_url=cur_page_url();
    strpos($cur_url,'page') !== false?preg_match_all("/(\/search\/)(.*)(?)(\/page)/", $cur_url, $matches): preg_match_all("/(\/search\/)(.*)(?)(\/)/", $cur_url, $matches);
    $search_info = explode('_',$matches[2][0]);//频道
    $channgel = $search_info[0]==""?"news":$search_info[0];//频道
    $keywords = $search_info[1];//关键词
    global $wp_query;

    $current_page=$wp_query->query_vars['pagee'];//获取当前页面页码
    // 搜索组件
    $search_el='<div class="search-tool search-list-tool-el">
                    <input type="text" placeholder="Search" search-type="'.$channgel.'">
                    <svg t="1665553497772" class="icon" viewBox="0 0 1024 1024" version="1.1" p-id="2395" width="400" height="400"><path d="M730.351308 804.961649c201.67103-116.434824 270.768358-374.309564 154.333535-575.980594S510.37528-41.787303 308.70425 74.64752 37.935891 448.957084 154.370715 650.628114s374.309564 270.768358 575.980593 154.333535z m-30.117647-52.165295C527.383957 852.591177 306.330833 793.360172 206.53601 620.510467S165.972192 226.607639 338.821897 126.812815s393.902828-40.563818 493.697652 132.285887 40.563818 393.902828-132.285888 493.697652z" p-id="2396"></path><path d="M410.081015 190.001934C266.365627 272.976052 213.103952 451.180594 292.313364 588.37532a30.117647 30.117647 0 0 0 52.165295-30.117647C282.300776 450.562422 324.652534 308.877817 440.198662 242.167229a30.117647 30.117647 0 0 0-30.117647-52.165295z" p-id="2397"></path><path d="M648.068366 782.914001m52.165295-30.117647l0 0q52.165295-30.117647 82.282942 22.047648l90.352942 156.495885q30.117647 52.165295-22.047648 82.282942l0 0q-52.165295 30.117647-82.282942-22.047648l-90.352941-156.495885q-30.117647-52.165295 22.047647-82.282942Z" p-id="2398"></path></svg>
                </div>';


    // 搜索组件可选频道输出所有的自定义频道
    $args = array(
        'public'   => true,
        '_builtin' => false
            
    ); 

    $output = 'names'; // or objects
    $operator = 'and'; // 'and' or 'or'
    $taxonomies = get_taxonomies( $args, $output, $operator );
    if ( $taxonomies ) {
        $cur=$channgel=='news'?"cur":'';
        $results_taxonomies='<div class="search-taxonomies-swiper swiper-container"><ul class="search-post-type swiper-wrapper">
                <li class="swiper-slide '.$cur.'"><a href="/search/news_'.$keywords.'">News</a></li>';
        $not_taxonomy = ['certificates'];
        foreach ( $taxonomies  as $taxonomy ) {
            if(!in_array($taxonomy, $not_taxonomy)){
                $cur=$taxonomy==$channgel?"cur":'';
                $results_taxonomies.='<li class="'.$cur.' swiper-slide"><a href="/search/'.$taxonomy.'_'.$keywords.'">' . $taxonomy . '</a></li>';
            }   
        }
        $results_taxonomies.='</ul></div>';
    }


   
    // 设置查询数据
    $current_page = $current_page==null?"1":$current_page;//没有pages的时候获取到null需要强制赋值
    $args= array(
        'post_type' => $channgel == "news"?"post":'toad_'.$channgel,//自定义文章类型
        'orderby' => 'menu_order',
        'order' => 'DESC',
        's'=> $keywords,
        'paged' => $current_page, //当前页
    );

    $search_query =new WP_Query( $args ); 

    // 输出文章列表模板文件写在这里面
      switch ($channgel){
        
            case "products":
             
                
                if ( $search_query){
                 
                    foreach($search_query->posts as $k=>$v){
                    $post_id=$v->ID;
                 
               
                   
                    $results_item.='<li class="products-item" >
                                        <a href="'.get_permalink($post_id).'" class="products-list__link" title="'.get_the_title($post_id).'">
                                            <div class="products-list__img-wrap">
                                            <img src="'.wp_get_attachment_image_src(get_post_thumbnail_id($post_id),'full')[0].'" class="products-list__img" alt="'.get_the_title($post_id).'">
                                            </div>
                                            <div class="products-list__text-content">
                                                    <h3 class="products-list__title">'.get_the_title($post_id).'</h3>
                                                <div class="products-list__excerpt text-ov3">'.get_the_excerpt($post_id).'</div>
                                                <div class="products-list__more">>> More Details</div>
                                            </div>
                                        </a>
                                    </li>';
                         }
                    }
              
            break;

            case "news":
              
            
             
                if ( $search_query){
                 
                    foreach($search_query->posts as $k=>$v){
                        $post_id=$v->ID;
                        $results_item.='<li  class="news-list__item" data-id="div_block-20-102">
                                                <div class="news-list__item-wrap">
                                                <a title="'.get_the_title($post_id).'" href="'.get_the_permalink($post_id).'" class="news-list__img-wrap">
                                                        <div class="news-list__time-wrap">
                                                            <span class="news-list__time-d">'.get_the_time('d',$post_id).'</span>
                                                            <span class="news-list__time-m">'.get_the_time('M',$post_id).'</span>
                                                        </div>
                                                        <img src="'.wp_get_attachment_image_src(get_post_thumbnail_id($post_id),'full')[0].'" alt="'.get_the_title($post_id).'" class="news-list__img">
                                                </a>
                                                <h3 class="news-list__title"><a title="'.get_the_title($post_id).'" href="'.get_the_permalink().'" class="news-list__title-link">'.get_the_title($post_id).'</a></h3>
                                                <div class="news-list__excerpt text-ov2">'.get_the_excerpt($post_id).'</div>
                                                <a title="'.get_the_title($post_id).'" href="'.get_the_permalink($post_id).'" class="news-list__more">More Details</a>
                                            </div>
                                        </li>';
                    }
                  
                }
            break;

            case "videos":
                if ( $search_query){
                 
                    foreach($search_query->posts as $k=>$v){
                        $post_id=$v->ID;
                        $results_item.='<li  class="videos-item" >
                                            <div video-address="'.get_post_meta($post_id, 'toad_extra-video', true).'" class="videos-list__link" title="'.get_the_title($post_id).'">
                                                <div class="videos-list__img-wrap">
                                                    <img src="'.wp_get_attachment_image_src(get_post_thumbnail_id($post_id),'full')[0].'" alt="'.get_the_title($post_id).'" class="videos-list__img">
                                                </div>
                                                <div class="videos-list__txt-content">
                                                    <h3 class="videos-list__title">'.get_the_title($post_id).'</h3>
                                                    <div  class="videos-list__excerpt text-ov3">'.get_the_excerpt($post_id).'</div>
                                                </div>
                                            </div>
                                        </li>';
                    }
                  
                }
            break;

            case "projects":
                if ( $search_query){
                 
                    foreach($search_query->posts as $k=>$v){
                        $post_id=$v->ID;
                        $results_item.='<li class="projects-list__item">
                                            <a href="'.get_the_permalink($post_id).'" style="background-image:url('.wp_get_attachment_image_src(get_post_thumbnail_id($post_id),'full')[0].')"
                                                                title="'.get_the_title($post_id).'"
                                                                class="projects-list__link">
                                                    <h3 class="projects-list__title">'.get_the_title($post_id).'</h3>
                                            </a>
                                        </li>';
                    }
                  
                }
              
            break;

            case "downloads":
                if ( $search_query){
                 
                    foreach($search_query->posts as $k=>$v){
                        $post_id=$v->ID;
                        $results_item.='<li class="downloads-list__item">
                                            <div class="downloads-list__item-wrap"  appendix='.get_post_meta($post_id, 'toad_Appendix', false)[0].'>
                                                <div title="'.get_the_title($post_id).'"  class="downloads-list__img-wrap" download="'.get_the_title().'">
                                                        <img src="'.wp_get_attachment_image_src(get_post_thumbnail_id($post_id),'full')[0].'" alt="'.get_the_title($post_id).'" class="downloads-list__img">
                                                </div>
                                                <h3 class="downloads-list__title">
                                                    <div title="'.get_the_title($post_id).'"  class="downloads-list__title-link">'.get_the_title($post_id).'</div>
                                                </h3>
                                            </div>
                                        </li>';
                    }
                  
                }
              
            break;

            case "faqs":
              
                if ( $search_query){
                 
                    foreach($search_query->posts as $k=>$v){
                        $post_id=$v->ID;
                       
                        $results_item.='<li class="faqs-list__item">
                                                <div class="faqs-list__content">
                                                    <h3 class="faqs-list__item-title">'.$v->post_title.'<span class="faqs-list__item-icon"></span></h3>
                                                    <div class="faqs-list__item-content">'.wpautop($v->post_content).'</div>
                                                </div>
                                        </li>';
                            }
                    }
            break;
    
            default:
                $post_list="No data";
      }


    

    $total_pages = $search_query -> max_num_pages; //总共多少页
    // 输出页码
    $big = 999999999; // need an unlikely integer
    $pagination = paginate_links( array(
        'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
        'format' => '?paged=%#%',
        'current' => max( 1, get_query_var('paged') ),
        'total' => $total_pages, //总页数
        'current' => $current_page, //当前页数
    ) );

    if($results_item!=""){
        $results_list = '<ul class="search-results-list '.$channgel.'-list">'.$results_item.'</ul>';
    }else{
        $results_list = '<h2>No Results</h2>';
    }


    if($pagination!=null){
        $pagination ='<div class="oxy-repeater-pages-wrap"><div class="oxy-repeater-pages">'.$pagination.'</div></div>';
    }


echo $search_el.$results_taxonomies.$results_list.$pagination;