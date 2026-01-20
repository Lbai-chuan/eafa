<?php

use ToadCore\ToadRoute;

//自定义路由
function toad_local_route() {
 

    add_rewrite_tag('%pagee%', '([0-9]+)');
    add_rewrite_tag('%keywords%', '([^&]+)');

    // 返回搜索页面
    add_rewrite_rule(
        '^search/([^/]*)/page/([0-9]+)/?',
        'index.php?page_id=190&keywords=$matches[1]&pagee=$matches[2]',
        'top'
   );
   
      // 返回搜索页面
    add_rewrite_rule(
        '^search/page/([0-9]+)/?',
        'index.php?page_id=190&keywords=&pagee=$matches[1]',
        'top'
  );
   
          // 返回搜索页面
     add_rewrite_rule(
        '^search/([^/]*)/?',
        'index.php?page_id=190&keywords=$matches[1]',
        'top'
     );
     

     
    $type_slug = ['product','project','faq','certificate','download'];

// 明确声明：哪些类型不需要详情页（按你业务自行调整）
$not_details_post_type = ['faq','download']; // 例如 faq 不需要详情页

$rr = new ToadRoute($type_slug, $not_details_post_type);

    $rr->type_url();
    $rr->ry_post_type_link();
    $rr->ry_flush_url();

	
}

add_action('init', 'toad_local_route');


?>