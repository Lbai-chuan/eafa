<?php


use ToadCore\UploadImage;
use ToadCore\ToadDB;
use ToadCore\ToadFields;

use function PHPSTORM_META\type;

// 系统有默认的ajax 变量值
// function add_ajax_url(){

//     $admin_url=admin_url("admin-ajax.php");
//     echo "<script>var ajax_url='$admin_url'</script>";

// }
// add_action("admin_head", "add_ajax_url");

 
// c返回用户信息



function upload_image(){

		//ajax预览图片
		$img_size = "1000000";                                                      //设置上传文件大小
		$img_type = array('image/jpe','image/jpeg','image/png','image/gif');        //设置上传文件类型
		$status = "1";
		$info = "";
		$data = array();
		$file = $_FILES['upload_images'];
		$safety_code=$_POST['safety_code'];
		
// 		print_r($safety_code);
// 		var_dump(wp_verify_nonce($safety_code ,'safety_code'));
		
    	if(!wp_verify_nonce($safety_code ,'safety_code'))
    	 {   
    	      $info="验证失败";
	          echo json_encode(array('status'=>$status,'info'=>$info,'data'=>''));
	          die();
	          
	     }
		

		$current_user = wp_get_current_user();
		$current_user_id=$current_user->ID;
		
		// $url = date('Ymd');
		$url = TOAD_DIR_UPLOADS.$current_user_id;


		//$file['type'] = images/jpg,images/png;
		if(!file_exists($url)){                                                     
			@mkdir($url, 0777, true);                                               //创建文件夹并给最高权限
		}
		$temp=[];
		//相对目录，没有域名前缀
		$relative_temp=[];
		for($i=0;$i<count($file['name']);$i++){                                     //for循环上传文件
			if(!empty($_FILES['upload_images']['error'][$i])){                //限制信息可以自己搞，我搞的也不完善
				$status .= "1";
				$info .= '上传文件失败';
			} elseif (empty($file['tmp_name'][$i]) || $file['tmp_name'][$i] == 'none'){	
				$status .= "1";
				$info .= '没有选择上传文件';
			} elseif ($img_size<$file['size'][$i]){
				$status .= "1";
				$info .= $file['name'][$i].'文件太大';
			} elseif (!in_array($file['type'][$i],$img_type)){
				$status .= "1";
				$info .= $file['name'][$i].'不合符文件类型';
			} else {
				$str="qwertyuiopasdfghjklzxcvbnmQWERTYUIOPASDFGHJKLMNBVCXZ";       //设置4位数字的随机数
				$s="";  
				for($j=1;$j<5;$j++){ 
					$k=rand(1,52);
					$s = $s.substr($str,$k-1,1);
				} 
				$format = pathinfo($file['name'][$i],PATHINFO_EXTENSION);          //取到上传文件的后缀    即gif 
				$img_name = time().$s.'.'.$format;                                 //重构复制文件名字
				$data[$i] = date('Ymd').'/'.$img_name;                             //构造回调参数
				move_uploaded_file($file['tmp_name'][$i],$url.'/'.$img_name);      //复制文件
				$temp[]=TOAD_URL_UPLOADS.$current_user_id.'/'.$img_name;
				$relative_temp[]=TOAD_REL_UPLOADS.$current_user_id.'/'.$img_name;
			}
		}	
		echo json_encode(array('status'=>$status,'info'=>$info,'data'=>$relative_temp)); //把状态、信息跟数据返回ajax
		
		
		
    die();
}


function del_image(){

    $filename = $_POST['imgurl'];
  
	$status="0";
	$info="无操作@";
	
    $safety_code = $_POST['safety_code'];
	if(!wp_verify_nonce($safety_code ,'safety_code'))
      {   
    	      $info="验证失败";
	          echo json_encode(array('status'=>$status,'info'=>$info,'data'=>''));
	          die();
	          
	   }		
	
	
	// 返回文件名
	$file_arr=explode("/",$filename);
	$current_user = wp_get_current_user();
	// 确实是否是在当前用户的相册
	$current_user_id=$current_user->ID;
	$file_path=TOAD_DIR_UPLOADS.$current_user_id.'/'.$file_arr[count($file_arr)-1];
//     echo $filename;
// 	echo $file_path;
	$file_exists=file_exists($file_path);
     

	if ($filename) {
		//删除
		if ($file_exists) {
			$status = "1";
			unlink($file_path);
			$info = '原图片删除成功！';
			 
		} else {
			$status = "0";
			$info = '图片没找到！';
		}
	}
	
	echo json_encode(array('status' => $status, 'info' => $info)); //把状态、信息跟数据返回ajax
	die();
}



function del_local_image(){

	$status="0";
	$info="无操作";
// 验证安全码
      $safety_code = $_POST['safety_code'];
	if(!wp_verify_nonce($safety_code ,'safety_code'))
      {   
    	      $info="验证失败";
	          echo json_encode(array('status'=>$status,'info'=>$info,'data'=>''));
	          die();
	          
	   }
	   
	   
    $filename = $_POST['imgurl'];
	$user_id=$_POST['user_id'];
	$img_id=$_POST['img_id'];
	$img_type=$_POST['img_type'];

	// 返回文件名
	$file_arr=explode("/",$filename);
	// 确实是否是在当前用户的相册
	$current_user_id=$user_id;
	$file_path=TOAD_DIR_UPLOADS.$current_user_id.'/'.$file_arr[count($file_arr)-1];
	$file_exists=file_exists($file_path);
    
	if($img_type=="users_imgs"){
		$table_string='user_media';
	  }
	if($img_type=="products_imgs"){
	   $table_string='product_media';
	  }



	if ($filename) {

		    $img_db=new ToadDB($table_string);
			$del_result=$img_db->delete($img_id);
			// print_r($del_result);
	
			if($del_result)
			{
				unlink($file_path);
				$status = "1";
				$info = '原图片删除成功！';

				if (!$file_exists) {
					$img_info = '图片没找到！';
				}
				else{
					$img_info = '图片已删除！';
				}
                
				$store_albums=get_albums($img_type,$user_id);
				$values['id']=$img_type;
				$values['name']=$img_type;
				$albums_html=ToadFields::albums_list($store_albums,$user_id,$values);
                 


						 	//删除
	 

			}
		
	
	}

	header('Content-Type: application/json');
	echo json_encode(array('status' => $status, 'info' => $info,"html"=>$albums_html ,"img_info"=>$img_info)); //把状态、信息跟数据返回ajax
	die();
}


function get_albums($img_type,$user_id)
{

	if($img_type=="users_imgs"){
		$table_string='user_media';
	  }
	if($img_type=="products_imgs"){
	   $table_string='product_media';
	  }
	  $img_db=new ToadDB($table_string);
	  $img_rows=$img_db->return_rows(["user_id"=>$user_id],false);

	  return $img_rows;

}

// 上传图片到相册
function update_images(){
    
    $status="0";
	$info=[];
	
	
	$safety_code = $_POST['safety_code'];
	if(!wp_verify_nonce($safety_code ,'safety_code'))
      {   
    	      $info="验证失败";
	          echo json_encode(array('status'=>$status,'info'=>$info,'data'=>''));
	          die();
	          
	   }

	$upload_type=$_POST['upload_type'];
	$user_id=$_POST['user_id'];
	$toad_upload_images=$_POST['toad_upload_images'];
    
	$info['upload_type']=$upload_type;
	$info['user_id']=$user_id;
	// json. JSON.stringify 处理过的要用以下方式处理数组
	$info['toad_upload_images']=json_decode(html_entity_decode(stripslashes($toad_upload_images)), true)  ;
 
    
    
	if($upload_type=="users_imgs"){

		$table_string='user_media';
	}
	if($upload_type=="products_imgs"){

		$table_string='product_media';
	}
    $new_db=new ToadDB($table_string);
	
	$insert_data=[];
	if(isset($info['toad_upload_images'])&&$info['toad_upload_images'])
	{
		foreach($info['toad_upload_images'] as $v)
		{
             $add_one=[];
			 $add_one['user_id']=$user_id;
			 $add_one['media_type']="img";
			 $add_one['url']=$v;
			 array_push($insert_data,$add_one);
		}

	}

	// $insert_data=array(
	//    "user_id"=>$user_id,
	//    "media_type"=>$upload_type,
	//    "url"=>$info['toad_upload_images'][0]	
	// );
   
	$new_id=$new_db->insert_many(['user_id','media_type','url'],$insert_data);

	$store_albums=get_albums($upload_type,$user_id);
	$values['id']=$upload_type;
	$values['name']=$upload_type;
	$albums_html=ToadFields::albums_list($store_albums,$user_id,$values);



	// $new_id=$new_db->insert_many(['user_id','media_type','url'],[['11','user','/wpcontent/xxxx'],['22','user','/wpcontent/xxxx'],['33','user','/wpcontent/xxxx']]);
	
	header('Content-Type: application/json');
	echo json_encode(array('status' => $status, 'info' => $info,'new_id'=>$new_id,'html'=>$albums_html)); //把状态、信息跟数据返回ajax

	die();
}

function set_cover(){


    $status="0";
	$info="封面设置失败";
	
	
	
	$safety_code = $_POST['safety_code'];
	if(!wp_verify_nonce($safety_code ,'safety_code'))
    {   
    	      $info="验证失败";
	          echo json_encode(array('status'=>$status,'info'=>$info,'data'=>''));
	          die();
	          
	 }


	$upload_type=$_POST['upload_type'];
	$img_id=$_POST['id'];
	$user_id=$_POST['user_id'];
	


	// 分发数据表
	if($upload_type=="users_imgs"){

		$table_string='user_media';
	}
	if($upload_type=="products_imgs"){

		$table_string='product_media';
	}
    $new_db=new ToadDB($table_string);
    
	// 复位所有字段为0
	$update_data_0=['cover_image'=>0];
	$where_data_0=['user_id'=>$user_id];
	$result=$new_db->update($update_data_0,$where_data_0);   

	// 加入修改字段
    $update_data=['cover_image'=>1];
	$where_data=['ID'=>$img_id];
	$result=$new_db->update($update_data,$where_data);    

	if($result)
	{
		$status=1;
		$info="封面设置成功";
	}
    
    
	//把状态、信息跟数据返回ajax
    echo json_encode(array('status' => $status, 'info' => $info)); 
	



	die();
}

function update_tags(){

   
    $status="0";
	$info="edit error";	
	
	
	$safety_code = $_POST['safety_code'];
// 	print_r($safety_code);
	if(!wp_verify_nonce($safety_code ,'safety_code'))
    {   
    	      $info="验证失败";
	          echo json_encode(array('status'=>$status,'info'=>$info,'data'=>''));
	          die();
	          
	 }
	
	
	$type=$_POST['type'];
	$user_id=$_POST['user_id'];
	$to_user_id=$_POST['to_user_id'];
	if(!$type||empty($type)||is_null($type))
	{
		$type='tags';
	}


    $table='tags';
	
	$tags_arr=[];

	switch($type)
	{
		case 'tags': 
			$tags_arr['type']=$_POST['tags_type'];
			$tags_arr['title']=$_POST['tags_title'];
			$tags_arr['description']=$_POST['tags_description'];
			$tags_arr['content']=$_POST['tags_content'];
			$tags_arr['sort']=$_POST['tags_sort'];
			$tags_arr['url']=$_POST['tags_url'];
			$tags_arr['slug']=ToadFields::urlFilter($_POST['tags_slug']);
			$table="tags";	
			
			break;
		case "comments":
			$tags_arr['title']=$_POST['comments_title'];
			$tags_arr['description']=$_POST['comments_description'];
			$tags_arr['content']=$_POST['comments_content'];
			$tags_arr['status']=$_POST['status'];
			$tags_arr['star_value']=(float)$_POST['star_value'];
			$tags_arr['sort']=$_POST['comments_sort'];
			$table="comments";
			break;
		case "types":
			$tags_arr['type']=$_POST['types_type'];
			$tags_arr['title']=$_POST['types_title'];
			$tags_arr['description']=$_POST['types_description'];
			$tags_arr['content']=$_POST['types_content'];
			$tags_arr['sort']=$_POST['types_sort'];
			$tags_arr['url']=$_POST['types_url'];
			$tags_arr['cover_img']=$_POST['types_cover_img'];
			$my_slug=$_POST[$type.'_slug']?$_POST[$type.'_slug']:$_POST[$type.'_type'];
			$tags_arr['slug']=ToadFields::urlFilter($my_slug);
				$table="user_type";
				break;

		default:$table="tags";
	}


	$tags_db=new ToadDB($table);
   
 
// print_r($tags_arr);
  if($_POST[$type.'_id'])
  {
	$update_result= $tags_db->update($tags_arr,['id'=>$_POST[$type.'_id']]);
	if($update_result)
	{
	 $status="1";
	 $info="edit succefully";	
	}
  }


  
    
    //  返回html
    $html_result=html_list(1,$type,$user_id,$to_user_id);
	header('Content-Type: application/json');
   
    //把状态、信息跟数据返回ajax
    echo json_encode(array('status' => $status, 'info' => $info,'post'=>$tags_arr,'html'=>$html_result['html']));  

	die();
}

function add_tags(){

	$status="0";
	$info="add error";	
	$type=$_POST['type'];
	
	
	$safety_code = $_POST['safety_code'];
	if(!wp_verify_nonce($safety_code ,'safety_code'))
      {   
    	      $info="验证失败";
	          echo json_encode(array('status'=>$status,'info'=>$info,'data'=>''));
	          die();
	          
	   }

	$tags_arr=[];
	switch($type)
	{
		case 'tags': 
			// $tags_id=$_POST['tags_id'];
			$table="tags";	
			$tags_arr['type']=$_POST['tags_type'];
			$tags_arr['title']=$_POST['tags_title'];
			$tags_arr['description']=$_POST['tags_description'];
			$tags_arr['content']=$_POST['tags_content'];
			$tags_arr['sort']=$_POST['tags_sort'];
			$tags_arr['url']=$_POST['tags_url'];
            $slug=$_POST['tags_slug'];
            $my_slug=$_POST['tags_slug']?$_POST['tags_slug']:$_POST['tags_type'];
			$tags_arr['slug']=ToadFields::urlFilter($my_slug);
			break;
		case "comments":
			// $tags_id=$_POST['comments_id'];
			$table="comments";
			$tags_arr['type']=$_POST[$type.'_type'];
			$tags_arr['title']=$_POST[$type.'_title'];
			$tags_arr['description']=$_POST[$type.'_description'];
			$tags_arr['content']=$_POST[$type.'_content'];
			$tags_arr['sort']=$_POST[$type.'_sort'];
			$tags_arr['url']=$_POST[$type.'_url'];
			
			break;
		case "types":
				// $tags_id=$_POST['types_id'];
				$table="user_type";
				$tags_arr['type']=$_POST[$type.'_type'];
				$tags_arr['title']=$_POST[$type.'_title'];
				$tags_arr['description']=$_POST[$type.'_description'];
				$tags_arr['content']=$_POST[$type.'_content'];
				$tags_arr['sort']=$_POST[$type.'_sort'];
				$tags_arr['url']=$_POST[$type.'_url'];
				$tags_arr['cover_img']=$_POST[$type.'_cover_img'];
				$my_slug=$_POST[$type.'_slug']?$_POST[$type.'_slug']:$_POST[$type.'_type'];
				$tags_arr['slug']=ToadFields::urlFilter($my_slug);
				break;	

		default:$table="tags";
	}


	$tags_db=new ToadDB($table);

	
	if(!empty($tags_arr['type']))
	{ 
	 
          $add_result=$tags_db->insert($tags_arr);
		  if($add_result)
		  {
		   $status="1";
		   $info="add succefully";	
		  }
	}




	 //把状态、信息跟数据返回ajax
	 echo json_encode(array('status' => $status, 'info' => $info,'post'=>$tags_arr,'result'=>$add_result));  
   die();
}


function tags_list(){

	$page=$_POST['page'];
    $type=$_POST['type'];
	$user_id=$_POST['user_id'];
	$to_user_id=$_POST['to_user_id'];
  
     $result=html_list($page,$type,$user_id,$to_user_id);
     

	 $status= $result['status'];
	 $info= $result['info'];
	 $data= $result['data'];
	 $html= $result['html'];
    
	header('Content-Type: application/json');
	 //把状态、信息跟数据返回ajax
	echo json_encode(array('status' => $status, 'info' => $info,'page'=>$page,'data'=>$data, 'html'=>$html)); 

    die();
}


// 返回结果数组
function html_list($page=1,$type="tags",$user_id,$to_user_id=0){

	 
    $return_result=[];

    $table='tags';
	$fun_table_name="tags_table";

	switch($type)
	{
		case 'tags': 
			$table="tags"; 
			$fun_table_name=$type."_table" ;
			$return_rows='return_rows';
			$where=[];
			break;
		case "comments":
			$table="comments";
			$fun_table_name=$type."_table"; 
			$return_rows='comments_rows';
			$where=["a.to_user_id"=>$to_user_id];
			break;
		case "types":
				$table="user_type";
				$fun_table_name=$type."_table"; 
				$return_rows='return_rows';
				$where=[];
				break;
		default:$table="tags";
	}
	
    
    if($page<=0||empty($page)|is_null($page))
	{
		$page=1;
	}

	$page_info=['start'=>$page,"per_page"=>15];
	$status="0";
	$info="get error";	
    
	$tags_db=new ToadDB($table);
	$result=$tags_db->$return_rows($where,$page_info);

	if($result)
	{
		$status="1";
		$info="get succefully";	
        //赋值到表格
		$html=ToadFields::$fun_table_name($result);		
		$data=$result['data'];

	}

	$return_result['data']=$data;
	$return_result['html']=$html;
	$return_result['status']=$status;
	$return_result['info']=$info;
	
	return $return_result;

}


function del_tags(){

  
	$type=$_POST['type'];
	$user_id=$_POST['user_id'];
	
	
	$status="0";
	$info="get error";	
	
    $safety_code = $_POST['safety_code'];
	if(!wp_verify_nonce($safety_code ,'safety_code'))
      {   
    	      $info="验证失败";
	          echo json_encode(array('status'=>$status,'info'=>$info,'data'=>''));
	          die();
	          
	   }
	
	
	
	if(!$type||empty($type)||is_null($type))
	{
		$type='tags';
	}
 
	switch($type)
	{
		case 'tags': 
			$tags_id=$_POST['tags_id'];
			$table="tags";	
			
			break;
		case "comments":
			$tags_id=$_POST['comments_id'];
			$table="comments";
			break;
		case "types":
				$tags_id=$_POST['types_id'];
				$table="user_type";
				break;

		default:$table="tags";
	}

	
 
	if($tags_id>0)
	{

	$tags_db=new ToadDB($table);
	$result=$tags_db->delete($tags_id);
 
	if($result)
	{
		$status="1";
		$info="get succefully";	
		$html_result=html_list(1,$type,$user_id);

	}

	}
	
    

	header('Content-Type: application/json');
	 //把状态、信息跟数据返回ajax
	echo json_encode(array('status' => $status, 'info' => $info,'data'=>$html_result['data'], 'html'=>$html_result['html'])); 

    die();

}

function submit_comments(){


	$status="0";
	$info="get error";	

     $content=$_POST['content'];
	 $safety_code=$_POST['safety_code'];
	 $user_ip=$_POST['from_user_ip'];
	 $to_user_id=$_POST['to_user_id'];
	 $from_user_id=$_POST['from_user_id'];
	 $star_value=$_POST['star_value'];
	 
     // 第一层wordpress验证
     if(wp_verify_nonce($safety_code ,'comments_robot'))
	 {
 
		$comments_db=new ToadDB('comments');
        // 检查是否已经留言
        $where['user_id']=$from_user_id;
        $where['to_user_id']=$to_user_id;
        
		$check_result=$comments_db->multi_get($where);
	   //var_dump($check_result);
		if($check_result)
		{
			$status="-1";
			$info="您已经留言!";
			// 保存为session 开关
		}
		else{

			$input_arr=[
				"content"=>$content,
				'user_ip'=>$user_ip,
				'to_user_id'=>$to_user_id,
				'user_id'=>$from_user_id,
				'star_value'=>$star_value,
				'status'=>0,
			];
// 			print_r($input_arr);
            $add_result=$comments_db->insert($input_arr);
            // var_dump($add_result);
			if($add_result)
			{   
				$status="1";
				$info="留言成功,请等待审核";
			}
		
		}

	 }

	
	header('Content-Type: application/json');
	 //把状态、信息跟数据返回ajax
	echo json_encode(array('status' => $status, 'info' => $info)); 

    die();



}

// 组合ajax
$ajax_list=['say','upload_image','del_image','update_images','set_cover','update_tags','add_tags','tags_list','del_tags','del_local_image','submit_comments'];


foreach($ajax_list as $v)
{
    add_action('wp_ajax_'.$v, $v);
    add_action('wp_ajax_nopriv_'.$v, $v);
}
