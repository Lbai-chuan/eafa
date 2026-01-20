<?php

// 这是管理员默认的权限
// 其他权限名称根据钩子是可以自己添加的
$admin_role_accesses=Array
(
    "switch_themes" => 1,
    "edit_themes" => 1,
    "activate_plugins" => 1,
    "edit_plugins" => 1,
    "edit_users" => 1,
    "edit_files" => 1,
    "manage_options" => 1,
    "moderate_comments" => 1,
    "manage_categories" => 1,
    "manage_links" => 1,
    "upload_files" => 1,
    "import" => 1,
    "unfiltered_html" => 1,
    "edit_posts" => 1,
    "edit_others_posts" => 1,
    "edit_published_posts" => 1,
    "publish_posts" => 1,
    "edit_pages" => 1,
    "read" => 1,
    "level_10" => 1,
    "level_9" => 1,
    "level_8" => 1,
    "level_7" => 1,
    "level_6" => 1,
    "level_5" => 1,
    "level_4" => 1,
    "level_3" => 1,
    "level_2" => 1,
    "level_1" => 1,
    "level_0" => 1,
    "edit_others_pages" => 1,
    "edit_published_pages" => 1,
    "publish_pages" => 1,
    "delete_pages" => 1,
    "delete_others_pages" => 1,
    "delete_published_pages" => 1,
    "delete_posts" => 1,
    "delete_others_posts" => 1,
    "delete_published_posts" => 1,
    "delete_private_posts" => 1,
    "edit_private_posts" => 1,
    "read_private_posts" => 1,
    "delete_private_pages" => 1,
    "edit_private_pages" => 1,
    "read_private_pages" => 1,
    "delete_users" => 1,
    "create_users" => 1,
    "unfiltered_upload" => 1,
    "edit_dashboard" => 1,
    "update_plugins" => 1,
    "delete_plugins" => 1,
    "install_plugins" => 1,
    "update_themes" => 1,
    "install_themes" => 1,
    "update_core" => 1,
    "list_users" => 1,
    "remove_users" => 1,
    "promote_users" => 1,
    "edit_theme_options" => 1,
    "delete_themes" => 1,
    "export" => 1,
    "ure_edit_roles" => 1,
    "ure_create_roles" => 1,
    "ure_delete_roles" => 1,
    "ure_create_capabilities" => 1,
    "ure_delete_capabilities" => 1,
    "ure_manage_options" => 1,
    "ure_reset_roles" => 1,
    "create_posts" => 1,
    "install_languages" => 1,
    "resume_plugins" => 1,
    "resume_themes" => 1,
    "view_site_health_checks" => 1
);


// 当自己加了权限值以后,同时要给超级管理员添加自定以的权限

// add_action( 'admin_init', 'add_admin_capabilities');
// function add_admin_capabilities(){

// // // 返回角色实例
//     $admin_access = get_role('administrator');
// // // 增加权限
//      $admin_access->add_cap("toad_admin");
//           $admin_access->add_cap("toad_options");
     

// }

// add_action( 'admin_init', 'check_roles');
// function check_roles() {
// //     // 首先获取订阅者角色。
// //     // $subscriber = get_role('subscriber');
// // 增加角色,能打开链接
// add_role("store-role","store",array(
//     'read'=>1,
 
// ));
// 返回角色实例
    $vip = get_role('store-role');
// 增加权限
    $vip->add_cap("toad_options");



// // 打印角色权限
// // $admin_role_set2 = get_role( 'basic_contributor' )->capabilities;
// // print_r($admin_role_set2);

// }


// 移除角色
// add_action('admin_init',function(){
//     remove_role("store-role");
// });
