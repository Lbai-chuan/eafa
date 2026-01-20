<?php
namespace ToadCore;


class ToadCategory extends ToadDB{
    
   var $parameters=[];
   private $_parameters=[];
      // 类型名称, url别名，默认使用类型名称作为别名
  function __construct($parameters=[]) {
      
    // 类别搜索条件参数为 cat_para（PHP 8.0 兼容写法）
if (!isset($parameters['cat_para']) || !is_array($parameters['cat_para'])) {
    $parameters['cat_para'] = array(
        'type'       => 'toad_products',
        'hide_empty' => 0,
        'taxonomy'   => 'products',
    );
}

// 注意：这里必须用 $this->_parameters（不要写 $this->$_parameters）
$this->_parameters = $parameters;

  
  }
//  生成带——线的类别
function generate_categories(){
      
    $result = [];
    $cat_para = $this->_parameters['cat_para'] ?? array();
$category = get_categories($cat_para);

    
    if(empty($category)){
        return false;
    }

    $new_category = [];
    foreach($category as $key => $value){
        $new_category[$value->cat_ID] = $value;
        
        // 添加其他属性,比如封面图
        
    }

    foreach($new_category as $key => $value){
        
        $path = $this->generate_category_path($new_category,$value->cat_ID);
        $new_category[$key]->path=$path;
        
        
        $path_arr=explode('_',$path);
        ksort($path_arr);
        
        // 添加链接
        $link_url='/';
        foreach ($path_arr as $v)
        {
            foreach ($category as $v2)
            {
                if($v==$v2->cat_ID)
                {
                    $link_url.=$v2->slug.'/';
                }
            }
        
        }
        
        $new_category[$key]->link_url=rtrim($link_url, "/");
        
        
   
    }
   
    foreach($new_category as $key => $value){
        $value->path_description = str_pad('', count(explode('_', $value->path))-2, '- ');
        $value->path_depth = count(explode('_', $value->path))-1;
        $result[$value->path] = $value;
    }
    ksort($result);
    uksort($result, array($this, 'cmp_path'));
    return $result;
}

//按路径键名排序函数
function cmp_path($a, $b){
    $a_explode = explode('_', $a);
    $a_count = count($a_explode);
    $b_explode = explode('_', $b);
    $b_count = count($b_explode);
    if($a_count != $b_count){
        $i_count = $a_count < $b_count ? $a_count : $b_count;
        $a_sub = '';
        $b_sub = '';
        for($i=0;$i<$i_count;$i++){
            $a_sub .= $a_explode[$i];
            $b_sub .= $b_explode[$i];
        }
        if($a_sub != $b_sub){
            return $i_count == $a_count ? 1 : -1;
        }else{
            return $i_count == $a_count ? -1 : 1;
        }
    }else{
        for($i=0;$i<$a_count;$i++){
            if($a_explode[$i] == $b_explode[$i]){
                continue;
            }
            return $a_explode[$i] > $b_explode[$i] ? 1 : -1;
        }
    }
}

//递归生成分类层级关系路径
function generate_category_path($category, $cat_id){
    if($category[$cat_id]->parent == 0){
        $category[$cat_id]->path = $category[$cat_id]->parent.'_'.$category[$cat_id]->cat_ID;
        return $category[$cat_id]->path;
    }else{
        return $this->generate_category_path($category, $category[$cat_id]->parent).'_'.$category[$cat_id]->cat_ID;
    }
}

 
// 返回带级别数组的分类
function return_layer_category(){
    
     $categories=$this->generate_categories();
     $new_array=[];
     foreach ($categories as $k=>$v)
     {  
         $depth=$v->path_depth;
         $k_arr=explode('_',$k);
         $k_arr_count=count($k_arr);
         //  这里根据层级来区分归类存储数据
         $new_array[$depth][]=$v;
       
     }
   
    //  print_r($new_array);
   
     
     return $new_array;
     
    
}


// 返回带级别的数组分类及其子分类,二维数组
function return_layer_children_category(){
      
     $new_array=$this->return_layer_category();
    //  print_r($new_array);
      
     $tree_arr=[];
     $tree_arr['layers']=$new_array;
     ksort($new_array);
    // 循环级别
    foreach ($new_array as $k=>$v)
    {
        // echo $k.'<br/>';
        // 这里的$k要小于这个长度,因为下面还有一个$k+1;
        if($k<count($new_array))
        {
                //循环第一级
            foreach ($v as $k2=>$v2)
            {  
                $path=$v2->path;
                // echo $path.'<br/>---start-'.$k2.'--<br/>';
                // $tree_arr[$path]=$v2;
                
                 //循环第一级
                foreach ($new_array[$k+1] as $k3=>$v3)
                {
                    $next_path=$v3->path;
                   
                    //  出现在0 位置,通过匹配路径来返回对应的下一层的所有类别,可能不止一个.
                    if(strpos($next_path,$path)===0)
                    {
                        //  echo $next_path.'<br/>====<br/>';
                         $tree_arr['layers_children'][$path][$next_path]=$v3;
                    }
   
                }
            }
        }
    
        
    }
         
    // var_dump($tree_arr);
    return  $tree_arr;
    
}


function return_layers_children_arr(){
    
    return  $this->object_to_array($this->return_layer_children_category());
}

// 返回类别树
function return_cat_tree(){
    
    $layers_children=$this->return_layer_children_category();
    // print_r($layers_childres);
    $new_arr=[];
    if(isset($layers_children['layers']))
    {
        // echo 'xasd<br/>';
        foreach ($layers_children['layers'] as $k=>$v)
        {
            foreach ($v as $v2)
            {
                 $key_path=$v2->path;
                 
                 $new_arr[$k][$key_path]=$v2; 
            //   如果只是第一层,则只会找到第一层的children类别
                if(isset($layers_children['layers_children'][$key_path]))
                {
                    // 但是所有层循环以后,那么对应的key将会补齐他的子类.或者覆盖,使之完整
                    $new_arr[$k][$key_path]->children=$layers_children['layers_children'][$key_path];
                }
            }
            
        }
    }
    
    ksort($new_arr);
    return $this->object_to_array($new_arr[1]);
    
    
}

static function return_top_category_as_type(){
   
   
   $sql="select b.*,a.taxonomy from wp_term_taxonomy as a LEFT JOIN wp_terms as b ON a.term_id=b.term_id WHERE
   a.parent=0 and a.taxonomy='products'"; 
   $cat_result=ToadDB::get_union_result($sql);
   return $cat_result;

}


function return_top_cat_by_postid($post_id){

    $top_id = false;

    $post_id = (int)$post_id;
    if ($post_id <= 0) {
        return $top_id;
    }

    // 取文章关联的 term_id
    $sql = "select b.term_id
            from wp_term_relationships as a
            LEFT JOIN wp_term_taxonomy as b ON a.term_taxonomy_id=b.term_taxonomy_id
            WHERE a.object_id={$post_id}";
    $cat_result = ToadDB::get_union_result($sql);

    // ✅ 关键修复：文章没选分类时，cat_result 为空，直接返回 false
    if (empty($cat_result) || !is_array($cat_result) || empty($cat_result[0]['term_id'])) {
        return $top_id;
    }

    $its_cat_id = (int)$cat_result[0]['term_id'];

    // 返回所有类别id的父子级关系
    $sql2 = "select a.term_id,a.parent from wp_term_taxonomy as a";
    $all_terms = ToadDB::get_union_result($sql2);
    $all_terms = is_array($all_terms) ? $all_terms : [];

    if (empty($all_terms)) {
        return $top_id;
    }

    $this->return_zero($its_cat_id, $all_terms, $top_id);

    return $top_id;
}


// 返回顶级
function return_zero($cat_id,$all_terms,&$top_id){

   
    foreach ($all_terms as $v)
    {
 
        if($cat_id==$v['term_id'])
        {
            
            if($v['parent']!=0)
            {
                $this->return_zero($v['parent'],$all_terms,$top_id);
            }
            else{
             
                $top_id=$v['term_id'];
                 
          
            }
        }
        
    }
    return $top_id;
 
}


function return_top_category($type_taxonomy){
    
    $terms =get_terms($type_taxonomy, 'hide_empty=0&parent=0' ); 
    $terms=(!is_null($terms)&&count($terms)>0&&$terms!="")?$terms:[];
    return $terms;
    
}



function return_cat_paras($cat_slug,$is_id=false)
{
  
    if($is_id)
    {
        $result=get_term_meta($cat_slug);
    }
    else{
        $result=get_category_by_slug($cat_slug);
    }
  
  
    return $result;
}

function return_cat_link($type_slug,$cat_slug)
{
    return '/'.$type_slug.'/'.$cat_slug;
}
/**
 * 对象 转 数组
 *
 * @param object $obj 对象
 * @return array
 */
 
 function return_cat_info($cat_slug)
 {   
     $taxonomy = $this->_parameters['cat_para']['taxonomy'] ?? '';
$terms = $taxonomy ? get_terms($taxonomy, array('hide_empty' => 0)) : array();

     
     $cat_info=[];
     foreach ($terms as $v){
 
         if($v->slug==$cat_slug)
         {
             $cat_info=$v;
             break;
         }
     }
     return $this->object_to_array($cat_info);
     
 }
 
function object_to_array($obj) {
    $obj = (array)$obj;
    foreach ($obj as $k=>$v) {
        if (gettype($v) == 'resource') {
            return;
        }
        if (gettype($v) == 'object' || gettype($v) == 'array') {
            $obj[$k] = (array)$this->object_to_array($v);
        }
    }
 
    return $obj;
}


 

}

