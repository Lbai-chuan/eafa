<?php
	$terms =get_terms('products','orderby=menu_order&hide_empty=0&parent=0');

    $cat_obj_info = get_queried_object();//获取当前的类别信息
 
    if($cat_obj_info->name == "toad_products" && $terms){
        $cat_list='<ul class="products-list-cat">';
        foreach($terms as $k=>$v){

            $cur= $v->term_id==$current_cat_id ?'cur':"";

            $sub_term = get_terms("products", 'orderby=term_order&hide_empty=0&parent='.$v->term_id);
            $cat_meta = get_term_meta($v->term_id);
            
           

            $cat_list.='<li class="products-list-cat__item" style="background-image:url('.$cat_meta["toad_extra-image"][0].')"><div class="products-list-cat__content">
                                <h3 class="products-list-cat__title">'.$v->name.'</h3><div class="products-list-cat__link-wrap">';
                                
                                if($sub_term){
                                    foreach($sub_term as $k2=>$v2){
                                        $cat_list.='<a href="'.get_term_link($v2->term_id,$post_type).'" alt="'.$v2->name.'" class="products-list-cat__link">'.$v2->name.'</a>';
                                    }
                                }else{
                                    $cat_list.='<a href="'.get_term_link($v->term_id,$post_type).'" alt="'.$v->name.'" class="products-list-cat__link">View All</a>';
                                }
             $cat_list.='</div></div></li>';
                          
           
        }
        $cat_list.="<ul>";
        echo $cat_list;
    }else{

    


        global $wp_query;

       
       
        if ( $wp_query->have_posts()): 
          
            while ( $wp_query->have_posts()):$wp_query->the_post();  

                    $post_item.='<li class="products-list__item">
                                    <a href="'.get_permalink().'" class="products-list__link" title="'.get_the_title().'">
                                        <div class="products-list__img-wrap">
                                          <img src="'.wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()),'full')[0].'" class="products-list__img" alt="'.get_the_title().'">
                                        </div>
                                        <h3 class="products-list__title">'.get_the_title().'</h3>
                                    </a>
                                </li>';
               
            endwhile;
            $post_list='<ul class="products-list">'.$post_item.'</ul>';
          
        endif;  

        wp_reset_postdata();       


        // 分页    
        $big = 999999999; // need an unlikely integer
        $pagination = paginate_links(array(
            'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
            'format' => '?paged=%#%',
            'current' => max( 1, get_query_var('paged') ),
            'total' => $wp_query->max_num_pages,
        ));
        if($pagination!=null){

            $pagination ='<div class="oxy-repeater-pages-wrap"><div class="oxy-repeater-pages">'.$pagination.'</div></div>';
        }

        $right= '<div class="layout-large"><h2 class="layout-large__title">'.get_queried_object()->name.'</h2>'.$post_list.$pagination.'</div>';




       


        // left
        $terms =get_terms('products', 'orderby=menu_order&hide_empty=0&parent=0' ); 
        if($terms){
            $cat_list.='<h3 class="layout-small__title sidebar-cat__title">Product Category</h3><div class="sidebar-cat__wrap"><ul class="sidebar-cat">';
            foreach($terms as $k=>$v){
                $cur = $current_cat_id == $v->term_id ? "cur" :'';
                $terms2 =get_terms('products', 'orderby=menu_order&hide_empty=0&parent='.$v->term_id ); 

                $cur= $v->term_id==get_queried_object()->term_id?'cur':'';

                $cat_list.='<li class="sidebar-cat_item">
                              
                                <a href="'.get_term_link($v->term_id,'products').'" class="sidebar-cat_link '.$cur.'">'.$v->name.'</a>';
                              if($terms2){
                                $cat_list.='<ul class="sidebar-cat_sub-cat">';
                                foreach($terms2 as $k2=>$v2){
                                    $cur= $v2->term_id==get_queried_object()->term_id?'cur':'';


                                    $cat_list.='<li class="sidebar-cat_sub-cat-item"><a href="'.get_term_link($v2->term_id,'products').'" class="sidebar-cat_sub-cat-link '.$cur.'">'.$v2->name.'</a></li>';
                                }
                                $cat_list.='</ul>';

                              }   
                $cat_list.='</li>';
            }
            $cat_list.='</ul></div>';
     
        }

        $post_arr=array(
      
                'post_type' => 'toad_products',
                'meta_query'=>array(
                                array(
                                    'key'=>'hot_products',//是否首页显示
                                    'value'=>1
                                    )
                ) 
        );
                    
        $post_list = query_posts( $post_arr );   

        if($post_list){
            foreach($post_list as $k=>$v){
                $hot_products.='<li class="products-list-hot-product__item">
                                    <a class="products-list-hot-product__item-link" href="'.get_the_permalink($v->ID).'" title="'.get_the_title($v->ID).'" alt="'.get_the_title($v->ID).'">
                        
                                        <div class="products-list-hot-product__img-wrap">
                                            <div class="products-list-hot-product__img" style="background-image:url('.wp_get_attachment_image_src(get_post_thumbnail_id($v->ID),'full')[0].')"></div>
                                        </div>
                        
                                        <div class="products-list-hot-product__text-wrap">
                                            <h3 class="layout-small__title text-ov3">'.get_the_title($v->ID).'</h3>
                        
                                        </div>
                                        
                                    </a>
                                    
                                </li>';
            }

            wp_reset_postdata();     
        }

        $left ='<div class="layout-small">'.$cat_list.' 
                    <div class="products-list__search">
                        <h3 class="products-list__search-title layout-small__title">Search Product You Like</h3>
                        <div class="search-tool">
                                <input type="text" placeholder="Search" search-type="products">
                                <svg t="1665553497772" class="icon" viewBox="0 0 1024 1024" version="1.1" p-id="2395" width="400"
                                    height="400">
                                    <path
                                        d="M730.351308 804.961649c201.67103-116.434824 270.768358-374.309564 154.333535-575.980594S510.37528-41.787303 308.70425 74.64752 37.935891 448.957084 154.370715 650.628114s374.309564 270.768358 575.980593 154.333535z m-30.117647-52.165295C527.383957 852.591177 306.330833 793.360172 206.53601 620.510467S165.972192 226.607639 338.821897 126.812815s393.902828-40.563818 493.697652 132.285887 40.563818 393.902828-132.285888 493.697652z"
                                        p-id="2396"></path>
                                    <path
                                        d="M410.081015 190.001934C266.365627 272.976052 213.103952 451.180594 292.313364 588.37532a30.117647 30.117647 0 0 0 52.165295-30.117647C282.300776 450.562422 324.652534 308.877817 440.198662 242.167229a30.117647 30.117647 0 0 0-30.117647-52.165295z"
                                        p-id="2397"></path>
                                    <path
                                        d="M648.068366 782.914001m52.165295-30.117647l0 0q52.165295-30.117647 82.282942 22.047648l90.352942 156.495885q30.117647 52.165295-22.047648 82.282942l0 0q-52.165295 30.117647-82.282942-22.047648l-90.352941-156.495885q-30.117647-52.165295 22.047647-82.282942Z"
                                        p-id="2398"></path>
                                </svg>
                        </div>
                    </div>
                    <div class="products-list-hot-product__wrap">
                        <h3 class="layout-small__title">Hot Products</h3>
                        <ul class="products-list-hot-product">'.$hot_products.'</ul>
                    </div>
                    
                </div>';


        
      
        echo $left.$right;

    }


