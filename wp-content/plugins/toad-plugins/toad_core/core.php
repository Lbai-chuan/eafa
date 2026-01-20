<?php

namespace ToadCore;



require __DIR__ .'/db/db.class.php';
require __DIR__ .'/pages/toad_type.php';
require __DIR__ .'/category/toad_category.php';
require __DIR__ .'/category/no_category.php';
require __DIR__ .'/category/toad_menu.php';
require __DIR__ .'/fields/toad_fields.php';
require __DIR__ .'/route/pinyin_slugs.php';//slug 中文转拼音
require __DIR__ .'/route/toad_route.php';



// require __DIR__ .'/db/table.class.php';
$toad_product=new RegisteType('product');
// $toad_video=new RegisteType('video');
$toad_case=new RegisteType('case');
$toad_download=new RegisteType('download');
$toad_faq=new RegisteType('faq');
// $toad_faq=new RegisteType('exhibition');
// $toad_model=new RegisteType('model','matching-oem-parts');
    // texnomy=>post_type
$channel_array=[
        'faqs'=>PARA_PREFIX.'faqs',
        'news'=>'post',
        // 'models'=>PARA_PREFIX.'models',
        // 'videos'=>PARA_PREFIX.'videos',  
        'products'=>PARA_PREFIX.'products',  
        'cases'=>PARA_PREFIX.'cases',  
        
];
define( 'TOAD_CHANNEL', $channel_array); 
      


// global $wpdb;
// $wpdb->query( "DELETE FROM wp_posts WHERE post_type = 'toad_certificate' or post_type = 'toad_download'" );
// $wpdb->query( "DELETE FROM wp_postmeta WHERE post_id NOT IN (SELECT id FROM wp_posts)" );
// $wpdb->query( "DELETE FROM wp_term_relationships WHERE object_id NOT IN (SELECT id FROM wp_posts)" );