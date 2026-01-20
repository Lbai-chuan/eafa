<?php


// 禁用自动生缩略图
// 禁用自动生成的图片尺寸
function shapeSpace_disable_image_sizes($sizes) {
    
    unset($sizes['thumbnail']);    // disable thumbnail size
    unset($sizes['medium']);       // disable medium size
    unset($sizes['large']);        // disable large size
    unset($sizes['medium_large']); // disable medium-large size
    unset($sizes['1536x1536']);    // disable 2x medium-large size
    unset($sizes['2048x2048']);    // disable 2x large size
    unset($sizes['16x12']);    // disable 2x large size
    return $sizes;
}
add_action('intermediate_image_sizes_advanced', 'shapeSpace_disable_image_sizes');
 
// 禁用缩放尺寸
add_filter('big_image_size_threshold', '__return_false');


// 禁用其他图片尺寸
function shapeSpace_disable_other_image_sizes() {
    
    remove_image_size('post-thumbnail'); // disable images added via set_post_thumbnail_size() 
    remove_image_size('another-size');   // disable any other added image sizes
    remove_image_size( 'trp-custom-language-flag' );
}
add_action('init', 'shapeSpace_disable_other_image_sizes');

















// 限制图片的大小
function zm_limit_image_size($file) {
	// 以 KB 计算图像大小
	$image_size = $file['size']/1024;
 
	// 限制文件大小以 KB 为单位
	$limit = 3000;
 
	// 检查它是否是图像
	$is_image = strpos($file['type'], 'image');
 
	if ( ( $image_size > $limit ) && ($is_image !== false) )
		$file['error'] = '图片需要<'. $limit .'KB';
 
	return $file;
 
}
add_filter('wp_handle_upload_prefilter', 'zm_limit_image_size');

function upload_media($filename) {
	$parts = explode('.', $filename);
	$filename = array_shift($parts);
	$extension = array_pop($parts);
	foreach ( (array) $parts as $part)
		$filename .= '.' . $part;

	if(preg_match('/[\x{4e00}-\x{9fa5}]+/u', $filename)){ //判断文件名为中文
		$filename = substr(md5($filename), 0, 8); //把文件的md5值的前8位作为文件名
	}
	$filename .= '.' . $extension;
	return $filename ;
}
add_filter('sanitize_file_name', 'upload_media', 5,1);javascript:;



//修改默认头像
add_filter('get_avatar', 'my_custom_avatar', 10, 5);
function my_custom_avatar($avatar, $id_or_email, $size, $default, $alt){

    // 生成插件内资源的真实 URL（不受站点目录结构影响）
    $avatar_url = plugins_url('toad-builder/assets/img/user-img.svg');

    // 如果你希望仅对“没有头像”的情况替换，可以在这里加判断（可选）
    // 这里先保持你原逻辑：全部替换为默认头像
    $alt = esc_attr($alt);
    $size = (int)$size;

    return "<img alt='{$alt}' src='{$avatar_url}' class='avatar avatar-{$size} photo' height='{$size}' width='{$size}' />";
}




// 媒体库图片大小排序
function add_filesize_metadata_to_images($meta_id, $post_id, $meta_key, $meta_value) {
    if('_wp_attachment_metadata' == $meta_key) {
      $file = get_attached_file($post_id);
      update_post_meta($post_id, 'filesize', filesize($file));
    }
  }
  add_action('added_post_meta', 'add_filesize_metadata_to_images', 10, 4);
  
  // Add the column
  function add_column_file_size($posts_columns) {
    $posts_columns["media_url"] = "URL";
    $posts_columns['filesize'] = __('File Size');
    
    return $posts_columns;
  }
  add_filter('manage_media_columns', 'add_column_file_size');
  
  // Populate the column
  function add_column_value_file_size($column_name, $post_id) {
    if('filesize' == $column_name) {
      if(!get_post_meta($post_id, 'filesize', true)) {
        $file      = get_attached_file($post_id);
        $file_size = filesize($file);
        update_post_meta($post_id, 'filesize', $file_size);
      } else {
        $file_size = get_post_meta($post_id, 'filesize', true);
      }
      echo size_format($file_size, 2);
    }

    $reg = '/(http):\/\/([^\/]+)/i';
    $relative_url= preg_replace($reg, '',wp_get_attachment_url( $id ));
	if ( $column_name == "media_url" ) echo '<input type="text" width="100%" onclick="jQuery(this).select();" value="'.$relative_url. '" />';
	
    return false;
  }
  add_action('manage_media_custom_column', 'add_column_value_file_size', 10, 2);
  
  // Make column sortable
  function add_column_sortable_file_size($columns) {
    $columns['filesize'] = 'filesize';
    return $columns;
  }
  add_filter('manage_upload_sortable_columns', 'add_column_sortable_file_size');
  
  // Column sorting logic (query modification)
  function sortable_file_size_sorting_logic($query) {
    global $pagenow;
    if(is_admin() && $query->is_main_query() && !empty($_REQUEST['orderby']) && 'filesize' == $_REQUEST['orderby']) {
      $query->set('order', 'ASC');
      $query->set('orderby', 'meta_value_num');
      $query->set('meta_key', 'filesize');
      if('desc' == $_REQUEST['order']) {
        $query->set('order', 'DSC');
      }
    }
  }
add_action('pre_get_posts', 'sortable_file_size_sorting_logic');


function add_file_types_to_uploads($mime_file_types){
    // 允许上传svg
    $mime_file_types['svg'] = 'image/svg+xml';
    return $mime_file_types;
}
add_action('upload_mimes', 'add_file_types_to_uploads');

















































// function water_mark($meta, $id){

//   if(!isset($meta['sizes'])) {
//       return $meta;
//   }   

//   $upload_path = wp_upload_dir();     
//   $path = $upload_path['basedir'];

//   //handle the different media upload directory structures
//   if(isset($path)){       
//       $file = trailingslashit($upload_path['basedir'].'/').$meta['file'];
//       $water_path = 'http://qingyi.com/wp-content/plugins/toads-builder/assets/img/“.png';
//       // $water_path = trailingslashit($upload_path['basedir'].'/').'watermark.png';
//   }else{
//       $file = trailingslashit($upload_path['path']).$meta['file'];
//       $water_path = trailingslashit($upload_path['path']).'watermark.png';
//       $water_path = 'http://qingyi.com/wp-content/plugins/toads-builder/assets/img/“.png';
//   }

//   //list original image dimensions
//   list($orig_w, $orig_h, $orig_type) = @getimagesize($file);

//   //load watermark - list its dimensions
//   $watermark = imagecreatefrompng($water_path);
//   list($wm_width, $wm_height, $wm_type) = @getimagesize($water_path); 
//   //if your watermark is a transparent png uncomment below
//   //imagealphablending($watermark, 1);

//   //load fullsize image
//   $image = wp_load_image($file);
//   //if your watermark is a transparent png uncomment below
//   //imagealphablending($image, 1);

//   //greyscale image
//   imagefilter($image, IMG_FILTER_GRAYSCALE);

//   //create merged copy
//   //if your watermark is a transparent png uncomment below
//   //imagecopy($image, $watermark, $orig_w - ($wm_width + 10), $orig_h - ($wm_height + 10), 0, 0, $wm_width, $wm_height);

//   //if your watermark is a transparent png comment out below
//   imagecopymerge($image, $watermark, $orig_w - ($wm_width + 10), $orig_h - ($wm_height + 10), 0, 0, $wm_width, $wm_height, 500);
//   // imagecopymerge($image, $watermark, $orig_w - ($wm_width + 10), $orig_h - ($wm_height + 10), 0, 0, $wm_width, $wm_height, 70);

//   //save image backout
//   switch ($orig_type) {
//       case IMAGETYPE_GIF:
//           imagegif($image, $file );
//           break;
//       case IMAGETYPE_PNG:
//           imagepng($image, $file, 10 );
//           break;
//       case IMAGETYPE_JPEG:
//           imagejpeg($image, $file, 95);
//           break;
//   }

//   imagedestroy($watermark);
//   imagedestroy($image);

//   //return metadata info
//   wp_update_attachment_metadata($id, $meta);
//   return $meta;
// }


// add_filter('wp_generate_attachment_metadata','water_mark', 10, 2);
