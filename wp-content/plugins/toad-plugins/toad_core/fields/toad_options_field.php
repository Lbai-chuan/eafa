<?php

/**
* Toad Fields
* Author: Toad 
* Author url: http://www.toad-app.com
* Version: 2.0
**/
namespace ToadCore;

class ToadOptionsFields extends ToadFields {

  private $options;
  private $old_value;
  private $pageinfo;
  private $saved_optionname;
  private $is_network;
  private $is_show;
 
  

  // option_conf 类似是什么节点，pageinfo是页面信息
  function __construct($toad_option_conf, $pageinfo,$show_btn=true) {
    
    $this->options = $toad_option_conf;
    $this->pageinfo = $pageinfo;
    $this->is_show=$show_btn;
  
  
    // 保存为属性的文件类型
    $this->saved_optionname = PARA_PREFIX.$this->pageinfo['optionname'];

    // 如果wordpress 开启多站点
    if( isset($this->pageinfo['network']) && is_multisite() && $this->pageinfo['network']==true ){
      $this->is_network = true;
    }else{
      $this->is_network = false;
    }
    
    // 如果是多站点，那么多站点开启菜单，执行admin_menu方法，如果不是，那么执行add_admin_menu 方法
    add_action( $this->is_network ? 'network_admin_menu' : 'admin_menu', array(&$this, 'add_admin_menu') );
	
    // 从url获取页面变量，判断打开的是否是当前页面，如果是，则加载对应资源方法，css，js或者html
    if( isset($_GET['page']) && ($_GET['page'] == $this->pageinfo['filename']) ) {
      add_action('admin_enqueue_scripts', array(&$this, 'enqueue_css_js'));
      add_action( 'admin_footer', array(&$this, 'enqueue_html') );
    }
  }
  

  function add_admin_menu() {


      // 否则直接添加为父页面,toad_options为权限
     $user_access=isset($this->pageinfo['access'])&&$this->pageinfo['access']!=""?$this->pageinfo['access']:"Administrator";
    // 如果是子页面属性
    if($this->pageinfo['child']) {
      // 那么在父页面加载子页面信息。并执行对应的初始化方法
      $parent_slug = $this->pageinfo['parent_slug'];
      add_submenu_page($parent_slug, $this->pageinfo['full_name'], $this->pageinfo['full_name'], 'administrator', $this->pageinfo['filename'], array(&$this, 'initialize'));
    }else{

    
      add_menu_page($this->pageinfo['full_name'], $this->pageinfo['full_name'], 'administrator', $this->pageinfo['filename'], array(&$this, 'initialize'),'',26);
    }
  }
  
  function make_data_available() {
    
    // 如果是多站点
    if( $this->is_network ){
      // 获取保存为多站点的 属性名称
       $this->old_value[$this->pageinfo['optionname']] = get_site_option( $this->saved_optionname );
    }else{
      // 从数据库当中获取值
       $this->old_value[$this->pageinfo['optionname']] = get_option($this->saved_optionname);
 
      // $this->old_value=[];
      
       
      
    }
    // 对值进行编码,ent_quotes只是单双引号的编码解析
    $this->old_value = $this->htmlspecialchars_deep($this->old_value,ENT_QUOTES,'UTF-8');
    

    // toad-debug
    // var_dump($this->old_value);
    // old value的值(数据库的值) 遍历赋值给options
    foreach ($this->options as $key => $option) {
     
 
      if( isset($option['id']) && isset($this->old_value[$this->pageinfo['optionname']][$option['id']])){
        // 进行赋值操作, 使std 被赋值为数据库的值 
        $this->options[$key]['std'] = $this->old_value[$this->pageinfo['optionname']][$option['id']];
        
      }
    }


  }
  

  // 编码解析
  function htmlspecialchars_deep ($mixed, $quote_style=ENT_QUOTES, $charset='UTF-8') {

    if (is_array($mixed)) {
      foreach ($mixed as $key => $value) {
        $mixed[$key] = $this->htmlspecialchars_deep($value, $quote_style, $charset);
      }
    } elseif (is_string($mixed)) {
      $mixed = htmlspecialchars_decode($mixed, $quote_style);
    }
    return $mixed;

  }


  // 此类的初始化方法，加载对应函数
  function initialize() {
        $this->get_save_options();
        $this->make_data_available();
        $this->display();
  }
  

  // 显示option的节点数据
  function display() {
    
  
    // 保存开关
    $saveoption = false;
    echo '<div class="wrap">';

    // 标题为option的full_name
    echo '<h1 class="wp-heading-inline">'.$this->pageinfo['full_name'].'</h1>';

    // 是否有描述 或者显示描述
    if(!empty($this->pageinfo['desc'])){
      echo '<span class="page_desc">'.$this->pageinfo['desc'].'</span>';
    }

    // 添加form 表单 
    echo '<form method="post" action="">';
    echo '<div class="tab-content '.PARA_PREFIX.'feild_tabs clearfix">';

    // 标题切换栏 
    $this->tab_toggle($this->options);
    
    foreach ($this->options as $option) {
      // 如果是tab类型
      if(($option['type']=='open' || $option['type']=='close' || $option['type']=='title') || ( isset($option['id']) && method_exists($this, $option['type']) ) ) {
        
        if( !isset($option['std']) )
          $option['std'] = '';
        
          // 如果是文本，需要转码，只转换双引号
        if( in_array($option['type'],array('text','textarea',)) && ( !empty($option['multiple']) && $option['multiple']==false ) )
          $option['std'] = htmlspecialchars($option['std'],ENT_COMPAT, 'UTF-8');
        
          // 变量方法，这样也很好，动态方法，找到core文件中对应的 组建方法
          // 执行的是变量作为方法名{}
        $this->{$option['type']}($option);

        $saveoption = true;
      }
    }
    
    // 生成验证数据
   
    if($saveoption&&$this->is_show) {
      echo '<div class="'.PARA_PREFIX.'field"><div class="'.PARA_PREFIX.'field_area">';
      wp_nonce_field( PARA_PREFIX.'framework_action',PARA_PREFIX.'framework_field' );
      echo '<input type="submit" name="'.PARA_PREFIX.'framework_submit" class="button-primary autowidth" value="Save Changes" /><input type="submit" name="'.PARA_PREFIX.'framework_reset" class="button-secondary autowidth" value="Clear" /></div></div>';
    }
    
    echo '</div></form></div>';
  }
  

  // 保存数据
  function get_save_options() {
    
    // toad-debug
    // echo file_get_contents("php://input");

    $newoptions  = $this->old_value;
    // 验证 生成的验证数据 check_admin_referer
    if( isset($_REQUEST[PARA_PREFIX.'framework_field']) && check_admin_referer(PARA_PREFIX.'framework_action', PARA_PREFIX.'framework_field') ) {
      
 
      // 复位按钮
      if(!empty($_POST[PARA_PREFIX.'framework_reset'])){
        echo '<div class="updated fade" id="message" style=""><p><strong>Option reseted.</strong></p></div>';
        

        // 删除站点属性
        if( $this->is_network ){
          delete_site_option( $this->saved_optionname );
        }else{
          delete_option( $this->saved_optionname );
        }


        
      }
      
      // 已保存的状态按钮
      if(!empty($_POST[PARA_PREFIX.'framework_submit'])){
        echo '<div class="updated fade" id="message" style=""><p><strong>Settings saved.</strong></p></div>';
        
        foreach($this->options as $option) {
          
          // 如果是编辑器类型
          if( $option['type'] == 'tinymce' ){
            // 删除反斜杠过滤
            $value = stripslashes( $_POST[$option['id']] );
            $newoptions[$option['id']] = $value;
          }
          // 分组
          elseif( ( !empty($option['multiple']) && $option['multiple']===true ) || $option['type'] == 'group' ){
            if( !empty($_POST[$option['id']]) ){
              $value = $_POST[$option['id']];
            }else{
              $value = '';
            }
            $newoptions[$option['id']] = $value;
            
          }
          // 如果是text类型
          elseif(in_array( $option['type'], array('text','textarea') ) ){
            $value = stripslashes( $_POST[$option['id']] );
            $value = htmlspecialchars($value,ENT_COMPAT, 'UTF-8');
            $newoptions[$option['id']] = $value;
          }
          
          // 如果是checkbox类型
          elseif($option['type'] == 'checkbox'){
            $newoptions[$option['id']] = empty($_POST[$option['id']]) ? array(): $_POST[$option['id']];
          }
          elseif( $option['type'] == 'numbers_array' || $option['type'] == 'gallery' ){
            $value = explode( ',', $_POST[$option['id']] );
            // array_filter 过滤为0或者为false的值
            $value = array_filter($value);
            $newoptions[$option['id']] = $value;
          }
          elseif($option['type'] == 'radio'||$option['type']=='select')
          {
            $newoptions[$option['id']] = $_POST[$option['id']];
          }

          // 如果是异步类型,          // 排除相册类,如果字段和数据库不一样,是增加不了的
          elseif($option['type']=="ajax_image_upload"){
            continue;
          }
          // 
          // 判断这个属性是否开启
          elseif( in_array( $option['type'], array('open','close','title') ) ){
            continue;
          }

          // 默认过两次所有值ent_quotes 单引号和双引号
          else{
            $value = htmlspecialchars($_POST[$option['id']], ENT_QUOTES,"UTF-8");
            $newoptions[$option['id']] = $value;
          }
        }
         
       

        // 保存到option表中，$this->old_value 就是上次保存到option表中的值
        if ( $this->old_value != $newoptions ) {
      
          if( $this->is_network ){
            //在当前页面更新
            update_site_option( $this->saved_optionname, $newoptions );

          }else{
            update_option( $this->saved_optionname, $newoptions );
           
          }
        }
        
      }
      
  // 执行对应的操作
      // do_action(PARA_PREFIX.'custom_saved');
      
    }
   
  }


}