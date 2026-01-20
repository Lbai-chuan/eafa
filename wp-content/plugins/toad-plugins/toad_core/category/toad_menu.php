<?php
namespace ToadCore;


class ToadMenu{
    
   var $parameters=[];
   private $_parameters=[];
   
    // 类型名称, url别名，默认使用类型名称作为别名
    function __construct($parameters=[]) {
        
        // 类别搜索条件参数为cat_para 
        if(!isset($parameters['locations'])&&is_null($parameters['locations']))
        {
            $parameters['locations']= array(
            'top-menu' => 'Top Menu',
            'bottom-menu' => 'Bottom Menu',
            'header-menu'=>'Header Menu',
            'footer-menu'=>'Footer Menu',
            'left-menu'=>'Left Menu',
            'right-menu'=>'Right Menu',
            'cus1-menu'=>'cusomer Menu 1',
            'cus2-menu'=>'cusomer Menu 2',
        );
        };
        
        
        
        $this->$_parameters=$parameters;
    
    }
        
        
    
    function  register_menu(){
        //添加导航
        register_nav_menus($this->$_parameters['locations']);
        
    }   
    
    
    //  location 为menu的位置,这个时候要注册menu的位置
    function get_nav_menu_tree( $location ) {
        $locations = get_nav_menu_locations();
        // print_r($locations);
        $menu_id = $locations[$location] ;
        $menu_object = wp_get_nav_menu_object($menu_id);
        $menu_items = wp_get_nav_menu_items($menu_object->term_id);
    

        // 是否获取菜单的类
        // _wp_menu_item_classes_by_context($menu_items);
    
        // 存放顶级的menu
        $menu = array();
        // 存放子类别
        $submenus = array();

        foreach ($menu_items as $m) {
            $m->children = array();
            if (!$m->menu_item_parent) {
                $menu[$m->ID] = $m;
            } 
            else {
                // 先作为子类储存
                $submenus[$m->ID] = $m;
                // 因为存在父类,所以$menu的键值为父类的id,$m为第一层,如果第一层为有父类,则归类到$menu中,
                if (isset($menu[$m->menu_item_parent])) {
                    // $submenus[$m->ID] 就是等于$m,$menu的父类id等于的子children的值为 $submenus[$m->ID],$m->id 当前的id
                    $menu[$m->menu_item_parent]->children[$m->ID] = &$submenus[$m->ID];
                } else {
                    $submenus[$m->menu_item_parent]->children[$m->ID] = $submenus[$m->ID];
                }
            }
        }

        return  $this->object_to_array($menu);
    }

    /**
     * 对象 转 数组
     * @param object $obj 对象
     * @return array
     */
    
    function object_to_array($obj) {
        $obj = (array)$obj;
        foreach ($obj as $k=>$v) {
            if (gettype($v) == 'resource') {
                return;
            }
            if (gettype($v) == 'object' || gettype($v) == 'array') {
                $obj[$k] = (array)$this->object_to_array($v);
            }
        }
        return $obj;
    }





    
}