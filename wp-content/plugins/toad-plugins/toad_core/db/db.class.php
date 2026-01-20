<?php

namespace ToadCore;

class ToadDB {
 

    var $table_name,$prefix;
	function __construct($table='posts', $prefix="toad_") {
       
		$this->table_name=$table;
		$this->prefix=$prefix;
		global $wpdb;
		$wpdb->flush(); 

	}

	private  function _table() {
		global $wpdb;
		$tablename = str_replace( '\\', '_', strtolower($this->table_name) );
		return $this->prefix . $tablename;
	}

	// 组装where语句 ["id"=>"12"]
	private function array2where($data){

		$sql_where       = '';
		$sql_where_count = count( $data );
		$i               = 1;
        
		if($sql_where_count>0){
			foreach ( $data as $key => $row ) {
				if ( $i < $sql_where_count ) {
					$sql_where .= "`$key` = '$row' and ";
				} else {
					$sql_where .= "`$key` = '$row'";
				}
				$i++;
			}
		}
		return $sql_where;
	}
	
		// 组装where语句联表 ["a.id"=>"12","b.name"="zhangsan"]
	private function array2where_union($data){

		$sql_where       = '';
		$sql_where_count = count( $data );
		$i               = 1;
        
		if($sql_where_count>0){
			foreach ( $data as $key => $row ) {
				if ( $i < $sql_where_count ) {
					$sql_where .= "$key = '$row' and ";
				} else {
					$sql_where .= "$key = '$row'";
				}
				$i++;
			}
		}
		return $sql_where;
	}
    

	// 返回搜索组合条件
    private function array2where_search($data,$connect='or'){

		$sql_where       = '';
		$sql_where_count = count( $data );
		$i               = 1;
        
		if($sql_where_count>0){
			foreach ( $data as $key => $row ) {
			        if(!isset($row[2])&&is_null($row[2]))
		        	{
		        	    $row[2]='or';
		        	}
			     // 第一个key
			     if($key==0)
			     {
			     
			    	$sql_where .= "`$row[0]` LIKE '%$row[1]%' ";
		        
			     }
			     else{
			         
			        $sql_where .= "$row[2]  `$row[0]` LIKE '%$row[1]%'  ";
			     }
			      
				$i++;
			}
		}
		return $sql_where;

	}


	// 组装order语句["id"=>"DESC"]  
	private function array2order($data){

		$sql_order='';
		$sql_order_count = count( $data );
		if($sql_order_count>0){

			$sql_order       .= ' order by ';		
			$i               = 1;
				foreach ( $data as $key => $row ) {
						$sql_order .= " `$key` $row ";
						 $i++;
				}	 	
		}
		
		return $sql_order;
	}

	// 根据某字段返回对应的sql
	private function _fetch_sql($value,$key="id") {
		global $wpdb;
		$sql = sprintf( 'SELECT * FROM %s WHERE %s = %%s', $this->_table(), $key );
		return $wpdb->prepare( $sql, $value );
	}

	// 验证sql语句
	public function valid_check( $data ) {

		global $wpdb;
		$sql_where=$this->array2where($data);
		$sql     = 'SELECT * FROM ' . $this->_table() . " WHERE $sql_where";
		$results = $wpdb->get_results( $sql );
		if ( count( $results ) != 0 ) {
			return false;
		} else {
			return true;
		}
	}

    

	// 返回一行信息,默认为id
	public function get($value,$key="id") {
		global $wpdb;
		return $this->object_array($wpdb->get_row($this->_fetch_sql($value,$key )));
	}
	
	
	public function multi_get($where=[])
    {
       global $wpdb;
   
       $sql_where=$this->array2where($where);
       $sql = sprintf( 'SELECT * FROM %s WHERE %s', $this->_table(),$sql_where );
	   return $this->object_array($wpdb->get_row($sql));
    }

	// 插入一条信息
	public function insert( $data ) {
		global $wpdb;
		$wpdb->insert( $this->_table(), $data );
		$id=$wpdb->insert_id;
		return $id;
	}

	// 插入多条信息
	// [[xx=>1,x2=>2,x3=>3],[xx=>1,x2=>2,x3=>3],[xx=>1,x2=>2,x3=>3]]
	public function insert_many($column_arr=[],$arr=[])
	{
		if(count($arr)>0&&count($column_arr)>0)
		{ 

		$sql_column='( ';
		foreach($column_arr as $v)
		{
	 
			if($v!=end($column_arr))
			{ 
				$sql_column.=sprintf("`%s`, ",$v);
			}
			else{
				$sql_column.=sprintf("`%s` ",$v);
			}

		}

		$sql_column.=' )';


		$param_str='';
            foreach($arr as $param_arr)
			{   
				$param_v='( ';

				foreach($param_arr as $param){	
				if($param!=end($param_arr))
				{
					$param_v.=sprintf("'%s', ",$param);
				}
				else{
					$param_v.=sprintf("'%s' ",$param);
				}	
				}

				$param_v.=')';
                
				if($param_arr!=end($arr))
				{
					$param_str.=$param_v.', ';
				}
				else{
					$param_str.=$param_v.' ';
				}

			}
			 

		  global $wpdb;
		  $sql = sprintf( 'INSERT INTO %s  %s VALUES %s' , $this->_table() ,$sql_column, $param_str);
		  $wpdb->query( $wpdb->prepare($sql) );
		  $id=$wpdb->insert_id;
		//   返回插入的最后id
		  $final_id=$id+count($arr)-1;
	      return $final_id;
		}
	}
	

	// 更新一条信息
	// $data 为数组 ，$where 为数组
	public function update( $data, $where ) {
		global $wpdb;
		return $wpdb->update( $this->_table(), $data, $where );
	}


	// 删除一条信息，默认使用id字段
	public function delete( $value,$key="id" ) {
		global $wpdb;
		$sql = sprintf( 'DELETE FROM %s WHERE %s = %%s', $this->_table(), $key);
		return $wpdb->query( $wpdb->prepare( $sql, $value ) );
	}

	// 删除多条信息，默认使用id字段['1','2','3','4'];
	public function delete_many_by_ids($id_arr,$type='in') {
		global $wpdb;
		$conditions='';

		$format=$this->format_sql($id_arr);

		if(count($id_arr)>0){
			if($type=='in')
			{
				$conditions=='in ('.$format.')';
			}
			if($type=='not_in')
			{
				$conditions='not in ('.$format.')';
			}
			if($type=='betweend')
			{
				$conditions='between ('.$id_arr[0].' and '.$id_arr[1].')';
			}
			if($type=='not_between')
			{
				$conditions='not between ('.$id_arr[0].' and '.$id_arr[1].')';
			}
				
		$sql = sprintf( 'DELETE FROM  %s WHERE id %s', $this->_table(),$conditions);
		return $wpdb->query( $wpdb->prepare( $sql) );	
		}
		return false;

	}

		// 返回多条信息，默认使用id字段['1','2','3','4'];
	public function return_many_by_ids($id_arr,$key='id',$where=[],$type='in',$table="") {

            if(empty($table))
			{
			  $table=$this->_table();	
			}

		    $sql_where=$this->array2where($where);
			$format=$this->format_sql($id_arr);

			$conditions='';
			if(count($id_arr)>0){
				if($type=='in')
				{
					$conditions='in ('.$format.')';
				}
				if($type=='not_in')
				{
					$conditions='not in ('.$format.')';
				}
				if($type=='between')
				{
					$conditions='between ('.$id_arr[0].' and '.$id_arr[1].')';
				}
				if($type=='not_between')
				{
					$conditions='not between ('.$id_arr[0].' and '.$id_arr[1].')';
				}
	
           
			// $sql = sprintf( 'SELECT * FROM  %s WHERE id '.$conditions,$table);
			global $wpdb;
			$sql = 'SELECT * FROM  '.$table .' WHERE '.$key.' '.$conditions ;
			if($where)
			{
				$sql.=' and '.$sql_where;
			}
			$sql = sprintf( $wpdb->prepare( $sql,$id_arr) );
		
			// echo $sql;

			$result= $wpdb->get_results($sql,ARRAY_A);	
			
			// print_r($result);
			// echo '<br/>'; 
			return $result;


			}
			return [];
	
		}

    private function format_sql($id_arr){

			// how many entries will we select?
			$how_many = count($id_arr);

			// prepare the right amount of placeholders
			// if you're looing for strings, use '%s' instead
			$placeholders = array_fill(0, $how_many, '%s');

			// print_r( $placeholders);
			// glue together all the placeholders...
			// $format = '%d, %d, %d, %d, %d, [...]'
			$format = implode(', ', $placeholders);
			return $format;
  }

	// 根据id返回一个数据集
	public function fetch( $value ) {
		global $wpdb;
		$value = intval( $value );
		$sql   = 'SELECT * FROM ' . $this->_table() . " WHERE `id` = '$value' order by `id` DESC";
		return $wpdb->get_results( $sql );
	}

	// 根据条件返回一个数据集
	// $where 和$data为数组	
	public function return_rows($where=[],$page=['start'=>0,'per_page'=>20,'pa_type'=>'ajax','url_key'=>'/'],$order=['sort'=>'DESC'])
	{
		global $wpdb;

		// 是否是搜索功能
		if(isset($where['search'])&&$where['search']==true)
		{    
			unset($where['search']);

			$sql_where=$this->array2where_search($where);
			
		}
		else{
			$sql_where=$this->array2where($where);
		}
		
		$sql_order=$this->array2order($order);
		
		$sql="";
		$total_sql="";
		$result_arr=[];
		
 
		
       if($page)
	   {
         
		if((int)$page['start']==1)
		{
			$start_num=0;
		}
		else{
			$start_num=((int)$page['start']-1)*(int)$page['per_page'];
		}
		

		if($sql_where){

			$sql = sprintf( 'SELECT * FROM   %s  WHERE %s %s LIMIT %d,%d', $this->_table(),$sql_where,$sql_order,$start_num,$page['per_page']);
			$total_sql = sprintf( 'SELECT count(*) as TOTAL FROM   %s  WHERE %s %s', $this->_table(),$sql_where,$sql_order);
		   
		}
		else{
			$sql = sprintf( 'SELECT * FROM   %s  %s ', $this->_table(),$sql_order,$start_num,$page['per_page']);
			$total_sql =sprintf( 'SELECT count(*) as TOTAL FROM  %s ', $this->_table());
		}
        
		// print_r($total_sql);
// 		print_r($sql);
		// 记录总数
		
		$total_record=$wpdb->get_var($total_sql); 
		$total_num=$total_record;
		$total_pages = ceil($total_num / $page['per_page']);
		$result_arr['total_num']=$total_num;
		$result_arr['total_pages']=$total_pages;
		$result_arr['pagination']=$this->pagination($page['pa_type'],$total_pages,$page['start'],3,$page['url_key']);
		 

	   }
	   else{

		if($sql_where){
		    $sql = sprintf( 'SELECT * FROM   %s  WHERE %s %s', $this->_table(),$sql_where,$sql_order);
			$total_sql = sprintf( 'SELECT count(*) as TOTAL FROM   %s  WHERE %s %s', $this->_table(),$sql_where,$sql_order);
		   
		}
		else{
			$sql = sprintf( 'SELECT * FROM   %s %s', $this->_table(),$sql_order);
			$total_sql =sprintf( 'SELECT count(*) as TOTAL FROM  %s ', $this->_table());
		}
		print_r($sql);
		    // 记录总数
		$total_record=$wpdb->get_var($total_sql); 
		$total_num=$total_record;
		$result_arr['total_num']=$total_num;
		$result_arr['total_pages']=1;
		 
	   }

	   $result_arr['data']=$wpdb->get_results($sql,ARRAY_A);
       
	//    print_r($result_arr);
		return $result_arr;
		
	}



	// 组合存储,非添加就是修改
	public function save($serch_para,$serch_key,$data,$where_update)
	{
        
        // 查询是否存在这个值
		$check_reuslt=$this->get($serch_para,$serch_key);
        $_SESSION['check_result']=$check_reuslt;
	    
		$result=null;
		if(is_null($check_reuslt))
		{
			$result=$this->insert($data); 
		}
		else{
			$result= $this->update($data,$where_update); 
		}

		return $result;

	}

// comments parts 

	// comments with images
	public function comments_rows($where=[],$page=['start'=>1,'per_page'=>1],$order=['id'=>'DESC']){
		
		
		global $wpdb;
		$sql_where=$this->array2where_union($where);
		$sql_order=$this->array2order($order);
		
		$sql="";
		$total_sql="";
		$result_arr=[];
		
		if((int)$page['start']==1)
		{
			$start_num=0;
		}
		else{
			$start_num=((int)$page['start']-1)*(int)$page['per_page'];
		}
		
 
		if($sql_where){
  
			$sql = sprintf( 'SELECT a.*,b.name FROM  toad_comments as a LEFT JOIN toad_user_baseinfo as b ON a.to_user_id = b.user_id  WHERE %s %s LIMIT %d,%d', $sql_where,$sql_order,$start_num,$page['per_page']);
			$total_sql = sprintf( 'SELECT a.*,b.name FROM  toad_comments as a LEFT JOIN toad_user_baseinfo as b ON a.to_user_id = b.user_id  WHERE %s %s', $sql_where,$sql_order);
		   
		}
		else{

			$sql = sprintf( 'SELECT a.*,b.name FROM  toad_comments as a LEFT JOIN toad_user_baseinfo as b ON a.to_user_id = b.user_id  %s LIMIT %d,%d', $sql_order,$start_num,$page['per_page']);
			$total_sql = sprintf( 'SELECT *  FROM  %s', $this->_table());
		
		}
         
// 		echo $sql;
		// 返回对应的评论相册
        $query_result=$wpdb->get_results($sql,ARRAY_A);
		

      
		if($query_result)
		{	// 返回评论图片
			foreach($query_result as &$v)
			{  
				
				$sql=sprintf('SELECT * FROM '.$this->prefix.'comment_media WHERE comment_id = %s',$v['id']);
				// echo $sql.'<br/>';
				$media_result=$wpdb->get_results($sql,ARRAY_A);
				$v['comments_media']=$media_result;		
				// print_r($v);
			}
		}
		
 
		// 计算平均分值
		// echo $star_value_sql.'<br/>';
		$star_result=$this->ava_star($sql_where,$sql_order);
		$average_star=$star_result['ava_star'];
		$page_total=$star_result['total'];
 
		// 记录总数
		$total_record=$page_total; 
		$total_num=$total_record;

		$total_pages = ceil($total_num / $page['per_page']);
		$result_arr['total_num']=$total_num;
		$result_arr['total_pages']=$total_pages;
		$result_arr['pagination']=$this->pagination($page['pa_type'],$total_pages,$page['start'],3,'/foshan/comments/',$where);
		$result_arr['ava_star']=$average_star;
	 
       


	   $result_arr['data']=$query_result;

    

	   return $result_arr;
		
	}

	// 计算平均分
	public function ava_star($sql_where=[],$sql_order=['id'=>'DESC']){



        $return_result['ava_star']=0;
       	$return_result['total']=0;
       
       if(!is_null($sql_where))
       {
            if(is_array($sql_where))
            {
                	$sql_where=$this->array2where_union($sql_where);
            }
            if(is_array($sql_order))
            {
                	$sql_order=$this->array2order($sql_order);
            }
           
           	$total_sql = sprintf( 'SELECT a.*,b.name FROM  toad_comments as a LEFT JOIN toad_user_baseinfo as b ON a.to_user_id = b.user_id  WHERE %s %s', $sql_where,$sql_order);
            // print_r($total_sql);
       }
       else{
           return $return_result;
       }
        
        
	
        // 计算平均分值
		// echo $star_value_sql.'<br/>';
		global $wpdb;
		$star_result=$wpdb->get_results($total_sql,ARRAY_A);
 
		// print_r($star_result);
		$star_value_total=0;
		foreach($star_result as $v)
		{
		$star_value_total+=(float)$v['star_value'];
		}
		// 存在评分数据
		if(count($star_result)>0){
			$average_star=(float)$star_value_total/count($star_result);
		}
		else{
			$average_star=0;
		}
		
        
		$return_result['ava_star']=$average_star?$average_star:0;
		$return_result['total']=count($star_result)?count($star_result):0;

		return $return_result;


	}

	//PHP stdClass Object转array  
	public	function object_array($array) {  
			if(is_object($array)) {  
				$array = (array)$array;  
			} if(is_array($array)) {  
				foreach($array as $key=>$value) {  
					$array[$key] = $this->object_array($value);  
					}  
			}  
			return $array;  
		}


	public function pagination($url_key, $type="ajax", $total=0, $current_page=1, $show_num=3, $params=[]){

            

		 

			$pa='<ul class="toad_pagination">';
			if($total>0)
			{
            
			$params_string='';
		    if(count($params)>0){

				foreach($params as $k=>$v)
				{   
				    // 处理分表 a.name [1]=name
				    if(strpos($k, '.'))
				    {
				        $result=explode('.',$k);
				        $res=$result[1];
				    }
					$params_string.=" $res = $v ";
				}
			}		
             
			$pa.='<li><a class="pagination first" page=1 '.$params_string.' href="'.$url_key.'" > First </a></li>';
			
			$middle_num=$current_page-$show_num<=0?1:$current_page-$show_num;
             
			 
			if($middle_num>1){
				$href = 'href="'.($url_key.($middle_num-1)).'"';
				$url=$type=='page'?$href:'';

				$pa.='<li><a class="pagination prev" page='.((int)$middle_num-1).'  '.$url.' '.$params_string.'> prev </a></li>';
			}
			

			for($i=$middle_num;$i<$current_page;$i++)
			{     
				 $href = 'href="'.($url_key.$i).'"';
				 $url=$type=='page'?$href:'';

				 $pa.='<li><a class="pagination" page='.$i.' '. $url.'  '.$params_string.' >'.$i.'</a></li>';
			}

			$url=$type=='page'?$url_key.$current_page:'';
			$pa.='<li><a class="pagination active" '.$url.' page='.$current_page.'  '.$params_string.' >'.$current_page.'</a></li>';
			
			$end_page=($current_page+$show_num>$total)?$total:$current_page+$show_num;
			for($j=($current_page+1);$j<=$end_page;$j++)
			{    
			    //  echo $j;
			     $href = 'href="'.($url_key.$j).'"';
				 $url=$type=='page'?$href:''; 
				 $pa.='<li><a class="pagination" page='.$j.' '. $url.'  '.$params_string.' >'.$j.'</a></li>';
			}
			
			if($end_page<$total){

				$href = 'href="'.($url_key.$total).'"';
				$url=$type=='page'?$href:'';
				$pa.='<li><a class="pagination next" page='.((int)$current_page+1).' '.$url.' '.$params_string.'> next </a></li>';
			}
			$href = 'href="'.($url_key.$total).'"';
			$url=$type=='page'?$href:'';
			$pa.='<li><a class="pagination last"  page='.$total.' '.$url.' '.$params_string.' > Last </a></li>';

		    }
			$pa.='</ul>';
	
		
      return htmlspecialchars($pa);    
	
	}
		
    
    public static function get_union_result($sql){
        
        global $wpdb;
		return $wpdb->get_results( $sql,ARRAY_A );
        
    }
    
 
           /**
* 数字分页函数
* 因为wordpress默认仅仅提供简单分页
* 所以要实现数字分页，需要自定义函数
* @Param int $range            数字分页的宽度
* @Return string|empty        输出分页的HTML代码        
*/
 static function ry_wp_pagination($wp_query, $paged,$range = 3) {
     
     
     
    // print_r($paged);
    if (!$max_page ) {
        $max_page = $wp_query->max_num_pages;
    }
    if( $max_page >1 ) {
        echo "<div class='ry-pagination'>"; 
        if( !$paged ){
            $paged = 1;
        }
        if( $paged != 1 ) {
            echo "<a href='".get_pagenum_link(1) ."' class='extend first' title='go to first page'>first</a>";
        }
        previous_posts_link('Pre');
        if ( $max_page >$range ) {
            if( $paged <$range ) {
                for( $i = 1; $i <= ($range +1); $i++ ) {
                    echo "<a href='".get_pagenum_link($i) ."'";
                if($i==$paged) echo " class='current'";echo ">$i</a>";
                }
            }elseif($paged >= ($max_page -ceil(($range/2)))){
                for($i = $max_page -$range;$i <= $max_page;$i++){
                    echo "<a href='".get_pagenum_link($i) ."'";
                    if($i==$paged)echo " class='current'";echo ">$i</a>";
                    }
                }elseif($paged >= $range &&$paged <($max_page -ceil(($range/2)))){
                    for($i = ($paged -ceil($range/2));$i <= ($paged +ceil(($range/2)));$i++){
                        echo "<a href='".get_pagenum_link($i) ."'";if($i==$paged) echo " class='current'";echo ">$i</a>";
                    }
                }
            }else{
                for($i = 1;$i <= $max_page;$i++){
                    echo "<a href='".get_pagenum_link($i) ."'";
                    if($i==$paged)echo " class='current'";echo ">$i</a>";
                }
            }
        next_posts_link('Next');
        if($paged != $max_page){
            echo "<a href='".get_pagenum_link($max_page) ."' class='extend last' title='jump to last page'>Last</a>";
        }
        // echo '<span>['.$max_page.'] pages</span>';
        echo "</div>\n";  
    }
}
         


}


