<?php

namespace ToadCore;

use ToadCore\ToadCategory;



class ToadRoute{
     
  var $type_name,$slug;

  private $post_type_arr,$not_details_post_type;


  // 类型名称, url别名，默认使用类型名称作为别名
  function __construct($post_type_arr,$not_details_post_type) {
      $this->post_type_arr=is_array($post_type_arr)&&!is_null($post_type_arr)?$post_type_arr:['product','project'];
      // $this->not_details_post_type = is_array($not_details_post_type)&&!is_null($not_details_post_type)?$not_details_post_type:['faq'];
  }
    
  
    // 识别url   
  function type_url(){
    
        
     $type_arr = $this->post_type_arr;

     $not_details_post_type=$this->not_details_post_type;
     

   
 
    
    //  组合层级 事例
    
    //   '^'.$v.'/([^/]*)/([^/]*)/([^/]*)/([^/]*)/([^/]*)?',
    //     'index.php?toad_'.$v.'=$matches[5]',
    $regex_arr=[];
    for($k=0;$k<5;$k++)
    {
             if($k==0){ $regex_arr[0]='/([^/]*)'; }
             else{ $regex_arr[$k]=$regex_arr[$k-1].'/([^/]*)'; }
     }
    


    
     foreach ($type_arr as $v)
     {   
     

        // var_dump('toad_'.$v.'s');
        // var_dump($v,get_categories(array('type' =>'toad_'.$v.'s','taxonomy' => $taxonomies.'s')));
      

      
        //  var_dump($not_details_post_type);
    
      

        //  最多5层路由,结合层级
          for($i=count($regex_arr); $i>=1; $i--)
          {   
              $first_regex = '^'.$v.$regex_arr[$i-1].'?';
            //   echo '<br/>'.$first_regex.'<'.$i.'><br/>';
              
              // 增加一个判断，很多频道都是没有分类的
              if($i==1&&count(get_categories(array('type'  => 'toad_'.$v.'s','taxonomy' => $v.'s')))!=0)
              { 
                  // 第一级作为类别,后面s 是因为类型什么的都是s
                  $second_query = 'index.php?'.$v.'s=$matches['.$i.']';
               
                
              }
             
                  // 最后一个作为文章的id
              else
              {   
               
               
                 $second_query = 'index.php?toad_'.$v.'s=$matches['.$i.']';
                 
              }
             

              add_rewrite_rule(
                    $first_regex,
                    $second_query,
                    'top'
                 );
    
          }
     }
    
}

  function ry_flush_url(){
      global $wp_rewrite;
      $wp_rewrite->flush_rules();
        
  }
    
    
  function ry_post_type_link(){
      
        add_filter('post_type_link', array($this,'custom_products_link'), 1, 3);
        add_action('save_post', array($this,'custom_products_link'), 1, 3);
        add_filter( 'custom_permalink_before_saving', array($this,'custom_products_link'), 1, 3);
  } 
      
   // build url

 
function custom_products_link($link, $post = 0)
{
    if (!$post) return $link;

    // PHP 8: $post 可能是 ID / 0
    if (is_numeric($post)) {
        $post = get_post((int)$post);
    }
    if (!$post || !is_object($post) || empty($post->post_type)) {
        return $link;
    }

    // draft 直接走预览链接
    if (($post->post_status ?? '') === "draft") {
        return home_url('?' . 'p=' . $post->ID . '&preview=true');
    }

    $taxonomy_arr = explode('_', (string)$post->post_type);

    // 期望形如: toad_products / toad_projects ...
    if (count($taxonomy_arr) < 2 || empty($taxonomy_arr[1])) {
        return $link;
    }

    $taxonomy_type = $taxonomy_arr[1];              // e.g. products
    $type_slug     = rtrim($taxonomy_type, "s");    // e.g. product

    // 不在你的自定义类型里就不改链接
    if (!is_array($this->post_type_arr) || !in_array($type_slug, $this->post_type_arr, true)) {
        return $link;
    }

    $final_slug = false;

    // 取该 post 的 terms
    $cat_arr = get_the_terms($post->ID, $taxonomy_type);
    if (!empty($cat_arr) && is_array($cat_arr) && !is_wp_error($cat_arr)) {
        $final_slug = $cat_arr[0]->slug ?? false;
    }

    if ($final_slug) {
        return home_url($type_slug . '/' . $final_slug . '/' . $post->post_name);
    }

    return $link;
}


   
    
}

