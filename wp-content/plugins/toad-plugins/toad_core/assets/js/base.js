$(function () {


	upload_control();



	//   关于标签
	control_pannel("tags");

	//   关于类型
	control_pannel("types");

	// 关于评论
	control_pannel("comments");

})


function get_tag_list(page, type, user_id, to_user_id) {

	if (page == "" || page == undefined) {
		page = 1;
	}

	if (type == "" || type == undefined) {
		type = "tags";
	}

	var action = 'tags_list';
	var container = type + "-div";



	var input_result = {};
	input_result['page'] = page;
	input_result['action'] = action;
	input_result['type'] = type;
	input_result['user_id'] = user_id;
	input_result['to_user_id'] = to_user_id;

	console.log(input_result);
	$.ajax({
		type: "POST",
		url: ajaxurl,
		data: input_result,
		dataType: "json",
		success: function (data) {

			if (data.status == 1) {

				var result_html = data.html;
				console.log(result_html);
				$("." + container).html(data.html);

				control_pannel(type);

				console.log(data.data);

				alert(data.info);
			}
			else {
				alert(data.info);

			}
		},
		error: function () { alert("向服务器发送AJAX请求失败!"); }
	});

}


function tags_edit(type) {

	// 设置标签
	$("." + type + "-row .edit").off().on("click", function () {


		//   map
		if (type == "" || type == undefined) {
			type = "tags";
		}

		var action = 'update_tags';
		var container = type + "-div";

		var tags_id = $(this).attr(type + '-id');
		var this_row = '.' + type + '-row-' + tags_id;
		var user_id = $(this).attr('user_id');
		var to_user_id = $(this).attr('to_user_id');
		var safety_code = $("input[name='safety_code']").val();

		var input_result = {};
		var this_checked = 0;
		$(this_row).find('input').each(
			function () {


				var input_key = $(this).attr('name');
				var input_value = $(this).val();
				// 为了区别raido的值.status 可能包含数字
				var sear = new RegExp('status_');
				if (sear.test(input_key)) {
					input_key = "status";

					console.log($(this).is(":checked"));
					// 如果被选中 ,储存到第三方值
					if ($(this).is(":checked")) {
						this_checked = input_value;

					}

					// 将把赋予的被选中的第三方值返回给input value
					input_value = this_checked;
				}

				input_result[input_key] = input_value;
			}
		);

		input_result['action'] = action;
		input_result[type + '_id'] = tags_id;
		input_result['type'] = type;
		input_result['user_id'] = user_id;
		input_result['to_user_id'] = to_user_id;
		input_result['safety_code'] = safety_code;




		$.ajax({
			type: "POST",
			url: ajaxurl,
			data: input_result,
			dataType: "json",
			success: function (data) {


				if (data.status == 1) {

					$('.' + container).html(data.html);
					control_pannel(type);
					alert(data.info);
				}
				else {
					alert(data.info);

				}
			},
			error: function () { alert("向服务器发送AJAX请求失败!"); }
		});

	})


}


function tags_add(type) {


	//   map
	if (type == "" || type == undefined) {
		type = "tags";
	}

	var action = 'add_tags';

	// 设置标签
	$("." + type + "-row .add").off().on("click", function () {

		var input_result = {};
		$('.' + type + '-row-add').find('input').each(

			function () {
				console.log($(this).attr('name') + "|" + $(this).val());
				input_result[$(this).attr('name')] = $(this).val();
			}
		);

		input_result['action'] = action;
		input_result['type'] = type;

		var safety_code = $("input[name='safety_code']").val();
		input_result['safety_code'] = safety_code;

		console.log(input_result);

		$.ajax({
			type: "POST",
			url: ajaxurl,
			data: input_result,
			dataType: "json",
			success: function (data) {

				if (data.status == 1) {

					get_tag_list(1, type);
					alert(data.info);
				}
				else {
					alert(data.info);

				}
			},
			error: function () { alert("向服务器发送AJAX请求失败!"); }
		});
	})

}


function tags_del(type) {


	//   map
	if (type == "" || type == undefined) {
		type = "tags";
	}

	var action = 'del_tags';
	var container = type + "-div";

	$('.' + type + '-row .del').off().on("click", function () {

		var tags_id = $(this).attr(type + '-id');
		var user_id = $(this).attr('user_id');


		var input_result = {};
		input_result['action'] = action;
		input_result[type + '_id'] = tags_id;
		input_result['type'] = type;
		input_result['user_id'] = user_id;
		console.log(input_result);

		var safety_code = $("input[name='safety_code']").val();
		input_result['safety_code'] = safety_code;

		$.ajax({
			type: "POST",
			url: ajaxurl,
			data: input_result,
			dataType: "json",
			success: function (data) {
				if (data.status == 1) {
					$('.' + container).html(data.html);
					control_pannel(type);
					alert(data.info);
				}
				else {
					alert(data.info);

				}
			},
			error: function () { alert("向服务器发送AJAX请求失败!"); }
		});


	})
}

function click_get_tag_list(type) {


	//   map
	if (type == "" || type == undefined) {
		type = "tags";
	}


	$("." + type + "-div .pagination").off().on('click', function () {

		console.log('x333');
		var current_page = $(this).attr('page');
		console.log('pagination');
		var user_id = $(this).attr('user_id');
		var to_user_id = $(this).attr('to_user_id');


		get_tag_list(current_page, type, user_id, to_user_id);


	})
}

function control_pannel(type) {

	tags_add(type);
	tags_del(type);
	tags_edit(type);
	click_get_tag_list(type);

}



// 图片处理

function set_cover() {

	// 设置封面图
	$(".set-cover").off().on("click", function (e) {


		var albums_id = $(this).attr('img_id');
		var upload_type = $(this).attr('upload_type');
		var user_id = $(this).attr('user_id');
		var safety_code = $("input[name='safety_code']").val();
		console.log(safety_code);
		if ($(this).hasClass("active")) {

			return;
		}

		// 此类别下的所有图片
		$("#show_" + upload_type + " .store-albums").removeClass("active");
		$(this).addClass("active");

		var data = {
			"action": "set_cover",
			"id": albums_id,
			"user_id": user_id,
			"upload_type": upload_type,
			"safety_code": safety_code
		}

		$.ajax({
			type: "POST",
			url: ajaxurl,
			data: data,
			dataType: "json",
			success: function (data) {

				if (data.status == 1) {

					alert(data.info);
				}
				else {
					alert(data.info);

				}
			},
			error: function () { alert("向服务器发送AJAX请求失败!"); }
		});

	})

}

function upload_user_img() {

	var safety_code = $("input[name='safety_code']").val();
	console.log(safety_code);
	//上传图片   
	$('#btn_users_imgs').upload({                      //upload是ajax的改写，
		name: 'upload_images[]',                          //相当于要上传的那个input的name,也就是$_FILES[]要用的。      
		action: ajaxurl,
		enctype: 'multipart/form-data',                   //告诉表单你要提交的是文件。
		autoSubmit: true,
		params: { "action": "upload_image", "upload_type": "users_img", "safety_code": safety_code },
		onSubmit: function () { },
		onComplete: function (data) {                      //相当于AJAX的回调函数
			data = $.parseJSON(data);                     //data就是图片的存储地址
			//alert(data);
			//alert(data.status);
			alert(data.info);
			// alert(data.data);
			// alert(data.data[0]);
			// alert(data.data.length);
			if (data.status == 1) {
				if (data.data[0] == '/') {
					bindRelate('#users_imgs', data.data);


				} else {
					for (i = 0; i < data.data.length; i++) {
						bindRelate('#users_imgs', data.data[i], i);      //上传成功调用显示图片函数。
					}
				}
				upload_control();

			} else {
				alert(data.info);                        //上传失败显示错误信息
			}
		}
	});

}


function upload_product_img() {

	var safety_code = $("input[name='safety_code']").val();
	//上传图片   
	$('#btn_products_imgs').upload({                      //upload是ajax的改写，
		name: 'upload_images[]',                          //相当于要上传的那个input的name,也就是$_FILES[]要用的。      
		action: ajaxurl,
		enctype: 'multipart/form-data',                   //告诉表单你要提交的是文件。
		autoSubmit: true,
		params: { "action": "upload_image", "upload_type": "products_img", "safety_code": safety_code },
		onSubmit: function () { },
		onComplete: function (data) {                      //相当于AJAX的回调函数
			data = $.parseJSON(data);                     //data就是图片的存储地址
			//alert(data);
			//alert(data.status);
			//alert(data.info);
			// alert(data.data);
			// alert(data.data[0]);
			// alert(data.data.length);
			if (data.status == 1) {
				if (data.data[0] == '/') {
					bindRelate('#products_imgs', data.data);
				} else {
					for (i = 0; i < data.data.length; i++) {
						bindRelate('#products_imgs', data.data[i], i);      //上传成功调用显示图片函数。
					}
				}
				upload_control();
				alert("添加成功！");
			} else {
				alert(data.info);                        //上传失败显示错误信息
			}
		}
	});


}

//显示所有上传的影片相关图片
function bindRelate(ele, src, num) {
	var imgStr = "<li><img src='" + src + "' width='' height='' /><a  class='delete_relate_img'>删除</a><input type='hidden' id='img_relate" + num + "' name='toad_upload_images[]' value='" + src + "'/></li>";
	$(ele).append(imgStr);
};


function save_upoad_img() {

	// save images
	$(".upload_submit").off().on("click", function (e) {

		var safety_code = $("input[name='safety_code']").val();
		console.log('upload_submit');
		var upload_type = $(this).attr("upload-type");
		var user_id = $(this).attr("current-id");


		var toad_upload_images = []
		$('#' + upload_type).find('input[name="toad_upload_images[]"]').each(function () {

			toad_upload_images.push($(this).attr('value'));

		});

		var data = {
			"upload_type": upload_type,
			"user_id": user_id,
			"toad_upload_images": JSON.stringify(toad_upload_images),
			"safety_code": safety_code,
			"action": "update_images"
		};

		$.ajax({
			type: "POST",
			url: ajaxurl,
			data: data,
			dataType: "json",
			success: function (data) {

				$('#toad_' + upload_type + '_container').html(data.html);
				upload_control();

				console.log(data);

			},

			error: function () { alert("向服务器发送AJAX请求失败!"); }

		});

	})


}

function del_temp_img() {

	//删除影片相关图片
	$('.delete_relate_img').off().on('click', function () {
		console.log("delete_temp");
		var _this = $(this);
		var safety_code = $("input[name='safety_code']").val();
		console.log(safety_code);
		//Ajax提交删除图片
		var url = ajaxurl;
		var data = { "imgurl": $(this).next().val(), "action": "del_image", "safety_code": safety_code };
		$.ajax({
			type: "POST",
			url: ajaxurl,
			data: data,
			dataType: "json",
			success: function (data) {

				if (data.status == 1) {
					_this.parent().remove();
					alert(data.info);
				}
				else {
					alert(data.info);
					_this.parent().remove();
				}
				upload_control();
			},
			error: function () { alert("向服务器发送AJAX请求失败!"); }
		});

	});
}

function del_local_img() {


	//删除数据库图片
	$('.delete_local_img').off().on('click', function (e) {


		var img_id = $(this).attr('img_id');
		var img_type = $(this).attr('img_type');
		var safety_code = $("input[name='safety_code']").val();
		console.log(safety_code);
		//Ajax提交删除图片		
		var data = {
			"imgurl": $(this).attr('imgurl'),
			"action": "del_local_image",
			"user_id": $(this).attr('user_id'),
			"img_id": img_id,
			"img_type": img_type,
			"safety_code": safety_code
		};
		$.ajax({
			type: "POST",
			url: ajaxurl,
			data: data,
			dataType: "json",
			success: function (data) {
				if (data.status == 1) {
					// _this.parent().remove();
					console.log(data);

					$('#toad_' + img_type + '_container').html(data.html);
					upload_control();
					console.log("#show_" + img_type);
					alert(data.info);
				}
				else {
					alert(data.info);

				}
			},
			error: function () { alert("向服务器发送AJAX请求失败!"); }
		});

	});
}

function upload_control() {

	upload_user_img();
	upload_product_img();
	save_upoad_img();
	del_temp_img();
	del_local_img();
	set_cover();
}