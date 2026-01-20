(function ($) {



    let share_arr = ["twitter", "facebook", "linkedin", 'whatsapp', "email"];
    const m_pc_node = 943;


    if ($('.oxy-dynamic-list').children().length == 0) $('.oxy-dynamic-list').append('<h3>No data</h3>');


    $('.youtube-video-container').click(function () {
        // youtube 懒加载使用
        $(this).find('.youtube-video__img').hide();
        $(this).find('.youtube-video__icon').hide();
        $(this).find('.youtube-video__wrap').append('<iframe src="' + $(this).find('.youtube-video__img').attr('iframe-src') + '" class="youtube-video__iframe"></iframe>');
    })



    function hover_img_transform(state, obj) {
        let winWidth = $(window).width();
        if (winWidth >= 1200) {
            if (state == "onMouseEnter") {
                obj.css({
                    "transform": "scale(1.05)",
                });
            } else if (state == "onMouseLeave") {
                obj.css({
                    "transform": "scale(1)",
                });
            }
        }
    }


    function breadcrumb_swiper() {

        var swiper = new Swiper(".t-p-breadcrumb.swiper-container", {

            slidesPerView: 'auto',



        });
    }

    function navigation_js() {
        let this_href = window.location.href;
        let this_pathname = window.location.pathname;
        // let this_origin=window.location.origin;
        // let products_menu_info_arr= menu_products_info_js;


        // 

        $('.menu > ul > li:has( > ul)').addClass('sub-open');
        $('.menu > ul > li > ul:not(:has(ul))').addClass('normal-sub');
        $(".menu > ul > li").hover(function (e) {
            if ($(window).width() > m_pc_node) {
                $(this).children("ul").stop(true, false).fadeIn(150);
                var li_length = $(this).children("ul").children("li").length;
                var ul_length = $(this).children("ul").length;
                if (ul_length > 0) {
                    $(this).addClass("show_son");
                }

                e.preventDefault();
            }
        }, function () {
            if ($(window).width() > m_pc_node) {
                $(this).children("ul").stop(true, false).fadeOut(150);
                $(this).removeClass("show_son");
            }
        });
        let box = document.getElementById("box");
        window.addEventListener("wheel", function (e) {
            let evt = e || window.event;
            // evt.preventDefault();
            if (evt.deltaY > 0 && $(window).width() > m_pc_node) {
                // console.info("向下滚动");
                $(".menu > ul > li").children("ul").stop(true, false).fadeOut(150);
                $(".menu > ul > li").removeClass("show_son");
                $('.nav-search-wrap').hide();
            } else {
                // console.info("向上滚动");
            }
            // console.info( evt.type, evt.deltaX,evt.deltaY,evt.deltaZ );
        }, {
            // passive: false 
        });


        $(".menu > ul > li").click(function (e) {
            if ($(window).width() <= m_pc_node) {
                // 如果点击的是 .sanji-indicator 或它的子元素，就跳过这个逻辑
                if ($(e.target).closest('.sanji-indicator').length > 0) {
                    return;
                }
        
                var has_child = $(this).children('ul').length;
        
                if (has_child > 0) {
                    if ($(this).hasClass("sub-close")) {
                        $(this).removeClass("sub-close").addClass("sub-open");
                    } else {
                        $(this).removeClass("sub-open").addClass("sub-close");
                    }
                }
        
                $(this).children("ul").fadeToggle(150);
            }
        });
        
        $(".menu-mobile").click(function (e) {
            if ($(this).hasClass("menu-close")) {
                $(this).removeClass("menu-close");

                $(this).find('button.menu-navbar-toggle').removeClass('collapsed')
                $(this).addClass("menu-open");
            } else {
                $(this).removeClass("menu-open");
                $(this).addClass("menu-close");
                $(this).find('button.menu-navbar-toggle').addClass('collapsed')

            }
            $(".menu > ul").toggleClass('show-on-mobile');
            e.preventDefault();
        });

        $('.nav-search>span').click(function () {
            $(this).siblings('.nav-search-wrap').fadeToggle(150);

        })

        $('.nav-terms-list li').hover(function () {
            let index = $(this).index();
            $('.nav-terms-list li').eq(index).addClass('cur').siblings().removeClass('cur');
            $('.menu .nav-post-list ul').eq(index).addClass('cur').siblings().removeClass('cur');
        }, function () {

        })


        // 语言选择框
        $('.menu_language-default-link').attr('href', $('.menu_language-default-link').attr('default__language'));
        $.tool_pop_up({
            click_el: $('.language'),
            close_el: $('.language-list i'),
            content: $('.language-list')
        })

        $('.menu a[href="' + this_href + '"]').addClass('cur').parents('li.top').children('a').addClass('cur'); //添加导航的标识位
        $('.menu a[href="' + this_href + '"]').parents('li.top').children('span').addClass('cur'); //添加导航的标识位

    }

    function search_js() {
        $('.search-tool svg').click(function () {

            $.search_event($.search_keyword($(this).siblings('input')))
        })
        $(document).bind('keyup', function (e) {

            if (event.keyCode == 13 && $('.search-tool input').is(':focus')) {

                if (route_tree['page_name'] == 'search-pages') {
                    $.search_event($.search_keyword($('.search-tool input').eq(0)))

                } else {
                    // console.log($.search_keyword($('.search-tool input')))
                    $.search_event($.search_keyword($('.search-tool input')))
                }
            }
            if (event.keyCode == 13 && $('.search-tool-m input').is(':focus')) {

                if (route_tree['page_name'] == 'search-pages') {
                    $.search_event($.search_keyword($('.search-tool-m input').eq(0)))

                } else {
                    // console.log($.search_keyword($('.search-tool input')))
                    $.search_event($.search_keyword($('.search-tool-m input')))
                }
            }


        })

    }



    function pages_add_js() {
        $.pages_add_el_js().add_el();
        $('.page-go-tool span').click(function () {
            // console.log($.pages_add_el_js().to_url());
            window.location.href = $.pages_add_el_js().to_url();

        })
        $(document).bind('keyup', function (e) {

            if (event.keyCode == 13 && $('.page-go-tool input').is(':focus')) {
                window.location.href = $.pages_add_el_js().to_url();

            }
        })

    }


    function cat_swiper() {
        if ($('.product-cat-list').length > 0) {
            let index = $('.product-cat-list').find('.cur').index();

            var swiper = new Swiper(".product-cat-list.swiper-container", {

                slidesPerView: 'auto',
                spaceBetween: 10,
                initialSlide: index, //默认第二个

            });

        }
    }

// 缩略图js123123
    function gallary_swiper(obj) {
        //相册组件
        let thumbnail = obj.thumbnail_el;
        let big_el = obj.big_el;
        let thumbnail_swiper = thumbnail.find('.swiper-container').get(0);
        let big_swiper = big_el.find('.swiper-container').get(0);
        let slide_next_btn = obj.slide_next_btn;
        let slide_prev_btn = obj.slide_prev_btn;
        // console.log(thumbnail.find('.swiper-container'));
        // console.log(big_el.find('.swiper-container'));

        var thumbs_gallary = new Swiper(thumbnail_swiper, {
            loop: true,
            observer: true, //修改swiper自己或子元素时，自动初始化swiper  
            observeParents: true, //修改swiper的父元素时，自动初始化swiper  
            slidesPerView: 4,
            direction: "vertical",
            spaceBetween: 6,
        });
        var gallery_swiper = new Swiper(big_swiper, {
            loop: true,
            thumbs: {
                swiper: thumbs_gallary,
            },
            spaceBetween: 15,
            slidesPerView: 1,
            pagination: {
                el: big_el.find('.swiper-pagination').get(0),
                clickable: true,
            },
        });

        slide_next_btn.click(function () {
            thumbs_gallary.slideNext();
            gallery_swiper.slideNext();
        })
        slide_prev_btn.click(function () {
            thumbs_gallary.slidePrev();
            gallery_swiper.slidePrev();

        })



    }
    //    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    //      var mySwiper = new Swiper('.swiper-container', {
    //        scrollbar: {
    //          el: '.swiper-scrollbar',
    //        },
    //        slidesPerView: 'auto',
    //        spaceBetween: 30,
    //        grabCursor: true,
    //        mousewheel: true,
    //      });

    search_js();
    // 公用js 
    breadcrumb_swiper();

    // scrollreveal_init();
    navigation_js();
    // nav_search();

    $.form_init();
    $.table_handle();
    pages_add_js();

    $.reading_bar("var(--main-color-1)");
    $.go_to_footer();
    $.OxyPagesHideHandle(["index-news-list"]);

    cat_swiper();


    // 公用js

    // if (!(/msie [6|7|8|9]/i.test(navigator.userAgent))){

    // 	(function(){
    // 		window.scrollReveal = new scrollReveal({
    // 		  //  reset: false

    // 		});

    // 	})();
    // };


    //所有单页页面的js
    $.init_ox_swiper();

    if (route_tree['page_name'] == "contact-us") {
        document.addEventListener("DOMContentLoaded", function () {
            const dropdown = document.querySelector(".custom-country-dropdown");
            const selected = dropdown.querySelector(".selected");
            const options = dropdown.querySelectorAll(".options li");
            const hiddenInput = document.getElementById("your-country-field");
        
            // 切换展开/收起
            selected.addEventListener("click", function () {
              dropdown.classList.toggle("open");
            });
        
            // 点击选项 -> 设置值 -> 收起
            options.forEach(option => {
              option.addEventListener("click", function () {
                const value = this.getAttribute("data-value");
                selected.textContent = value;
                hiddenInput.value = value;
                dropdown.classList.remove("open");
              });
            });
        
            // 点击外部收起
            document.addEventListener("click", function (e) {
              if (!dropdown.contains(e.target)) {
                dropdown.classList.remove("open");
              }
            });
          });
        document.addEventListener("DOMContentLoaded", function () {
            const dropdown = document.querySelector(".custom-continent-dropdown");
            const selected = dropdown.querySelector(".selected");
            const options = dropdown.querySelectorAll(".options li");
            const hiddenInput = document.getElementById("your-continent-field");
        
            // 切换展开/收起
            selected.addEventListener("click", function () {
              dropdown.classList.toggle("open");
            });
        
            // 点击选项 -> 设置值 -> 收起
            options.forEach(option => {
              option.addEventListener("click", function () {
                const value = this.getAttribute("data-value");
                selected.textContent = value;
                hiddenInput.value = value;
                dropdown.classList.remove("open");
              });
            });
        
            // 点击外部收起
            document.addEventListener("click", function (e) {
              if (!dropdown.contains(e.target)) {
                dropdown.classList.remove("open");
              }
            });
          });
    }


    if (route_tree['page_name'] == "home-page") {
        function index_banner_swiper() {
            $('.banner__swiper-container.swiper-container').append('<div class="banner__scrollbar swiper-scrollbar"></div>\
                                                    <div class="banner__swiper-button-next"></div>\
                                                    <div class="banner__swiper-button-prev"></div>');
            var index_banner_swiper = new Swiper('.banner__swiper-container.swiper-container', {
                observer: true, //修改swiper自己或子元素时，自动初始化swiper  
                observeParents: true, //修改swiper的父元素时，自动初始化swiper  
                autoplay: true, //等同于以下设置
                loop: true,
                speed: 400,
                slidesPerView: 1,
                spaceBetween: 30,
                effect: "fade",
                scrollbar: {
                    el: ".banner__swiper-container .swiper-scrollbar",
                    hide: true,
                },
                navigation: {
                    nextEl: '.banner__swiper-button-next',
                    prevEl: '.banner__swiper-button-prev'
                },
            });
        }

        function index_comments_swiper() {

            $('.comments__swiper.swiper-container').append('<div class="swiper-pagination"></div>');

            var comments_swiper = new Swiper('.comments__swiper.swiper-container', {
                slidesPerView: 1,
                pagination: {
                    el: '.comments__swiper .swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.comments__swiper-button.swiper-button-next',
                    prevEl: '.comments__swiper-button.swiper-button-prev'
                },
            });

        }

jQuery(function ($) {

        var $wrap = $('.about_down');
        if (!$wrap.length) return;

        // 初始化：全部收起
        $wrap.find('.about_down_text').hide();
        $wrap.find('.about_down_iten').removeClass('cur');

        // 默认展开第一个
        var $first = $wrap.find('.about_down_iten').first();
        $first.addClass('cur');
        $first.find('.about_down_text').stop(true, true).slideDown(200);

        // 点击切换（事件委托，氧气 builder 动态渲染也能用）
        $(document).on('click', '.about_down .about_down_iten', function (e) {
            e.preventDefault();

            var $item = $(this);
            var $text = $item.find('.about_down_text').first();

            // 如果没找到内容，说明你没给 about_down_text 这个类
            if (!$text.length) {
                console.warn('No .about_down_text found inside this .about_down_iten', this);
                return;
            }

            // 手风琴：关闭其它
            $wrap.find('.about_down_iten.cur').not($item).removeClass('cur');
            $wrap.find('.about_down_text:visible').not($text).stop(true, true).slideUp(200);

            // toggle 当前
            if ($item.hasClass('cur')) {
                $item.removeClass('cur');
                $text.stop(true, true).slideUp(200);
            } else {
                $item.addClass('cur');
                $text.stop(true, true).slideDown(200);
            }
        });

    });
        function index_products_swiper() {
            var swiper = new Swiper(".products-terms__swiper.swiper-container", {
                scrollbar: {
                    el: ".products-terms__swiper-scrollbar",
                    hide: true,
                    dragSize: 80,
                },
                // 适配各种屏幕大小
                breakpoints: {


                    1080: {
                        slidesPerView: 3.6,
                        spaceBetween: 60
                    },

                    468: {
                        slidesPerView: 2,
                        spaceBetween: 40
                    },
                    380: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },

                }

            });

        }

        function professional_team_swiper() {
            $('.professional-team__swiper-container').append('<div class="swiper-scrollbar professional-team__swiper-scrollbar"></div>')
            var swiper = new Swiper(".professional-team__swiper-container.swiper-container", {
                scrollbar: {
                    el: ".professional-team__swiper-scrollbar",
                    hide: true,
                    dragSize: 80,
                }
            });
        }
        function banner_swiper() {
            // $('.banner-swiper-container').append('<div class="swiper-scrollbar banner__swiper-scrollbar"></div>')
            var swiper = new Swiper(".banner-swiper-container.swiper-container", {
                navigation: {
                    nextEl: ".factorylines__next",
                    prevEl: ".factorylines__prev",
                  },
                effect: "fade",
                autoplay: {
                    delay: 4000, // 滚动延迟时间，单位为毫秒
                  },
            });
        }
        function factorylines__swiper() {
            var swiper = new Swiper(".factorylines__swiper.swiper-container", {
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                  },
            });
        }
        function product__trem_swiper() {
            // $('.banner-swiper-container').append('<div class="swiper-scrollbar banner__swiper-scrollbar"></div>')
            var swiper = new Swiper(".product__trem_swiper.swiper-container", {
                // scrollbar: {
                //     el: ".banner__swiper-scrollbar",
                //     hide: true,
                //     dragSize: 80,
                // },
                navigation: {
                    nextEl: ".factorylines1__prev",
                    prevEl: ".factorylines1__next",
                },
                pagination: {
                    el: ".projects-rand__swiper-pagination",
                    clickable: true,
                },
                effect: "fade",
                autoplay: {
                    delay: 4000, // 滚动延迟时间，单位为毫秒
                },
            });
        }
        function products_top_list() {
            var swiper = new Swiper(".products_top_list.swiper-container", {
                navigation: {
                    nextEl: ".factorylines2__next",
                    prevEl: ".factorylines2__prev",
                },
                pagination: {
                    el: ".projects-rand__swiper-pagination1",
                    clickable: true,
                },
                autoplay: {
                    delay: 4000, // 滚动延迟时间，单位为毫秒
                },
                effect: "flip",
                grabCursor: true,
            });
        }
        function gallery_swiper() {
            var swiper = new Swiper(".gallery_swiper.swiper-container", {
                // 适配各种屏幕大小
                speed: 1000,
                autoplay: {
                    delay: 4000, // 滚动延迟时间，单位为毫秒
                },
                navigation: {
                    nextEl: ".factorylines3__next",
                    prevEl: ".factorylines3__prev",
                },
                pagination: {
                    el: ".projects-rand__swiper-pagination2",
                    clickable: true,
                },
                breakpoints: {
                    1080: {
                        slidesPerView: 4,
                        spaceBetween: 0
                    },
                    468: {
                        slidesPerView: 2,
                        spaceBetween: 0
                    },
                    280: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },
                }
            });
            
        }
        function social_media_swiper() {
            var swiper = new Swiper(".slide-media__swiper-container.swiper-container", {
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                  },
                  speed: 1000,
                autoplay: {
                    delay: 4000, // 滚动延迟时间，单位为毫秒
                },
            });
        }
        function Certification_swiper() {
            var swiper = new Swiper(".Certification_swiper.swiper-container", {
                navigation: {
                    nextEl: ".Certification_next",
                    prevEl: ".Certification_prev",
                  },
                  breakpoints: {
                    1080: {
                        slidesPerView: 4,
                        spaceBetween: 16
                    },
                    468: {
                        slidesPerView: 2,
                        spaceBetween: 10
                    },
                    280: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },
                },
                speed: 1000,
                autoplay: {
                    delay: 4000, // 滚动延迟时间，单位为毫秒
                },
            });
        }
        function professional_team_swiper() {
            var swiper = new Swiper(".professional-team__swiper-container.swiper-container", {
                pagination: {
                    el: ".strength__swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".Testimonials_next",
                    prevEl: ".Testimonials_prev",
                  },
                  autoplay: {
                    delay: 3000, // 滚动延迟时间，单位为毫秒
                  },
                  speed:1000,
            });

        }
        function order_h3() {
            var swiper = new Swiper(".order_swiper.swiper-container", {
                navigation: {
                    nextEl: ".general_next",
                    prevEl: ".general_prev",
                  },
                  autoplay: {
                    delay: 3000, // 滚动延迟时间，单位为毫秒
                  },
                  speed:1000,
                  spaceBetween:100
            });

        }
        $('.order_h3').each(function (index) {
  if ($(this).find('.order-num').length) return;

  var num = index + 1;
  var text = num < 10 ? '0' + num : num;

  $(this).prepend('<span class="order-num">' + text + '</span>');
});
        function quality_swiper() {
  var $el = document.querySelector(".quality_swiper.swiper-container");
  if (!$el) return;

  var wrapper = $el.querySelector(".swiper-wrapper");
  if (!wrapper) return;

  // ====== 关键：图片太少时，复制 slide 补齐到安全数量 ======
  var slides = Array.from(wrapper.children).filter(function (n) {
    return n.classList.contains("swiper-slide");
  });

  var originalCount = slides.length;

  // 你希望一屏显示多少“间距后的logo”，这里作为参考下限
  // 如果你坚持 slidesPerView:12，这里至少补到 24 更稳
  var minSlides = 24;

  // 如果你用 slidesPerView:'auto'，可以用更保守的阈值：
  // var minSlides = 16;

  if (originalCount > 0 && originalCount < minSlides) {
    var i = 0;
    while (wrapper.querySelectorAll(".swiper-slide").length < minSlides) {
      var clone = slides[i % originalCount].cloneNode(true);
      clone.setAttribute("aria-hidden", "true");
      wrapper.appendChild(clone);
      i++;
      // 防止极端死循环
      if (i > 200) break;
    }
  }

  // ====== 初始化 Swiper ======
  var swiper = new Swiper(".quality_swiper.swiper-container", {
    loop: true,

    // 推荐：logo 条用 auto，更适配不同 logo 宽度
    breakpoints: {
                    1080: {
                        slidesPerView: 12,
                        spaceBetween: 50
                    },
                    268: {
                        slidesPerView: 6,
                        spaceBetween: 10
                    }
                },

    speed: 2000,                 // 越大越慢越丝滑（建议 6000~12000）
    allowTouchMove: true,

    freeMode: {
      enabled: true,
      momentum: false,
    },

    autoplay: {
      delay: 0,
      disableOnInteraction: false,
      pauseOnMouseEnter: true,
    },

    // 让 loop 逻辑更稳（不同版本有用）
    loopAdditionalSlides: 10,
    watchSlidesProgress: true,
  });

  // 图片加载后再更新一次，避免宽度未计算导致的跳动
  swiper.update();
}
        function index_cases_swiper() {
            var swiper = new Swiper(".index-cases-swiper.swiper-container", {
                pagination: {
                    el: ".strength__swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".general_next",
                    prevEl: ".general_prev",
                  },
                  autoplay: {
                    delay: 3000, // 滚动延迟时间，单位为毫秒
                  },
                  speed:1000,
                  breakpoints: {
                    1080: {
                        slidesPerView: 3,
                        spaceBetween: 16
                    },
                    468: {
                        slidesPerView: 2,
                        spaceBetween: 10
                    },
                    280: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },
                },
            });

        }
        index_cases_swiper()
        order_h3()
        quality_swiper()
        professional_team_swiper();
        Certification_swiper();
        gallery_swiper();
        products_top_list();
        product__trem_swiper();
        index_banner_swiper();
        index_comments_swiper();
        index_products_swiper();
        professional_team_swiper();
        social_media_swiper();
        banner_swiper();
        factorylines__swiper();
    }
    if (route_tree['page_name'] == "about-us") {

        function factorylines__swiper() {
            var swiper = new Swiper(".factorylines__swiper.swiper-container", {
                loop: true,
                autoplay: true,
                autoplayDisableOnInteraction: true,
                autoplayHoverPause: true,
                navigation: {
                    nextEl: ".factorylines__next",
                    prevEl: ".factorylines__prev",
                  },
                  breakpoints: {
                    1080: {
                        slidesPerView: 3,
                        spaceBetween: 20
                    },

                    768: {
                        slidesPerView: 2,
                        spaceBetween: 20
                    },
                    480: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },

                }
            });
        }
        function Production_swiper() {
            var swiper = new Swiper(".Production_swiper.swiper-container", {
                breakpoints: {
                    1080: {
                        slidesPerView: 3,
                        spaceBetween: 32
                    },
                    468: {
                        slidesPerView: 2,
                        spaceBetween: 15
                    },
                    280: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },
                },
                navigation: {
                    nextEl: ".Production_next",
                    prevEl: ".Production_prev",
                  },
                  autoplay: {
                    delay: 3000, // 滚动延迟时间，单位为毫秒
                  },
                  speed:1000
            });

        }
        function Workshop_swiper() {
            var swiper = new Swiper(".Workshop_swiper.swiper-container", {
                breakpoints: {
                    1080: {
                        slidesPerView: 3,
                        spaceBetween: 12
                    },
                    468: {
                        slidesPerView: 2,
                        spaceBetween: 8
                    },
                    280: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },
                },
                navigation: {
                    nextEl: ".Workshop_next",
                    prevEl: ".Workshop_prev",
                  },
                  autoplay: {
                    delay: 3000, // 滚动延迟时间，单位为毫秒
                  },
                  speed:1000
            });

        }
        function Certification_swiper() {
            var swiper = new Swiper(".Certification_swiper.swiper-container", {
                navigation: {
                    nextEl: ".Certification_next",
                    prevEl: ".Certification_prev",
                  },
                  breakpoints: {
                    1080: {
                        slidesPerView: 4,
                        spaceBetween: 16
                    },
                    468: {
                        slidesPerView: 2,
                        spaceBetween: 10
                    },
                    280: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },
                },
                speed: 1000,
                autoplay: {
                    delay: 4000, // 滚动延迟时间，单位为毫秒
                },
            });
        }
        // 轮播图
        Certification_swiper();
        Workshop_swiper();
        Production_swiper();
        factorylines__swiper()
    }
    if (route_tree['posts_type'] == "products") {
        function type_products_swiper() {
            var swiper = new Swiper(".type_products_swiper.swiper-container", {
                // 适配各种屏幕大小
                breakpoints: {
                    1080: {
                        slidesPerView: 6,
                        spaceBetween: 60
                    },

                    768: {
                        slidesPerView: 4,
                        spaceBetween: 40
                    },
                    480: {
                        slidesPerView: 2,
                        spaceBetween: 20
                    },

                }

            });

        }
        function products_category_terms() {
            var swiper = new Swiper(".category-terms.swiper-container", {

                slidesPerView:'auto',

            });

        }
        function product_swiper_img() {
            // $('.banner-swiper-container').append('<div class="swiper-scrollbar banner__swiper-scrollbar"></div>')
            var swiper = new Swiper(".product_swiper_img.swiper-container", {
                // scrollbar: {
                //     el: ".banner__swiper-scrollbar",
                //     hide: true,
                //     dragSize: 80,
                // },
                navigation: {
                    nextEl: ".factorylines1__prev",
                    prevEl: ".factorylines1__next",
                },
                pagination: {
                    el: ".projects-rand__swiper-pagination",
                    clickable: true,
                },
                effect: "fade",
                autoplay: {
                    delay: 4000, // 滚动延迟时间，单位为毫秒
                },
            });
        }
        type_products_swiper();
        products_category_terms();
        product_swiper_img();
    }

    if (route_tree['page_id'] == '148') {
        //    关于我们页面
        function factory() {



            $('.factory-album__swiper-container').append('<div class="factory-album__swiper-pagination swiper-pagination"></div>');

            $('.factory-album__swiper-container img').addClass('factory-album__img').wrap('<div class="swiper-slide factory-album__swiper-slide"><div class="factory-album__img-wrap"></div></div>');

            var factory_album_swiper = new Swiper('.factory-album__swiper-container.swiper-container', {
                observer: true, //修改swiper自己或子元素时，自动初始化swiper  
                observeParents: true, //修改swiper的父元素时，自动初始化swiper  
                autoplay: true, //等同于以下设置
                loop: true,
                speed: 400,
                pagination: {
                    el: ".factory-album__swiper-pagination",
                    clickable: true,
                },
                breakpoints: {


                    1080: {
                        slidesPerView: 4,
                        spaceBetween: 60
                    },

                    768: {
                        slidesPerView: 2,
                        spaceBetween: 40
                    },
                    480: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },

                }
            });
        }
        factory();


    }

    if (route_tree['posts_type'] == "faqs" || route_tree['page_id'] == "190") {

        // if(route_tree['page_id']!="609"){
        //     $('.faq-item:first-child').addClass('cur').find('.faq-item-content').show();
        //     $('.faq-item:not(:first-child)').find('.faq-item-content').hide();
        // }

        $('.faqs-list').after($('.faqs-list .oxy-repeater-pages-wrap'));
        $('.faqs-list__item:first-child').addClass('cur');
        $('.faqs-list__item:not(:first-child)').find('.faqs-list__item-content').hide();
        $('.faqs-list__item-title').click(function () {
            let this_parents = $(this).parents('.faqs-list__item');

            this_parents.stop().toggleClass('cur');
            if (this_parents.hasClass("cur")) {
                this_parents.find('.faqs-list__item-content').stop().slideDown();

            } else {
                this_parents.find('.faqs-list__item-content').stop().slideUp();


            }

        })

    }




    if (route_tree['page_id'] == "190") {
        // 搜索页面
        var index_banner_swiper = new Swiper('.search-taxonomies-swiper.swiper-container', {
            observer: true, //修改swiper自己或子元素时，自动初始化swiper  
            observeParents: true, //修改swiper的父元素时，自动初始化swiper  
            slidesPerView: 'auto',


        });
    }





    if (route_tree['posts_type'] == "news_details") {

        $.autoc_js({
            el: $('.news-detail-content .ct-inner-content'),
            append_el: $('.blog-detail-autoc-wrap'),
            title: $('.news-detail-content h1'),
            them_color: "#000",
            not_label: 'h1',
            is_mobile_open: true,

        });

        // $.share_js({
        //     el: $(".news-detail-share-js"),
        //     style: "circle",
        //     color: "#fffff",
        //     share_arr: share_arr,
        //     url: "",
        //     title: $('.news-detail-content h1').text(),
        //     content: "",
        // });

        $(document).bind('keyup', function (e) {

            if (event.keyCode == 13 && $('.search-tool input').is(':focus')) {

                if ($(window).width() > m_pc_node) {
                    $.search_event($.search_keyword($('.search-tool input').eq(0)))

                } else {
                    $.search_event($.search_keyword($('.search-tool input').eq(1)))
                }
            }


        })




    }


    if (route_tree['posts_type'] == "products" || route_tree['posts_type'] == "products_details") {

        function products_rand_list_swiper() {


            var products_rand_list = new Swiper('.products-rand-list .swiper-container', {
                // loop:true,  
                // slidesPerView: 3,
                // spaceBetween: 30,
                // pagination: {
                //     el: ".products-rand-list .swiper-pagination",
                //     clickable: true,
                // },
                // swiper-scorllbar
                scrollbar: {
                    el: ".swiper-scrollbar.scrollbar_win",
                    hide: true,
                    debugger:80
                  },
                breakpoints: {


                    1080: {
                        slidesPerView: 4,
                        spaceBetween: 30
                    },

                    768: {
                        slidesPerView: 3,
                        spaceBetween: 20
                    },
                    480: {
                        slidesPerView: 2,
                        spaceBetween: 20
                    },

                },
            });
        }


        function filter() {
            $('.sidebar-cat__top-title-click-js').click(function () {
                $('.sidebar-cat__cat-wrap').stop().toggleClass('show')
            })
            $('.sidebar-cat__close').click(function () {
                $('.sidebar-cat__cat-wrap').stop().toggleClass('show')
            })

        }


        function cat_sidebar_js() {
            const m_pc_node = 1024;
            $('.products-title-js').click(function () {


                if ($(window).width() < m_pc_node) {
                    $('.product-list-cat-content').stop().slideToggle();
                }
            })
            $('.m-close-js').click(function () {
                if ($(window).width() < m_pc_node) {
                    $('.product-list-cat-content').stop().slideToggle();
                }
            })
        }

        products_rand_list_swiper();
        cat_sidebar_js();
        filter();
        gallary_swiper({
            thumbnail_el: $('.gallary-style-1__thumbnail-wrap'),
            big_el: $('.gallary-style-1__big-wrap'),
            style: 'thumbnail-left',
            slide_next_btn: $('.button-prev.gallary-button'),
            slide_prev_btn: $('.button-next.gallary-button'),
        });

        $.share_js({
            el: $(".products-detail-tool-share-as"),
            style: "circular",
            color: "#000",
            share_arr: share_arr,
            url: "",
            title: $('.products-detail__top-right h1 span').text(),
            content: "",
        });


    }

    if (route_tree['posts_type'] == "videos" || route_tree['page_id'] == "190") {
        $('.videos-list__img-wrap').click(function () {
            $.tool_iframe_pop_up({
                // （标记）这里调用不了
                url: $(this).attr('video-address'),
            })
        })
        // 循环视频社媒分享，填类名
        $('.videos-list__item').each(function(){
            $.share_js({
                el: $(this).find('.videos-list__share-as-js'),
                style: "circular",
                color: "#000",
                share_arr: share_arr,
                url: "",
                title: $(this).find('.videos-list__title').text(),
                content: "",
            });
        })
    }



    if (route_tree['posts_type'] == "applications_details") {

        function applications_rand__swiper_container() {
            var projects_rand_list_swiper = new Swiper('.applications-rand__swiper-container.swiper-container', {
                observer: true, //修改swiper自己或子元素时，自动初始化swiper  
                observeParents: true, //修改swiper的父元素时，自动初始化swiper  
                autoplay: true, //等同于以下设置
                loop: true,
                speed: 400,
                breakpoints: {
                    1080: {
                        slidesPerView: 4,
                        spaceBetween: 20
                    },

                    768: {
                        slidesPerView: 2,
                        spaceBetween: 10
                    },
                    480: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },

                }

            });

        }
        function applications_rand__swiper_container1() {
            var projects_rand_list_swiper = new Swiper('.applications-rand__swiper-container1.swiper-container', {
                observer: true, //修改swiper自己或子元素时，自动初始化swiper  
                observeParents: true, //修改swiper的父元素时，自动初始化swiper  
                autoplay: true, //等同于以下设置
                loop: true,
                speed: 400,
                breakpoints: {
                    1080: {
                        slidesPerView: 3,
                        spaceBetween: 26
                    },

                    768: {
                        slidesPerView: 2,
                        spaceBetween: 10
                    },
                    480: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },

                },
                navigation: {
                    nextEl: ".factorylines1__prev",
                    prevEl: ".factorylines1__next",
                },
                pagination: {
                    el: ".projects-rand__swiper-pagination1",
                    clickable: true,
                },
            });

        }
        $.share_js({
            el: $(".projects-detail-tool-share-as"),
            style: "circular",
            color: "#014a49",
            share_arr: share_arr,
            url: "",
            title: $('.projects-detail-top-right-title h1 span').text(),
            content: "",
        });
        applications_rand__swiper_container();
        applications_rand__swiper_container1();
        
    }




    if (route_tree['posts_type'] == "products_details" || route_tree['posts_type'] == "news_details" || route_tree['posts_type'] == "videos_details"|| route_tree['posts_type'] == "applications_details") {
        let pswp_item = [];
        $.share_js({
            el: $(".news-detail-share-js"),
            style: "circle",
            color: "#014a49",
            share_arr: share_arr,
            url: "",
            title: $('.news-detail-content h1').text(),
            content: "",
        });
        $('.ct-inner-content img').click(function () {
            if ($(window).width() <= m_pc_node) {
                $.them_photo_swipe([{
                    src: $(this).attr('data-src') != undefined ? $(this).attr('data-src') : $(this).attr('src'),
                    title: $(this).attr('alt'),
                    w: $(this)[0].naturalWidth,
                    h: $(this)[0].naturalHeight,

                }], $(this).index());
            }


        })



    }
    $(document).on('click', '.closes', function() {  
        $('.tool-pop-up').hide();  
        $('body').css({  
            'overflow': 'inherit'  
        });  
    });

    

    // 缩略轮播图js
    document.addEventListener("DOMContentLoaded", function () {
        const images = document.querySelectorAll("img.my-gallery");
        const groupMap = new Map();
    
        // 把图片按父级分组
        images.forEach((img) => {
          const parent = img.parentElement;
    
          if (!groupMap.has(parent)) {
            groupMap.set(parent, []);
          }
    
          groupMap.get(parent).push(img);
        });
    
        // 给每组图片分别绑定 Fancybox
        groupMap.forEach((groupImages, parent) => {
          const groupItems = groupImages.map((img) => ({
            src: img.getAttribute("src"),
            type: "image",
            caption: img.getAttribute("alt") || "",
          }));
    
          groupImages.forEach((img, index) => {
            img.addEventListener("click", function () {
              Fancybox.show(groupItems, {
                startIndex: index,
                loop: true,
                Toolbar: {
                  display: ["zoom", "close"],
                },
              });
            });
          });
        });
      });
      $(function () {
        if ($('.our-advantages-item .num').length > 0) {
            $('.our-advantages-item .num').countUp({
                delay: 10,
                time: 2000
            });
        }
        if ($('.dynamic-num').length > 0) {
            $('.dynamic-num').countUp({
                delay: 10,
                time: 2000
            });
        }

    })

document.querySelectorAll('.toggle-heading').forEach(function(toggle) {
  toggle.addEventListener('click', function() {
    const content = toggle.nextElementSibling;

    toggle.classList.toggle('active');

    if (content.style.maxHeight) {
      content.style.maxHeight = null;
    } else {
      content.style.maxHeight = content.scrollHeight + "px";
    }
  });
});



$(document).ready(function() {
    // 默认显示第一个三级菜单的内容到 .sanji-container 中
    var firstTarget = $('.Machining_li_div').first().data('target');
    $('.sanji-container').html($('.all-sanji-menus .sanji.' + firstTarget).html());

    // 默认显示第一个三级菜单项的图片
    updateImage($('.sanji-container li').first());

    // 监听鼠标移入二级菜单事件，切换三级菜单内容
    $('.Machining_li_div').on('mouseenter', function () {
        var targetClass = $(this).data('target');
        var menuHtml = $('.all-sanji-menus .' + targetClass).html();
    
        // 判断是否有对应三级菜单内容
        if (menuHtml && menuHtml.trim() !== '') {
            $('.sanji-container').html(menuHtml); // 正常显示对应三级菜单
            updateImage($('.sanji-container li').first()); // 显示第一张图
        } else {
            $('.sanji-container').html(''); // 清空右侧内容
            // 或者隐藏整个右侧区域：
            // $('.Machining_li_zhong').hide();
            return;
        }
    
        // 高亮当前二级菜单文字
        $('.Machining_li_text').removeClass('active-text');
        $(this).find('.Machining_li_text').addClass('active-text');
    
        // 如果用隐藏方式，还可以在这里强制显示右侧容器：
        // $('.Machining_li_zhong').show();
    });
    

    // 监听鼠标移入三级菜单项（类名为 asdasd），显示对应的图片
    $(document).on('mouseenter', '.asdasd', function() {
        console.log('Hovered over:', $(this)); // 确认是否触发
        updateImage($(this));  // 更新为当前三级菜单项的图片
    });

    // 更新显示的图片函数
    function updateImage(menuItem) {
        let imageUrl = menuItem.data('image'); // 获取图片 URL
        let linkUrl = menuItem.data('link');   // 获取链接 URL

        if (imageUrl) {
            let imgElement = $('<img />', {
                src: imageUrl,
                alt: '三级菜单图片'
            });

            let linkElement;
            if (linkUrl) {
                // 如果有链接，则包裹 <a> 标签
                linkElement = $('<a />', {
                    href: linkUrl,
                    target: '_blank' // 新标签打开链接（可选）
                }).append(imgElement);
            } else {
                // 如果没有链接，只显示图片
                linkElement = imgElement;
            }

            // 使用 jQuery 的 fadeOut 和 fadeIn 实现淡入淡出效果
            $('.Machining_sanji_img').fadeOut(200, function() {
                $(this).html(linkElement).fadeIn(200);
            });
        } else {
            console.log('没有找到图片 URL');
        }
    }
});
  
    
function isMobileView() {
    return window.innerWidth <= 1000;
}

// 点击二级菜单显示对应三级菜单（移动端）
$(document).ready(function () {
    $(document).on('click', '.sanji-indicator', function (e) {
      if (!isMobileView()) return;
  
      e.preventDefault(); // ✅ 阻止箭头自身点击跳转
      e.stopPropagation(); // ✅ 防止冒泡
  
      const $parentDiv = $(this).closest('.Machining_li_div');
      const targetClass = $parentDiv.data('target');
      const $currentSanji = $('.' + targetClass + '.sanji-mobile');
  
      const isVisible = $currentSanji.is(':visible');
  
      // 关闭所有
      $('.sanji-mobile').slideUp();
  
      if (!isVisible) {
        $currentSanji.stop(true, true).slideDown();
      }
    });
  
    function isMobileView() {
      return window.innerWidth < 1000;
    }
  });
  

(function () {

  document.addEventListener('click', function (e) {

    // 1️⃣ 只监听你自己的触发器
    var trigger = e.target.closest('.lang-trigger');
    if (!trigger) return;

    // 2️⃣ 找到页面上的 gtranslate_wrapper
    // 如果你页面只有一个语言切换器，这是最稳的
    var wrapper = document.querySelector('.gtranslate_wrapper');
    if (!wrapper) return;

    // 3️⃣ 在 wrapper 内找到真正的“原生触发器”
    var gtSelected = wrapper.querySelector('.gt-selected');
    if (!gtSelected) return;

    // 4️⃣ 阻止冒泡（避免“打开立刻关闭”）
    e.preventDefault();
    e.stopPropagation();

    // 5️⃣ 等价点击（核心）
    gtSelected.click();

  }, true); // 捕获阶段，防止插件内部 click-close

})();




  



})(jQuery)