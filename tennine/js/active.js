(function ($) {
    'use strict';

    var browserWindow = $(window);

    // :: 1.0 Preloader Active Code
    browserWindow.on('load', function () {
        $('.preloader').fadeOut('slow', function () {
            $(this).remove();
        });
    });

    // :: 2.0 Nav Active Code
    if ($.fn.classyNav) {
        $('#oneMusicNav').classyNav();
    }

    // :: 3.0 Sliders Active Code
    if ($.fn.owlCarousel) {
        var welcomeSlide = $('.hero-slides');
        var testimonials = $('.testimonials-slide');
        var albumSlides = $('.albums-slideshow');

        welcomeSlide.owlCarousel({
            items: 1,
            margin: 0,
            loop: true,
            nav: false,
            dots: false,
            autoplay: true,
            autoplayTimeout: 7000,
            smartSpeed: 1000,
            animateIn: 'fadeIn',
            animateOut: 'fadeOut'
        });

        welcomeSlide.on('translate.owl.carousel', function () {
            var slideLayer = $("[data-animation]");
            slideLayer.each(function () {
                var anim_name = $(this).data('animation');
                $(this).removeClass('animated ' + anim_name).css('opacity', '0');
            });
        });

        welcomeSlide.on('translated.owl.carousel', function () {
            var slideLayer = welcomeSlide.find('.owl-item.active').find("[data-animation]");
            slideLayer.each(function () {
                var anim_name = $(this).data('animation');
                $(this).addClass('animated ' + anim_name).css('opacity', '1');
            });
        });

        $("[data-delay]").each(function () {
            var anim_del = $(this).data('delay');
            $(this).css('animation-delay', anim_del);
        });

        $("[data-duration]").each(function () {
            var anim_dur = $(this).data('duration');
            $(this).css('animation-duration', anim_dur);
        });

        testimonials.owlCarousel({
            items: 1,
            margin: 0,
            loop: true,
            dots: false,
            autoplay: true
        });

        albumSlides.owlCarousel({
            items: 5,
            margin: 30,
            loop: true,
            nav: true,
            navText: ['<i class="fa fa-angle-double-left"></i>', '<i class="fa fa-angle-double-right"></i>'],
            dots: false,
            autoplay: true,
            autoplayTimeout: 5000,
            smartSpeed: 750,
            responsive: {
                0: {
                    items: 1
                },
                480: {
                    items: 2
                },
                768: {
                    items: 3
                },
                992: {
                    items: 4
                },
                1200: {
                    items: 5
                }
            }
        });
    }

    // :: Artists Carousel
    var artistSlides = $('.artists-slideshow');
    if (artistSlides.length > 0) {
        artistSlides.owlCarousel({
            items: 3,
            margin: 30,
            loop: true,
            nav: true,
            navText: ['<i class="fa fa-angle-double-left"></i>', '<i class="fa fa-angle-double-right"></i>'],
            dots: false,
            autoplay: false, // отключаем автопрокрутку
            mouseDrag: true, // можно тянуть мышкой
            touchDrag: true, // можно свайпать
            pullDrag: true,
            smartSpeed: 600,
            responsive: {
                0: { items: 1 },
                768: { items: 2 },
                1200: { items: 3 }
            }
        });
    }

    // :: 4.0 Masonary Gallery Active Code
    if ($.fn.imagesLoaded) {
        $('.oneMusic-albums').imagesLoaded(function () {
            // filter items on button click
            $('.catagory-menu').on('click', 'a', function () {
                var filterValue = $(this).attr('data-filter');
                $grid.isotope({
                    filter: filterValue
                });
            });
            // init Isotope
            var $grid = $('.oneMusic-albums').isotope({
                itemSelector: '.single-album-item',
                percentPosition: true,
                masonry: {
                    columnWidth: '.single-album-item'
                }
            });
        });
    }

    // :: 5.0 Video Active Code
    if ($.fn.magnificPopup) {
        $('.video--play--btn').magnificPopup({
            disableOn: 0,
            type: 'iframe',
            mainClass: 'mfp-fade',
            removalDelay: 160,
            preloader: true,
            fixedContentPos: false
        });
    }

    // :: 6.0 ScrollUp Active Code
    if ($.fn.scrollUp) {
        browserWindow.scrollUp({
            scrollSpeed: 1500,
            scrollText: '<i class="fa fa-angle-up"></i>'
        });
    }

    // :: 7.0 CounterUp Active Code
    if ($.fn.counterUp) {
        $('.counter').counterUp({
            delay: 10,
            time: 2000
        });
    }

    // :: 8.0 Sticky Active Code
    if ($.fn.sticky) {
        $(".oneMusic-main-menu").sticky({
            topSpacing: 0
        });
    }

    // :: 9.0 Progress Bar Active Code
    if ($.fn.circleProgress) {
        $('#circle').circleProgress({
            size: 160,
            emptyFill: "rgba(0, 0, 0, .0)",
            fill: '#000000',
            thickness: '3',
            reverse: true
        });
        $('#circle2').circleProgress({
            size: 160,
            emptyFill: "rgba(0, 0, 0, .0)",
            fill: '#000000',
            thickness: '3',
            reverse: true
        });
        $('#circle3').circleProgress({
            size: 160,
            emptyFill: "rgba(0, 0, 0, .0)",
            fill: '#000000',
            thickness: '3',
            reverse: true
        });
        $('#circle4').circleProgress({
            size: 160,
            emptyFill: "rgba(0, 0, 0, .0)",
            fill: '#000000',
            thickness: '3',
            reverse: true
        });
    }


    // :: 11.0 Tooltip Active Code
    if ($.fn.tooltip) {
        $('[data-toggle="tooltip"]').tooltip()
    }

    // :: 12.0 prevent default a click
    $('a[href="#"]').on('click', function ($) {
        $.preventDefault();
    });

    // :: 13.0 wow Active Code
    if (browserWindow.width() > 767) {
        new WOW().init();
    }

    // :: 14.0 Gallery Menu Active Code
    $('.catagory-menu a').on('click', function () {
        $('.catagory-menu a').removeClass('active');
        $(this).addClass('active');
    })

    // :: 17.0 Artist Modal Logic
    const modal = document.getElementById("artistModal");
    const modalInner = document.getElementById("artistModalInner");
    const closeBtn = document.querySelector(".close-modal");

    // если модалки нет на странице — просто выходим
    if (modal && modalInner && closeBtn) {

        const bios = {
            effort: {
                name: "effort",
                text: "<b>Настоящее имя: Даниил Меркулов.</b> <p>Автор песен и исполнитель, чьи тексты — отражение его жизненного пути. В каждом куплете чувствуется личный опыт, боль, уверенность и движение вперёд.</p>",
            },
            seekerjustice: {
                name: "SeekerJustice",
                text: "<b>Настоящее имя: Дмитрий Иванников.</b> <p>Автор и исполнитель, в чьих треках энергия улиц встречается с меланхолией размышлений. Его звук — это искренность, завёрнутая в плотный бит. Также он битмейкер, который мастерски играет с ритмами и вайбом. Его саунд — это энергия улиц и вкусное сочетание стиля и глубины.</p>",
            },
            whataru: {
                name: "WHATarU?",
                text: "<b>Настоящее имя: Владимир Токарь.</b> <p>Продюсер и битмейкер объединения TeNNine, отвечающий за сведение, звук и общее звучание релизов. Его уши — это фильтр качества, через который проходит каждая композиция.</p>",
            }
        };

        document.querySelectorAll(".single-artist").forEach(card => {
            card.addEventListener("click", () => {
                const id = card.getAttribute("data-artist");
                const info = bios[id];
                if (!info) return;

                const imgSrc = card.querySelector(".artist-photo.color")?.getAttribute("src") || "img/bg-img/wt1.jpg";

                modalInner.innerHTML = `
      <div class="artist-modal-flex fade-in">
        <div class="artist-modal-photo">
          <img src="${imgSrc}" alt="${info.name}">
        </div>
        <div class="artist-modal-text">
          <h3>${info.name}</h3>
          <p>${info.text}</p>
        </div>
      </div>
    `;

                modal.style.display = "block";
                setTimeout(() => modal.classList.add("visible"), 10); // плавное появление
            });
        });

        closeBtn.addEventListener("click", () => {
            modal.classList.remove("visible");
            setTimeout(() => (modal.style.display = "none"), 300);
        });

        window.addEventListener("click", e => {
            if (e.target === modal) {
                modal.classList.remove("visible");
                setTimeout(() => (modal.style.display = "none"), 300);
            }
        });
    }

    $(document).ready(function () {
        $("a.nav-link").on("click", function (e) {
            e.preventDefault();
            const pageUrl = $(this).attr("href");

            $("#content-area").fadeOut(200, function () {
                fetch(pageUrl)
                    .then(res => res.text())
                    .then(html => {
                        $("#content-area").html(html).fadeIn(300);
                        window.history.pushState({}, "", pageUrl);
                        if (window.initPlayerButtons) window.initPlayerButtons();
                    })
                    .catch(() => {
                        $("#content-area").html("<p>Ошибка загрузки страницы</p>").fadeIn(300);
                    });
            });
        });

        // Поддержка кнопки "Назад"
        window.addEventListener("popstate", () => {
            const path = window.location.pathname.split("/").pop() || "home";
            fetch(`pages/${path}.php`)
                .then(res => res.text())
                .then(html => $("#content-area").html(html));
        });
    });

    const playerContainer = document.getElementById('globalPlayerContainer');
    const footer = document.querySelector('.footer-area');

    const observer = new MutationObserver(() => {
        if (playerContainer.classList.contains('player-visible')) {
            footer.style.paddingBottom = '120px';
        } else {
            footer.style.paddingBottom = '40px';
        }
    });
    observer.observe(playerContainer, { attributes: true });

    document.querySelectorAll('.single-artists').forEach(artist => {
        artist.style.cursor = 'pointer';
        artist.addEventListener('click', () => {
            const link = artist.getAttribute('data-link');
            if (link) window.open(link, '_blank');
        });
    });

    document.querySelectorAll('.single-album').forEach(album => {
        const link = album.querySelector('a');
        if (link) {
            album.style.cursor = 'pointer';
            album.addEventListener('click', () => {
                window.open(link.href, '_blank');
            });
        }
    });

    // ======= Contact Form AJAX =======
    document.addEventListener("DOMContentLoaded", () => {
        const contactForm = document.getElementById("contactForm");
        if (contactForm) {
            contactForm.addEventListener("submit", function (e) {
                e.preventDefault();
                const formData = new FormData(contactForm);

                fetch("send_mail.php", {
                    method: "POST",
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === "success") {
                            alert(data.message);
                            contactForm.reset();
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(() => {
                        alert("⚠ Ошибка сети. Попробуйте позже.");
                    });
            });
        }
    });

    // === Плавное появление / исчезновение шапки при скролле ===
    $(window).on("scroll", function () {
        const scrollTop = $(this).scrollTop();
        const header = $(".header-area");

        if (scrollTop > 80) {
            header.addClass("scrolled");
        } else {
            header.removeClass("scrolled");
        }
    });

    // в active.js (в конце файла)
    window.onAjaxPageLoad = function () {
        // Re-init things that are needed on the loaded page
        try {
            if ($.fn.owlCarousel) {
                // Простой подход — заново инициализировать карусели, отталкиваясь от классов
                $('.hero-slides').owlCarousel && $('.hero-slides').trigger('refresh.owl.carousel');
                $('.albums-slideshow').trigger && $('.albums-slideshow').trigger('refresh.owl.carousel');
                $('.artists-slideshow').trigger && $('.artists-slideshow').trigger('refresh.owl.carousel');
            }
        } catch (e) { console.warn(e); }

        try { new WOW().init(); } catch (e) { /*ignore*/ }
        try { if (window.initPlayerButtons) window.initPlayerButtons(); } catch (e) {/*ignore*/ }

        // поправка sticky меню — пересчитать
        try { if ($.fn.sticky) $(".oneMusic-main-menu").sticky && $(".oneMusic-main-menu").sticky('update'); } catch (e) {/*ignore*/ }

        // если у тебя есть другие init-функции — добавь сюда
    };

})(jQuery);