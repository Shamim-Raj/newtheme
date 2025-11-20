$(function() {
$('.testimonial').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay:true,
    autoplaySpeed: 2000,
    arrows:true,
    centerMode:true,
    prevArrow:('.testimonial-arrow-left'),
    nextArrow:('.testimonial-arrow-right')
  })

  $('.latest-news').slick({
    slidesToShow: 2,
    slidesToScroll: 1,
    autoplay:false,
    autoplaySpeed: 2000,
    arrows:true,
    prevArrow:('.latest-news-arrow-left'),
    nextArrow:('.latest-news-arrow-right'),
   

  }); 

});