<?php

namespace ToadCore;

// 声明常量来存储插件版本号 和 该插件最低要求WordPress的版本
define('MY_PLUGIN_VERSION_NUM', '1.0');
define('MY_PLUGIN_MINIMUM_WP_VERSION', '4.0');

// 声明全局变量$wpdb 和 数据表名常量
global $wpdb;
// 修改数据表前缀
 $toad_prefix='toad_';

define('USER_TYPE', $toad_prefix . 'user_type');
define('USER_BASEINFO', $toad_prefix . 'user_baseinfo');
define('TAGS', $toad_prefix . 'tags');
define('FACTORIES', $toad_prefix . 'factories');
define('USER_MEDIA', $toad_prefix . 'user_media');
define('PRODUCT_MEDIA', $toad_prefix . 'product_media');
define('USER_COMMENT', $toad_prefix . 'comments');
define('COMMENT_MEDIA', $toad_prefix . 'comment_media');


// 插件激活时，运行回调方法创建数据表, 在WP原有的options表中插入插件版本号
// register_activation_hook(__FILE__, 'plugin_activation_cretable');
// plugin_activation_cretable();
function plugin_activation_cretable() {

    global $wpdb;
    /*
     * We'll set the default character set and collation for this table.
     * If we don't do this, some characters could end up being converted 
     * to just ?'s when saved in our table.
     */
    $charset_collate = '';

    if (!empty($wpdb->charset)) {
      $charset_collate = "DEFAULT CHARACTER SET {$wpdb->charset}";
    }

    if (!empty( $wpdb->collate)) {
      $charset_collate .= " COLLATE {$wpdb->collate}";
    }
   
    // 用户类型
    $user_type = "CREATE TABLE " . USER_TYPE . " (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        type tinytext NOT NULL,
        title text ,
        description text ,
        content longtext ,
        sort int(11)  DEFAULT 0,
        url varchar(255) DEFAULT '' ,
        UNIQUE KEY id (id)
    ) $charset_collate;";


 
    
    $user_base_info = "CREATE TABLE " . USER_BASEINFO . " (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_id int(11)  DEFAULT 0,
        name varchar(255) DEFAULT 'default' ,
        type_id int(11)  DEFAULT 0,
        tag_ids varchar(255) DEFAULT '' ,
        title text ,
        content longtext ,
        feature_img varchar(255) DEFAULT '' ,
        business_hours varchar(255) DEFAULT '' ,
        area_address text ,
        en_address varchar(255) DEFAULT '' 
        chinese_address text ,
        didi_text varchar(255) DEFAULT '' ,
        contact_people text ,
        people_desc varchar(255) DEFAULT '' 
        telephone varchar(255) DEFAULT '' ,
        count int(11) DEFAULT 0,
        sort int(11)  DEFAULT 0,
        seo_title text ,
        seo_content text ,
        seo_canonical varchar(255) DEFAULT '' ,
        google_schema text ,
        author varchar(255) DEFAULT '' ,
        status int(11)  DEFAULT 0,
        password varchar(255) DEFAULT '' ,
        allow_user_ids varchar(255) DEFAULT '' ,
        create_time timestamp  DEFAULT CURRENT_TIMESTAMP,
        update_time timestamp  DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY id (id)
    ) $charset_collate;";

    $user_tags = "CREATE TABLE " . TAGS . " (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        type tinytext DEFAULT '',
        title text ,
        description text ,
        content longtext ,
        sort int(11)  DEFAULT 0,
        url varchar(255) DEFAULT '' ,
        status int(11)  DEFAULT 1,
        UNIQUE KEY id (id)
    ) $charset_collate;";

    $user_factories = "CREATE TABLE " . FACTORIES . " (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_id int(11) NOT NULL DEFAULT -1,
        business_type text ,
        main_product text ,
        certifications text ,
        main_market text ,
        payment varchar(255) DEFAULT '' ,
        oem_odm varchar(255) DEFAULT '' ,
        sgs_serial_no varchar(255) DEFAULT '' ,
        incoterms text ,
        average_lead_time varchar(255) DEFAULT '' ,
        staffs int(11)  DEFAULT 0,
        export_years varchar(255) DEFAULT '' ,
        export_percentage varchar(255) DEFAULT '' ,
        nearest_port varchar(255) DEFAULT '' ,
        import_export_mode varchar(255) DEFAULT '' ,
        factory_address varchar(255) DEFAULT '' ,
        rd_capacity varchar(255) DEFAULT '' ,
        rd_staffs int(11)  DEFAULT 0,
        production_lines int(11)  DEFAULT 0,
        annual_output_value varchar(255) DEFAULT '' ,
        ever_main_products varchar(255) DEFAULT '' ,
        UNIQUE KEY id (id)
    ) $charset_collate;";

    $user_media = "CREATE TABLE " . USER_MEDIA . " (
        id mediumint(9)  AUTO_INCREMENT,
        user_id int(11)  DEFAULT -1,
        media_type varchar(255) DEFAULT '' ,
        title text ,
        description text ,
        content longtext ,
        cover_image int(11)  DEFAULT 0,
        sort int(11)  DEFAULT 0,
        url varchar(255) DEFAULT '' ,
        UNIQUE KEY id (id)
    ) $charset_collate;";

    $product_media = "CREATE TABLE " . PRODUCT_MEDIA . " (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_id int(11) DEFAULT -1,
        media_type varchar(255) DEFAULT '' ,
        title text ,
        description text ,
        content longtext ,
        cover_image int(11)  DEFAULT 0,
        sort int(11)  DEFAULT 0,
        url varchar(255) DEFAULT '' ,
        UNIQUE KEY id (id)
    ) $charset_collate;";


    $user_comment = "CREATE TABLE " . USER_COMMENT . " (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_id int(11)  DEFAULT -1,
        is_stranger int(11)  DEFAULT 0,
        to_user_id int(11)  DEFAULT -1,
        star_value decimal(3,2)  DEFAULT 5,
        title text ,
        description text ,
        content longtext ,
        sort int(11)  DEFAULT 0,
        create_time timestamp DEFAULT CURRENT_TIMESTAMP,
        update_time timestamp DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY id (id)
    ) $charset_collate;";

    $comment_media = "CREATE TABLE " . COMMENT_MEDIA . " (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        comment_id int(11)  DEFAULT 0,
        media_type varchar(255) DEFAULT '' ,
        title text ,
        description text ,
        content longtext ,
        cover_image int(11)  DEFAULT 0,
        sort int(11)  DEFAULT 0,
        url varchar(255) DEFAULT '' ,
        UNIQUE KEY id (id)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( [$user_type,$user_base_info,$user_tags,$user_factories,$user_media,$product_media,$user_comment,$comment_media] );


    $success = empty($wpdb->last_error);
    // update_option()方法，在options表里如果不存在更新字段，则会创建该字段,存在则更新该字段
    update_option('my_plugin_version_num', MY_PLUGIN_VERSION_NUM);
}

 
// 插件激活时，运行回调方法在数据表中插入数据, 
register_activation_hook(__FILE__, 'plugin_activation_insertdate');
function plugin_activation_insertdate() {
    global $wpdb;

    $data['type'] = 'restaurants';
    $data['title'] = 'restaurants';
    $data['url']  = 'http://www.toad-app.com/';

    $wpdb->insert(USER_TYPE, $data);
}

// 当加载插件时，运行回调方法检查插件版本是否有更新,
// add_action('plugins_loaded', 'my_plugin_update_db_check');
// function my_plugin_update_db_check() {
//     // 获取到options表里的插件版本号 不等于 当前插件版本号时，运行创建表方法，更新数据库表
//     if (get_option('my_plugin_version_num') != MY_PLUGIN_VERSION_NUM) {
//         plugin_activation_cretable();
//     }
// }

// 插件停用时，运行回调方法删除数据表，删除options表中的插件版本号,只适合刚开始创建的bug调试之类，正常会不小心丢失数据，所以要小心
// register_deactivation_hook(__FILE__, 'plugin_deactivation_deltable');
// function plugin_deactivation_deltable() {
//     global $wpdb;

//     $wpdb->query("DROP TABLE IF EXISTS " . USER_TYPE);
//     $wpdb->query("DROP TABLE IF EXISTS " . TAGS);
//     $wpdb->query("DROP TABLE IF EXISTS " . USER_BASEINFO);
//     $wpdb->query("DROP TABLE IF EXISTS " . FACTORIES);
//     $wpdb->query("DROP TABLE IF EXISTS " . USER_MEDIA);
//     $wpdb->query("DROP TABLE IF EXISTS " . PRODUCT_MEDIA);
//     $wpdb->query("DROP TABLE IF EXISTS " . USER_COMMENT);
//     $wpdb->query("DROP TABLE IF EXISTS " . COMMENT_MEDIA);

//     delete_option('my_plugin_version_num');
// }