<?php

namespace ToadCore;

use ToadCore\ToadCategory;



class ToadRoute{
     
  var $type_name,$slug;

  private $post_type_arr;


  // 类型名称, url别名，默认使用类型名称作为别名
  function __construct($post_type_arr) {
      $this->post_type_arr=is_array($post_type_arr)&&!is_null($post_type_arr)?$post_type_arr:['product','project'];
  }
    
  
    // 识别url   
  function type_url(){
    
        
     $type_arr=$this->post_type_arr;
 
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
        //  最多5层路由,结合层级
          for($i=count($regex_arr); $i>=1; $i--)
          {   
              $first_regex = '^'.$v.$regex_arr[$i-1].'?';
            //   echo '<br/>'.$first_regex.'<'.$i.'><br/>';
              if($i==1)
              { 
                  // 第一级作为类别,后面s 是因为类型什么的都是s
                  $second_query='index.php?'.$v.'s=$matches['.$i.']';
              }
                  // 最后一个作为文章的id
              else
              {   
                //   其他级作为详情
                  $second_query= 'index.php?toad_'.$v.'s=$matches['.$i.']';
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

 
function custom_products_link( $link, $post = 0 ){
    
   
   
    // var_dump($post->ID);
    //  print_r($post);
    
    // print_r($post->post_type); 
     
  $taxonomy_arr=explode('_',$post->post_type);
  $taxonomy_type=$taxonomy_arr[1];
      //  去除最后一个字符
  $type_slug=rtrim($taxonomy_type, "s");



  if($post->post_status=="draft")
  {
    
    $link= home_url( $type_slug.'/?p=' . $post->ID.'&preview=true');
    return $link;

  }
    
    //  print_r($taxonomy_arr);
     
     if(!is_array($taxonomy_arr)&&is_null($taxonomy_arr))
     {
         return $link;
     }

  
     
      //   Array ( [0] => toad [1] => products )
   
    //  var_dump($type_slug);
     
    //  var_dump($this->post_type_arr);
    // var_dump("sa0");
    //  是否在规定的自定义类别里面
     if(!in_array($type_slug,$this->post_type_arr))
     {
     
         return $link;
        //  var_dump("sa2");
     }
      
    //  var_dump("sa3");
     $final_slug=false;
    //  $cat=new ToadCategory();
    //  $top_id=$cat->return_top_cat_by_postid($post->ID,true);
     
     

    //  var_dump("sa4");
    //   var_dump($top_id);
    //  if($top_id){
        //  $top_cat_info=get_term_by('id',$top_id,$taxonomy_type);
         
        //  var_dump($top_cat_info); 
 
         $top_slug=$top_cat_info->slug;
         
         $cat_arr=get_the_terms($post->ID,$taxonomy_type);
        //  var_dump($cat_arr);
         if($cat_arr)
         {
            // var_dump("s7");
            //  if($cat_arr[0]->parent==0)
            //  {
            //      $final_slug=$top_slug;
            //  }
            //  else{
            //     var_dump("s8");
                 $second_slug=$cat_arr[0]->slug;
                 $final_slug=$second_slug;
            //  }
         }

         
         
        
    //  }
     
    //  var_dump($final_slug);
    //  var_dump("s11");
    //  var_dump($post);
     if($final_slug)
     {
         return home_url( $type_slug.'/' . $final_slug.'/'.$post->post_name);
     }
     else{
         return $link;
     }
   

}

   
    
}

