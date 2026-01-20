<?php
/**
* Toad Fields
* Author: Toad 
* Author url: http://www.toad-app.com
* Version: 2.0
**/
namespace ToadCore;


class ToadFields extends ToadDB{
  

  // 加载静态资源文件
  public $file_ico=array(
    'archive' => 'images/media/archive.png',
    'audio' => 'images/media/audio.png',
    'code' =>  'images/media/code.png',
    '_default' =>  'images/media/default.png',
    '_document' =>  'images/media/document.png',
    'interactive' =>  'images/media/interactive.png',
    'spreadsheet' => 'images/media/spreadsheet.png',
    '_text' => 'images/media/text.png',
    'video' => 'images/media/video.png'
  );


public $enqueue_html = array();
  
  // 加载csss和js
  public function enqueue_css_js() {
    wp_enqueue_media();
    wp_enqueue_style(PARA_PREFIX.'core', TOAD_CORE_ASSETS.'/css/'.PARA_PREFIX.'core.css');
    wp_enqueue_style(PARA_PREFIX.'icon', TOAD_CORE_ASSETS.'/css/'.PARA_PREFIX.'icon.css');
    wp_enqueue_style(PARA_PREFIX.'plugin_css', TOAD_CORE_ASSETS.'/css/'.PARA_PREFIX.'plugin.css');
    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( 'wp-color-picker' );
    wp_enqueue_script( 'jquery-ui-tabs' );
    wp_enqueue_script(PARA_PREFIX.'core_js', TOAD_CORE_ASSETS.'/js/'.PARA_PREFIX.'core.js','','',true);
    // wp_enqueue_script('jquery-1.7', TOAD_CORE_ASSETS.'js/jquery-1.7.2.min.js','','',true);
 
  
    // 传入变量
    wp_localize_script( PARA_PREFIX.'core_js', PARA_PREFIX.'file_preview', array('img_base'=>includes_url(),'img_path'=>$this->file_ico,'ajaxurl' => admin_url( 'admin-ajax.php' )));
  }
  

// 加载javascript的脚本信息
  public function enqueue_html(){
    $html_output = '';
    foreach( $this->enqueue_html as $id => $tem_html ){
      $html_output .= '<script type="text/html" id="'.$id.'">';
      $html_output .= $tem_html;
      $html_output .= '</script>';
    }
    
    echo $html_output;
  }
  

  // 加载对应的图标
  public function get_file_ico($src){
    $file_type = substr($src, strrpos($src , '.') + 1);
    $file_ico = includes_url();
    if( in_array($file_type,array('png','jpg','gif','bmp','svg','webp')) ){
      $file_ico = $src;
    }elseif( in_array($file_type,array('zip','rar','7z','gz','tar','bz','bz2')) ){
      $file_ico .= $this->file_ico['archive'];
    }elseif( in_array($file_type,array('mp3','wma','wav','mod','ogg','au')) ){
      $file_ico .= $this->file_ico['audio'];
    }elseif( in_array($file_type,array('avi','mov','wmv','mp4','flv','mkv')) ){
      $file_ico .= $this->file_ico['video'];
    }elseif( in_array($file_type,array('swf')) ){
      $file_ico .= $this->file_ico['interactive'];
    }elseif( in_array($file_type,array('php','js','css','json','html','xml')) ){
      $file_ico .= $this->file_ico['code'];
    }elseif( in_array($file_type,array('doc','docx','pdf','wps')) ){
      $file_ico .= $this->file_ico['_document'];
    }elseif( in_array($file_type,array('xls','xlsx','csv','et','ett')) ){
      $file_ico .= $this->file_ico['spreadsheet'];
    }elseif( in_array($file_type,array('txt','rtf')) ){
      $file_ico .= $this->file_ico['_text'];
    }else{
      $file_ico .= $this->file_ico['_default'];
    }
    return $file_ico;
  }
  


  public function toad_get_posts_by_level($args, $space = ''){
    $pages = array();
    $args['posts_per_page'] = 999;
    $top_pages = get_posts($args);
    
    if(!empty($top_pages)){
      foreach($top_pages as $page){
        
        $pages[$page->ID] = $page->post_title;

        $args['post_parent'] = $page->ID;

        $child_pages = $this->toad_get_posts_by_level( $args );
        foreach($child_pages as $key=>$title){
          $pages[$key] = $space . $title;
        }
      }
    }
    
    return $pages;
  }
  

  
  public function toad_get_terms_by_level($args, $space = ''){
    
    $terms = array();
    $top_terms = get_terms($args);
    
    if ( $top_terms && ! is_wp_error( $top_terms ) ){
      foreach($top_terms as $term){
        
        $terms[$term->term_id] = $term->name;
        $args['parent'] = $term->term_id;

        $child_terms = $this->toad_get_terms_by_level( $args, $space );
        foreach($child_terms as $key=>$title){
          $terms[$key] = $space . $title;
        }
      }
    }
    
    return $terms;
  }
  
  public function select_entries( $values ){
    if( empty($values['subtype'])){
      $values['subtype'] = '';
    }
    
    // 
    $taxonomies_names = get_taxonomies( array("show_ui" => true, "_builtin" => false), 'names' );

    $taxonomies_names[] = 'category';
    $taxonomies_names[] = 'post_tag';
    $taxonomies_names[] = 'nav_menu';
        


    $post_types = get_post_types( array( 'public'   => true, '_builtin' => false), 'names' );
    $post_types[] = 'post';
    $post_types[] = 'page';

    $entries = array();
    
    if( in_array($values['subtype'], $post_types) ) {
      if($values['type']=='select'){
        $space = '&nbsp;&nbsp;&nbsp;';
      }else{
        $space = '';
      }
      $entries = $this->toad_get_posts_by_level( array('post_type'=>$values['subtype'],'post_parent'=>0), $space );
    }elseif($values['subtype'] == 'sidebar'){
      global $wp_registered_sidebars;
      $sidebars = $wp_registered_sidebars;
      foreach( $sidebars as $sidebar ){
        $entries[$sidebar['id']] = $sidebar['name'];
      }
    }elseif( in_array($values['subtype'],$taxonomies_names) ){
      $t_args = array(
        'taxonomy' => $values['subtype'],
        'hide_empty' => false,
        'parent' => 0
      );
      if($values['type']=='select'){
        $space = '&nbsp;&nbsp;&nbsp;';
      }else{
        $space = '';
      }
      $entries = $this->toad_get_terms_by_level( $t_args, $space );

    }
    elseif($values['subtype'] == 'user'){
      $all_users = get_users();
      foreach($all_users as $user){
        $entries[$user->ID] = $user->user_login;
      }
    }
  
    else{
      if(is_array($values['subtype'])){
        $entries = $values['subtype'];
      }else{
        $entries = array();
      }
    }
    
    return $entries;
  }
  
  /**tab toggle**/
  // 创建tab的菜单
  public function tab_toggle($arr){
    if(!$arr)
      return;
    
    $active = 'class="active"';
    $output = '';
    
    // 遍历meta的值,遍历tab的li导航
    foreach($arr as $values){
      // 如果ment id为空，则不新增元素
     if( empty($values['id']) )
        continue;
      
      if( $values['type']=='open' ){
        if( empty($values['name']) )
          $values['name'] = $values['id'];
        
        $output .= '<li '.$active.'><a href="#tab_'.$values['id'].'" data-toggle="tab">'.$values['name'].'</a></li>';
        $active = '';
      }
    }
    // 输出tab的上方菜单内容
    if( $output != '' )
      echo '<ul class="nav-tabs">'.$output.'</ul>';
    
  }
  


  /**tab open**/
  // 开启div内容标签
  public function open($values) {
    if(empty($values['id']))
      return;
    
    $group_class = 'class="widefat field_groups tab-pane"';
    $group_id = 'tab_'.$values['id'];

    if(empty($values['name']))
        $values['name'] = "";
    
    echo '<div id="'.$group_id.'" '.$group_class .'>';
      
    // 是否显示标题
  //   if( isset($values['name']) && $values['name']!='' )
  //  {
  //   echo '<div class="groups_title">'.$values['name'].'</div>';
  //  }
     
  }
  


  /**tab close**/
  // 闭合标签
  public function close($values) {
    if( !empty($values['name']) )
      echo '<div class="groups_footer_title">'.$values['name'].'</div>';
    
    echo '</div>';
  }
  
  function before_tags($values){
    $class = array(PARA_PREFIX.'field');
    $class[] = PARA_PREFIX.$values['type'].'_field';
    if( !empty($values['class']) ){
      $class[] = $values['class'];
    }
    $name = '';
    if( !empty($values['name']) ){
      $name = $values['name'];
    }

    if($values['type']=='title'){
      $values['id'] = '';
    }

    echo '<div class="'.implode(' ', $class).'">';
      if( !empty($name) ){
        echo '<label class="'.PARA_PREFIX.'field_label" for="'.$values['id'].'">'.$name.'</label>';
      }
      echo '<div class="'.PARA_PREFIX.'field_area">';
  }
  
  function after_tags(){
    echo '</div></div>';
  }
  
  /**cutsom page**/
  public function custom($values) {
    if(!empty($values['function']) && function_exists( $values['function'] ) ){
      call_user_func($values['function']);
    }
  }
  
  /**title**/
  public function title($values) {
    
    $this->before_tags($values);
      if( !empty($values['desc']) )
        echo '<p>'.$values['desc'].'</p>';
    $this->after_tags();

  }

    /**warning**/
  public function show_warning($values) {
    

          echo '<div class="toad_field"> <p class="show-warning">'.$values['desc'].'</p></div>';

   }
    


  
  /**input type=text**/
  public function text($values) {
    if( empty($values['id']) )
      return;
    
    if( empty($values['std']) ){
      $values['std'] = '';
    }
    
    if( !empty($values['desc']) ){
      $values['desc'] = '<p>'.$values['desc'].'</p>';
    }else{
      $values['desc'] = '';
    }
    
    $format = '<input type="text" id="%s" name="%s" value="%s" class="'.PARA_PREFIX.'field_input" />%s';
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      $format = '<div class="multiple_item clearfix">'.$format.'<a href="#" class="delete_item">Delete</a></div>';
      
      $this->enqueue_html[PARA_PREFIX.'framework_html_'.$values['id']] = sprintf( $format, $values['id'].'_{{i}}', $values['id'].'[{{i}}]', '', $values['desc'] );
      
    }

    $this->before_tags($values);
    
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      if( empty( $values['std'] ) || !is_array( $values['std'] ) ){
        $values['std'] = array();
      }
      $i=0;
      echo '<div class="multiple_wrap clearfix">';
      foreach($values['std'] as $key=>$val){
        $i++;
        echo sprintf( $format, $values['id'].'_'.$i, $values['id'].'['.$i.']', $val, $values['desc'] );
      }
      echo '<a href="#" class="add_item button-secondary" data_name="'.PARA_PREFIX.'framework_html_'.$values['id'].'">Add</a></div>';
    }else{
      echo sprintf( $format, $values['id'], $values['id'], $values['std'], $values['desc'] );
    }
    
    $this->after_tags();
    
  }
  
  /**input type=numbers_array**/
  public function numbers_array($values) {
    if( empty($values['id']) )
      return;
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      if( !empty($values['std']) && is_array($values['std']) ){
        foreach( $values['std'] as $key => $value ){
          $value_tem = '';
          $value_tem = implode( ',', $value );
          $values['std'][$key] = $value_tem;
        }
      }else{
        $values['std'] = array();
      }
      
    }else{
      if( !empty($values['std']) && is_array($values['std']) ){
        $nums = implode( ',', $values['std'] );
      }else{
        $nums = '';
      }
      
      $values['std'] = $nums;
    }
    
    if( !empty($values['desc']) ){
      $values['desc'] = '<p>'.$values['desc'].'</p>';
    }else{
      $values['desc'] = '';
    }
    
    $this->text($values);
    
  }
  
  /**coloricker**/
  public function color($values) {
    if( empty($values['id']) )
      return;
    
    if( empty($values['class']) ){
      $values['class'] = '';
    }
    $values['class'] .= PARA_PREFIX.'color_picker';
    
    $this->text($values);

  }
  
  /*input type=radio*/
  public function radio($values) {
    //  print_r($values);
    if( empty($values['id']) )
      return;
    
    if( empty($values['std']) ){
      $values['std'] = '';
    }
    
    if( !empty($values['desc']) ){
       $values['desc'] = '<p>'.$values['desc'].'</p>';
    }else{
       $values['desc'] = '';
    }
    
    $entries = $this->select_entries($values);
    
    $format = '<label for="%s"><input type="radio" id="%s" name="%s" value="%s" class="'.PARA_PREFIX.'field_radio" %s data-text="%s" />%s</label>';
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      
      $html_format = '<div class="multiple_item clearfix">';
      foreach(  $entries as $id => $title ) {
        $checked = '';
        if( $values['std'] == $id ) {
          $checked = 'checked = "checked"';
        }
          
        $html_format .= sprintf( $format, $values['id'].'_'.$id.'_{{i}}', $values['id'].'_'.$id.'_{{i}}', $values['id'].'[{{i}}]', $id, $checked, $title, $title );
      }
      $html_format .= $values['desc'].'<a href="#" class="delete_item">Delete</a></div>';
      
      $this->enqueue_html[PARA_PREFIX.'framework_html_'.$values['id']] = $html_format;
      
    }
    
    $this->before_tags($values);
    
      if( !empty($values['multiple']) && $values['multiple'] === true ){
        
        if( empty( $values['std'] ) || !is_array( $values['std'] ) ){
          $values['std'] = array();
        }
        
        echo '<div class="multiple_wrap clearfix">';
        
        
        $i=0;
        foreach($values['std'] as $key=>$val){
          $i++;
          echo '<div class="multiple_item clearfix">';
          
          foreach(  $entries as $id => $title ) {
            $checked = '';
            if( $val == $id ) {
              $checked = 'checked = "checked"';
            }
            
            echo sprintf( $format, $values['id'].'_'.$id.'_'.$i, $values['id'].'_'.$id.'_'.$i, $values['id'].'['.$i.']', $id, $checked, $title, $title );
            
            echo '<a href="#" class="delete_item">Delete</a>';
            
          }
          
          echo $values['desc'].'</div>';

        }
        
        echo '<a href="#" class="add_item button-secondary" data_name="'.PARA_PREFIX.'framework_html_'.$values['id'].'">Add</a></div>';
        
      }else{
        foreach(  $entries as $id => $title ) {
         
          $checked = '';
          if( $values['std'] == $id ) {
            $checked = 'checked = "checked"';
          }
          
          echo sprintf( $format, $values['id'].'_'.$id, $values['id'].'_'.$id, $values['id'], $id, $checked, $title, $title );
        }
        
        echo $values['desc'];
      }
        
    $this->after_tags();

  }
  
  /*input type=checkbox*/
  public function checkbox($values) {
    
    if( empty($values['id']) )
      return;
    
    if(empty($values['std'])){
      $values['std'] = array();
    }

    if( !empty($values['desc']) ){
      $values['desc'] = '<p>'.$values['desc'].'</p>';
    }else{
      $values['desc'] = '';
    }
    
    $entries = $this->select_entries($values);
    
    $format = '<label for="%s"><input type="checkbox" id="%s" name="%s" value="%s" class="'.PARA_PREFIX.'field_checkbox" %s data-text="%s" />%s</label>';
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      
      $html_format = '<div class="multiple_item clearfix">';
      foreach(  $entries as $id => $title ) {
        $checked = '';
        if( in_array($id,$values['std']) ) {
          $checked = 'checked = "checked"';
        }
          
        $html_format .= sprintf( $format, $values['id'].'_'.$id.'_{{i}}', $values['id'].'_'.$id.'_{{i}}', $values['id'].'[{{i}}][]', $id, $checked, $title, $title );
      }
      $html_format .= $values['desc'].'<a href="#" class="delete_item">Delete</a></div>';
      
      $this->enqueue_html[PARA_PREFIX.'framework_html_'.$values['id']] = $html_format;
      
    }
    
    $this->before_tags($values);
      if( !empty($values['multiple']) && $values['multiple'] === true ){
        
        if( empty( $values['std'] ) || !is_array( $values['std'] ) ){
          $values['std'] = array();
        }
        
        echo '<div class="multiple_wrap clearfix">';
        
        $i=0;
        foreach($values['std'] as $key=>$val){
          if( is_array($val)){
            $i++;
            echo '<div class="multiple_item clearfix">';
            
            foreach(  $entries as $id => $title ) {
              $checked = '';
              if( in_array($id,$val) ) {
                $checked = 'checked = "checked"';
              }
              
              echo sprintf( $format, $values['id'].'_'.$id.'_'.$i, $values['id'].'_'.$id.'_'.$i, $values['id'].'['.$i.']'.'[]', $id, $checked, $title, $title );
              
              echo '<a href="#" class="delete_item">Delete</a>';
              
            }
            
            echo $values['desc'].'</div>';
          }
        }
        
        echo '<a href="#" class="add_item button-secondary" data_name="'.PARA_PREFIX.'framework_html_'.$values['id'].'">Add</a></div>';
        
      }else{
        foreach(  $entries as $id => $title ) {
          $checked ="";
          // 如果此id 是在数组里面
          if( in_array($id,$values['std']) ) {
            $checked = 'checked = "checked"';
          }
          
          echo sprintf( $format, $values['id'].'_'.$id, $values['id'].'_'.$id, $values['id'].'[]', $id, $checked, $title, $title );
        }
        
        echo $values['desc'];
      }

    $this->after_tags();
  }
  
  /*textarea*/
  public function textarea($values) {
      
      
 
      
    if( empty($values['id']) )
      return;
    
    if( empty($values['std']) ){
      $values['std'] = '';
    }
    
    if( !empty($values['desc']) ){
      $values['desc'] = '<p>'.$values['desc'].'</p>';
    }else{
      $values['desc'] = '';
    }
    
    $format = '%s<textarea id="%s" name="%s" class="'.PARA_PREFIX.'field_textarea" >%s</textarea>';
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      $format = '<div class="multiple_item clearfix">'.$format.'<a href="#" class="delete_item">Delete</a></div>';
      
      $this->enqueue_html[PARA_PREFIX.'framework_html_'.$values['id']] = sprintf( $format, $values['desc'], $values['id'].'_{{i}}', $values['id'].'[{{i}}]', '' );
      
    }

    $this->before_tags($values);
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      if( empty( $values['std'] ) || !is_array( $values['std'] ) ){
        $values['std'] = array();
      }
      $i=0;
      echo '<div class="multiple_wrap clearfix">';
      foreach($values['std'] as $key=>$val){
        $i++;
        echo sprintf( $format, $values['desc'], $values['id'].'_'.$i, $values['id'].'['.$i.']', $val );
      }
      echo '<a href="#" class="add_item button-secondary" data_name="'.PARA_PREFIX.'framework_html_'.$values['id'].'">Add</a></div>';
    }else{
      echo sprintf( $format, $values['desc'], $values['id'], $values['id'], $values['std'] );
    }
    
    $this->after_tags();

  }
  

  /*select*/
  public function select($values) {
    if( empty($values['id']) )
      return;
    
    if( !empty($values['desc']) ){
      $values['desc'] = '<p>'.$values['desc'].'</p>';
    }else{
      $values['desc'] = '';
    }
    
    $entries = $this->select_entries($values);

    $format = '<option value="%s" %s >%s</option>';
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){

      $html_format = '<div class="multiple_item clearfix">';
      
      $html_format .= '<select id="'. $values['id'].'_{{i}}' .'" name="'. $values['id'].'[{{i}}]' .'" class="'.PARA_PREFIX.'field_select">';
      
      $html_format .= '<option value="">Select...</option>';
      foreach(  $entries as $id => $title ) {
     
        $checked = '';
        if( $values['std'] == $id ) {
          $checked = 'selected="selected"';
        }
          
        $html_format .= sprintf( $format, $id, $checked, $title );
      }
      
      $html_format .= '</select>';
      $html_format .= $values['desc'].'<a href="#" class="delete_item">Delete</a></div>';
      
      $this->enqueue_html[PARA_PREFIX.'framework_html_'.$values['id']] = $html_format;
      
    }
    
    $this->before_tags($values);
      if( !empty($values['multiple']) && $values['multiple'] === true ){
        
        if( empty( $values['std'] ) || !is_array( $values['std'] ) ){
          $values['std'] = array();
        }
        
        echo '<div class="multiple_wrap clearfix">';
        
        $i=0;
        foreach($values['std'] as $key=>$val){
          $i++;
          echo '<div class="multiple_item clearfix">';
          
          echo '<select id="'. $values['id'].'_'.$i .'" name="'. $values['id'].'['.$i .']' .'" class="'.PARA_PREFIX.'field_select">';
          
          echo '<option value="">Select...</option>';
          
          foreach(  $entries as $id => $title ) {
            $selected = '';
            if( $val == $id ) {
              $selected = "selected='selected'";
            }
            
            echo sprintf( $format, $id, $selected, $title );
          }
          
          echo '</select>';
          echo $values['desc'].'<a href="#" class="delete_item">Delete</a></div>';

        }
        
        echo '<a href="#" class="add_item button-secondary" data_name="'.PARA_PREFIX.'framework_html_'.$values['id'].'">Add</a></div>';
        
      }else{
        
        echo '<select class="'.PARA_PREFIX.'field_select" id="'. $values['id'] .'" name="'. $values['id'] .'"> ';
        
          echo '<option value="">Select...</option>';
          
          foreach ($entries as $id => $title) {

            if ($values['std'] == $id ) {
              $selected = "selected='selected'";
            }else{
              $selected = "";
            }
            
            echo '<option '.$selected.' value="'. $id.'">'. $title.'</option>';
          }
        echo '</select>';
        echo $values['desc'];
      }
        
    $this->after_tags();
  }
  
  /**upload**/
  public function upload($values) {
    if( empty($values['id']) )
      return;
    
    if( empty($values['std']) ){
      $values['std'] = '';
    }
    
    if( !empty($values['desc']) ){
      $values['desc'] = '<p>'.$values['desc'].'</p>';
    }else{
      $values['desc'] = '';
    }

    $button_text = (empty($values['button_text'])) ? 'Upload' : $values['button_text'];

    $file_view = '';
    
    if( $values['std'] != '' && !is_array($values['std']) ){
      $file_view = '<img src="'.$this->get_file_ico($values['std']).'" />';
    }
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      $format = '<div class="multiple_item clearfix"><div id="%s" class="'.PARA_PREFIX.'file_preview">%s</div><div class="'.PARA_PREFIX.'upload_input"><input type="text" id="%s" name="%s" value="%s" class="'.PARA_PREFIX.'field_upload" /><a id="%s" class="toad_upload_button button" href="#">%s</a></div>%s<a href="#" class="delete_item">Delete</a></div>';
      
      $this->enqueue_html[PARA_PREFIX.'framework_html_'.$values['id']] = sprintf( $format, $values['id'].'_preview_{{i}}','', $values['id'].'_upload_{{i}}', $values['id'].'[{{i}}]', '', $values['id'].'_{{i}}',  $button_text, $values['desc'] );
      
    }else{
      $format = '<div id="%s" class="'.PARA_PREFIX.'file_preview">%s</div><div class="'.PARA_PREFIX.'upload_input"><input type="text" id="%s" name="%s" value="%s" class="'.PARA_PREFIX.'field_upload" /><a id="%s" class="toad_upload_button button" href="#">%s</a></div>%s';
    }
    
    $this->before_tags($values);
      if( !empty($values['multiple']) && $values['multiple'] === true ){
        if( empty( $values['std'] ) || !is_array( $values['std'] ) ){
          $values['std'] = array();
        }
        $i=0;
        echo '<div class="multiple_wrap clearfix">';
        foreach($values['std'] as $key=>$val){
          $i++;
          $file_view = '';
          if( $val != '' ){
            $file_view = '<img src="'.$this->get_file_ico($val).'" />';
            
          }
          
          echo sprintf( $format, $values['id'].'_preview_'.$i, $file_view, $values['id'].'_upload_'.$i, $values['id'].'['.$i.']', $val, $values['id'].'_'.$i,  $button_text, $values['desc']  );
        }
        echo '<a href="#" class="add_item button-secondary" data_name="'.PARA_PREFIX.'framework_html_'.$values['id'].'">Add</a></div>';
      }else{
        
        echo sprintf( $format, $values['id'].'_preview', $file_view, $values['id'].'_upload', $values['id'], $values['std'], $values['id'],  $button_text, $values['desc']  );
      }
    $this->after_tags();
  }
  
  // table 
  public function table($values){

    if( empty($values['id']) )
    return;

    if( empty($values['std']) ){
      $values['std'] = '';
    }
   
    if(!empty($values['subtype']))
     {
      // 标签列表
      if($values['subtype']=="tags")
      {
       
       $table_str="<div class='tags-div'>";
       $table_str.="</div>";
      }
      echo $table_str;

     }
   
      
  }


  // ajax albums
  public function ajax_image_upload($values)
{
  if( empty($values['id']) )
  return;
  
    // 返回当前正在操作的用户id
	$current_user_id=$_SESSION['current_edit_store_id'];
   
    
     if($values['id']=="users_imgs"){
       $table_string='user_media';
     }
     if($values['id']=="products_imgs"){
      $table_string='product_media';
     }
     
     $toad_db=new ToadDB($table_string);
     $store_ablums=$toad_db->return_rows(['user_id'=>$current_user_id],false);

     
    //  var_dump($store_ablums);

    $result="<div id='toad_".$values['id']."_container'>";
    $result.= $this::albums_list($store_ablums,$current_user_id,$values);
    $result.="</div>";

    echo $result;

}
  /*gallery*/
  public function gallery($values){
    if( empty($values['id']) )
      return;

    if( !empty($values['multiple']) && $values['multiple'] === true ){
      if( !empty($values['std']) && is_array($values['std']) ){
        foreach( $values['std'] as $key => $value ){
          if( !empty($value) && is_array($value) ){
            $value_tem = '';
            $value_tem = implode( ',', $value );
            $image_ids[$key] = $value_tem;
          }
        }
      }else{
        $image_ids = array();
      }
      
    }else{
      if( !empty($values['std']) && is_array($values['std']) ){
        $image_ids = implode( ',', $values['std'] );
      }else{
        $image_ids = '';
      }
    }

    $button_text = (empty($values['button_text'])) ? 'Upload' : $values['button_text'];
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      $format = '<div class="multiple_item multiple_gallery_item clearfix">%s<div class="gallery_container"><div class="gallery_view clearfix">%s</div><input type="hidden" id="%s" name="%s" value="%s" class="'.PARA_PREFIX.'gallery_input" /><a href="#" class="add_gallery button">%s</a></div><a href="#" class="delete_item">Delete</a></div>';
      
      $this->enqueue_html[PARA_PREFIX.'framework_html_'.$values['id']] = sprintf( $format, $values['desc'], '', $values['id'].'_input_{{i}}', $values['id'].'[{{i}}]', '', $button_text );
      
    }
    
    $this->before_tags($values);
      if( !empty($values['multiple']) && $values['multiple'] === true ){
        
        if( empty( $values['std'] ) || !is_array( $values['std'] ) ){
          //$values['std'] = explode( ',', $values['std'] );
          $values['std'] = array();
        }
        $i=0;
        echo '<div class="multiple_wrap clearfix">';
        
        
        
        foreach($values['std'] as $key=>$value){
          $i++;
          $html_li = '';
          if(!is_array($value)){
            $value_array = explode( ',', $value );
          }else{
            $value_array = $value;
          }
            
          if( !empty($value_array) && is_array($value_array) ){
            $image_ids = '';
           
            $image_ids = implode( ',', $value_array);
            
            foreach($value_array as $attachment_id){
              $attachment = array();
              $attachment = wp_get_attachment_image_src($attachment_id, 'thumbnail');
              $file_type = substr($attachment[0], strrpos($attachment[0] , '.') + 1);
              
              if( in_array($file_type,array('png','jpg','gif','bmp','svg','webp')) ){
                $ico_src = $attachment[0];
              }else{
                $ico_src = wp_mime_type_icon($attachment_id);
              }
    
              $html_li .= '<div class="image" data-attachment_id="' . $attachment_id . '"><img src="' . $ico_src . '" /><div class="actions"><a href="#" class="delete" title="Delete image">Delete </a></div></div>';
            }
          }
          
          echo sprintf( $format, $values['desc'], $html_li, $values['id'].'_input_{{i}}', $values['id'].'[{{i}}]', $image_ids, $button_text );
          
        }
        
        echo '<a href="#" class="add_item button-secondary" data_name="'.PARA_PREFIX.'framework_html_'.$values['id'].'">Add</a></div>';
        
      }else{
        echo $values['desc'];
        
        echo '<div class="gallery_container"><div class="gallery_view">';
         
        if ( !empty($values['std']) && is_array($values['std']) ){
        
          foreach ( $values['std'] as $attachment_id ) {
            $attachment = array();
            $attachment = wp_get_attachment_image_src($attachment_id, 'thumbnail');
            $file_type = substr($attachment[0], strrpos($attachment[0] , '.') + 1);
              
            if( in_array($file_type,array('png','jpg','gif','bmp','svg','webp')) ){
              $ico_src = $attachment[0];
            }else{
              $ico_src = wp_mime_type_icon($attachment_id);
            }
            echo '<div class="image" data-attachment_id="' . $attachment_id . '"><img src="' . $ico_src . '" /><div class="actions"><a href="#" class="delete" title="Delete image">Delete </a></div></div>';
          }
        }
        
        echo '</div>';
        
        echo '<input type="hidden" id="'.$values['id'].'_input" class="'.PARA_PREFIX.'gallery_input" name="'.$values['id'].'" value="'.$image_ids.'" />';
         
        echo '<a href="#" class="add_gallery button">'.$button_text.'</a>';
         
        echo '</div>';
        
      }
      
    $this->after_tags();
  }
  
  /*tinymce*/
  public function tinymce($values){
    if( empty($values['id']) )
      return;
    
    if( empty($values['std']) )
      $values['std'] = '';
    
    $this->before_tags($values);
    
        if( !empty($values['desc']) ){
          echo '<p>'.$values['desc'].'</p>';
        }
        
        $settings = array('tinymce'=>1,'editor_height'=>300);
        
        if(isset($values['style']) && $values['style']!='')
          $settings['tinymce'] = array(
            'content_css' => $values['style']
          );
        
        if( isset($values['media']) && !$values['media'] )
          $settings['media_buttons'] = 0;
        else
          $settings['media_buttons'] = 1;
        
        if( !empty($values['textarea_name']) ){
          $settings['textarea_name'] = $values['textarea_name'];
        }
        
        wp_editor( $values['std'], $values['id'],$settings );
    
    $this->after_tags();
  }
  
  /**group**/
  public function group($values){
    if( empty($values['id']) )
      return;
    if( empty($values['std']) ){
      $values['std'] = array();
    }
    
    if( empty($values['subtype']) || !is_array($values['subtype']) ){
      $values['subtype'] = array();
    }
    
    if( empty($values['class']) ){
      $values['class'] = '';
    }
    $values['class'] .= ' '.PARA_PREFIX.'field_group';
    
    $has_gallery = '';
    foreach($values['subtype'] as $sub_type){
      if( $sub_type['type'] == 'gallery' ){
        $has_gallery = 'multiple_item_has_gallery';
        break;
      }
    }
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      
      $html_format = '<div class="multiple_item multiple_group_item '.$has_gallery.' clearfix">';
      
      $html_format .= '<div class="field_group clearfix">';
      
      $before_tags_format = '<div class="'.PARA_PREFIX.'field %s"><label class="'.PARA_PREFIX.'field_label" for="%s" >%s</label><div class="'.PARA_PREFIX.'field_area">';
      $after_tags_format = '</div></div>';
      
      foreach( $values['subtype'] as $sub_type ){
        $format = '';
        
        $class = array();
        if( $sub_type['type'] == 'color' ){
          $class[] .= PARA_PREFIX.'color_picker';
        }
        $class[] = PARA_PREFIX.$sub_type['type'].'_field';
        if( !empty($sub_type['class']) ){
          $class[] = $sub_type['class'];
        }
        $class_text = implode(' ', $class);
        
        $html_format .= sprintf($before_tags_format, $class_text, $values['id'].'[{{i}}]['.$sub_type['id'].']', $sub_type['name']);
        
        if( !empty($sub_type['desc']) ){
          $sub_type['desc'] = '<p>'.$sub_type['desc'].'</p>';
        }else{
          $sub_type['desc'] = '';
        }
        
        if( $sub_type['type'] == 'text' || $sub_type['type'] == 'numbers_array' || $sub_type['type'] == 'color' ){
          
          $format = '<input type="text" id="%s" name="%s" value="%s" class="'.PARA_PREFIX.'field_input" />%s';
          $html_format .= sprintf( $format, $values['id'].'[{{i}}]['.$sub_type['id'].']', $values['id'].'[{{i}}]['.$sub_type['id'].']', '', $sub_type['desc'] );
          
        }elseif( $sub_type['type'] == 'radio' ){
      
          $entries = $this->select_entries($sub_type);
          $format_radio = '<label for="%s"><input type="radio" id="%s" name="%s" value="%s" class="'.PARA_PREFIX.'field_radio" %s />%s</label>';
          
          foreach($entries as $id => $title ) {

            $checked = '';
            if( $sub_type['std'] == $id ) {
              $checked = 'checked = "checked"';
            }

            $html_format .= sprintf( $format_radio, $values['id'].'[{{i}}]['.$sub_type['id'].']_'.$id, $values['id'].'[{{i}}]['.$sub_type['id'].']_'.$id, $values['id'].'[{{i}}]['.$sub_type['id'].']', $id, $checked, $title );
          }
          
          $html_format .= $sub_type['desc'];
    
        }elseif( $sub_type['type'] == 'checkbox' ){
          
          $entries = $this->select_entries($sub_type);
          $format_checkbox = '<label for="%s"><input type="checkbox" id="%s" name="%s" value="%s" class="'.PARA_PREFIX.'field_checkbox" %s />%s</label>';
          
          foreach(  $entries as $id => $title ) {
            $checked ="";           
            $html_format .= sprintf( $format_checkbox, $values['id'].'[{{i}}]['.$sub_type['id'].']_'.$id, $values['id'].'[{{i}}]['.$sub_type['id'].']_'.$id, $values['id'].'[{{i}}]['.$sub_type['id'].'][]', $id, $checked, $title );
          }
          
          $html_format .= $sub_type['desc'];
          
        }elseif( $sub_type['type'] == 'select' ){
          
          $entries = $this->select_entries($sub_type);
          
          $format_select = '<option value="%s" >%s</option>';
          
          $html_format .= '<select id="'. $values['id'].'[{{i}}]['.$sub_type['id'].']' .'" name="'. $values['id'].'[{{i}}]['.$sub_type['id'].']' .'" class="'.PARA_PREFIX.'field_select"><option value="">Select...</option>';
          
          foreach(  $entries as $id => $title ) {
            $html_format .= sprintf( $format_select, $id, $title );
          }
          
          $html_format .= '</select>';
          
          $html_format .= $sub_type['desc'];
          
        }elseif( $sub_type['type'] == 'textarea' ){
          
          $format_textarea = '%s<textarea id="%s" name="%s" class="'.PARA_PREFIX.'field_textarea" >%s</textarea>';
          $html_format .= sprintf( $format_textarea, $sub_type['desc'], $values['id'].'[{{i}}]['.$sub_type['id'].']', $values['id'].'[{{i}}]['.$sub_type['id'].']', $sub_type['std'] );
           
        }elseif( $sub_type['type'] == 'upload' ){
          
          $button_text = (empty($sub_type['button_text'])) ? 'Upload' : $sub_type['button_text'];
          
          $format_upload = '<div id="%s_preview" class="'.PARA_PREFIX.'file_preview"></div><div class="'.PARA_PREFIX.'upload_input"><input type="text" id="%s" name="%s" value="%s" class="'.PARA_PREFIX.'field_upload" /><a id="%s" class="toad_upload_button button" href="#">%s</a></div>%s';
          
          $html_format .= sprintf( $format_upload, $values['id'].'[{{i}}]['.$sub_type['id'].']_preview', $values['id'].'[{{i}}]['.$sub_type['id'].']_upload', $values['id'].'[{{i}}]['.$sub_type['id'].']', '', $values['id'].'[{{i}}]['.$sub_type['id'].']',  $button_text, $sub_type['desc']  );
          
        }elseif( $sub_type['type'] == 'gallery' ){
          
          $button_text = (empty($sub_type['button_text'])) ? 'Upload' : $sub_type['button_text'];

      
          $html_format .= $sub_type['desc'];
        
          $html_format .=  '<div class="gallery_container"><div class="gallery_view"></div><div class="clear"></div>';
           
          $html_format .= '<input type="hidden" id="'. $values['id'].'[{{i}}]['.$sub_type['id'].']_input" class="'.PARA_PREFIX.'gallery_input" name="'. $values['id'].'[{{i}}]['.$sub_type['id'].']" value="" />';
           
          $html_format .= '<a href="#" class="add_gallery button">'.$button_text.'</a>';
           
          $html_format .= '</div>';
          
          
        }
        
        $html_format .= $after_tags_format;
        
      }
      $html_format .= '</div>';
      
      $html_format .= $values['desc'].'<a href="#" class="delete_item">Delete</a></div>';
      
      $this->enqueue_html[PARA_PREFIX.'framework_html_'.$values['id']] = $html_format;
    }
    
    $this->before_tags($values);
    
    if( !empty($values['multiple']) && $values['multiple'] === true ){
      
      $i=0;
      echo '<div class="multiple_wrap clearfix">';
      
      foreach( $values['std'] as $sub_std ){
        $i++;
        echo '<div class="multiple_item multiple_group_item '.$has_gallery.' clearfix">';
        
        echo '<div class="field_group clearfix">';
        foreach( $values['subtype'] as $sub_type ){
          $sub_values = array();
          if(!empty($sub_type['id']) && method_exists($this, $sub_type['type'])){
            $sub_values['id'] = $values['id'].'['.$i.']['.$sub_type['id'].']';
            $sub_values['type'] = $sub_type['type'];
            $sub_values['multiple'] = false;
            if(!empty( $sub_type['name'] )){
              $sub_values['name'] = $sub_type['name'];
            }else{
              $sub_values['name'] = '';
            }
            
            if(!empty( $sub_type['subtype'] )){
              $sub_values['subtype'] = $sub_type['subtype'];
            }else{
              $sub_values['subtype'] = '';
            }
            
            if(!empty( $sub_type['desc'] )){
              $sub_values['desc'] = $sub_type['desc'];
            }else{
              $sub_values['desc'] = '';
            }
              
            if(!empty( $sub_std[$sub_type['id']] )){
              if($sub_type['type']=='gallery'){
                $sub_values['std'] = explode( ',', $sub_std[$sub_type['id']] );
              }else{
                $sub_values['std'] = $sub_std[$sub_type['id']];
              }
              
            }else{
              $sub_values['std'] = '';
            }
            
            if(!empty( $sub_type['button_text'] )){
              $sub_values['button_text'] = $sub_type['button_text'];
            }else{
              $sub_values['button_text'] = '';
            }
            
            if($sub_type['type']!='group'){
                $this->{$sub_type['type']}($sub_values);
              }
            }
        }
        echo '</div>';
        
        echo '<a href="#" class="delete_item">Delete</a></div>';
      }
      
      echo '<a href="#" class="add_item button-secondary" data_name="'.PARA_PREFIX.'framework_html_'.$values['id'].'">Add</a></div>';
      
    }else{
      if(is_array($values['subtype'])){
        echo '<div class="field_group clearfix">';
        
          foreach($values['subtype'] as $sub_type){
            $sub_values = array();
            if(!empty($sub_type['id']) && method_exists($this, $sub_type['type'])){
              if( $sub_type['type']=='tinymce'){
                $sub_values['id'] = $values['id'].'_'.$sub_type['id'];
                $sub_values['textarea_name'] = $values['id'].'['.$sub_type['id'].']';
              }else{
                $sub_values['id'] = $values['id'].'['.$sub_type['id'].']';
              }
              
              $sub_values['type'] = $sub_type['type'];
              $sub_values['multiple'] = false;
              if(!empty( $sub_type['name'] )){
                $sub_values['name'] = $sub_type['name'];
              }else{
                $sub_values['name'] = '';
              }
              
              if(!empty( $sub_type['desc'] )){
                $sub_values['desc'] = $sub_type['desc'];
              }else{
                $sub_values['desc'] = '';
              }
              
              if(!empty( $sub_type['subtype'] )){
                $sub_values['subtype'] = $sub_type['subtype'];
              }else{
                $sub_values['subtype'] = '';
              }
              
              if(!empty( $values['std'][$sub_type['id']] )){
                $sub_values['std'] = $values['std'][$sub_type['id']];
              }else{
                $sub_values['std'] = '';
              }
              $this->{$sub_type['type']}($sub_values);
              
            }
            
          }
        echo '</div>';
      }
    }
    
    $this->after_tags();
    
  }




 public static function check_users(){
      
      //如果不存在这个 is_user_logged_in 函数，就引入pluggable.php文件
      if(!function_exists('is_user_logged_in'))   
      require (ABSPATH . WPINC . '/pluggable.php');  
      //下面你就可以正常使用 is_user_logged_in() 函数啦
      if(is_user_logged_in()) {
      
          $current_user=wp_get_current_user();
          return $current_user;

      }
      return false;
      
      }
     


      
   

static function get_user_ip(){

        if(!empty($_SERVER["HTTP_CLIENT_IP"]))
        {
            $cip = $_SERVER["HTTP_CLIENT_IP"];
        }
        else if(!empty($_SERVER["HTTP_X_FORWARDED_FOR"]))
        {
            $cip = $_SERVER["HTTP_X_FORWARDED_FOR"];
        }
        else if(!empty($_SERVER["REMOTE_ADDR"]))
        {
            $cip = $_SERVER["REMOTE_ADDR"];
        }
        else
        {
            $cip = '';
        }
        preg_match("/[\d\.]{7,15}/", $cip, $cips);
        $cip = isset($cips[0]) ? $cips[0] : 'unknown';
        unset($cips);
        return $cip;
     
        
   }



    
 //  URL address filtering
 static function urlFilter($rep_str = '')
 {

     if (!empty($rep_str)) {
         $step_0 = preg_replace('/([\x80-\xff]*)/i', '', $rep_str);
         $step_0 = preg_replace('/^(　| )+/', '', $step_0);
         $step_0 = preg_replace('/(　| )+$/', '', $step_0);
         $step_1 = preg_replace("/\s+/", "#", $step_0);
         $sep = ["!", "@", "#", "$", "%", "^", "&", "*", "(", ")", "_", "+", "|", "}", "{", ":", ">", "?", "<", ",","'"];
         foreach ($sep as $value) {
             $step_1 = str_ireplace($value, '-', $step_1);
         }
         $step_2 = preg_replace("/\-(?=\-)/", "\\1", $step_1);
         $step_3 = strtolower($step_2);
         if (substr($step_3, -1, 1) == '-') {
             $step_3 = substr($step_3, 0, strlen($step_3) - 1);
         }
         $rep_str = $step_3;
     }
     return $rep_str;
 }

  
 static function url_slug($value){

   $slug=ToadFields::urlFilter($value);
   return $slug;

 }


// 其他频道也一样,关键是看options name
function return_sku_by_type($type_taxonomy='products',$option_name='toad_sku-global')
{   
    
    $cat_db=new ToadCategory();
    $terms=$cat_db->return_top_category($type_taxonomy);
    $get_sku_option=get_option($option_name);
    // print_r($get_sku_option);
    $get_sku_option=is_null($get_sku_option)||$get_sku_option==''?[]:$get_sku_option;

    
    $type_ids_sku=[];   
    foreach ($terms as $v)
    {   
        $current_id_sku=[];
        $current_id_sku['cat_id']=$v->term_id;
        $current_id_sku['slug']=$v->slug;
        $current_id_sku['name']=$v->name;
        
        $current_type_sku_key='type_sku_'.$v->term_id;
        if(isset($get_sku_option[$current_type_sku_key]))
         {
            $current_type_sku_value=$get_sku_option[$current_type_sku_key]; 
            $current_type_sku_value_arr=explode(',',$current_type_sku_value);
            if(is_array($current_type_sku_value_arr)&&count($current_type_sku_value_arr)>0)
            {
                foreach ($current_type_sku_value_arr as $v2)
                {  
                    $sku_data_current_key='sku_data_'.$v->term_id.'_'.$v2;
                   // 获取当前分类的sku
                    if(isset($get_sku_option[$sku_data_current_key]))
                    {   
                        $sku_data_current_value=$get_sku_option[$sku_data_current_key]; 
                        $sku_data_current_value_arr=explode(',',$sku_data_current_value);
                      
                    }
                    $current_id_sku['sku_items'][$v2]=$sku_data_current_value_arr;
                }
            }
            
         }
         
         $type_ids_sku[]=$current_id_sku;
        
        
    }
         
    return $type_ids_sku;         
 
         
         
     
    
}
 
//  返回设置的sku数组到post额面
static function return_postmeta_sku_arr($post_id, $datas_type='data', $opton_name='toad_sku-global'){

    $result_arr = [];

    $post_id = (int)$post_id;
    if ($post_id <= 0) {
        return $result_arr;
    }

    // 读取全局 sku option
    $get_sku_option = get_option($opton_name);
    $get_sku_option = is_array($get_sku_option) ? $get_sku_option : [];

    // 获取当前文章所属顶级分类（没选分类时可能返回 false/0）
    $cat_db = new \ToadCore\ToadCategory();
    $current_post_top_cat_id = $cat_db->return_top_cat_by_postid($post_id);

    // ✅ 没勾选分类：直接返回空数组（业务最合理，且可避免后续一切 warning）
    if (empty($current_post_top_cat_id)) {
        return $result_arr;
    }

    // 当前分类的 type sku key
    $current_type_sku_key = 'type_sku_' . $current_post_top_cat_id;

    // 当前分类的 sku type 列表（用逗号分隔的字符串）
    $current_type_sku_value = '';
    if (isset($get_sku_option[$current_type_sku_key])) {
        $tmp = $get_sku_option[$current_type_sku_key];
        $current_type_sku_value = is_string($tmp) ? $tmp : '';
    }

    $current_type_sku_value = trim($current_type_sku_value);

    // ✅ 没配置 sku：返回空数组
    if ($current_type_sku_value === '') {
        return $result_arr;
    }

    // 拆分 sku types
    $current_type_sku_value_arr = array_filter(
        array_map('trim', explode(',', $current_type_sku_value)),
        static function($v){ return $v !== ''; }
    );

    if (empty($current_type_sku_value_arr)) {
        return $result_arr;
    }

    // 返回子属性 items（你原逻辑）
    if ($datas_type === 'items') {

        foreach ($current_type_sku_value_arr as $v) {

            $temp_arr = [];
            $temp_arr['type'] = $v;

            // 例如 sku_data_{topCatId}_{type}
            $sku_data_current_key = 'sku_data_' . $current_post_top_cat_id . '_' . $v;

            if (isset($get_sku_option[$sku_data_current_key]) && is_string($get_sku_option[$sku_data_current_key])) {

                $sku_data_current_value = trim($get_sku_option[$sku_data_current_key]);
                if ($sku_data_current_value !== '') {

                    $sku_data_current_value_arr = array_filter(
                        array_map('trim', explode(',', $sku_data_current_value)),
                        static function($x){ return $x !== ''; }
                    );

                    $data_arr = [];
                    foreach ($sku_data_current_value_arr as $v2) {
                        $data_arr[$v2] = $v2;
                    }

                    $temp_arr['subtype'] = $data_arr;
                }
            }

            $result_arr[] = $temp_arr;
        }

        return $result_arr;
    }

    // 返回 data（你原逻辑）
    if ($datas_type === 'data') {

        foreach ($current_type_sku_value_arr as $v) {
            $temp_arr = [];
            $temp_arr['item']  = $v;

            // PARA_PREFIX 需要确保是定义过的常量
            $meta_key = defined('PARA_PREFIX') ? (PARA_PREFIX . $v) : $v;

            $temp_arr['value'] = get_post_meta($post_id, $meta_key, true);
            $result_arr[] = $temp_arr;
        }

        return $result_arr;
    }

    // 其他 datas_type：默认返回空（或返回基础结构）
    return $result_arr;
}


static function return_gallary_by_post_id($post_id,$type='product_images'){
    
    $attachmen_meta=get_post_meta($post_id,PARA_PREFIX.$type,true);
    $result_arr=[];
    if(is_array($attachmen_meta))
    {  
        foreach ($attachmen_meta as $v)
        {
           $result_arr[] = ToadFields::return_attachment_by_id($v);
        }
    }
    
    
    return $result_arr;
    
    
}

static function return_attachment_by_id( $attachment_id ) {

$attachment = get_post( $attachment_id );

    $getFile = @filesize(get_attached_file($attachment_id ));
	if (!empty($getFile) && is_numeric($getFile)) {
		$size= size_format($getFile);
	}
    return array(
    'alt' => get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ),
    'caption' => $attachment->post_excerpt,
    'description' => $attachment->post_content,
    'href' => get_permalink( $attachment->ID ),
    'src' => $attachment->guid,
    'title' => $attachment->post_title,
    'size'=>$size
    );
}



static function return_attachment_id_by_url ($img_url) {
	$cache_key	= md5($img_url);
	$post_id	= wp_cache_get($cache_key, 'wpjam_attachment_id' );
	if($post_id == false){

		$attr		= wp_upload_dir();
		$base_url	= $attr['baseurl']."/";
		$path = str_replace($base_url, "", $img_url);
		if($path){
			global $wpdb;
			$post_id	= $wpdb->get_var("SELECT post_id FROM $wpdb->postmeta WHERE meta_value = '{$path}'");
			$post_id	= $post_id?$post_id:'';
		}else{
			$post_id	= '';
		}

		wp_cache_set( $cache_key, $post_id, 'wpjam_attachment_id', 86400);
	}
	return $post_id;
}


// 返回指定附加属性
static function return_extra_fileds($post_id){
    
    // 自定义,避免ct_template也输出
    $fields_arr=['toad_extra-image','toad_extra-editor','toad_extra-date','toad_extra-address'];
    $result=[];
    foreach ($fields_arr as $v)
    {
        $result[$v]=get_post_meta($post_id,$v,true);
        
    }
    return $result;
    
}


// 根据文件路径返回文件大小
static function get_files_size_by_url($img_url)
{
     $attachment_id=ToadFields::return_attachment_id_by_url($img_url);
      $getFile = @filesize(get_attached_file($attachment_id ));
	 if (!empty($getFile) && is_numeric($getFile)) {
		$size= size_format($getFile);
	 }
	 
	 return $size;
    
}

public function ry_cat_info(){
    
    $cat_info=[];
     global $wp_query;
     $key=$wp_query->query_vars['keywords'];
    
     $items_arr=explode('&',$key);
        $items_data_arr=[];
        foreach ($items_arr as $v)
        {  
           $temp=explode('_',$v);
           $temp2=[];
           $temp2['key']=$temp[0];
            $temp2['value']=$temp[1];
           array_push($items_data_arr,$temp2);
        }
    $cat_slug=false;        
     foreach ($items_data_arr as $v2)
    {   
        if($v2['key']=='category')
        {     
             $value_arr=explode('@',$v2['value']);
            //  返回第一个类别
             $cat_slug=$value_arr[0];
            
             break;
        }
    }
    // 默认产品搜索
     $cat_obj=new ToadCategory();
     $cat_info['cat_info']=$cat_obj->return_cat_info($cat_slug);
     $cat_info['cat_para']=$cat_obj->return_cat_paras($cat_slug);
     
     return $cat_info;
    
    
}


// 搜索控制台
public function toad_search_control(){
    
    
     global $wp_query;
     $key=$wp_query->query_vars['keywords'];
      $pagee=$wp_query->query_vars['pagee'];
     
     $result=[];
     
    //   if(!is_null($key)&&$key!='')
    //   {
          $result=$this->toad_search_key($key,$pagee);
    //   }
      
      return $result;
     
    
    
}

// 搜索参数,默认为产品
public function toad_search_key($keywords,$pagee){
  
  // 默认值
  $taxnomy='category';
  $post_type='post';



  if(!is_null($keywords)&&$keywords!=''){
        
          //  分解url 部分 url
      //  /'category_19&size_300&color_red'/;
      $items_arr=explode('&',$keywords);
      $items_data_arr=[];
      foreach ($items_arr as $v)
      {  
         $temp=explode('_',$v);
         $items_data_arr[$temp[0]]=$temp[1];
  
      }
      
      // var_dump($items_data_arr);
      
       $pagee=is_null($pagee)||$pagee==''?1:$pagee;
       $meta_query_arr=[];
       $taxonomies_query_arr= [];

      // <!-- 是否是单个搜索. 格式为 频道类别_关键词 如 product_keywords  faqs_keywords,post_keywords-->
      $single_search=false;
      $single_value=null;
      $has_category=false;

      // 是否有且在频道内搜索
      $has_channel=true;
      $channgel_type='news';



      //  如果是category ,那么特指 //  /'category_19&size_300&color_red'/; 多属性搜索
      foreach($items_data_arr as $k=>$v)
      { 

         if(isset(TOAD_CHANNEL[$k]))
         {

          $taxnomy=$k=='news'?'category':$k;
          $channgel_type=$k;
          $post_type=TOAD_CHANNEL[$k];


          // 对应频道的值,不管有无类别,值都是这个值
          $single_value=$v;
          break;
         }
         else{
           $has_channel=false;
         }
      }

      // var_dump($has_channel);
        //  如果存在频道且有类别
      if($has_channel&&isset($items_data_arr["category"]))
      {
          $has_category=true; 
      }
      else if($has_channel&&!isset($items_data_arr["category"])){
        $single_search=true;
      }
    

   


  
      // var_dump($single_search);


      $search_args=[
        'paged' => $pagee, 
        'posts_per_page' => 9, 
        'order' => 'DESC',
        'orderby' => 'date',
        'post_type'=>$post_type,
        'channel_type'=>$channgel_type,
        
        ];

      

      // 根据single 分区搜索
     if($has_category&&$has_channel){

      foreach ($items_data_arr as $k2=>$v2)
      {   

  
          if($k2=='category')
          {     
               $value_arr=explode('@',$v2);
                $taxonomies_query_arr=array(
                  'taxonomy' => $taxnomy,
                  'field' => 'slug',
                  'terms' => $value_arr,
                  'include_children' =>true,
                  'operator' => 'IN'
                  );
              // array_push($taxonomies_query_arr,$temp_taxonomy_arr);
          }
        //   说明除了这个类别属性还有其他属性
          else if($has_category&&count($items_data_arr)>1){
              
              $meta_conditions=array(
              'key' => PARA_PREFIX.$k2,
              'value' => str_replace("%20"," ", $v2),
              'compare' => 'LIKE'
              );
              
              array_push($meta_query_arr,$meta_conditions);
              
              
          }
      }
      
      if(count($taxonomies_query_arr)>0)
      {
          $search_args['tax_query']=['relation'=>'AND',$taxonomies_query_arr];
         
      }
      if(count($meta_query_arr)>0)
      {   
          $search_args['meta_query']=$meta_query_arr;
       
      }


     }
     else if($single_search&&$has_channel){

         $search_args["s"]=$single_value;

     }
    //  如果不在频道内搜索
     else if(!$has_channel)
     {
       $search_args=[];
     }

    
}

  //  print_r( $search_args);
   return  $search_args;
}


// 短代码youtube url 转换 
static function youtube_url($url)
{   
    $url_id=$url;
    // var_dump( $url);
    if(!empty($url)&&stristr($url,'youtu.be'))
    {
         $arr=explode('/',$url);
         if(count($arr)==4)
         {
             $url_id="https://www.youtube.com/embed/".$arr[3];
         }
    }
    
    return $url_id;
   
}
}
 


   
require __DIR__ .'/toad_options_field.php';
require __DIR__ .'/toad_postmeta_field.php';
require __DIR__ .'/toad_termmeta_field.php';
require __DIR__ .'/toad_quick_edit.php';
require __DIR__ .'/toad_import_export.php';