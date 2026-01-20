<?php

/**
* Toad Fields
* Author: Toad 
* Author url: http://www.toad-app.com
* Version: 2.0
**/

namespace ToadCore;

// 快速编辑窗口类
class ToadQuickEdit extends ToadFields {
  
  var $toad_meta, $meta_conf, $clear;
  
  function __construct($toad_meta, $meta_conf) {
    $this->toad_meta = $toad_meta;
    $this->meta_conf = $meta_conf;
    $this->toad_quick_edit_type_allowed();
    

// 遍历自定义文章类型
foreach ($this->meta_conf['page'] as $area) {

      // Display custom columns
      // 通过manage的格式在不同的文章类型里面显示对应的列
      add_filter( "manage_{$area}_posts_columns", array(&$this, 'toad_post_type_columns') );
      add_action( "manage_{$area}_posts_custom_column", array(&$this, 'toad_show_post_type_column'), 10, 2 );
      //Quick edit box
      add_action( 'quick_edit_custom_box', array(&$this, 'toad_add_quick_edit_box'), 10, 2 );
    }
    
    add_action('save_post', array(&$this, 'toad_save_quick_edit_data'));
}
  


// 允许在quick edit的类型
  public function toad_quick_edit_type_allowed(){

  // 遍历需要在quickedi显示的组件
    foreach($this->toad_meta as $key=>$meta){

      // 如果没有id，则过滤并且释放
      if( empty($meta['id']) ){
        unset($this->toad_meta[$key]);
      }
      // 如果multiple 不为空，且值不是true
      if( !empty($meta['multiple']) && $meta['multiple'] != true ){
        unset($this->toad_meta[$key]);
      }
      // 和自己对应的type进行匹配
      if( !in_array( $meta['type'], array( 'text', 'numbers_array', 'color', 'radio', 'checkbox', 'textarea', 'select' ) ) ){
        unset($this->toad_meta[$key]);
      }
    }
  }


  //Add a custom column
  // 组装$columns
  public function toad_post_type_columns( $columns ){

    unset($columns['date']);
    foreach($this->toad_meta as $toad_meta){
      if( !empty($toad_meta['id']) ){
        $columns[$toad_meta['id']] = $toad_meta['name'];
      }
    }
    $columns['date']=__('Date');
    return $columns;
  }
  


  // 列显示
  public function toad_show_post_type_column( $column_name, $id ){

    foreach($this->toad_meta as $toad_meta){

      if( !empty($toad_meta['id']) ){
        
        if( $column_name == $toad_meta['id'] ){
          // 从postmeta表中获取值
          $meta_value = get_post_meta($id, $toad_meta['id'], true);
          
          // 如果是文本，直接输出
          if( in_array($toad_meta['type'], array('text', 'textarea') ) ){
              echo $meta_value;
          }
          
          // 如果是数组，则解析
          if( $toad_meta['type'] == 'numbers_array' ){
            if( !empty($meta_value) && is_array($meta_value) ){
              echo implode( ',', $meta_value );
            }
          }
          
          // 如果是颜色选择器，则显示颜色
          if( $toad_meta['type'] == 'color' ){
            echo '<span data-color="'.$meta_value.'" style="display:block;margin: 5px 0 0 0;width:30px;height:10px;background-color:'.$meta_value.'"></span>';
          }
            
            
          // 如果是单选或者对下啦
          if( in_array($toad_meta['type'], array('radio', 'select') ) ){
            $entries = $this->select_entries($toad_meta);
            foreach(  $entries as $id => $title ) {
              if( $meta_value == $id ) {
                echo $title;
              }
            }
          }
            
          // 如果是点选按钮。
          if( $toad_meta['type'] == 'checkbox' ){
            $entries = $this->select_entries($toad_meta);
            if(empty($meta_value)){
              $meta_value = array();
            }
              
            $t = array();
            foreach(  $entries as $id => $title ) {
              if( in_array($id,$meta_value) ) {
                $t[] = $title;
              }
            }
              
            echo implode( ',', $t );
          }
        }
      }
    }
  }
  

  

  // 增加快速编辑窗口
  public function toad_add_quick_edit_box(  $column_name, $post_type ){
    if( in_array( $post_type, $this->meta_conf['page']) ){
      foreach($this->toad_meta as $key=>$toad_meta){
        if($column_name==$toad_meta['id']){
          $values = array(
            'id'  => $toad_meta['id'],
            'name'=> $toad_meta['name'],
            'desc'=> '',
            'std' => '',
            'class' => 'toad_quick_edit_field',
            'type' => $toad_meta['type']
          );
          if( !empty($toad_meta['subtype']) ){
            $values['subtype'] = $toad_meta['subtype'];
          }
          $this->{$toad_meta['type']}($values);
        }
      }
    }
  }
  
  // 保存和更新quiclbox的数据。
  public function toad_save_quick_edit_data(){
    if( isset( $_POST['action'] ) && $_POST['action']=='inline-save' ){
      $post_id = $_POST['post_ID'];
      if(!$post_id)
        return;
      
      if ( 'page' == $_POST['post_type'] ) {
        if ( !current_user_can( 'edit_page', $post_id  ) )
          return 0;
      }else{
        if ( !current_user_can( 'edit_post', $post_id  ) )
          return 0;
      }
      
      foreach ($this->toad_meta as $toad_meta) {
        if( isset($toad_meta['id']) && $toad_meta['id'] ){
          
          $old_data = get_post_meta($post_id , $toad_meta['id']);
          
          if( $toad_meta['type'] == 'checkbox' ){
            $data =  $_POST[$toad_meta['id']];
          }elseif( $toad_meta['type'] == 'numbers_array' ){
            if($_POST[$toad_meta['id']]!=''){
              $data = explode( ',', $_POST[$toad_meta['id']] );
              $data = array_filter($data);
            }else{
              $data = '';
            }
          }else{
            $data = htmlspecialchars($_POST[$toad_meta['id']], ENT_QUOTES,"UTF-8");
          }
          
          if($data == "")
            delete_post_meta($post_id , $toad_meta['id'], $data);
          else
            update_post_meta($post_id , $toad_meta['id'], $data);
          
        }
      }
    }
  }
  
}