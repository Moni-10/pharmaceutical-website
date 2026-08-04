/*
Author       : Hash Theme.
Template Name: Davana - Industrial Constriction Business Html5 Template
Version      : 1.0
*/
/*=============================================
TABLE OF CONTENTS
================================================

1. PRELOADER JS
2. JQUERY STICKY MENU
3. MENU JS
4. SECTIONS BACKGROUNDS
5. COUNTDOWN JS
6. HOME SLIDER JS
7. SIMPLE IMAGE SLIDER JS
8. PORTFOLIO SLIDER JS
9. TEAM SLIDER JS
10. TESTIMONIAL SLIDER JS
11. CLIENT SLIDER JS
12. PRETTYPHOTO JS
13. VENOBOX JS
14. ACCORDION JS
15. GOOGLE MAP
16. WOW ANIMATION JS
17. MIXITUP JS

Table Of Contents end
================================================
*/

(function($) {
    'use strict';

    jQuery(document).on('ready', function() {

        /* 1. PRELOADER JS */

        (function() {
            var preloaderHidden = false;

            function fadeOut(el) {
                if (!el) {
                    return;
                }
                el.style.opacity = 0.4;
                var last = +new Date();
                var tick = function() {
                    el.style.opacity = +el.style.opacity - (new Date() - last) / 180;
                    last = +new Date();
                    if (+el.style.opacity > 0) {
                        (window.requestAnimationFrame && requestAnimationFrame(tick)) || setTimeout(tick, 100);
                    } else {
                        el.style.display = "none";
                    }
                };
                tick();
            }

            function hidePreloader() {
                if (preloaderHidden) {
                    return;
                }
                preloaderHidden = true;
                fadeOut(document.getElementById("page-preloader"));
            }

            setTimeout(hidePreloader, 80);
            $(window).on('load', hidePreloader);
        }());


        /* 2. JQUERY STICKY MENU */

        if ($.fn.sticky) {
            $(".sticky-menu").sticky({
                topSpacing: 0
            });
        }


        /* 3. MENU JS */

        if ($.fn.meanmenu) {
            $('nav#dropdown').meanmenu({
                meanMenuContainer: '.mobile-menu-area',
                meanScreenWidth: "991"
            });
        }

        $('.mmw-product-thumbs img').on('click', function() {
            var $thumb = $(this);
            var $gallery = $thumb.closest('.mmw-product-gallery');
            var $mainLink = $gallery.find('.mmw-product-main-image');
            var $mainImage = $mainLink.find('img');
            var nextSrc = $thumb.attr('src');
            var nextAlt = $thumb.attr('alt') || $mainImage.attr('alt');

            if (!nextSrc) {
                return;
            }

            $mainImage.attr({
                src: nextSrc,
                alt: nextAlt,
                title: nextAlt
            });
            $mainLink.attr('href', nextSrc);
            $gallery.find('.mmw-product-thumbs img').removeClass('is-active');
            $thumb.addClass('is-active');
        });


        $(window).on('scroll', function() {
            if ($(this).scrollTop() > 200) {
                $('.mainmenu-area').addClass('menu-animation');
            } else {
                $('.mainmenu-area').removeClass('menu-animation');
            }
        });

        $('a.js-scroll-trigger').on('click', function(e) {
            var anchor = $(this);
            $('html, body').stop().animate({
                scrollTop: $(anchor.attr('href')).offset().top - 48
            }, 1000);
            e.preventDefault();
        });
		
        // Activate scrollspy to add active class to navbar items on scroll
        if ($.fn.scrollspy) {
            $('body').scrollspy({
                target: '.mainmenu-area',
                offset: 54
            });
        }
		
        /* 4. SECTIONS BACKGROUNDS */

        var pageSection = $("section,div");
        pageSection.each(function(indx) {

            if ($(this).attr("data-background")) {
                $(this).css("background-image", "url(" + $(this).data("background") + ")");
            }
        });
		
		


        /* 5. COUNTDOWN JS */

        if ($.event && $.event.special && $.event.special.inview) {
            $('.counter-section').on('inview', function(event, visible, visiblePartX, visiblePartY) {
                if (visible) {
                    $(this).find('.timer').each(function() {
                        var $this = $(this);
                        $({
                            Counter: 0
                        }).animate({
                            Counter: $this.text()
                        }, {
                            duration: 2000,
                            easing: 'swing',
                            step: function() {
                                $this.text(Math.ceil(this.Counter));
                            }
                        });
                    });
                    $(this).unbind('inview');
                }
            });
        }
        /* END COUNTDOWN JS */


        /* 6. HOME SLIDER JS */

        if ($.fn.owlCarousel) {
        $('.navana-slides').owlCarousel({
            loop: true,
            autoplay: false,
            autoplayTimeout: 4000,
            dots: true,
            items: 1,
            nav: true,
            navText: ["<i class='icofont icofont-thin-left'></i>", "<i class='icofont icofont-thin-right'></i>"]
        });

        $('.mmw-split-hero-slider').owlCarousel({
            loop: true,
            items: 1,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            smartSpeed: 850,
            nav: true,
            dots: true,
            mouseDrag: true,
            touchDrag: true,
            navText: ["<i class='icofont icofont-thin-left'></i>", "<i class='icofont icofont-thin-right'></i>"]
        });

        /* 7. SIMPLE IMAGE SLIDER JS */

        $('.simple-image-slider:not(.mmw-trust-image-slider)').owlCarousel({
            loop: true,
            margin: 0,
            autoplay: true,
            autoplayTimeout: 4000,
            dots: true,
            items: 1,
            nav: false
        });

        $('.mmw-trust-image-slider').owlCarousel({
            loop: true,
            margin: 0,
            autoplay: true,
            autoplayTimeout: 4000,
            autoplayHoverPause: true,
            dots: true,
            items: 1,
            nav: true,
            navText: ["<i class='icofont icofont-thin-left'></i>", "<i class='icofont icofont-thin-right'></i>"]
        });


        /* 8. PORTFOLIO SLIDER JS */

        $('.portfolio-slider').owlCarousel({
            loop: true,
            autoplay: false,
            autoplayTimeout: 4000,
            dots: false,
            nav: true,
            navText: ["<i class='icofont icofont-simple-left'></i>", "<i class='icofont icofont-simple-right'></i>"],
            responsiveClass: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 4
                }
            }
        });
		

        /* 9. TEAM SLIDER JS */
        $('.team-slider').owlCarousel({
            loop: true,
            margin: 30,
            dots: true,
            autoplay: false,
            autoplayTimeout: 4000,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 4
                }
            }
        });


        /* 10. TESTIMONIAL SLIDER JS */

        $('.testimonial-slider').owlCarousel({
            loop: true,
            margin: 30,
            nav: true,
            navText: ["<i class='icofont icofont-simple-left'></i>", "<i class='icofont icofont-simple-right'></i>"],
            dots: true,
            autoplay: true,
            autoplayTimeout: 3200,
            autoplayHoverPause: true,
            smartSpeed: 700,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        });


        /* 11. CLIENT SLIDER JS */
        $('.client-slider').owlCarousel({
            loop: true,
            margin: 30,
            dots: false,
            nav: true,
            navText: ["<i class='icofont icofont-simple-left'></i>", "<i class='icofont icofont-simple-right'></i>"],
            autoplay: true,
            autoplayTimeout: 3000,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 4
                }
            }
        });
        }


		
		
        /* 12. PRETTYPHOTO JS */

        if ($.fn.prettyPhoto) {
            $("a[data-gal^='prettyPhoto']").prettyPhoto({
                animation_speed: 'normal',
                show_title: true,
                theme: 'facebook',
                deeplinking: false
            });
        }


        /* 13. VENOBOX JS */

        if ($.fn.venobox) {
            $('.venobox').venobox({
                numeratio: true,
                titleattr: 'data-title',
                titlePosition: 'bottom',
                spinner: 'rotating-plane',
                spinColor: '#F4C600'
            });
        }

        $('.mmw-youtube-share').on('click', function() {
            var url = $(this).data('share-url');
            if (!url) {
                return;
            }

            if (navigator.share) {
                navigator.share({
                    url: url
                });
                return;
            }

            if (navigator.clipboard) {
                navigator.clipboard.writeText(url);
                $(this).text('Link Copied');
            } else {
                window.prompt('Copy video link', url);
            }
        });


        /* 14. ACCORDION JS  */

        var selectIds = $('#panel1,#panel2,#panel3,#panel4,#panel5,#panel6,#panel7,#panel8,#panel9,#panel10,#panel11,#panel12,#panel13,#panel14,#panel15');
        $(function($) {
            selectIds.on('show.bs.collapse hidden.bs.collapse', function() {
                $(this).prev().find('.icofont').toggleClass('icofont-minus icofont-plus');
            })
        });





    });


    /* 16. WOW ANIMATION JS */

    if (window.WOW) {
        new WOW().init();
    }

    /* 17. MIXITUP JS */

    if ($.fn.mixItUp) {
        $('.portfolio-items').mixItUp();
    }


			
})(jQuery);

(function() {
    function getModal() {
        var modal = document.querySelector('.mmw-media-modal');
        if (modal) {
            return modal;
        }

        modal = document.createElement('div');
        modal.className = 'mmw-media-modal';
        modal.setAttribute('aria-hidden', 'true');
        modal.innerHTML = '<div class="mmw-media-modal-dialog" role="dialog" aria-modal="true"><button class="mmw-media-modal-close" type="button" aria-label="Close">&times;</button><div class="mmw-media-modal-body"></div></div>';
        document.body.appendChild(modal);

        modal.addEventListener('click', function(event) {
            if (
                event.target.classList.contains('mmw-media-modal-close') ||
                (!modal.classList.contains('is-video') && event.target.closest('.mmw-media-modal'))
            ) {
                closeModal();
                return;
            }

            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });

        return modal;
    }

    function closeModal() {
        var modal = document.querySelector('.mmw-media-modal');
        if (!modal) {
            return;
        }
        modal.classList.remove('is-open', 'is-video');
        modal.setAttribute('aria-hidden', 'true');
        modal.querySelector('.mmw-media-modal-body').innerHTML = '';
        document.body.classList.remove('mmw-media-modal-open');
    }

    function openImage(src, alt) {
        var modal = getModal();
        modal.querySelector('.mmw-media-modal-body').innerHTML = '';
        var image = document.createElement('img');
        image.src = src;
        image.alt = alt || 'Product image';
        modal.querySelector('.mmw-media-modal-body').appendChild(image);
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('mmw-media-modal-open');
    }

    function getYoutubeEmbed(url) {
        var match = String(url).match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([A-Za-z0-9_-]{6,})/);
        return match ? 'https://www.youtube.com/embed/' + match[1] + '?autoplay=1&rel=0' : '';
    }

    function openYoutube(url) {
        var embed = getYoutubeEmbed(url);
        if (!embed) {
            return false;
        }
        var modal = getModal();
        modal.querySelector('.mmw-media-modal-body').innerHTML = '<iframe src="' + embed + '" title="YouTube video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>';
        modal.classList.add('is-open', 'is-video');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('mmw-media-modal-open');
        return true;
    }

    document.addEventListener('click', function(event) {
        var youtubeLink = event.target.closest('a[href*="youtu.be"], a[href*="youtube.com"]');
        if (youtubeLink && youtubeLink.closest('.mmw-youtube-showcase, .mmw-product-video-cards')) {
            if (openYoutube(youtubeLink.href)) {
                event.preventDefault();
                event.stopPropagation();
            }
            return;
        }

        var imageLink = event.target.closest('a.mmw-products-simple-image');
        if (imageLink && imageLink.href && /\.(webp|png|jpe?g|gif)(\?.*)?$/i.test(imageLink.href)) {
            event.preventDefault();
            event.stopPropagation();
            var image = imageLink.querySelector('img');
            openImage(imageLink.href, image ? image.alt : '');
            return;
        }

        var detailImage = event.target.closest('.mmw-product-detail-image img');
        if (detailImage && detailImage.src) {
            event.preventDefault();
            event.stopPropagation();
            openImage(detailImage.src, detailImage.alt);
        }
    }, true);
}());
