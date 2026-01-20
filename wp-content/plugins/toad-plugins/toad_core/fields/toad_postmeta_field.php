<?php

/**
* Toad Fields
* Author: Toad 
* Author url: http://www.toad-app.com
* Version: 2.0
**/

namespace ToadCore;

class ToadPostmetaField extends ToadFields {
  
  var $toad_meta, $meta_conf;
  
  function __construct($toad_meta, $meta_conf) {
      
    // 一个是获取 数据摆放形式，比如页面摆放，还是单独直接加上去
    $this->toad_meta = $toad_meta;

    // 放具体内容
    $this->meta_conf = $meta_conf;
    
    // 添加到快速操作
    $this->toad_set_quick_edit();
    
    // 在对应钩子上挂载函数
    // 登陆后台后显示
    add_action('admin_menu', array(&$this, 'init_boxes'));
    // 保存数据显示
    // add_action('publish_post', array(&$this, 'save_postdata'));
    // add_action('edit_post', array(&$this, 'save_postdata'));
    add_action('save_post', array(&$this, 'save_postdata'));
    // 添加css或者js脚本
    add_action( 'admin_enqueue_scripts', array(&$this, 'enqueue_css_js') );
    // 执行底部脚本的时候显示
    add_action( 'admin_footer', array(&$this, 'enqueue_html') );


  }
  

  // 创建字段窗口
  public function init_boxes() {
    $this->create_meta_box();
    
  }
  

  // 创建字段界面方法
  public function create_meta_box(){

    // 判断是在哪个自定义文章类型
    if ( function_exists('add_meta_box') && is_array($this->meta_conf['page']) ) {

      // 遍历自定义文章类型为area
      foreach ($this->meta_conf['page'] as $area) {
        
        // 如果存在template 且页面为page页面
        if( isset($this->meta_conf['template']) && $area=='page' ){
         
          // 返回当前编辑文章的id
          if(isset($_GET['post']))
            $post_id = $_GET['post'];
          else
            $post_id = 0;
          
          // 查询wp_postmeta的表 的_wp_page_template 对应的值，目前是default
          $page_template = get_post_meta($post_id,'_wp_page_template',true);
  
          // 如果设置的模版和wp设置的是一样，则
          if( $this->meta_conf['template'] == $page_template ){
            add_meta_box(
              $this->meta_conf['id'],
              $this->meta_conf['title'],
              array(&$this, 'new_meta_boxes'), $area, $this->meta_conf['context'],
              $this->meta_conf['priority']
            );
          }

        }else{
          add_meta_box(
            $this->meta_conf['id'],
            $this->meta_conf['title'],
            // 创建方法，页面位置区域,显示位置
            array(&$this, 'new_meta_boxes'), $area, $this->meta_conf['context'],
            $this->meta_conf['priority']
          );
        }
      }
    }  
  }
  

  public function new_meta_boxes(){
    if(isset($_GET['post']))
      $post_id = $_GET['post'];
    else
      $post_id = 0;
    
    echo '<div class="tab-content toadwp_feild_tabs clearfix">';
    // 执行tab菜单方法
    $this->tab_toggle($this->toad_meta);
    

  
    
    // 遍历属性，执行属性方法
    foreach($this->toad_meta as $toad_meta){

      if( ( $toad_meta['type']=='open' || $toad_meta['type']=='close' ) || (isset($toad_meta['id']) && method_exists($this, $toad_meta['type'])) ) {
        if($toad_meta['type']=='open' || $toad_meta['type']=='close'){

          // {} 大括号为变量，比如用于方法名,此处指向open类型的tap生成 开始和闭合标签
          $this->{$toad_meta['type']}($toad_meta);
          continue;

        }
    
        // 获取存在postmeta中的值，储存的对应的tab标签名字
        $meta_value = get_post_meta($post_id, $toad_meta['id'], true);
        
        if($meta_value != "")
          $toad_meta['std'] = $meta_value;
        

          // 执行其他的组件生成
        $this->{$toad_meta['type']}($toad_meta);
        
      }
    }
    
    echo '</div>';
  }
  

  // 保存数据
  public function save_postdata() {
        // echo file_get_contents("php://input");
      
    // 如果存在这个键，且这个页面在这个键的数组里面,且是保存的动作，且是发布状态
    if( isset($_POST['post_type']) && in_array($_POST['post_type'],$this->meta_conf['page'] ) && (isset($_POST['save']) || isset($_POST['publish']) ) ){
	  // 获取当前的id值
      $post_id = $_POST['post_ID'];
      if(!$post_id)
        return;
      // 如果是page页面
      if ( 'page' == $_POST['post_type'] ) {
        // 如果用户不能编辑
        if ( !current_user_can( 'edit_page', $post_id  ) )
          return 0;
      }else{
        // 如果用户不能编辑
        if ( !current_user_can( 'edit_post', $post_id  ) )
          return 0;
      }
      
    //   print_r($this->toad_meta);
 
      // 遍历已有的组件,并且循环检验这个值
      foreach ($this->toad_meta as $toad_meta) {
        // 如果存在组件id这个值
        if(isset($toad_meta['id']) && $toad_meta['id'] ){
          // 从数据库返回已经保存的值
          $old_data = get_post_meta($post_id , $toad_meta['id']);
          
          // 如果类型为富文本编辑器
          if( $toad_meta['type'] == 'tinymce' ){
            // 返回表单提交的数据为data，并且删除由 addslashes() 函数添加的反斜杠
            $data =  stripslashes( $_POST[$toad_meta['id']] );

            // 如果是组状态下的 富文本编辑器数据
          }elseif( ( !empty($toad_meta['multiple']) && $toad_meta['multiple']===true ) || $toad_meta['type'] == 'group' ){
            if($_POST[$toad_meta['id']]!=''){
              $data = array_filter($_POST[$toad_meta['id']]);
            }else{
              $data = '';
            }

            // 如果是单个checkbox
          }elseif( $toad_meta['type'] == 'checkbox' ){
              
            $data =  $_POST[$toad_meta['id']];

            // 如果是数字数组，其实这个是带逗号的数字字符串
            
          }
          // 如果是相册
          elseif( $toad_meta['type'] == 'numbers_array' || $toad_meta['type'] == 'gallery' ){
            // 去除相册的id
            if($_POST[$toad_meta['id']]!=''){
              $data = explode( ',', $_POST[$toad_meta['id']] );
              $data = array_filter($data);
            }else{
              $data = '';
            }
          }
          // 如果是选项卡
          elseif( in_array( $toad_meta['type'], array('open','close','title') ) ){
            continue;
          }
          // 
          else{
            // 只编码引号
            $data = htmlspecialchars($_POST[$toad_meta['id']], ENT_QUOTES,"UTF-8");
          }
          

          // 如果数据为空，那么删除 ，否则更新
          if($data == "")
            delete_post_meta($post_id , $toad_meta['id'], $data); 
          else 
            update_post_meta($post_id , $toad_meta['id'], $data);
          
        }
      }
    }
  }
  

  // 快速操作部分
  public function toad_set_quick_edit(){
    $quick_metas = array();
    foreach($this->toad_meta as $meta){
      if( !empty($meta['quick_edit']) && $meta['quick_edit'] === true ){
        $quick_metas[] = $meta;
      }
    }
    
    if( !empty($quick_metas) ){
      $quick_edit_conf = $this->meta_conf;
      new ToadQuickEdit($quick_metas, $quick_edit_conf);
    }
  }
}