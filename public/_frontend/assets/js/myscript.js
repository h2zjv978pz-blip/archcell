$(document).ready(function () {

    //--preloader
    $(window).on('load',function() { });

    setTimeout(function() {
        removeLoader();
    }, 500);
    //--preloader


    $(".menu a").on("click", function () {
        $(".menu-ul a").removeClass("active");
        $($(this).attr("href")).addClass("active");
    });

    $('body').on('click', function (e) {
        if ($('.menu-ul').hasClass('active') && !e.target.closest('.hidden-menu-bar') && !e.target.closest('.menu-ul span') && (!e.target.closest('.menu-ul') || e.target.closest('.menu-ul li'))) {
            $('.menu-ul').removeClass('active');
        }
    });


    //---- Scroll listeners
    $(window).scroll(function() {
        if ($(this).scrollTop() > 200) {
            $('.menu').removeClass('transparent');
        }
        else {
            $('.menu').addClass('transparent');
        }
    });
    //---- Scroll listeners


    //---- Projects Isotope
    if (document.getElementById('isotope')) {
        mixitup(document.getElementById('isotope'), {
            selectors: {
                target: '.isotope-item'
            },
            animation: {
                duration: 500,
                //effects: 'fade rotateZ(-180deg)',
            }
        });

        $('.filter-btn').on('click', function () {
            $('.filter-btn').removeClass('active');
            $(this).addClass('active');
        });
    }



    //---- Clients slider
    $(".clients-carousel").owlCarousel({
        autoplay: true,
        nav: true,
        autoplayTimeout: 3500,
        slideSpeed: 2000,
        smartSpeed: 800,
        goToFirstSpeed: 3000,
        loop: true,
        items: 1,
        responsive: {
            480: {items: 1},
            744: {items: 2},
            756: {items: 2},
            768: {items: 2},
            1200: {items: 3}
        },
    });
    //---- Clients slider

    //---- Testimonial slider
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        nav: true,
        autoplayTimeout: 4500,
        slideSpeed: 2000,
        smartSpeed: 800,
        goToFirstSpeed: 3000,
        loop: true,
        items: 1,
        responsive: {
            480: {items: 1},
            744: {items: 1},
            756: {items: 1},
            768: {items: 1},
            1200: {items: 1}
        },
    });
    //---- Testimonial slider


    //---- Counter effect
    $('.counter').counterUp({
        delay: 80, time: 2800
    });
    //---- Counter effect


    // Magnific Popup
    $('.PopUpImg').magnificPopup({
        type: 'image',
        gallery: {
            enabled: true
        },
    });
    // Magnific Popup

    //----Go to Top Button
    const toTop = document.querySelector(".gotop");
    window.addEventListener("scroll", () => {
        if (window.scrollY > window.innerHeight / 2) {
            toTop.classList.remove('d-none');
        } else {
            toTop.classList.add('d-none');
        }
    });
    //----Go to Top Button


    //--------Slide Menu start
    $('.hidden-menu-bar').on('click', function () {
        $('.menu-ul').addClass('active');
    });
    $('.menu-close').on('click', function () {
        $('.menu-ul').removeClass('active');
    });
    //--------Slide Menu end

    //---- contact mail start
    $('#contact-form').on('submit', function (e) {
        e.preventDefault();
        let submitBtn = $('button', $(this));
        submitBtn.prop('disabled', true);
        var formData = $(this).serializeArray();
        var handlerUrl = $(this).attr('action');

        $('.success-popup').removeClass('d-none');
        $(this).addClass('d-none');

        $.ajax({
            url: handlerUrl,
            method: 'POST',
            data: formData,
            success: function (res) {
                if (res.startsWith('ERR::')) {
                    console.error(res.substring(5));
                } else {
                    console.log(res);
                }

                submitBtn.prop('disabled', false);
            },
            error: function (request, status, error) {
                alert('Something is wrong. Make sure PHP is up and running properly.');
                submitBtn.prop('disabled', false);
            }
        });

        return false;
    });
    //---- contact mail end
});


// Function Area

//--preloader function
function removeLoader() {
    $('.preloader').addClass('complete');
    $('.loader').fadeOut(200);
    setTimeout(function () {
        $(".preloader").css('z-index', '-1000');
        $("body").css("overflow", "auto");
    }, 1000);
} //--preloader function
