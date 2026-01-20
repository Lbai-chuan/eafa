<?php


//后台添加分类筛选
function taxonomy_filter() {
    function set_filter($taxonomies){
        global $typenow;
        $post_type = 'toad_'.$taxonomies; // 这是文章类型的slug，需要根据实际情况修改
        $taxonomy  = $taxonomies; // 这是自定义分类法 taxonomy，需要根据实际修改
      
        

    if ($typenow == $post_type && !empty(get_categories(array('type' => $post_type,'taxonomy' => $taxonomies)))) {
            $selected      = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';
            $info_taxonomy = get_taxonomy($taxonomy);

            wp_dropdown_categories(array(
                'show_option_all' => sprintf( __( 'ALL %s', 'textdomain' ), $info_taxonomy->label ),
                'taxonomy'        => $taxonomy,
                'name'            => $taxonomy,
                'orderby'         => 'name',
                'selected'        => $selected,
                'hierarchical'    => true,
                'show_count'      => true,
                'hide_empty'      => true,
                'value_field'     => 'slug'
            ));
        };
       }
  
      $output = 'names'; // or objects
      $operator = 'and'; // 'and' or 'or'
      
      $taxonomies = get_taxonomies( array('public'   => true,'_builtin' => false), $output, $operator );
      if ( $taxonomies ) {
        foreach ($taxonomies as $k=>$v){
            set_filter($v);
        }
       
      }

     
  
}
add_action( 'restrict_manage_posts', 'taxonomy_filter' );

// 为后台添加分类显示的栏
add_filter('manage_posts_columns', 'add_postid_posts_columns');   
add_filter('manage_pages_columns', 'add_pagesid_posts_columns');   
        
        
function add_postid_posts_columns($book_columns) {   
        $new_columns['cb'] = '<input type="checkbox" />';   
        $new_columns['id'] = __('ID');   
        $new_columns['title'] = _x( 'Title', 'column name' );   
        $new_columns['author'] = __('Author');   
        $new_columns['categories'] = _x('Categories', 'column name'); //这个字段不是自定义类别的换成taxonomy使用
        $new_columns['taxonomy'] = _x('Taxonomy', 'column name'); //这个字段是自定义类别使用
        $new_columns['content'] = _x('Content', 'column name'); //这个字段是自定义类别使用
        $new_columns['tags'] = __('Tags');   
        $new_columns['date'] = _x('Date', 'column name');   
        $new_columns['comments'] = _x('评论', 'column name');   
        $new_columns['views'] = _x('Views', 'column name');  
        
        return $new_columns;   
}   



 
    
function add_pagesid_posts_columns($book_columns) {   
        $new_columns['cb'] = '<input type="checkbox" />';   
        $new_columns['id'] = __('ID');   
        $new_columns['title'] = _x( 'Title', 'column name' );   
        $new_columns['author'] = __('Author');   
        $new_columns['comments'] = _x('评论', 'column name');   
        $new_columns['views'] = _x('Views', 'column name');   
        return $new_columns;   
}   




$post_type = $_GET['post_type'] ?? '';
$post_type = is_string($post_type) ? $post_type : '';

if ($post_type !== '') {
    add_action('manage_' . $post_type . '_posts_custom_column', 'manage_post_columns', 10, 2);
}
 

function manage_post_columns($column_name, $id) {
        
       global $wpdb;
       $post_type = str_replace("toad_", "", $_GET['post_type']);
        switch ($column_name) {
               case  'taxonomy':
                   
                    $category = get_the_terms($id,$post_type);
                    if($category){
                         foreach ($category as $k=>$v){
                    
                        $arrow = $v == end($category)?'':'、';
                        // &products=12-8v-lifepo4-battery
                        echo '<a id="'.$v->term_id.'" href="edit.php?post_type='.$_GET['post_type'].'&'.$post_type.'='.$v->slug.'">'.$v->name.'</a>'. $arrow;
                        }
                    }
                   
                      
                       
                   
                break;
                
                
                case  'content':
                   
                 
                        echo get_the_content();
                   
                break;
        }
       
    }