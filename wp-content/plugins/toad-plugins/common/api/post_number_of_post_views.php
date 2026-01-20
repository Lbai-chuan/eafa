<?php
class post_views{

   

    public function __construct() {
        add_action( 'wp', array(&$this, 'set_views_cookie'));//设置cookie
        // add_filter('manage_posts_columns', array(&$this, 'add_postid_posts_columns'));   
        // add_filter('manage_pages_columns', array(&$this, 'add_pagesid_posts_columns'));   
        
        add_action('manage_posts_custom_column', array(&$this, 'manage_post_columns'), 10, 2);
        // add_action('manage_pages_custom_column', array(&$this, 'manage_post_columns'), 10, 2);
       
        $post_type = $_GET['post_type'] ?? '';
$post_type = is_string($post_type) ? $post_type : '';

if ($post_type !== '') {
    add_action(
        'manage_' . $post_type . '_posts_custom_column',
        array($this, 'manage_post_columns'),
        10,
        2
    );
}

        
        
        add_action( 'post_submitbox_misc_actions', array(&$this, 'my_featured_post_field'));
    }
    
  
    
  
   
   
    public function my_featured_post_field()
    {

        // 直接后台的查看；
        global $post;
        // var_dump($post);
        $value = get_post_meta($post->ID, 'views', true);
        $value= $value==""?0:$value;
       
        echo '<div class="misc-pub-section curtime misc-pub-curtime"><span class="dashicons dashicons-awards" style="color:#8c8f94"></span>阅读量 : '.$value.'</div>';
       
    }
    
  
    // public function add_postid_posts_columns($book_columns) {   
    //     $new_columns['cb'] = '<input type="checkbox" />';   
    //     $new_columns['id'] = __('ID');   
    //     $new_columns['title'] = _x( 'Title', 'column name' );   
    //     $new_columns['author'] = __('Author');   
    //     $new_columns['categories'] = __('Categories');   
    //     $new_columns['tags'] = __('Tags');   
    //     $new_columns['date'] = _x('Date', 'column name');   
    //     $new_columns['comments'] = _x('评论', 'column name');   
    //     $new_columns['views'] = _x('Views', 'column name');   
    //     return $new_columns;   
    // }   
    
    // public function add_pagesid_posts_columns($book_columns) {   
    //     $new_columns['cb'] = '<input type="checkbox" />';   
    //     $new_columns['id'] = __('ID');   
    //     $new_columns['title'] = _x( 'Title', 'column name' );   
    //     $new_columns['author'] = __('Author');   
    //     $new_columns['comments'] = _x('评论', 'column name');   
    //     $new_columns['views'] = _x('Views', 'column name');   
    //     return $new_columns;   
    // }   
    
    public function manage_post_columns($column_name, $id) {
        
       
        global $wpdb;
      
        switch ($column_name) {
                case 'id':
                    echo $id;
                    break;
                    
                case 'views':
                    
                    $value = get_post_meta($id, 'views', true);
                    $value= $value==""?0:$value;
                    echo $value;
                    break;
              
                default:
                break;
        }
    }
    
    
   


    public function getPostViews($postID){
        $count_key = 'views';
        $count = get_post_meta($postID, $count_key, true);
        if($count=='' || !$count){
            return "0";
        }
        $count=$count>1001?$count:1001+$count;

        return $count;
    }
    public function set_add_meta_box(){

    }

    public function setPostViews($postID){
        $count_key = 'views';
        global $post;
        $postID = $post->ID;
        
        $count = get_post_meta($postID, $count_key, true);
        
        if($count=='' || !$count) {
            $count = 1;
            delete_post_meta($postID, $count_key);
            add_post_meta($postID, $count_key, $count);
        }else{
            $count++;
            update_post_meta($postID, $count_key, $count);
        }
    }
    
    public function set_views_cookie(){
      
       // 设置cookie防止多刷
       if(is_single()||is_page()){
       
        global $post;
        if(!isset($_COOKIE['views'.$post->ID.COOKIEHASH]) || $_COOKIE['views'.$post->ID.COOKIEHASH] != '1'){
            $this->setPostViews($post->ID);
           
            setcookie('views'.$post->ID.COOKIEHASH,'1',time() + 1 * 60 * 60 * 1 ,COOKIEPATH,COOKIE_DOMAIN);
        } 
       }
    }


  
}

function post_view(){
    $id = get_the_ID();
    $post_view = new post_views(); 
    return $post_view->getPostViews($id);
   
}

new post_views();
	

