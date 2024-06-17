$(document).ready(function () {
	var swiper = new Swiper('.reviewSwiper', {
		slidesPerView: 1,
		spaceBetween: 10,
		loop: true,
		pagination: {
			el: '.review_swiper__pagination',
		},
		autoplay: {
			delay: 8500,
			disableOnInteraction: false,
		},
		breakpoints: {
			768: {
				slidesPerView: 2,
				spaceBetween: 30,
			},
		},
	})
})
