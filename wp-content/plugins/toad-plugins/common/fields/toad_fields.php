<?php

/**
* Toad Fields
* Author: Toad 
* Author url: https://toadtech.cloud/
* Version: 2.0
**/

use ToadCore\ToadFields;
use ToadCore\ToadDB;
use ToadCore\ToadCategory;
use ToadCore\ToadOptionImportClass;
use ToadCore\ToadOptionsFields;
use ToadCore\ToadPostmetaField;
use ToadCore\ToadTermmetaFeild;


require TOAD_COMMON_LANG.'/en_lang.php';


// c返回用户信息
// 管理员控制入口
$current_user=ToadOptionsFields::check_users();
 
//  当前登陆的用户名
if($current_user)
{
    $user_nick_name=$current_user->user_nicename;
}



// prepfix
$store_prefix='store_';
$factory_prefix='fac_';
// Current user nickname (PHP 8+ safe)
$user_nick_name = '';

if (function_exists('wp_get_current_user')) {
    $toad_user = wp_get_current_user();

    // wp_get_current_user() 在未登录时也会返回对象，所以要判断 exists/ID
    if ($toad_user && (method_exists($toad_user, 'exists') ? $toad_user->exists() : !empty($toad_user->ID))) {
        // 优先 nickname，其次 display_name，其次 user_login
        $user_nick_name = $toad_user->nickname ?: ($toad_user->display_name ?: ($toad_user->user_login ?? ''));
    }
}



$page_info = array(
  'full_name'  => 'Toad Dev',
  'optionname' => 'toad_store',
  'child'      => false,
  'desc'       => '<a href="https://toadtech.cloud/">'.CORE_NAME.'</a> welcome you  <i style="color:red"> '.$user_nick_name.'!</i>' ,
  'filename'   => 'toad_store'
);
$page_options=[];

$page_options[] = array(
  'id'=>"tips",
  'desc' => 'welcome you '.$user_nick_name.'! <br/> connect succefully!',
  'type' => 'show_warning'
);
 
$page_options[] = array(
  'name' => '联系邮箱',
  'id'   => PARA_PREFIX.'extra-email',
  'desc' => '<i>联系邮箱多个邮箱用 , 隔开</i>',
  'std'  => '官网联系邮箱',
  'type' => 'text'
);

$page_options[] = array(
  'name' => '联系电话',
  'id'   => PARA_PREFIX.'extra-tellphone',
  'desc' => '<i>联系电话多个电话用 , 隔开</i>',
  'std'  => '官网联系电话',
  'type' => 'text'
);

$page_options[] = array(
  'name' => 'WhatsApp',
  'id'   => PARA_PREFIX.'whatsapp',
  'desc' => '<i>WhatsApp多个WhatsApp用 , 隔开</i>',
  'std'  => 'WhatsApp',
  'type' => 'text'
);



$page_options[] = array(
  'name' => '国内地址',
  'id'   => PARA_PREFIX.'extra-cn-address',
  'desc' => '<i>联系地址</i>',
  'std'  => '国内地址',
  'type' => 'text'
);




$page_options[] = array(
  'name' => 'Input And Upload',
  'id'   => 'social_media',
  'desc' => '请输入社交媒体平台',
  'std'  => '',
  'subtype' => array(
    array(
      'name' => 'Title',
      'id'   => 'title',
      'desc' => 'Title for image.',
      'std'  => '',
      'type' => 'text'
    ),
    array(
      'name' => 'Color',
      'id'   => 'color',
      'desc' => 'Please select a color.',
      'std'  => '',
      'type' => 'color',
    ),
    array(
      'name' => 'Link',
      'id'   => 'link',
      'desc' => 'Link for image',
      'std'  => '',
      'type' => 'text'
    ),
    array(
      'name' => 'Image',
      'id'   => 'image',
      'desc' => 'Pleas upload a image, Or fill the blank with image uri.',
      'std'  => '',
      'button_text' => 'Upload',
      'type' => 'upload'
    ),
  ),
  'type' => 'group', //Look here.
  'multiple'    => true
);

$option_page = new ToadOptionsFields($page_options, $page_info);

 
// 　全局设置
// 用户详情

$child_info = array(
  'full_name'   => 'Global Settings',
  'optionname'  => 'sku-global',
  'child'=>true,
  'desc'        => '<a href="www.under-construction.com">'.CORE_NAME.'</a>',
  'filename'    => 'toad_global_center',
  'access'      => "toad_admin",
  'parent_slug' => 'toad_store',
);


$child_option = array();

/**first tab**/
$child_option[] = array(
  'name' => 'Type SKU',
  'id'   => 'web_global_settings',
  'type' => 'open',
);


$cat_db=new ToadCategory();
$cat_result=$cat_db::return_top_category_as_type();
$cat_name_arr=[];
 
    //   每个顶级类别当作一个频道,并且属于有自己的sku,用逗号来区分
    //   $top_caterory=get_terms('products','parent=0&hide_empty=0&order=desc');
    //   print_r($top_caterory);
foreach ($cat_result as $k => $v) {

        
            
            $sku_id='type_sku_'.$v['term_id'];
            // 给下面提供名称
            $cat_name_arr[$sku_id]=['name'=>$v['name'],'cat_id'=>$v['term_id']];
            $child_option[] = array(
              'name' => $v['name'].' 品牌',
              'id'   => $sku_id,
              'desc' => '请用英文逗号将各个属性隔开,比如 <i style="color:red"> [ size,color,style ]</i>',
              'std'  => 'size,color,style',
              'type' => 'textarea'
                );
 }

$child_option[] = array(
  'type' => 'close',
);

// --------------------------------------
/**first tab**/
$child_option[] = array(
  'name' => 'SKU DATA',
  'id'   => 'tags_settings',
  'type' => 'open',
);


$get_sku_option=get_option('toad_sku-global');
$get_sku_option=is_null($get_sku_option)||$get_sku_option==''?[]:$get_sku_option;
foreach ($get_sku_option as $ok=>$ov)
{     
    
 
 
if(strpos($ok,'type_sku_')===0)
{
    
  $child_option[] = array(
      'id'=>"tips",
      'desc' => '-----'.$cat_name_arr[$ok]['name'].'品牌'.'-----',
      'type' => 'show_warning'
   );
   
   $sku_items=explode(',',$ov);
   foreach ($sku_items as $item) 
   {
              
            $child_option[] = array(
              'name' =>  $item.'属性值',
              'id'   =>  'sku_data_'.$cat_name_arr[$ok]['cat_id'].'_'.$item,
              'desc' => '请用英文逗号将各个属性隔开',
              'std'  => '300x300,400x400,500x500',
              'type' => 'text'
            );
            
    }
      }
      
    
}


$child_option[] = array(
  'type' => 'close',
);


$child_page = new ToadOptionsFields($child_option, $child_info);


// for post  ---------------------------------------------- ----------------------------------------------
// 额外字段
// 页面tab卡切换
$tab_conf = array(
  'title' => 'SKU DATA',
  'id'=>'tab_box',
  'page'=>array('toad_products'),
  'context'=>'normal',
  'priority'=>'low',
  'tab'=>true
);

$tab_meta = array();


// 第一个切换卡  type 为open的类型为tab类型，type的close状态为tab的结束状态，中间为增加和处理元素
/**first tab**/
$tab_meta[] = array(
  'name' => 'Normal SKU',
  'id'   => 'tab_first',
  'type' => 'open'
);


// 如果get不到就用post到,save动作的时候会post这个id

$post_id = isset($_GET['post']) ? absint($_GET['post']) : 0;
if ($post_id <= 0) {
    $post_id = isset($_POST['post_ID']) ? absint($_POST['post_ID']) : 0;
}


$options_result=ToadFields::return_postmeta_sku_arr($post_id,'items');
// print_r($options_result);


// foreach ($options_result as $v )
// {
    
//     $tab_meta[] = array(
//     'name'    => $v['type'].'的属性值:',
//     'id'      => PARA_PREFIX.$v['type'],
//     'desc'    => '请选择此产品的'.$v['type'].'的属性值',
//      'std'     => array('300x300'),
//      'subtype' => $v['subtype'],
//       'type'    => 'checkbox'
//     );
// }

// $tab_meta[] = array(
//   'name' => 'File Upload Example',
//   'id'   => 'upload_example',
//   'desc' => 'Please upload a file, Or fill the blank with file uri.',
//   'std'  => '',
//   'button_text' => 'Upload',
//   'type' => 'upload'
// );


// $tab_meta[] = array(
//   'name'    => 'Hot Products',
//   'id'      => 'hot_products',
//   'desc'    => '是否是热门',
//   'std'     => 'hot_products',
//   'subtype' => ['Hide','Show'],
//   'type'    => 'radio',
//   'multiple'    => false,
//   'quick_edit'=>true
// );

// $tab_meta[] = array(
//   'name' => 'Products Cover image',
//   'id'   => PARA_PREFIX.'cover_image',
//   'desc' => 'Please upload some images,images size 1200px*1200px',
//   'std'  => '',
//   'button_text' => 'Add Images',
//   'type' => 'gallery'
// );

$tab_meta[] = array(
  'name' => 'Products Gallarys',
  'id'   => PARA_PREFIX.'gallary',
  'desc' => 'Please upload some images,images size 1200px*1200px',
  'std'  => '',
  'button_text' => 'Add Images',
  'type' => 'gallery'
);

// $tab_meta[] = array(
//   'name' => 'Products color',
//   'id'   => PARA_PREFIX.'color_image',
//   'desc' => 'Please upload some images,images size 50px*50px',
//   'std'  => '',
//   'button_text' => 'Add Images',
//   'type' => 'gallery'
// );


// $tab_meta[] = array(
//   'name'  => 'Products Excerpt',
//   'id'    => PARA_PREFIX.'products_excerpt',
//   'desc'  => 'Products Excerpt',
//   'std'   => 'Default',
//   'media' => 1,
//   'type'  => 'tinymce'
// );
// $tab_meta[] = array(
//   'name'  => 'Products comment',
//   'id'    => PARA_PREFIX.'extra-editor-comment',
//   'desc'  => 'comment',
//   'std'   => 'Default',
//   'media' => 1,
//   'type'  => 'tinymce'
// );

// $tab_meta[] = array(
//   'name' => 'Model',
//   'id'   => PARA_PREFIX.'model',
//   'desc' => '<i>Model</i>',
//   'std'  => 'A1-001',
//   'type' => 'text',
//   'quick_edit'=>true //设置quick_edit参数为true，这个文本框Input Example就会出现在文章快速编辑中。
// );


$tab_meta[] = array(
  'type' => 'close'
);


// 第二个切换卡
/**second tab**/
// $tab_meta[] = array(
//   'name' => 'Group And Multiple',
//   'id'   => 'tab_second',
//   'type' => 'open'
// );

// $tab_meta[] = array(
//   'name' => 'Input Multiple Example',
//   'id'   => 'text_multiple_example',
//   'desc' => 'Set the multiple as true, The field is multiple.',
//   'std'  => 'Hello ashuwp.',
//   // 新增开关
//   'multiple' => true,
//   'type' => 'text'
// );


// $tab_meta[] = array(
//   'type' => 'close'
// );


$tab_box = new ToadPostmetaField($tab_meta, $tab_conf,$tab_meta);





// for post  ---------------------------------------------- ----------------------------------------------

// 页面tab卡切换
$tab_conf = array(
  'title' => 'Extra DATA',
  'id'=>'tab_box',
  'page'=>array('toad_cases'),
  'context'=>'normal',
  'priority'=>'low',
  'tab'=>true
);


$tab_meta = array();


// 第一个切换卡  type 为open的类型为tab类型，type的close状态为tab的结束状态，中间为增加和处理元素
/**first tab**/
$tab_meta[] = array(
  'name' => 'Extra ',
  'id'   => 'tab_first',
  'type' => 'open'
);


$tab_meta[] = array(
  'name' => 'cases',
  'id'   => 'tab_first',
  'type' => 'open'
);
// $tab_meta[] = array(
//   'name' => 'Projects banner',
//   'id'   =>  PARA_PREFIX.'banner',
//   'desc' => '<i>banner</i>',
//   'std'  => 'banner url',
//   'type' => 'upload'
// );
$tab_meta[] = array(
  'name' => 'Location',
  'id'   => PARA_PREFIX.'location',
  'desc' => '<i>Location:</i>',
  'std'  => 'USA',
  'type' => 'text',
  'multiple' => false,
  'quick_edit'=>true
);
$tab_meta[] = array(
  'name' => 'Timeline',
  'id'   => PARA_PREFIX.'timeline',
  'desc' => '<i>Timeline:</i>',
  'std'  => '14 December 2025',
  'type' => 'text',
  'multiple' => false,
  'quick_edit'=>true
);

// $tab_meta[] = array(
//   'name'    => 'Home page show or hide',
//   'id'      => 'home_page_show_or_hide',
//   'desc'    => '是否出现在首页',
//   'std'     => 'home_page_show_or_hide',
//   'subtype' => ['Hide','Show'],
//   'type'    => 'radio',
//   'multiple'    => false,
//   'quick_edit'=>true
// );



// $tab_meta[] = array(
//   'name' => 'Gallarys',
//   'id'   => PARA_PREFIX.'gallary',
//   'desc' => 'Please upload some images.',
//   'std'  => '',
//   'button_text' => 'Add Images',
//   'type' => 'gallery'
// );

// $tab_meta[] = array(
//   'name' => 'Extra Image',
//       'id'   => PARA_PREFIX.'extra-image',
//       'desc' => 'Please upload a image, Or fill the blank with image uri.',
//       'std'  => '',
//       'button_text' => 'Upload',
//       'type' => 'upload'
// );

// $tab_meta[] = array(
//   'name'  => 'Projects description',
//   'id'    => PARA_PREFIX.'extra-editor',
//   'desc'  => 'you can add more content',
//   'std'   => 'Projects description',
//   'media' => 1,
//   'type'  => 'tinymce'
// );

$tab_meta[] = array(
  'type' => 'close'
);


$tab_box = new ToadPostmetaField($tab_meta, $tab_conf,$tab_meta);





// for post  --------------------------------------------------------------------------------------------
// 页面tab卡切换
$tab_conf = array(
  'title' => 'Extra DATA',
  'id'=>'tab_box',
  'page'=>array('toad_videos'),
  'context'=>'normal',
  'priority'=>'low',
  'tab'=>true
);


$tab_meta = array();


// 第一个切换卡  type 为open的类型为tab类型，type的close状态为tab的结束状态，中间为增加和处理元素
/**first tab**/
$tab_meta[] = array(
  'name' => 'Extra ',
  'id'   => 'tab_first',
  'type' => 'open'
);


$tab_meta[] = array(
  'name' => 'video',
  'id'   => 'tab_first',
  'type' => 'open'
);

$tab_meta[] = array(
  'name' => 'video url',
  'id'   => PARA_PREFIX.'extra-video',
  'desc' => '<i>视频地址</i>',
  'std'  => 'https://www.youtube.com/watch?v=qgcX0y1Nzhs',
  'type' => 'text',
  'quick_edit'=>true
);
// $tab_meta[] = array(
//   'name' => 'video describe',
//   'id'   => PARA_PREFIX.'extra-describe',
//   'desc' => '<i>视频描述</i>',
//   'std'  => 'video describe',
//   'type' => 'tinymce'
// );

// $tab_meta[] = array(
//   'name' => 'Gallarys',
//   'id'   => PARA_PREFIX.'gallary',
//   'desc' => 'Please upload some images.',
//   'std'  => '',
//   'button_text' => 'Add Images',
//   'type' => 'gallery'
// );

// $tab_meta[] = array(
//   'name' => 'Extra Image',
//       'id'   => PARA_PREFIX.'extra-image',
//       'desc' => 'Please upload a image, Or fill the blank with image uri.',
//       'std'  => '',
//       'button_text' => 'Upload',
//       'type' => 'upload'
// );

// $tab_meta[] = array(
//   'name'  => 'Extra Editor',
//   'id'    => PARA_PREFIX.'extra-editor',
//   'desc'  => 'you can add more content',
//   'std'   => 'Hello, world.',
//   'media' => 1,
//   'type'  => 'tinymce'
// );

$tab_meta[] = array(
  'type' => 'close'
);


$tab_box = new ToadPostmetaField($tab_meta, $tab_conf,$tab_meta);


// for post  ---------------------------------------------- ----------------------------------------------

// 页面tab卡切换
$tab_conf = array(
  'title' => 'Extra DATA',
  'id'=>'tab_box',
  'page'=>array('toad_downloads'),
  'context'=>'normal',
  'priority'=>'low',
  'tab'=>true
);

$tab_meta = array();


// 第一个切换卡  type 为open的类型为tab类型，type的close状态为tab的结束状态，中间为增加和处理元素
/**first tab**/
$tab_meta[] = array(
  'name' => 'Extra ',
  'id'   => 'tab_first',
  'type' => 'open'
);


$tab_meta[] = array(
  'name' => 'Appendix',
  'id'   => PARA_PREFIX.'Appendix',
  'desc' => 'Please upload some files.',
  'std'  => '',
  'button_text' => 'Add Files',
  'type' => 'upload',
  'multiple' => 'false'
);



$tab_meta[] = array(
  'type' => 'close'
);


$tab_box = new ToadPostmetaField($tab_meta, $tab_conf,$tab_meta);



/*****taxonomy feild ******/
$toad_terms_feild = array();
$taxonomy_cof = array('category','post_tag','products','projects','faqs','video');
$toad_terms_feild[] = array(
  'name' => 'Category cover',
      'id'   => PARA_PREFIX.'extra-image',
      'desc' => 'Category images on the list page',
      'std'  => '',
      'button_text' => 'Upload',
      'type' => 'upload'
);
$toad_terms_feild[] = array(
  'name' => 'Banner',
      'id'   => PARA_PREFIX.'banner',
      'desc' => 'Please upload a image, Or fill the blank with image uri.',
      'std'  => '',
      'button_text' => 'Upload',
      'type' => 'upload'
);
// $toad_terms_feild[] = array(
//   'name' => 'Category Advertising Slogan',
//  'id'   => PARA_PREFIX.'advertising-slogan',
//  'desc' => 'Advertising Slogan',
//  'std'  => '',
//  // 'button_text' => 'Upload',
//  'type' => 'text'
// );

// $toad_terms_feild[] = array(
//        'name' => 'Category info',
//       'id'   => PARA_PREFIX.'category-info',
//       'desc' => 'Please fill in the classification information',
//       'std'  => '',
//       // 'button_text' => 'Upload',
//       'type' => 'tinymce'
// );

// $toad_terms_feild[] = array(
//   'name' => 'Banner',
//       'id'   => PARA_PREFIX.'banner',
//       'desc' => 'Please upload a image, Or fill the blank with image uri.',
//       'std'  => '',
//       'button_text' => 'Upload',
//       'type' => 'upload'
// );


// $toad_terms_feild[] = array(
//       'name' => 'Gallery',
//       'id'   => PARA_PREFIX.'gallery-image',
//       'desc' => 'Add Gallery',
//       'std'  => '',
//       'button_text' => 'Upload',
//       'type' => 'gallery'
// );



// $toad_terms_feild[] = array(
//   'name'      => 'other abstract',
//   'id'        => 'toad_cat_abstract',
//   'desc'      => 'other abstract',
//   'std'       => 'Default content',
//   'edit_only' => false,
//   'type'      => 'textarea'
// );

// $toad_terms_feild[] = array(
//   'name'      => 'other abstract2',
//   'id'        => 'toad_cat_abstract2',
//   'desc'      => 'other abstract2',
//   'std'       => 'Default content',
//   'edit_only' => false,
//   'type'      => 'textarea'
// );







// $toad_terms_feild[] = array(
//   'name' => 'Extra Icon',
//       'id'   => PARA_PREFIX.'extra-icon',
//       'desc' => 'Please upload a icon-image, Or fill the blank with image uri.',
//       'std'  => '',
//       'button_text' => 'Upload',
//       'type' => 'upload'
// );


$toad_termmeta_feild = new ToadTermmetaFeild($toad_terms_feild, $taxonomy_cof);




// for post  ---------------------------------------------- ----------------------------------------------

// 页面tab卡切换
$tab_conf = array(
  'title' => 'Extra DATA',
  'id'=>'tab_box',
  'page'=>array('toad_exhibitions'),
  'context'=>'normal',
  'priority'=>'low',
  'tab'=>true
);

$tab_meta = array();


// 第一个切换卡  type 为open的类型为tab类型，type的close状态为tab的结束状态，中间为增加和处理元素
/**first tab**/
$tab_meta[] = array(
  'name' => 'Extra',
  'id'   => 'tab_first',
  'type' => 'open'
);

$tab_meta[] = array(
  'name' => '展会时间',
  'id'   => PARA_PREFIX.'extra-date',
  'desc' => '<i>展会时间</i>',
  'std'  => '2021.11.11-2021.3.11',
  'type' => 'text'
);

$tab_meta[] = array(
  'name' => '展会地点',
  'id'   => PARA_PREFIX.'extra-address',
  'desc' => '<i>展会地点</i>',
  'std'  => 'ShangHai',
  'type' => 'text'
);

$tab_meta[] = array(
  'type' => 'close'
);


$tab_box = new ToadPostmetaField($tab_meta, $tab_conf,$tab_meta);
 


// for post  ---------------------------------------------- ----------------------------------------------
// 页面tab卡切换
$tab_conf = array(
  'title' => 'Extra DATA',
  'id'=>'tab_box',
  'page'=>array('post'),
  'context'=>'normal',
  'priority'=>'low',
  'tab'=>true
);
// $tab_meta[] = array(
//   'name' => '新闻详情banner',
//   'id'   => PARA_PREFIX.'banner_images',
//   'desc' => 'Please upload some images.',
//   'std'  => '',
//   'button_text' => 'Add banner Images',
//   'type' => 'gallery'
// );


$tab_meta = array();


// 第一个切换卡  type 为open的类型为tab类型，type的close状态为tab的结束状态，中间为增加和处理元素
/**first tab**/
$tab_meta[] = array(
  'name' => 'Extra',
  'id'   => 'tab_first',
  'type' => 'open'
);

$tab_meta[] = array(
  'name' => 'banner',
  'id'   => PARA_PREFIX.'banner_images',
  'desc' => 'Please upload some images.',
  'std'  => '',
  'button_text' => 'Upload',
  'type' => 'upload'
);

$tab_meta[] = array(
  'type' => 'close'
);


$tab_box = new ToadPostmetaField($tab_meta, $tab_conf,$tab_meta);