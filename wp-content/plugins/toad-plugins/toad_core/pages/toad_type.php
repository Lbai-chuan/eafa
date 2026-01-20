<?php

namespace ToadCore;


class RegisteType{

  var $type_name,$slug;
  
  private $post_type;
  private $taxonomy;
  
  // 类型名称, url别名，默认使用类型名称作为别名
  function __construct($type_name, $slug="") {
      // 一个是获取 数据摆放形式，比如页面摆放，还是单独直接加上去
      $this->type_name = $type_name;
    
      // URL 别名
      $this->slug=$slug?$slug:strtolower($type_name);
      // 自定类别名称
      $this->post_type='toad_'.strtolower($this->type_name).'s';
      // 自定义类别分类法名称
      $this->taxonomy=strtolower($this->type_name).'s';

      // 在对应钩子上挂载函数
      // 创建自定义类型
      add_action( 'init', array(&$this, 'registe_type'));
      // 创建自定义类型类别
      add_action( 'init',  array(&$this, 'registe_taxonomy'), 0 );

      // 打开置顶功能
      add_action( 'add_meta_boxes', array(&$this, 'toad_add_book_box'));
    
  }
    


  // regist type
  public function registe_type() {
      $labels = array(
        'name'               => 'My '.$this->type_name.'s',
        'singular_name'      => 'My '.$this->type_name.'s',
        'add_new'            => 'Add new',
        'add_new_item'       => 'Add new '.$this->type_name,
        'edit_item'          => 'Edit '.$this->type_name,
        'new_item'           => 'New '.$this->type_name,
        'all_items'          => 'All '.$this->type_name.'s',
        'view_item'          => 'View '.$this->type_name,
        'search_items'       => 'Search '.$this->type_name.'s',
        'not_found'          => 'No '.$this->type_name.' found',
        'not_found_in_trash' => 'No '.$this->type_name.' found in the recycle bin',
        'menu_name'          => ucfirst($this->type_name),
      
      );
      $rewrite = array(
        'slug'                  =>$this->slug,
        'with_front'            =>false,
    );
      $args = array(
        'public'        => true,
        'labels'        => $labels,
        'menu_position' => 5,
        'supports'      => array( 'title', 'editor','thumbnail', 'excerpt', 'revisions', 'page-attributes'),
        'has_archive'   => true,
        'can_export'         => true,
        'hierarchical' => true,
        'publicly_queryable'  => true,
        'public'                => true,
        'show_ui' => true,   
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-admin-appearance',
        'rewrite'       =>$rewrite,
      );
      register_post_type($this->post_type, $args);
    }


    // 创建自定义分类法
  public function registe_taxonomy() {
    $labels = array(
      'name'              => _x(  $this->type_name.' Categories', 'quick editor taxonomy name' ),
      'singular_name'     => _x(  $this->type_name.' categories', 'taxonomy name2' ),
      'search_items'      => __( 'Search Categories' ),
      'all_items'         => __( 'all Categories' ),
      'parent_item'       => __( 'Parent Category' ),
      'parent_item_colon' => __( 'Parent Category' ),
      'edit_item'         => __( 'Edit Category' ),
      'update_item'       => __( 'Update Category' ),
      'add_new_item'      => __( 'Add New Category' ),
      'new_item_name'     => __( 'New '.$this->type_name.' Name' ),
      'menu_name'         => __( 'Categories' ),
    );
    $args = array(
      'labels' => $labels,
      'hierarchical' => true,

    );

    // registe_taxonomy
    register_taxonomy($this->taxonomy,  $this->post_type, $args );
  }
  // 添加这个自定义类型的制定属性,不过这个属性是保存在option表中的.
  public function toad_add_book_box(){
      
      add_meta_box( 'toad_book_sticky', 'Sticky This', 
      function(){
        ?>  
        <input id="super-sticky" name="sticky" type="checkbox" value="sticky" <?php checked( is_sticky() ); ?> />
        <label for="super-sticky" class="selectit">Stick This One</label>
        <?php
      }
      ,$this->post_type, 'side', 'high' );
      
      
      
  }



}