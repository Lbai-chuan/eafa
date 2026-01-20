<?php
/**
* Toad Fields
* Author: Toad 
* Author url: http://www.toad-app.com
* Version: 2.0
**/

namespace ToadCore;



class ToadTermmetaFeild extends ToadFields {

  
  var $toad_feild,
  $taxonomy_conf;
  
  function __construct($toad_feild,$taxonomy_conf){
    $this->toad_feild = $toad_feild;
    $this->taxonomy_conf = $taxonomy_conf;
    
    foreach($this->taxonomy_conf as $taxonomy){
      add_action($taxonomy.'_add_form_fields', array(&$this, 'taxonomy_fields_adds'), 10, 2);
      add_action($taxonomy.'_edit_form_fields', array(&$this, 'taxonomy_metabox_edit'), 10, 2);
      add_action('created_'.$taxonomy, array(&$this, 'save_taxonomy_metadata'), 10, 1);
      add_action('edited_'.$taxonomy,array(&$this, 'save_taxonomy_metadata'), 10, 1);
      add_action('admin_enqueue_scripts', array(&$this, 'enqueue_css_js'));
      add_action( 'admin_footer', array(&$this, 'enqueue_html') );
      add_action('delete_'.$taxonomy, array(&$this,'delete_taxonomy_metadata'),10,1);
    }
    
  }
  
  function taxonomy_fields_adds(){
    
    echo '<div class="tab-content '.PARA_PREFIX.'feild_tabs taxonomy_add_page clearfix">';
    $this->tab_toggle($this->toad_feild);
    
    foreach($this->toad_feild as $toad_feild){
      if ( ( $toad_feild['type']=='open' || $toad_feild['type']=='close' ) || (isset($toad_feild['id']) && method_exists($this, $toad_feild['type'])) ){
        if($toad_feild['type']=='open' || $toad_feild['type']=='close'){
          $this->{$toad_feild['type']}($toad_feild);
          continue;
        }
        
        if($toad_feild['type']=='tinymce'){
          $this->reminder($toad_feild);
          continue;
        }
        
        if($toad_feild['type']=='open' || $toad_feild['type']=='close'){
          $this->{$toad_feild['type']}($toad_feild);
          continue;
        }
        
        if(!isset($toad_feild['std']))
          $toad_feild['std'] = '';
        
        $this->{$toad_feild['type']}($toad_feild);
      }
    }
    echo '</div><!--end-->';
  }
  
  function taxonomy_metabox_edit($tag){
    
    echo '<tr class="form-field '.PARA_PREFIX.'feild_wrap"><td colspan="2"><div class="tab-content '.PARA_PREFIX.'feild_tabs taxonomy_edit_page">';
    $this->tab_toggle($this->toad_feild);
    
    foreach($this->toad_feild as $toad_feild){
      if ( ( $toad_feild['type']=='open' || $toad_feild['type']=='close' ) || (isset($toad_feild['id']) && method_exists($this, $toad_feild['type'])) ){
        if($toad_feild['type']=='open' || $toad_feild['type']=='close'){
          $this->{$toad_feild['type']}($toad_feild);
          continue;
        }
        
        $feild_value = get_term_meta($tag->term_id , $toad_feild['id'],true);
        if( $feild_value != '' ){
          $toad_feild['std'] = $feild_value;
        }
        
        $this->{$toad_feild['type']}($toad_feild);
      }
    }
    
    echo '</div></td></tr>';
  }
  
  function delete_taxonomy_metadata($term_id){
    foreach($this->toad_feild as $toad_feild){
      if(isset($toad_feild['id']))
        delete_term_meta($term_id,$toad_feild['id']);
    }
  }
  
  function save_taxonomy_metadata($term_id){
    foreach($this->toad_feild as $toad_feild){
      
      if( !empty($toad_feild['id']) && isset($_POST[$toad_feild['id']]) ){
        if(!current_user_can('manage_categories')){
          return;
        }
        
        $old_data = get_term_meta($term_id , $toad_feild['id'],true);
        
        if( $toad_feild['type'] == 'tinymce' ){
          $data =  stripslashes($_POST[$toad_feild['id']]);
        }elseif( ( !empty($toad_feild['multiple']) && $toad_feild['multiple']===true ) || $toad_feild['type'] == 'group' ){
          if($_POST[$toad_feild['id']]!=''){
              $data = array_filter($_POST[$toad_feild['id']]);
            }else{
              $data = '';
            }
        }elseif( $toad_feild['type'] == 'checkbox' ){
          $data =  $_POST[$toad_feild['id']];
        }elseif( $toad_feild['type'] == 'numbers_array' || $toad_feild['type'] == 'gallery' ){
          $data = explode( ',', $_POST[$toad_feild['id']] );
          $data = array_filter($data);
        }elseif( in_array( $toad_feild['type'], array('open','close','title') ) ){
          continue;
        }else{
          $data = htmlspecialchars($_POST[$toad_feild['id']], ENT_QUOTES,"UTF-8");
        }
        
        if($data == "")
          delete_term_meta($term_id , $toad_feild['id'], $data);
        else
          update_term_meta($term_id , $toad_feild['id'], $data);
      }else{
        delete_term_meta($term_id,$toad_feild['id']);
      }
    }
  }
  
  function reminder($values){
    if( !isset($values['id']) )
      return;
    echo '<div class="'.PARA_PREFIX.'field">';
      echo '<label class="'.PARA_PREFIX.'field_label" for="'.$values['id'].'">';
      if( isset($values['name']) )
        echo $values['name'];
      echo '</label>';
      echo '<div class="'.PARA_PREFIX.'field_area"><p>Please add this feild into the edit page.</p></div>';
    echo '</div>';
  }


}