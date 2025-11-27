 
 (function($) {
	
	"use strict";

	function handlePreloader() {
		if($('.preloader').length){
			$('.preloader').delay(200).fadeOut(500);
		}
	}
	
	

	function headerStyle() {
		if($('.main-header').length){
			var windowpos = $(window).scrollTop();
			var siteHeader = $('.main-header');
			var scrollLink = $('.scrolltopbtn');
			if (windowpos >= 1) {
				siteHeader.addClass('fixed-header');
				scrollLink.fadeIn(300);
			} else {
				siteHeader.removeClass('fixed-header');
				scrollLink.fadeOut(300);
			}
		}
	}
	
	headerStyle();
	
	

	if($('.main-header li.dropdown ul').length){
		$('.main-header li.dropdown').append('<div class="dropdown-btn"><span class="fa fa-angle-down"></span></div>');
		
		
		$('.main-header li.dropdown .dropdown-btn').on('click', function() {
			$(this).prev('ul').slideToggle(500);
		});
		
	
	}
	

	if($('.mobile-menu').length){
		
		var mobileMenuContent = $('.main-header .nav-outer .main-menu .navigation').html();
		$('.mobile-menu .navigation').append(mobileMenuContent);
		$('.mobile-menu .close-btn').on('click', function() {
			$('body').removeClass('mobile-menu-visible');
		});
		$('.mobile-menu li.dropdown .dropdown-btn').on('click', function() {
			$(this).prev('ul').slideToggle(500);
		});
		$('.mobile-nav-toggler').on('click', function() {
			$('body').addClass('mobile-menu-visible');
		});
		$('.mobile-menu .backdrop,.mobile-menu .close-btn').on('click', function() {
			$('body').removeClass('mobile-menu-visible');
		});

	}
	
	

	


	
	

	
	
	
	// Testimonial Item Carousel
	// if ($('.testimonial-carousel').length) {
	// 	$('.testimonial-carousel').owlCarousel({
	// 		loop:true,
	// 		margin:0,
	// 		nav:true,
	// 		smartSpeed: 700,
	// 		autoplay: 4000,
	// 		autoHeight: true,
	// 		navText: [ '<span class="fa fa-angle-left"></span>', '<span class="fa fa-angle-right"></span>' ],
	// 		responsive:{
	// 			0:{
	// 				items:1
	// 			},
	// 			600:{
	// 				items:1
	// 			},
	// 			800:{
	// 				items:1
	// 			},
	// 			1024:{
	// 				items:1
	// 			},
	// 			1200:{
	// 				items:1
	// 			}
	// 		}
	// 	});    		
	// }
	
	
	
	// Sponsors Carousel
	if ($('.sponsors-carousel').length) {
		$('.sponsors-carousel').owlCarousel({
			loop:true,
			margin:2,
			nav:true,
			smartSpeed: 500,
			autoplay: true,
			navText: [ '<span class="flaticon-back-7"></span>', '<span class="flaticon-right-arrow"></span>' ],
			responsive:{
				0:{
					items:1
				},
				600:{
					items:2
				},
				768:{
					items:3
				},
				1024:{
					items:5
				}
			}
		});
	}
	
	
	// Story Carousel
	if ($('.story-carousel').length) {
		$('.story-carousel').owlCarousel({
			loop:true,
			animateOut: 'slideOutUp',
    		animateIn: 'fadeDown',
			margin:0,
			nav:true,
			smartSpeed: 500,
			autoplay: true,
			navText: [ '<span class="flaticon-back-7"></span>', '<span class="flaticon-right-arrow"></span>' ],
			responsive:{
				0:{
					items:1
				},
				600:{
					items:1
				},
				768:{
					items:1
				},
				1024:{
					items:1
				}
			}
		});
	}
	
 
	
	
	//Accordion Box
	if($('.accordion-box').length){
		$(".accordion-box").on('click', '.acc-btn', function() {
			
			var outerBox = $(this).parents('.accordion-box');
			var target = $(this).parents('.accordion');
			
			if($(this).hasClass('active')!==true){
				$(outerBox).find('.accordion .acc-btn').removeClass('active');
			}
			
			if ($(this).next('.acc-content').is(':visible')){
				return false;
			}else{
				$(this).addClass('active');
				$(outerBox).children('.accordion').removeClass('active-block');
				$(outerBox).find('.accordion').children('.acc-content').slideUp(300);
				target.addClass('active-block');
				$(this).next('.acc-content').slideDown(300);	
			}
		});	
	}
	
	
	//Tabs Box
	if($('.tabs-box').length){
		$('.tabs-box .tab-buttons .tab-btn').on('click', function(e) {
			e.preventDefault();
			var target = $($(this).attr('data-tab'));
			
			if ($(target).is(':visible')){
				return false;
			}else{
				target.parents('.tabs-box').find('.tab-buttons').find('.tab-btn').removeClass('active-btn');
				$(this).addClass('active-btn');
				target.parents('.tabs-box').find('.tabs-content').find('.tab').fadeOut(0);
				target.parents('.tabs-box').find('.tabs-content').find('.tab').removeClass('active-tab');
				$(target).fadeIn(300);
				$(target).addClass('active-tab');
			}
		});
	}
	
	
	//Fact Counter + Text Count
	if($('.count-box').length){
		$('.count-box').appear(function(){
	
			var $t = $(this),
				n = $t.find(".count-text").attr("data-stop"),
				r = parseInt($t.find(".count-text").attr("data-speed"), 10);
				
			if (!$t.hasClass("counted")) {
				$t.addClass("counted");
				$({
					countNum: $t.find(".count-text").text()
				}).animate({
					countNum: n
				}, {
					duration: r,
					easing: "linear",
					step: function() {
						$t.find(".count-text").text(Math.floor(this.countNum));
					},
					complete: function() {
						$t.find(".count-text").text(this.countNum);
					}
				});
			}
			
		},{accY: 0});
	}
	
	
	
	//
	//====================================================================//
	// Sortable Masonary with Filters
	//====================================================================//
	//
	function sortableMasonry() {
		if($('.sortable-masonry').length){
	
			var winDow = $(window);
			// Needed variables
			var $container=$('.sortable-masonry .items-container');
			var $filter=$('.filter-btns');
	
			$container.isotope({
				filter:'*',
				 masonry: {
					columnWidth : 1
				 },
				animationOptions:{
					duration:500,
					easing:'linear'
				}
			});
			// Isotope Filter 
			$filter.find('li').on('click', function(){
				var selector = $(this).attr('data-filter');
	
				try {
					$container.isotope({ 
						filter	: selector,
						animationOptions: {
							duration: 500,
							easing	: 'linear',
							queue	: false
						}
					});
				} catch(err) {
	
				}
				return false;
			});
	
	
			winDow.bind('resize', function(){
				var selector = $filter.find('li.active').attr('data-filter');

				$container.isotope({ 
					filter	: selector,
					animationOptions: {
						duration: 500,
						easing	: 'linear',
						queue	: false
					}
				});
			});
	
	
			var filterItemA	= $('.filter-btns li');
	
			filterItemA.on('click', function(){
				var $this = $(this);
				if ( !$this.hasClass('active')) {
					filterItemA.removeClass('active');
					$this.addClass('active');
				}
			});
		}
	}
	
	sortableMasonry();
	
	
	
	//Progress Bar
	if($('.progress-line').length){
		$('.progress-line').appear(function(){
			var el = $(this);
			var percent = el.data('width');
			$(el).css('width',percent+'%');
		},{accY: 0});
	}
	
	

	
	

	
	

	
	



/* ==========================================================================
   When document is Scrollig, do
   ========================================================================== */
	
	$(window).on('scroll', function() {
		headerStyle();
	});
	
/* ==========================================================================
   When document is loading, do
   ========================================================================== */
	
	$(window).on('load', function() {
		handlePreloader();
		sortableMasonry();
	});	


  
$(".homeslider").show();
$(".homeslider").slick({
    fade: true,
    slidesToShow: 1,
    infinite:false,
    slidesToScroll: 1,
    autoplay: true,
	speed:2000,
    autoplaySpeed: 2000,
      dots: true, 
     arrows: false, 
   });

   $(".clientlogo").show();
$(".clientlogo").slick({
     
    slidesToShow: 5,
    infinite:false,
    slidesToScroll:1,
    autoplay: true,
    autoplaySpeed: 2000,
      dots: true, 
     arrows: false, 
     responsive: [
      {
          breakpoint: 992,
          settings: {
            vertical: false,
            slidesToShow:2,
          }
      },
      {
        breakpoint: 768,
        settings: {
          vertical: false,
          slidesToShow:2,
        }
      },
      {
        breakpoint: 680,
        settings: {
          vertical: false,
          slidesToShow:1,
        }
      },
      {
        breakpoint: 380,
        settings: {
          vertical: false,
          slidesToShow: 1,
        }
      }
      ]
   });


   $(".four-item-carousel").show();
   $(".four-item-carousel").slick({
        
       slidesToShow: 5,
       infinite:false,
       slidesToScroll:1,
       autoplay: true,
       autoplaySpeed: 2000,
         dots: true, 
        arrows: false, 
        responsive: [
         {
             breakpoint: 992,
             settings: {
               vertical: false,
               slidesToShow:2,
             }
         },
         {
           breakpoint: 768,
           settings: {
             vertical: false,
             slidesToShow:2,
           }
         },
         {
           breakpoint: 680,
           settings: {
             vertical: false,
             slidesToShow:1,
           }
         },
         {
           breakpoint: 380,
           settings: {
             vertical: false,
             slidesToShow: 1,
           }
         }
         ]
      });


   $(".testimonial-carousel").show();
$(".testimonial-carousel").slick({
   
    slidesToShow: 1,
    infinite:false,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 2000,
      dots: true, 
     arrows: false, 
   });

 
   
 

 


   $(".galleryimage a").attr("data-fancybox","mygallery");
   // assign captions and title from alt-attributes of images:
   $(".galleryimage a").each(function(){
	 $(this).attr("data-caption", $(this).find("img").attr("alt"));
	 $(this).attr("title", $(this).find("img").attr("alt"));
   });
   // start fancybox:
	 $(".galleryimage a").fancybox();



// $('.gallerymain li a').click(function(){
//   $('.gallerypopup').addClass('open');
//   $('.slider-content').slick('setPosition');
//   $('.slider-thumb').slick('setPosition');
// })




$(document).ready(function() {
$('input[type="radio"]').click(function(){
  var inputValue = $(this).attr("value");
  var targetBox = $("." + inputValue);
  $(".paybox").not(targetBox).hide();
  $(targetBox).show();
});

 
});
 

$('.modal').on('shown.bs.modal', function (e) {
//   $('.your-class').slick('setPosition');
$('.slider-for').slick('setPosition');
$('.slider-nav').slick('setPosition');
//   $('.wrap-modal-slider').addClass('open');
})



})(window.jQuery);





 
 


 