<?php
error_reporting(E_ALL ^ E_NOTICE);
/**
* Plugin Name: toad-plugins
* Description: For custom development.
* Author: Toad king
* Author url: https://toadtech.cloud/
* Version: 1.4
*/


if ( ! defined( 'ABSPATH' ) ) {
	die( 'Invalid request.' );
}


// 版本更新


// 声明常量来存储插件版本号 和 该插件最低要求WordPress的版本
define( 'TOAD_PLUGIN_VERSION_NUM', '3.0');
  // update_option()方法，在options表里如果不存在更新字段，则会创建该字段,存在则更新该字段
update_option('toad_plugin_version_num', TOAD_PLUGIN_VERSION_NUM);

// 当加载插件时，运行回调方法检查插件版本是否有更新,
add_action('plugins_loaded', 'toad_login_update_check');
function toad_login_update_check() {
    // 获取到options表里的插件版本号 不等于 当前插件版本号时，运行创建表方法，更新数据库表
    if (get_option('toad_plugin_version_num') != TOAD_PLUGIN_VERSION_NUM) {
        // update_method;
    }
}


// 开启session
if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
    session_start();
}



define( 'TOAD_PLUGIN_PATH', dirname( __FILE__ )); 
define( "TOAD_UPLOADS_PATH",wp_upload_dir());
define( 'TOAD_COMMON',TOAD_PLUGIN_PATH.'/common/'); 

define( 'TOAD_COMMON_API',TOAD_PLUGIN_PATH.'/common/api/'); 
define( 'COMPONENTS',TOAD_PLUGIN_PATH.'/toad_core/components/'); 
define( 'TEMPLATE',TOAD_PLUGIN_PATH.'/common/api/template'); 
define( 'TOAD_COMMON_AJAX',TOAD_PLUGIN_PATH.'/common/ajax_api/'); 
define( 'TOAD_COMMON_USERS',TOAD_PLUGIN_PATH.'/common/users/'); 
define( 'TOAD_COMMON_ROUTE',TOAD_PLUGIN_PATH.'/common/route/'); 
define( 'TOAD_COMMON_FIELDS',TOAD_PLUGIN_PATH.'/common/fields/');
define( 'TOAD_COMMON_LANG',TOAD_PLUGIN_PATH.'/common/lang/');
define( 'TOAD_ASSETS',plugins_url('',__FILE__).'/assets/'); 

define( 'CORE_NAME', 'TOAD CORE 1.4'); 
define( 'TOAD_CORE',TOAD_PLUGIN_PATH.'/toad_core/'); 
define( 'TOAD_CORE_ASSETS',plugins_url('',__FILE__).'/toad_core/assets/'); 
define( 'TOAD_CORE_PAGES',TOAD_PLUGIN_PATH.'/pages/'); 
define( 'QUERY_TOAD_USER', 'toad_user'); 
define( 'PARA_PREFIX', 'toad_'); 



// 加载核心
require TOAD_CORE.'core.php';

include_once(TOAD_COMMON_API . 'css_js.php');
include_once(TOAD_COMMON_API . 'menu_images.php');
include_once(TOAD_COMMON_API . 'media_management.php');
include_once(TOAD_COMMON_API . 'category_filter.php');//后台分类筛选
include_once(COMPONENTS . 'oxygen_navigator.php');//oxygen 导航
include_once(TOAD_COMMON_API . 'post_number_of_post_views.php');
include_once(TOAD_COMMON_ROUTE . 'route.php');
include_once(TOAD_COMMON_FIELDS . 'toad_fields.php');
include_once(TOAD_COMMON_API . 'menu.php');
include_once(TOAD_COMMON_API . 'toad_functions.php');
include_once(TOAD_COMMON_API . 'toad_shortcodes.php');
// include_once(TOAD_COMMON_API . 'products_cat_pages.php');

// include_once(TOAD_COMMON_AJAX . 'toad_ajax.php');
// include_once(TOAD_COMMON_USERS . 'toad_roles.php');
// include_once(TOAD_COMMON_USERS . 'toad_registration.php');




if (!function_exists( 'toad_builder_deactivate' ) ) {
	function toad_builder_deactivate() {

		deactivate_plugins(plugin_basename( __FILE__ ) );

	}
}



     