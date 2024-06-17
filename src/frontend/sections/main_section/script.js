$(document).ready(function () {
	const swiper = new Swiper('.main-seciton-swiper--container', {
        loop: true,

        pagination: {
            el: '.main-swiper-pagination',
        },
        navigation: {
            nextEl: '.main-swiper-button-next',
            prevEl: '.main-swiper-button-prev',
        },
    })
})
