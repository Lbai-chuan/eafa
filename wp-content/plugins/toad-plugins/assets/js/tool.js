(function($){
    // tool js
   
    $.extend({
      
        
       
        add_hover_animation:function add_hover_animation(arrObj,attrObj){
            let arr=arrObj;
            let animation=attrObj.animation;
            let animation_bg_color=attrObj.animation_bg_color;
            let text_default_color='';
            let animation_text_color=attrObj.animation_text_color;
            
            $.each(arr, function(i,val){      
               let item=$(val);
               if(item.length>0){
                   
                   let tag_name=item[0].tagName;
                   if(tag_name=="INPUT"){
                       
                       item.wrap('<label class="label-js'+i+' '+animation+'"></label>');
                       $('.label-js'+i+'').append('<span></span>');
                       text_default_color=item.css('color');
                       $('.label-js'+i+'').find('span').css({
                            "background-color":animation_bg_color
                       })
    
                   }else{
                       item.addClass(animation);
                       item.append('<span></span>');
                       text_default_color=item.css('color');
                       item.find('span').css({
                            "background-color":animation_bg_color
                       })
                   }
                  
                   item.hover(function(){
                       $(this).css({
                           'color':animation_text_color,
                       })
                     
                   },function(){
                        $(this).css({
                            'color':text_default_color,
                        })
                     
                   });
               }
              
            }); 
      
        },
   
        not_copy_img_txt:function not_copy_img_txt(Boolean){
         
          if(Boolean=='no'){
             $('img').attr('oncontextmenu',"return false");
             $('img').attr('ondragstart',"return false");
              
            //   document.oncontextmenu = function(){event.returnValue = false;}
            //   document.onselectstart = function(){event.returnValue = false;}
            
          }
          if(Boolean=='ok'){
            
            //   document.oncontextmenu = function(){event.returnValue = true;}
            //   document.onselectstart = function(){event.returnValue = true;}
              console.log('Allow replication')
          }
           
        },
        contour_layout:function contour_layout(list_wrap,item,obj){
           let arr =[];
           let this_height=0;
           let max_height=0;
           item.each(function(){
                this_height=$(this).find(obj).height();
                arr.push(this_height);
               
            })
           max_height = Math.max.apply(Math,arr); 
            
            obj.css({
                "min-height":max_height
            })
            // console.log(list_wrap,item,obj,obj.offsetHeight)
        },
        youtube_url_handle:function youtube_url_handle(url){
             
             let video_url=url;
            //  去除其他的参数youtube的地址参数有其他的作用
             video_url.split('&');
             video_url=video_url.split('&')[0];
             if(video_url.indexOf("youtube")!=-1){
               
                if(video_url.indexOf("?v=") != -1){
　　　　　　        parameter = video_url.split("?v=")[1];
　　　　        }
　　　　        video_url="https://www.youtube.com/embed/"+parameter;
　　　　       
             }else if(video_url.indexOf("youtu.be")!=-1){
                parameter = video_url.split("youtu.be/")[1];
                video_url="https://www.youtube.com/embed/"+parameter;
                
             }else{
                 
                 video_url=video_url;
             }
             return video_url
            
        },
        build_stars_handle:function build_stars_handle(num){
             /*
                创建五星评论传入数字返回创建好的stars对象
            */
            let stars_num=num.toFixed(1);//只保留一位小数
            let integer=parseFloat(stars_num).toFixed(1).split(".")[0];
            let decimal=parseFloat(stars_num).toFixed(1).split(".")[1];
            let decimal_element="";
            let integer_element="";
            let stars_obj="";
            
            for(let i=0;i<integer;i++){
                //整数部分
                integer_element+='<span class="whole"></span>';
            }

            if(decimal>5&&decimal!=0&&integer<5){
            //    小数部分只有整数部分<5且小数部分大于5且不等于0
                decimal_element='<span class="whole"></span>';
            }else if(decimal<5&&decimal!=0&&integer<5){
                
                decimal_element='<span class="half"></span>';
            }
            stars_obj=integer_element+decimal_element;
           
            return stars_obj;
        },
        OxyPagesHideHandle:function OxyPagesHideHandle(arrObj){
        // oxy-pages-hide隐藏不需要的oxy 输入class在数组中就可以
            arr=arrObj;
            $.each(arr, function(i,val){      
                $('.'+val).find('.oxy-repeater-pages-wrap').hide()
            }); 
        },
        autoc_js:function autoc_js(obj){
              // them_color,el,append_el,is_open_mobile_outline
             //需要传入主题颜色/需要读取的部分节点/添加到哪个元素内部/是否开启手机端大纲
               
               
                // 遍历所有的h1~h6，让它自己添加对应的锚点标记
                let autoc_obj="";
                let is_mobile_li="";
                let mobile_autoc_obj='';
                
               
                
                obj.el.find(':header:not('+obj.not_label+')').each(function(i){
                    $(this).attr('jump','autoc-js-'+i);
                    autoc_obj+='<li autoc-js="autoc-js-'+i+'" attr-h-tag='+$(this)[0].tagName+'>'+$(this).text()+'</li>';
                    
                    
                    if(obj.is_mobile_open){
                         is_mobile_li+='<li autoc-js="autoc-js-'+i+'" is-mobile attr-h-tag='+$(this)[0].tagName+'>'+$(this).text()+'</li>';
                        
                    }
                    
                });
                
                obj.append_el.append('<ul class="autoc-js-wrap">'+autoc_obj+'</ul>');
              
                if(obj.is_mobile_open){
                 
                      let title=obj.title.text()==""?"Article Catalog":obj.title.text();
                     $('.go-home-page').before('<span class="icon-outline"></span>');
                     mobile_autoc_obj='<div class="mobile-autoc-wrap">\
                                            <h3>'+title+'<i></i></h3>\
                                            <ul>'+is_mobile_li+'</ul>\
                                       </div>';
                     
                     $('body').append(mobile_autoc_obj);
                     $('.mobile-autoc-wrap h3 i').click(function(){
                         $('.mobile-autoc-wrap').stop().toggleClass('show');
                     })
                     $('.mobile-autoc-wrap li').click(function(){
                          let jump = $(this).attr('autoc-js');
                  
                          $('html , body').animate({scrollTop: $('[jump="'+jump+'"]').offset().top}, 1000);
                          $('.mobile-autoc-wrap').stop().toggleClass('show');
                     })
                     $('.icon-outline').click(function(){
                          $('.mobile-autoc-wrap').stop().toggleClass('show');
                     })
                     
                     
                    // 高亮设置
                    $(window).scroll(function(){
                          let el_list = obj.el.find(':header:not('+obj.not_label+')'); // 获取所有的内容块
                          let current_scroll = $(this).scrollTop();  // winodw滚动的高度
                          
                          
                          el_list.each(function(){
                              var div_position = $(this).offset().top; 
                              if( div_position - 1 < current_scroll){  //  通过条件判断匹配到当前滚动内容块
                                   let this_cur = $(this).attr('jump');
                                   $('.mobile-autoc-wrap ul li[autoc-js='+this_cur+']').addClass('cur').siblings('li').removeClass('cur');
                                  
                              }
                          })
                    })
                }
               
               
                obj.append_el.find('li').on('click',function(e){
                  
                  let jump = $(this).attr('autoc-js');
                  
                  $('html , body').animate({scrollTop: $('[jump="'+jump+'"]').offset().top}, 1000);
                })
               
                 $('.outline h3').css({
                        "background":obj.them_color,
                 });
                    
        },
        reading_time:function reading_time(calculation_content,them_position){
                
                $('body').append('<div class="reading-time"></div>')
                let text=calculation_content.text();
                let position=them_position;
                // 替换中文字符为空格
                text.replace(/[\u4e00-\u9fa5]+/g, " ");
                // 将换行符，前后空格不计算为单词数
                text = text.replace(/\n|\r|^\s+|\s+$/gi,"");
                // 多个空格替换成一个空格
                text = text.replace(/\s+/gi," ");
                // 更新计数
                let length = 0;
                let match = text.match(/\s/g);
                if (match) {
                    length = match.length + 1;
                } else if (text) {
                    length = 1;
                }
                
                // 计算一分钟250个单词
            
                time_spent=Math.round(length/250);
                let m = time_spent;  //设置分
                let s = 60;    //设置秒
                
            
                // 获取距离顶部之间的距离
                let blog_detail_top=calculation_content.offset().top;
                let content_height=calculation_content.height();//文章内容高度
            
                let viewH =$(window).height();//可见高度
                let BodyH = $(document).height();  //内容高度
                let MContent="min remaining "+Math.round(m);
                
            
            
                $(document).on('scroll', function (e) {
                   
                    let scroH = $(document).scrollTop();  //滚动高度
                    let scrollTop = document.documentElement.scrollTop
                    
                    if(blog_detail_top > scrollTop){
            
                        MContent="min remaining "+ Math.round(m);
                        
                        // console.log("我不在这区间")
                        if((m*(1-this.reading_time/100))<1){
                            MContent="Less than 1 minute";
                          
                        }
                    }
                   
                    if( (blog_detail_top+150 < scrollTop) && (scrollTop < (blog_detail_top+ content_height))){
                        // console.log("我在这区间")
                        
                        // 这是进度条的100%数值
                        this.reading_time= Math.round((scrollTop - blog_detail_top) / content_height * 100);
            
                        MContent="min remaining "+ Math.round(m * (1-this.reading_time/100));
                        
                        if((m*(1-this.reading_time/100))<1){
            
                            MContent="Less than 1 minute";
                          
                        }
            
                    } 
                    
                    if (BodyH <= (scroH + viewH)){  //滚动条滑到底部啦
                        this.reading_time=100;
                        // console.log("滚动条滑到底部啦",this.reading_time)
                        if((m*(1-this.reading_time/100))<1){
                            MContent="Less than 1 minute";
                            
                        }
                    }  

                    $('.reading-time').text(MContent);
                    
                    $('.reading-time').css({
                        'padding':'5px',
                        'font-size':'1em',
                        'position':'fixed',
                        'bottom':0,
                        'background':'#fff'
                    });
                    $('.reading-time').css(position,".0em")
                   
                })
        },
        them_photo_swipe:function them_photo_swipe(arr,index){
               //     	弹出画廊
            if($('.pswp').length==0){
                $('body').append(' <div class="pswp" tabindex="-1" role="dialog" aria-hidden="true"> <div class="pswp__bg"></div> <div class="pswp__scroll-wrap"> <div class="pswp__container"> <div class="pswp__item"></div> <div class="pswp__item"></div> <div class="pswp__item"></div> </div> <div class="pswp__ui pswp__ui--hidden"> <div class="pswp__top-bar"> <div class="pswp__counter"></div> <button class="pswp__button pswp__button--close" title="Close (Esc)"></button> <button class="pswp__button pswp__button--share" title="Share"></button> <button class="pswp__button pswp__button--fs" title="Toggle fullscreen"></button> <button class="pswp__button pswp__button--zoom" title="Zoom in/out"></button> <div class="pswp__preloader"> <div class="pswp__preloader__icn"> <div class="pswp__preloader__cut"> <div class="pswp__preloader__donut"></div> </div> </div> </div> </div> <div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap"> <div class="pswp__share-tooltip"></div> </div> <button class="pswp__button pswp__button--arrow--left" title="Previous (arrow left)"> </button> <button class="pswp__button pswp__button--arrow--right" title="Next (arrow right)"> </button> <div class="pswp__caption"> <div class="pswp__caption__center"></div> </div> </div> </div> </div> ');
            }
            index = parseInt(index);
            
          
      		let pswpElement = document.querySelectorAll('.pswp')[0];
            // build items array
            let items = arr;
            // define options (if needed)
            let options = {
              // history & focus options are disabled on CodePen        
              history: false,
              focus: false,
              showAnimationDuration: 0,
              hideAnimationDuration: 0,
              index: index,
    
            };
            let gallery = new PhotoSwipe( pswpElement, PhotoSwipeUI_Default, items, options);
            gallery.init();
            
            
            
        },
        them_list_photo_swipe:function them_photoswipe(obj){
            
            if($('.'+obj+'').find('.oxy-repeater-pages-wrap').length>0){
                $('.'+obj+'').parent().append($('.'+obj+'').find('.oxy-repeater-pages-wrap'));
                // console.log()
            }

            if($('.pswp').length==0){
                $('body').append(' <div class="pswp" tabindex="-1" role="dialog" aria-hidden="true"> <div class="pswp__bg"></div> <div class="pswp__scroll-wrap"> <div class="pswp__container"> <div class="pswp__item"></div> <div class="pswp__item"></div> <div class="pswp__item"></div> </div> <div class="pswp__ui pswp__ui--hidden"> <div class="pswp__top-bar"> <div class="pswp__counter"></div> <button class="pswp__button pswp__button--close" title="Close (Esc)"></button> <button class="pswp__button pswp__button--share" title="Share"></button> <button class="pswp__button pswp__button--fs" title="Toggle fullscreen"></button> <button class="pswp__button pswp__button--zoom" title="Zoom in/out"></button> <div class="pswp__preloader"> <div class="pswp__preloader__icn"> <div class="pswp__preloader__cut"> <div class="pswp__preloader__donut"></div> </div> </div> </div> </div> <div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap"> <div class="pswp__share-tooltip"></div> </div> <button class="pswp__button pswp__button--arrow--left" title="Previous (arrow left)"> </button> <button class="pswp__button pswp__button--arrow--right" title="Next (arrow right)"> </button> <div class="pswp__caption"> <div class="pswp__caption__center"></div> </div> </div> </div> </div> ');
            }
            var initPhotoSwipeFromDOM = function(gallerySelector) {

                var parseThumbnailElements = function(el) {
                    var thumbElements = el.childNodes,
                        numNodes = thumbElements.length,
                        items = [],
                        el,
                        childElements,
                        thumbnailEl,
                        size,
                        item;
    
                    for(var i = 0; i < numNodes; i++) {
                        el = thumbElements[i];
    
                        // include only element nodes 
                        if(el.nodeType !== 1) {
                          continue;
                        }
    
                        childElements = el.children;
    
                        size = el.getAttribute('data-size').split('x');
                        console.log(el);
                        // create slide object
                        item = {
                            src: el.getAttribute('href'),
                            w: parseInt(size[0], 10),
                            h: parseInt(size[1], 10),
                            author: el.getAttribute('data-author')
                        };
    
                        item.el = el; // save link to element for getThumbBoundsFn
    
                        if(childElements.length > 0) {
                          item.msrc = childElements[0].getAttribute('src'); // thumbnail url
                          if(childElements.length > 1) {
                              item.title = childElements[1].innerHTML; // caption (contents of figure)
                          }
                        }
    
    
                        var mediumSrc = el.getAttribute('data-med');
                          if(mediumSrc) {
                            size = el.getAttribute('data-med-size').split('x');
                            // "medium-sized" image
                            item.m = {
                                  src: mediumSrc,
                                  w: parseInt(size[0], 10),
                                  h: parseInt(size[1], 10)
                            };
                          }
                          // original image
                          item.o = {
                              src: item.src,
                              w: item.w,
                              h: item.h
                          };
    
                        items.push(item);
                    }
    
                    return items;
                };
    
                // find nearest parent element
                var closest = function closest(el, fn) {
                    return el && ( fn(el) ? el : closest(el.parentNode, fn) );
                };
    
                var onThumbnailsClick = function(e) {
                    e = e || window.event;
                    e.preventDefault ? e.preventDefault() : e.returnValue = false;
    
                    var eTarget = e.target || e.srcElement;
    
                    var clickedListItem = closest(eTarget, function(el) {
                        return el.tagName === 'A';
                    });
    
                    if(!clickedListItem) {
                        return;
                    }
    
                    var clickedGallery = clickedListItem.parentNode;
    
                    var childNodes = clickedListItem.parentNode.childNodes,
                        numChildNodes = childNodes.length,
                        nodeIndex = 0,
                        index;
    
                    for (var i = 0; i < numChildNodes; i++) {
                        if(childNodes[i].nodeType !== 1) { 
                            continue; 
                        }
    
                        if(childNodes[i] === clickedListItem) {
                            index = nodeIndex;
                            break;
                        }
                        nodeIndex++;
                    }
    
                    if(index >= 0) {
                        openPhotoSwipe( index, clickedGallery );
                    }
                    return false;
                };
    
                var photoswipeParseHash = function() {
                    var hash = window.location.hash.substring(1),
                    params = {};
    
                    if(hash.length < 5) { // pid=1
                        return params;
                    }
    
                    var vars = hash.split('&');
                    for (var i = 0; i < vars.length; i++) {
                        if(!vars[i]) {
                            continue;
                        }
                        var pair = vars[i].split('=');  
                        if(pair.length < 2) {
                            continue;
                        }           
                        params[pair[0]] = pair[1];
                    }
    
                    if(params.gid) {
                        params.gid = parseInt(params.gid, 10);
                    }
    
                    return params;
                };
    
                var openPhotoSwipe = function(index, galleryElement, disableAnimation, fromURL) {
                    var pswpElement = document.querySelectorAll('.pswp')[0],
                        gallery,
                        options,
                        items;
    
                    items = parseThumbnailElements(galleryElement);
    
                    // define options (if needed)
                    options = {
    
                        galleryUID: galleryElement.getAttribute('data-pswp-uid'),
    
                        getThumbBoundsFn: function(index) {
                            // See Options->getThumbBoundsFn section of docs for more info
                            var thumbnail = items[index].el.children[0],
                                pageYScroll = window.pageYOffset || document.documentElement.scrollTop,
                                rect = thumbnail.getBoundingClientRect(); 
    
                            return {x:rect.left, y:rect.top + pageYScroll, w:rect.width};
                        },
    
                        addCaptionHTMLFn: function(item, captionEl, isFake) {
                            if(!item.title) {
                                captionEl.children[0].innerText = '';
                                return false;
                            }
                            captionEl.children[0].innerHTML = item.title +  '<br/><small>Photo: ' + item.author + '</small>';
                            return true;
                        }
                        
                    };
    
    
                    if(fromURL) {
                        if(options.galleryPIDs) {
                            // parse real index when custom PIDs are used 
                            // http://photoswipe.com/documentation/faq.html#custom-pid-in-url
                            for(var j = 0; j < items.length; j++) {
                                if(items[j].pid == index) {
                                    options.index = j;
                                    break;
                                }
                            }
                        } else {
                            options.index = parseInt(index, 10) - 1;
                        }
                    } else {
                        options.index = parseInt(index, 10);
                    }
    
                    // exit if index not found
                    if( isNaN(options.index) ) {
                        return;
                    }
    
    
    
                    var radios = document.getElementsByName('gallery-style');
                    for (var i = 0, length = radios.length; i < length; i++) {
                        if (radios[i].checked) {
                            if(radios[i].id == 'radio-all-controls') {
    
                            } else if(radios[i].id == 'radio-minimal-black') {
                                options.mainClass = 'pswp--minimal--dark';
                                options.barsSize = {top:0,bottom:0};
                                options.captionEl = false;
                                options.fullscreenEl = false;
                                options.shareEl = false;
                                options.bgOpacity = 0.85;
                                options.tapToClose = true;
                                options.tapToToggleControls = false;
                            }
                            break;
                        }
                    }
    
                    if(disableAnimation) {
                        options.showAnimationDuration = 0;
                    }
    
                    // Pass data to PhotoSwipe and initialize it
                    gallery = new PhotoSwipe( pswpElement, PhotoSwipeUI_Default, items, options);
    
                    // see: http://photoswipe.com/documentation/responsive-images.html
                    var realViewportWidth,
                        useLargeImages = false,
                        firstResize = true,
                        imageSrcWillChange;
    
                    gallery.listen('beforeResize', function() {
    
                        var dpiRatio = window.devicePixelRatio ? window.devicePixelRatio : 1;
                        dpiRatio = Math.min(dpiRatio, 2.5);
                        realViewportWidth = gallery.viewportSize.x * dpiRatio;
    
    
                        if(realViewportWidth >= 1200 || (!gallery.likelyTouchDevice && realViewportWidth > 800) || screen.width > 1200 ) {
                            if(!useLargeImages) {
                                useLargeImages = true;
                                imageSrcWillChange = true;
                            }
                            
                        } else {
                            if(useLargeImages) {
                                useLargeImages = false;
                                imageSrcWillChange = true;
                            }
                        }
    
                        if(imageSrcWillChange && !firstResize) {
                            gallery.invalidateCurrItems();
                        }
    
                        if(firstResize) {
                            firstResize = false;
                        }
    
                        imageSrcWillChange = false;
    
                    });
    
                    gallery.listen('gettingData', function(index, item) {
                        if( useLargeImages ) {
                            item.src = item.o.src;
                            item.w = item.o.w;
                            item.h = item.o.h;
                        } else {
                            item.src = item.m.src;
                            item.w = item.m.w;
                            item.h = item.m.h;
                        }
                    });
    
                    gallery.init();
                };
    
                // select all gallery elements
                var galleryElements = document.querySelectorAll( gallerySelector );
                for(var i = 0, l = galleryElements.length; i < l; i++) {
                    galleryElements[i].setAttribute('data-pswp-uid', i+1);
                    galleryElements[i].onclick = onThumbnailsClick;
                }
    
                // Parse URL and open gallery if it contains #&pid=3&gid=1
                var hashData = photoswipeParseHash();
                if(hashData.pid && hashData.gid) {
                    openPhotoSwipe( hashData.pid,  galleryElements[ hashData.gid - 1 ], true, true );
                }
            };

            initPhotoSwipeFromDOM('.'+obj+'');
           
        },
        tool_iframe_pop_up:function tool_iframe_pop_up(obj){
            if(!$('.tool-iframe-pop-up').length>0){
                 let video_pop_up='<div class="tool-iframe-pop-up">\
                                        <div class="tool-iframe-contennt">\
                                                <div class="iframe-wrap">\
                                                <iframe src="" max-width="540" max-height="260" frameborder="1" allowfullscreen>\
                                                </iframe>\
                                                </div>\
                                                <div class="close"><span></span></div>\
                                        </div>\
                                        <div class="video-pop-up-mask"></div>\
                                   <div>';
                $('body').append(video_pop_up);
            }
            $('.tool-iframe-pop-up').find('iframe').attr('src',obj.url);
                 $('.tool-iframe-pop-up').show();
            
            $('.close').click(function(){
                $('.tool-iframe-pop-up').hide();
                $('.tool-iframe-pop-up').find('iframe').attr('src','');
            })
            $('.video-pop-up-mask').click(function(){
                $('.tool-iframe-pop-up').hide();
                $('.tool-iframe-pop-up').find('iframe').attr('src','');
            })
            
        },
        tool_pop_up:function tool_pop_up(obj){
            // 需要传入一点击元素，弹窗内容

            // click_el,close_el,content
            let close_default_el='';
            obj.content.hide();
           
            if(obj.close_el==undefined){
                close_default_el='<div class="close-default"><span></span></div>';
            }
            if($('.tool-pop-up').length==0){
                // 最外遮罩层
                let pop_up_obj='<div class="tool-pop-up" id="">\
                                    <div class="wrap"></div>\
                                    <div class="tool-pop-up-mask"></div>\
                                    '+close_default_el+'\
                                <div>';
                $('body').append(pop_up_obj);
            }
           
          
            obj.click_el.attr('href','javascript:;').click(function(){
          
                $('.tool-pop-up .wrap').empty().append(obj.content.show());
                $('.tool-pop-up').attr('id',obj.el_id).show();
                $('body').css({
                    'overflow':'hidden'
                })
                
            })
           
            if(obj.close_el!=undefined){

                $('.tool-pop-up').find(obj.close_el).on('click',function() {

                    $('.tool-pop-up').hide();
                    $('body').css({
                        'overflow':'inherit'
                    })
                    return false;
                })
                $('body').on('click','.downloads-form__close',function() {

                    $('.tool-pop-up').hide();
                    $('body').css({
                        'overflow':'inherit'
                    })
                    return false;
                })


            }else{
                $('.close-default').click(function(){
                    $('.tool-pop-up').hide();
                    $('body').css({
                        'overflow':'inherit'
                    })
                });
            }
          
           
            $('.tool-pop-up-mask').click(function(){
                $('.tool-pop-up').hide();
                $('body').css({
                    'overflow':'inherit'
                })
            });
           
        },
        init_ox_swiper:function init_ox_swiper() {
            // 关于ox中初始化swiper，需要移除一些ox中渲染出来没用的布局div
          $('.swiper-container').removeClass('ct-div-block').find('.ct-div-block').removeClass('ct-div-block');
        
        },
        go_to_footer:function go_to_footer(){
            $(".top-tool").hide();
            $(window).scroll(function() {
    
                if($(window).scrollTop() > 100) {
                    $(".top-tool").fadeIn(100); 
                } else {
                    $(".top-tool").fadeOut(100);
                }
            });
            $(".go-page-top").on("click", function() {
                $('body,html').animate({
                    scrollTop: 0
                }, 1000);
                return false;
            });
            $('.m-language__title').click(function(){
                $('.m-language').stop().toggleClass('show');
            })
            $('.language-btn').click(function(){
                $('.m-language').stop().toggleClass('show');
            })
            $('.search-btn').click(function(){
                $('.sidebar-search-wrap').stop().toggleClass('show');
            })
            $('.sidebar-search-wrap .close').click(function(){
                $('.sidebar-search-wrap').stop().toggleClass('show');
            })
        },
        reading_bar:function reading_bar(them_color){
            $('body').prepend('<div class="reading-bar"></div>');
                $('.reading-bar').css({
                    "height": 3,
                    "background-color": them_color,
                    "width": 0,
                    "position": "fixed",
                    "left": 0,
                    "top": 0,
                    "z-index":999999,
                    "box-shadow": them_color+ ' 0px 1px 1px'
            })
            let content_offtop = $('body').offset().top;
            let content_height = $('body').innerHeight();
            let viewH =$(window).height();//可见高度
            // let content_offtop = $('.article-content').offset().top;
            // let content_height = $('.article-content').innerHeight();
            $(window).scroll(function () {
                content_height = $('body').innerHeight(); //这高度有时候会因为一些插件的js影响，最好不断的获取下，不然计算会出问题
                
                scrollTop =$(this).scrollTop();//滚动高度
                this.reading_p = Math.round((scrollTop - content_offtop) / content_height * 100);
                
               
                if(Math.round(content_height) <= (viewH+viewH/2) + scrollTop) { //当滚动到底部时，
                    this.reading_p = 100; //确保进度条铺满
                    // console.log('asdasdasd');
                }
                $('.reading-bar').css('width', this.reading_p + '%');
            });
        },
        table_handle:function table_handle(){
                $('table').wrap('<div class="table-wrap"></div>');
                 $('table').each(function() {
                    if($(this).find('td').css('border-style')=="solid"){
                        $(this).parents('.table-wrap').addClass('border-style')
                    }
                });
         },
        form_init:function form_init(){
            // 去除输入时候的表单背景色
            $('form').attr('autocomplete', 'off');
            $('form br').remove();
        },
        url_removal_page:function url_removal_page(url){
           let new_url=url;

           if(new_url.indexOf("page")!=-1){
              new_url=new_url.split("page")[0];
           }
           if(new_url.substr(new_url.length-1,1)=='/'){
              new_url=new_url.substring(0,new_url.length-1)
           }
           return new_url;
        },
        search_keyword:function search_keyword(obj){
                
            var keyword=$(obj).val();
            keyword=$.trim(keyword);
            var search_type=$(obj).attr('search-type');
            if(keyword.indexOf(" ")) {
                keyword=keyword.replace(/\s+/g, "+");
            }
            var search_info={
                keyword:keyword,
                search_type:search_type
            }
            return search_info;
        },
        search_event:function search_event(search_info){
            // 发送到模板url
           
            if($.trim(search_info["keyword"]) !=''){

                // /search/search_
                // console.log(search_info);
                // let search_type = search_info["search_type"]=="news"?"post":search_info["search_type"];
                 
                window.location.href='/search/'+search_info["search_type"]+'_'+search_info["keyword"]; 
            }
        },
        hover_img_transform:function hover_img_transform(state,obj,scale){
            let winWidth = $(window).width();
            if(winWidth >= 1200) {
                if(state=="onMouseEnter"){
                    obj.css({
                        "transform":'scale('+scale+')',
                    });
                }else if(state=="onMouseLeave"){
                    obj.css({
                        
                        "transform":'scale('+scale+')',
                    });
                }
            }
        },
        page_style_repeater_pages_wrap:function page_style_repeater_pages_wrap(){
            let page_obj=$('.oxy-repeater-pages');
            let this_href = window.location.pathname;
            let origin=window.location.origin;
            let post_type= this_href.split('/')[1];
            let end_url='';


            if(page_obj.children().eq(-1).is("span")){
                //如果分页的最后一个元素数span就是最后一页;
               

                page_obj.prepend('<a class="" href="'+origin+"/"+post_type+'/">Home</a>');

            }
            if(page_obj.children().eq(0).is("span")){

                end_url=page_obj.children('a:not(".next")').eq(-1).attr('href');
                page_obj.append('<a class="" href="'+end_url+'">End</a>');

            }
            if($('.next').length>0&&$('.prev').length>0){
                end_url=page_obj.children('a:not(".next")').eq(-1).attr('href');
                
                page_obj.append('<a class="" href="'+end_url+'">End</a>');
                page_obj.prepend('<a class="" href="'+origin+"/"+post_type+'/">Home</a>');
            }
        },
        table_styles_removing:function table_styles_removing(obj){
            obj.removeAttr("style");
            obj.find('table,tbody,td,tr,td').removeAttr("style");
        },
        share_js:function share_js(obj){
            // el,share_arr,url_,title,content
            let share_el=obj.el;//获取需要创建元素的包裹元素
            let share=obj.share_arr;//获取需要分享的元素
            // console.log(window.location.href);
            let share_url= obj.url!=""?obj.url:window.location.href;//判断是否传入分享的url，如果没有传入就用网站本身的url
            let share_title = obj.title!=""?obj.title:document.querySelector("title")["textContent"];//判断是否传入分享的title，如果没有传入就用网站本身的title
            let share_content = obj.content!=""?obj.content:$("meta[name='description']").attr("content");//判断是否传入分享的content，如果没有传入就用网站本身的content
            
           
            function create_share(){
                let share_platform={
                    email: {
                        label: "E-mail",
                        iconSvg: '<svg version="1.1" x="0px" y="0px" viewBox="0 0 32 32" style="fill:#fff"><path d="M16,4.4C9.6,4.4,4.4,9.6,4.4,16S9.6,27.6,16,27.6S27.6,22.4,27.6,16S22.4,4.4,16,4.4z M22.5,11.5L16,18.2l-6.5-6.7L22.5,11.5z M9.1,12.4l3.6,3.7l-3.6,3.6V12.4z M9.5,20.7l3.8-4l2.7,2.7l2.6-2.7l3.9,4H9.5z M22.9,19.7l-3.7-3.6l3.7-3.7V19.7z"/></svg>',
                        shareUrl: 'mailto:{to}?subject='+share_title+'&body='+share_title+" : "+share_url,
                        // shareUrl: "mailto:{to}?subject={text}&body={url}",
                        countUrl: "",
                        labelClass:'email',
                        color:"#000",
                        shareIn: "self"
                    },
            
                    twitter: {
                        label: "Tweet",
                        iconSvg: '<svg viewBox="0 0 32 32" version="1.1" style="fill:#fff"><title id="at-svg-twitter-2">Twitter</title><g><path d="M27.996 10.116c-.81.36-1.68.602-2.592.71a4.526 4.526 0 0 0 1.984-2.496 9.037 9.037 0 0 1-2.866 1.095 4.513 4.513 0 0 0-7.69 4.116 12.81 12.81 0 0 1-9.3-4.715 4.49 4.49 0 0 0-.612 2.27 4.51 4.51 0 0 0 2.008 3.755 4.495 4.495 0 0 1-2.044-.564v.057a4.515 4.515 0 0 0 3.62 4.425 4.52 4.52 0 0 1-2.04.077 4.517 4.517 0 0 0 4.217 3.134 9.055 9.055 0 0 1-5.604 1.93A9.18 9.18 0 0 1 6 23.85a12.773 12.773 0 0 0 6.918 2.027c8.3 0 12.84-6.876 12.84-12.84 0-.195-.005-.39-.014-.583a9.172 9.172 0 0 0 2.252-2.336" fill-rule="evenodd"></path></g></svg>',
                        // shareUrl: "https://twitter.com/share?url={url}&text={text}&via={via}&hashtags={hashtags}",
                        shareUrl: 'https://twitter.com/share?url='+share_url+'&text='+share_title+'&',
                        labelClass:'twitter',
                        color:"#1da1f2",
                        // countUrl: ""
                    },
            
                    facebook: {
                        label: "Facebook",
                        iconSvg: '<svg viewBox="0 0 32 32" version="1.1" style="fill:#fff"><title id="at-svg-facebook-1">Facebook</title><g><path d="M22 5.16c-.406-.054-1.806-.16-3.43-.16-3.4 0-5.733 1.825-5.733 5.17v2.882H9v3.913h3.837V27h4.604V16.965h3.823l.587-3.913h-4.41v-2.5c0-1.123.347-1.903 2.198-1.903H22V5.16z" fill-rule="evenodd"></path></g></svg>',
                        shareUrl: 'https://facebook.com/sharer/sharer.php?u='+share_url+'',
                        labelClass:'facebook',
                        color:"#3B5998",
                        // shareUrl: "https://facebook.com/sharer/sharer.php?u={url}",
                        // countUrl: 'https://graph.facebook.com/?id={'+share_url+'}',
                        // getCount: function(data) {
                        //     return data.share && data.share.share_count || 0;
                        // }
                    },
            
                    linkedin: {
                        label: "linkedin",
                        iconSvg: '<svg viewBox="0 0 32 32" version="1.1" role="img" style="fill:#fff"><title id="at-svg-linkedin-3">LinkedIn</title><g><path d="M26 25.963h-4.185v-6.55c0-1.56-.027-3.57-2.175-3.57-2.18 0-2.51 1.7-2.51 3.46v6.66h-4.182V12.495h4.012v1.84h.058c.558-1.058 1.924-2.174 3.96-2.174 4.24 0 5.022 2.79 5.022 6.417v7.386zM8.23 10.655a2.426 2.426 0 0 1 0-4.855 2.427 2.427 0 0 1 0 4.855zm-2.098 1.84h4.19v13.468h-4.19V12.495z" fill-rule="evenodd"></path></g></svg>',
                        labelClass:'linkedin',
                        color:"#0077b5",
                        shareUrl: 'https://www.linkedin.com/shareArticle?mini=true&url='+share_url+'',
                        // shareUrl: "https://www.linkedin.com/shareArticle?mini=true&url={url}",
                        countUrl: "https://www.linkedin.com/countserv/count/share?format=jsonp&url={url}&callback=?",
                        getCount: function(data) {
                            return data.count;
                        }
                    },
            
                    pinterest: {
                        label: "pinterest",
                       
                        iconSvg: '<svg viewBox="0 0 32 32" version="1.1" role="img"  class="at-icon at-icon-pinterest_share" style="fill:#fff"><title id="at-svg-pinterest_share-4">Pinterest</title><g><path d="M7 13.252c0 1.81.772 4.45 2.895 5.045.074.014.178.04.252.04.49 0 .772-1.27.772-1.63 0-.428-1.174-1.34-1.174-3.123 0-3.705 3.028-6.33 6.947-6.33 3.37 0 5.863 1.782 5.863 5.058 0 2.446-1.054 7.035-4.468 7.035-1.232 0-2.286-.83-2.286-2.018 0-1.742 1.307-3.43 1.307-5.225 0-1.092-.67-1.977-1.916-1.977-1.692 0-2.732 1.77-2.732 3.165 0 .774.104 1.63.476 2.336-.683 2.736-2.08 6.814-2.08 9.633 0 .87.135 1.728.224 2.6l.134.137.207-.07c2.494-3.178 2.405-3.8 3.533-7.96.61 1.077 2.182 1.658 3.43 1.658 5.254 0 7.614-4.77 7.614-9.067C26 7.987 21.755 5 17.094 5 12.017 5 7 8.15 7 13.252z" fill-rule="evenodd"></path></g></svg>',
                        labelClass:'pinterest',

                        shareUrl: 'https://pinterest.com/pin/create/bookmarklet/?media=http://keenhai.com/wp-content/uploads/2022/08/banner.webp&url='+share_url+'&description='+share_title,
                        // shareUrl: "https://pinterest.com/pin/create/bookmarklet/?media={media}&url={url}&description={text}",
                        countUrl: "https://api.pinterest.com/v1/urls/count.json?&url={url}&callback=?",
                        color:"#cb2027",
                        getCount: function(data) {
                            return data.count;
                        }
                    },
            
                  
                    whatsapp: {
                        label: "WhatsApp",
                        labelClass:'whatsapp',
                        logo: "fa fa-whatsapp",
                        iconSvg: '<svg x="0px" y="0px" viewBox="0 0 32 32"  style="fill:#fff" xml:space="preserve"><path d="M16,5.2C10,5.2,5.2,10.1,5.2,16c0,2.3,0.7,4.5,2,6.3l-1,2.9c-0.1,0.2,0,0.4,0.1,0.6C6.6,25.9,6.8,26,7,25.9l3.1-1c4.9,3.3,11.6,2,14.9-2.9S27,10.4,22,7.1C20.2,5.9,18.1,5.2,16,5.2z M22.2,20.4c-0.4,0.8-1.2,1.4-2.1,1.5c-0.6,0.1-1.3,0.2-3.8-0.8c-2.2-1.1-4-2.7-5.4-4.7c-0.7-0.9-1.2-2-1.3-3.2c0-1,0.4-1.9,1.1-2.6c0.3-0.3,0.7-0.4,1.1-0.4h0.4c0.3,0,0.5,0,0.7,0.5c0.2,0.5,0.9,2.1,1,2.3c0.1,0.2,0.1,0.4,0.1,0.6c-0.1,0.2-0.2,0.4-0.4,0.5c-0.1,0.2-0.3,0.3-0.5,0.5c-0.2,0.2-0.3,0.4-0.1,0.7c0.5,0.8,1.1,1.5,1.7,2.1c0.7,0.7,1.6,1.2,2.5,1.6c0.3,0.1,0.6,0.1,0.8-0.1c0.3-0.3,0.6-0.7,0.8-1.1c0.2-0.3,0.5-0.4,0.8-0.2c0.3,0.1,1.8,0.9,2.1,1c0.3,0.2,0.5,0.2,0.6,0.4C22.4,19.4,22.4,19.9,22.2,20.4z"/> </svg>',
                        shareUrl: 'whatsapp://send?text='+share_url+share_title,
                        // shareUrl: "whatsapp://send?text={url} {text}",
                        countUrl: "",
                        color:"#55d5bb",
                        shareIn: "self"
                    },
            
                  
                };
                let create_element="";
                
                $.each(obj.share_arr, function(i) {
                    let platform_item=obj.share_arr[i];
                    let icon=share_platform[platform_item].iconSvg;
                    let icon_class=share_platform[platform_item].labelClass;
                    let share_url=share_platform[platform_item].shareUrl;
                    let icon_color=obj.color!=""?obj.color:share_platform[platform_item].color;
                    let icon_style =obj.style==""?"":";border-radius:50%";
                    create_element+='<a href="'+share_url+'" class="share-link share-'+icon_class+'" style="background-color:'+icon_color+' '+icon_style+'">'+icon+'</a>';
                });
                return '<div class="share-el-wrap '+obj.style+'">'+create_element+'<div/>';
            }
           
            share_el.append(create_share());
           
        },
        pages_add_el_js :function pages_add_el_js(){

           
           function add_el(){
             // 创建对象
             $('.oxy-repeater-pages-wrap a.prev').text('<')
             $('.oxy-repeater-pages-wrap a.next').text('>')
             let el='<div class="page-go-el">\
                         <p>Skip to page</p>\
                         <div class="page-go-tool">\
                             <input text="0" value="" aria-label="go page"><span>GO</span>\
                         </div>\
                     </div>';
             $('.oxy-repeater-pages').append(el);
 
 
             if($('.oxy-repeater-pages-wrap').parents('.oxy-dynamic-list').length>0){
                 $('.oxy-repeater-pages-wrap').parents('.oxy-dynamic-list').after($('.oxy-repeater-pages-wrap'))
             }
 
           }

           function to_url(){
                let url = window.location.pathname;
                let url_page_prefix = url.split("/");
                let prefix='';
                let go_url='';
                /*判断数组的第三个值是否是page和''如果是，那么就是在总的频道页面
                /product/            ['', 'product', '']
                /product/page/2/     ['', 'product', 'page', '2', '']
                */
                prefix = !(url_page_prefix[3]=="" || url_page_prefix[3]=="page") ? url_page_prefix[1] : url_page_prefix[1]+'/'+url_page_prefix[2];
                go_url = "/"+prefix+'/';
                return go_url+'page/'+$('.page-go-tool input').val();
           }

           return {
            add_el:add_el,
            to_url:to_url,
           }


        }

        
     })
    
})(jQuery)