<?php
$rootPrefix = $rootPrefix ?? '';
$siteRoot = $rootPrefix;

$footerCurrentPage = basename($_SERVER['PHP_SELF'] ?? '');
$footerIsProductPage = $isProductPage ?? ($footerCurrentPage === 'products.php' || strpos($footerCurrentPage, 'machine') !== false);
$footerExcludedPages = ['blog.php', 'blog-details.php', 'blog-sidebar.php', 'thankyou.php', '404.php'];

$footerProductNames = [
    'pharmaceutical-foil-printing-machines.php' => 'Pharmaceutical Foil Printing Machines',
    'pharmaceutical-blister-foil-printing-machine.php' => 'Pharmaceutical Blister Foil Printing Machine',
    'pharmaceutical-aluminum-foil-printing-machine.php' => 'Pharmaceutical Aluminum Foil Printing Machine',
    'alu-alu-packaging-foil-printing-machine.php' => 'Alu Alu Packaging Foil Printing Machine',
    'alu-alu-foil-printing-machine.php' => 'Alu Alu Foil Printing Machine',
    'alu-alu-blister-foil-printing-machine.php' => 'Alu Alu Blister Foil Printing Machine',
    'aluminum-foil-printing-machine-for-pharma.php' => 'Aluminum Foil Printing Machine For Pharma',
    'aluminum-foil-printing-machine.php' => 'Aluminum Foil Printing Machine',
    'automatic-pharmaceutical-foil-printing-machine.php' => 'Automatic Pharmaceutical Foil Printing Machine',
    'blister-foil-printing-machine.php' => 'Blister Foil Printing Machine',
    'high-speed-blister-foil-printing-machine.php' => 'High Speed Blister Foil Printing Machine',
    'industrial-pharma-foil-printing-machine.php' => 'Industrial Pharma Foil Printing Machine',
    'medicine-foil-printing-machine.php' => 'Medicine Foil Printing Machine',
    'pharma-packaging-printing-machine.php' => 'Pharma Packaging Printing Machine',
    'pharma-blister-packing-printing-machine.php' => 'Pharma Blister Packing Printing Machine',
    'pharma-strip-packing-foil-printing-machine.php' => 'Pharma Strip Packing Foil Printing Machine',
    'capsule-packaging-foil-printing-machine.php' => 'Capsule Packaging Foil Printing Machine',
    'cold-form-foil-printing-machine.php' => 'Cold Form Foil Printing Machine',
    'laminated-foil-printing-machine.php' => 'Laminated Foil Printing Machine',
    'pvc-film-printing-machine.php' => 'PVC Film Printing Machine',
    'pvdc-coated-film-printing-machine.php' => 'PVDC Coated Film Printing Machine',
    'pet-film-printing-machine.php' => 'PET Film Printing Machine',
    'polyester-film-printing-machine.php' => 'Polyester Film Printing Machine',
    'polypropylene-printing-machine.php' => 'Polypropylene Printing Machine',
    'bopp-film-printing-machine.php' => 'BOPP Film Printing Machine',
    'ldpe-film-printing-machine.php' => 'LDPE Film Printing Machine',
];

$footerProductName = $footerProductNames[$footerCurrentPage] ?? 'Pharmaceutical Foil Printing Machine Range';
$showFooterSeoContent = $footerIsProductPage && !in_array($footerCurrentPage, $footerExcludedPages, true);
?>
<footer id="contact">
    <div class="footer-top">
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-2 col-md-6 col-sm-12 col-12 footer-widget">
                    <div class="footer-section-title">
                        <h5 class="text-white widget-title">About Company</h5>
                    </div>
                    <div class="about">

                        <p>Mohindra Pharmaceutical Foil Printing Machine, Delhi, manufactures high-performance Pharmaceutical Blister Foil Printing Machines for precise printing on aluminium and laminated foils. Our machines ensure clear batch codes, expiry dates, logos, barcodes, and consistent print quality.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 col-sm-12 col-12 footer-widget">
                    <div class="footer-section-title">
                        <h5 class="text-white widget-title">Quick Links</h5>
                    </div>
                    <ul class="quick-link-list">
                        <li><a href="<?php echo $rootPrefix; ?>./">Home</a></li>
                        <li><a href="<?php echo $rootPrefix; ?>about.php">About Us</a></li>
                        <li><a href="<?php echo $rootPrefix; ?>products.php">Products</a></li>
                        <li><a href="<?php echo $rootPrefix; ?>blog.php">Blog</a></li>
                        <li><a href="<?php echo $rootPrefix; ?>contact.php">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 col-sm-12 col-12 footer-widget">
                    <div class="footer-section-title">
                        <h5 class="text-white widget-title">Our Products</h5>
                    </div>
                    <ul class="quick-link-list">
                        <li><a href="<?php echo $rootPrefix; ?>products.php">Pharmaceutical Foil Printing Machines</a>
                        </li>
                        <li><a href="<?php echo $rootPrefix; ?>alu-alu-foil-printing-machine.php">Alu Alu Foil Printing Machine</a></li>
                        <li><a href="<?php echo $rootPrefix; ?>pvc-film-printing-machine.php">PVC / PVDC Film Printing</a></li>
                        <li><a href="<?php echo $rootPrefix; ?>laminated-foil-printing-machine.php">Laminated Foil Printing Machine</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 col-sm-12 col-12 footer-widget">
                    <div class="footer-section-title">
                        <h5 class="text-white widget-title">Contact Details</h5>
                    </div>
                    <ul class="contact-link-list">
                        <li>RZ-73, Nursingh Garden, Near Khayala Village, New Delhi - 110018</li>
                        <li><a href="tel:+919988440777">+91-99884 40777</a></li>
                        <li><a href="mailto:info@mohindraroto.com">info@mohindraroto.com</a></li>
                        <li><a href="https://wa.me/919988440777" target="_blank" rel="noopener">WhatsApp: +91-99884 40777</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 col-sm-12 col-12 footer-widget" id="services">
                    <div class="footer-section-title">
                        <h5 class="text-white widget-title">Our Locations</h5>
                    </div>
                    <ul class="quick-link-list">
                        <li><a href="https://www.google.com/maps?q=DSIIDC+Industrial+Area+Sector+1+Bawana+Delhi+110039"
                                target="_blank" rel="noopener">B-143, DSIIDC Industrial Area, Sector 1, Bawana, Delhi -
                                110039</a></li>
                        <li><a href="https://www.google.com/maps?q=HSIIDC+Barhi+Phase+1+Haryana+131101" target="_blank"
                                rel="noopener">HSIIDC, Plot No. 414, Phase-1, Barhi, Haryana - 131101</a></li>
                        <li><a href="https://www.google.com/maps?q=IMT+Kharkhoda+Sector+53+Sonipat+131402"
                                target="_blank" rel="noopener">HSIIDC, Plot No. 130, IMT Kharkhoda, Phase IV, Sector 53,
                                Sonipat - 131402</a></li>
                        <li><a href="https://www.google.com/maps?q=Barhi+Industrial+Area+Haryana+131101" target="_blank"
                                rel="noopener">Plot No. 414, Barhi Industrial Area, Barhi, Haryana - 131101</a></li>
                    </ul>
                </div>
            </div>
            <div class="mmw-map-box">
                <h5 class="text-white">Google Map Section</h5><iframe
                    title="Pharmaceutical Foil Printing Machines Google Map"
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d112031.32099736526!2d76.9578481!3d28.660354!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d0480c0000001%3A0x42074c2c8ead93e9!2sMOHINDRA%20MECHANICAL%20WORKS!5e0!3m2!1sen!2sin!4v1782281603978!5m2!1sen!2sin"
                    loading="lazy"></iframe>
            </div>

        </div>
    </div>
    <div class="copyright">
        <div class="auto-container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 col-sm-12 col-12 copyright-text">
                    <p>
                        &copy; 2026
                        <a href="<?php echo $rootPrefix; ?>./" style="color:#F4C600;">
                            Pharmaceutical Foil Printing Machine
                        </a>.
                        All Rights Reserved.
                        Designed &amp; Developed By
                        <a href="<?php echo $rootPrefix; ?>./" style="color:#F4C600;">
                            Mohindra Mechanical Works
                        </a>
                    </p>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                    <ul class="mmw-legal-links">
                        <li><a href="<?php echo $rootPrefix; ?>Privacy-Policy.php">Privacy Policy</a></li>
                        <li><a href="<?php echo $rootPrefix; ?>Terms-Conditions.php">Terms &amp; Conditions</a></li>
                        <li><a href="<?php echo $rootPrefix; ?>Disclaimer.php">Disclaimer</a></li>
                        <li><a href="<?php echo $rootPrefix; ?>Sitemap.php">Sitemap</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- END FOOTER -->

<nav class="mmw-mobile-enquiry-bar" aria-label="Quick contact">
    <a class="mmw-mobile-enquiry-side" href="https://www.google.com/maps/place/MOHINDRA+MECHANICAL+WORKS/"
        target="_blank" rel="noopener" aria-label="Open location">
        <i class="icofont icofont-location-pin"></i>
    </a>
    <button type="button" class="header-enquiry-btn mmw-mobile-enquiry-main">
        <i class="icofont icofont-home"></i> Enquiry Now!
    </button>
    <a class="mmw-mobile-enquiry-side"
        href="https://wa.me/919988440777?text=Hello%2C%20I%20have%20a%20machine%20enquiry." target="_blank"
        rel="noopener" aria-label="Enquire on WhatsApp">
        <i class="icofont icofont-social-whatsapp"></i>
    </a>
</nav>

<?php include_once __DIR__ . '/modal.php'; ?>

<!-- Latest jQuery -->
<script src="<?php echo $rootPrefix; ?>assets/js/jquery-2.2.4.min.js"></script>
<!-- popper js -->
<script src="<?php echo $rootPrefix; ?>assets/bootstrap/js/popper.min.js"></script>
<!-- Latest compiled and minified Bootstrap -->
<script src="<?php echo $rootPrefix; ?>assets/bootstrap/js/bootstrap.min.js"></script>
<!-- meanmenu min js  -->
<script src="<?php echo $rootPrefix; ?>assets/js/jquery.meanmenu.min.js"></script>
<!-- scripts js -->
<script src="<?php echo $rootPrefix; ?>assets/js/scripts.js?v=20260702-2"></script>
<script>
    window.MMW_SITE_ROOT = "<?php echo htmlspecialchars($siteRoot, ENT_QUOTES, 'UTF-8'); ?>";
</script>
<script>
    (function() {
        function onIdle(callback) {
            if ('requestIdleCallback' in window) {
                requestIdleCallback(callback, {
                    timeout: 2500
                });
                return;
            }
            setTimeout(callback, 1800);
        }

        function loadScript(src, callback) {
            var script = document.createElement('script');
            script.src = src;
            script.async = true;
            if (callback) {
                script.onload = callback;
            }
            document.body.appendChild(script);
        }

        function initReviewSlider() {
            if (!window.jQuery || !jQuery.fn.owlCarousel) {
                return;
            }
            var slider = jQuery('.testimonial-slider');
            if (!slider.length || slider.hasClass('owl-loaded')) {
                return;
            }
            slider.owlCarousel({
                loop: true,
                margin: 24,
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
        }

        onIdle(function() {
            [
                window.MMW_SITE_ROOT + 'assets/prettyphoto/js/jquery.prettyPhoto.js',
                window.MMW_SITE_ROOT + 'assets/venobox/js/venobox.min.js',
                window.MMW_SITE_ROOT + 'assets/js/jquery.mixitup.min.js',
                window.MMW_SITE_ROOT + 'assets/js/jquery.appear.js',
                window.MMW_SITE_ROOT + 'assets/js/jquery.inview.min.js',
                window.MMW_SITE_ROOT + 'assets/js/scrolltopcontrol.js',
                window.MMW_SITE_ROOT + 'assets/js/wow.min.js'
            ].forEach(function(src) {
                loadScript(src);
            });

            loadScript(window.MMW_SITE_ROOT + 'assets/owlcarousel/js/owl.carousel.min.js', initReviewSlider);

            var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!reducedMotion && (!window.matchMedia || !window.matchMedia('(max-width: 767px)').matches)) {
                loadScript('https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js', function() {
                    loadScript(window.MMW_SITE_ROOT + 'assets/js/mmw-three-bg.js?v=20260702-5');
                });
            }
        });
    }());
</script>
<script src="<?php echo $rootPrefix; ?>floating-icons.js?v=20260626-4" defer></script>
  <script src="<?php echo $rootPrefix; ?>assets/js/tractor-showroom.js?v=20260730-36" defer></script>
<script src="<?php echo $rootPrefix; ?>assets/js/form-validation.js?v=20260702-1" defer></script>

<script>
    (function() {
        var banner = document.querySelector('.mmw-products-hero .auto-container');
        var mainImage = document.querySelector('.mmw-product-main-image img');
        if (banner && mainImage && !banner.querySelector('.mmw-banner-product-visual')) {
            var visual = document.createElement('div');
            visual.className = 'mmw-banner-product-visual';
            var img = mainImage.cloneNode(true);
            img.removeAttribute('loading');
            img.removeAttribute('itemprop');
            visual.appendChild(img);
            banner.appendChild(visual);
        }
    }());
</script>
<script>
    (function() {
        const slides = document.querySelectorAll(".mmw-machine-slide");
        const dots = document.querySelectorAll(".mmw-machine-dots span");
        let currentSlide = 0;

        if (!slides.length || !dots.length) {
            return;
        }

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove("active"));
            dots.forEach(dot => dot.classList.remove("active"));

            slides[index].classList.add("active");
            dots[index].classList.add("active");
        }

        dots.forEach((dot, index) => {
            dot.addEventListener("click", () => {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });

        setInterval(() => {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }, 4500);
    }());
</script>

<script>
    (function() {
        const banner = document.querySelector(".mmw-hero-banner");
        if (!banner) {
            return;
        }

        const slides = banner.querySelectorAll(".mmw-hero-slide");
        const dots = banner.querySelectorAll(".mmw-dots span");
        let currentSlide = 0;

        if (!slides.length || !dots.length) {
            return;
        }

        function showSlide(index) {
            currentSlide = index;
            slides.forEach(slide => slide.classList.remove("active"));
            dots.forEach(dot => dot.classList.remove("active"));

            slides[index].classList.add("active");
            dots[index].classList.add("active");
        }

        dots.forEach((dot, index) => {
            dot.addEventListener("click", () => showSlide(index));
            dot.addEventListener("keydown", event => {
                if (event.key === "Enter" || event.key === " ") {
                    event.preventDefault();
                    showSlide(index);
                }
            });
        });

        setInterval(() => {
            showSlide((currentSlide + 1) % slides.length);
        }, 4800);
    }());
</script>

<script>
    document.querySelectorAll('form[action$="sendmail.php"]').forEach(function(form) {
        form.addEventListener('submit', function() {
            setTimeout(function() {
                form.reset();
            }, 0);
        });
    });

    function googleTranslateElementInit() {
        if (!window.google || !google.translate) {
            return;
        }
        var translateOptions = {
            pageLanguage: 'en',
            includedLanguages: 'en,hi,pa,gu,mr,ta,te,bn,kn,ml,ur,ne,si,ar,fr,de,es,pt,ru,zh-CN,ja,ko,id,ms,th,vi,tr,it,nl,pl,uk',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        };
        if (document.getElementById('google_translate_element')) {
            new google.translate.TranslateElement(translateOptions, 'google_translate_element');
        }
        if (document.getElementById('google_translate_element_mobile')) {
            new google.translate.TranslateElement(translateOptions, 'google_translate_element_mobile');
        }
    }
</script>
<script>
    (function() {
        function loadTranslate() {
            var script = document.createElement('script');
            script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
            script.async = true;
            document.body.appendChild(script);
        }

        if ('requestIdleCallback' in window) {
            requestIdleCallback(loadTranslate, {
                timeout: 3000
            });
            return;
        }
        setTimeout(loadTranslate, 2200);
    }());
</script>
<script>
    (function() {
        var productPage = document.querySelector('.mmw-products-page');
        if (!productPage) {
            document.querySelectorAll('.mmw-search-clear').forEach(function(button) {
                button.addEventListener('click', function() {
                    var form = button.closest('form');
                    var input = form ? form.querySelector('input[name="search"]') : null;
                    if (input) {
                        input.value = '';
                        input.focus();
                    }
                });
            });
            return;
        }

        var params = new URLSearchParams(window.location.search);
        var searchTerm = (params.get('search') || '').trim().toLowerCase();
        var cards = Array.prototype.slice.call(document.querySelectorAll(
            '.mmw-products-simple-list .mmw-product-card'));
        var head = productPage.querySelector('.mmw-products-simple-head');
        var empty = document.createElement('div');
        empty.className = 'mmw-product-search-empty';
        empty.hidden = true;
        empty.innerHTML =
            '<h3>No matching product found</h3><p>Please try another machine name, foil type, film type, or packaging keyword.</p>';
        productPage.querySelector('.auto-container').appendChild(empty);

        function normalize(text) {
            return String(text || '').toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();
        }

        function applyProductSearch(term) {
            var cleanTerm = normalize(term);
            var shown = 0;

            cards.forEach(function(card) {
                var link = card.querySelector('a[href]');
                var haystack = normalize(card.textContent + ' ' + (link ? link.getAttribute('href') : ''));
                var words = cleanTerm.split(' ').filter(Boolean);
                var isMatch = !cleanTerm || words.every(function(word) {
                    return haystack.indexOf(word) !== -1;
                });
                card.hidden = !isMatch;
                card.classList.toggle('mmw-search-hidden', !isMatch);
                if (isMatch) {
                    shown += 1;
                }
            });

            empty.hidden = shown !== 0;

            if (head && cleanTerm) {
                head.setAttribute('data-search-active', 'true');
                head.querySelector('p').textContent = shown + ' product result' + (shown === 1 ? '' : 's') +
                    ' found for "' + term + '".';
            }
        }

        if (searchTerm) {
            applyProductSearch(params.get('search'));
            productPage.scrollIntoView({
                block: 'start'
            });
        }

        document.querySelectorAll('.mmw-search-clear').forEach(function(button) {
            button.addEventListener('click', function() {
                var form = button.closest('form');
                var input = form ? form.querySelector('input[name="search"]') : null;
                if (!input) {
                    return;
                }
                input.value = '';
                input.focus();
                if (window.location.pathname.indexOf('products.php') !== -1 && searchTerm) {
                    window.location.href = 'products.php';
                }
            });
        });
    }());
</script>
<script>
    jQuery(document).ready(function() {
        function applyProductFilter(button) {
            var filter = button.data('filter');

            jQuery('.mmw-product-filter .filter').removeClass('active');
            button.addClass('active');

            jQuery('.mmw-product-card').each(function() {
                var categories = String(jQuery(this).data('category') || '');
                jQuery(this).toggleClass('is-hidden', filter !== 'all' && categories.indexOf(
                    filter) === -1);
            });
        }

        jQuery('.mmw-product-filter .filter').on('click', function() {
            applyProductFilter(jQuery(this));
        }).on('keydown', function(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                applyProductFilter(jQuery(this));
            }
        });

        if (!jQuery.fn.revolution) {
            return;
        }
        jQuery('.tp-banner').show().revolution({
            dottedOverlay: "none",
            delay: 16000,
            startwidth: 1170,
            startheight: 550,
            hideThumbs: 200,

            thumbWidth: 100,
            thumbHeight: 50,
            thumbAmount: 5,

            navigationType: "bullet",
            navigationArrows: "solo",
            navigationStyle: "preview2",

            touchenabled: "on",
            onHoverStop: "on",

            swipe_velocity: 0.7,
            swipe_min_touches: 1,
            swipe_max_touches: 1,
            drag_block_vertical: false,

            parallax: "mouse",
            parallaxBgFreeze: "on",
            parallaxLevels: [7, 4, 3, 2, 5, 4, 3, 2, 1, 0],

            keyboardNavigation: "off",

            navigationHAlign: "center",
            navigationVAlign: "bottom",
            navigationHOffset: 0,
            navigationVOffset: 20,

            soloArrowLeftHalign: "left",
            soloArrowLeftValign: "center",
            soloArrowLeftHOffset: 20,
            soloArrowLeftVOffset: 0,

            soloArrowRightHalign: "right",
            soloArrowRightValign: "center",
            soloArrowRightHOffset: 20,
            soloArrowRightVOffset: 0,

            shadow: 0,
            fullWidth: "on",
            fullScreen: "off",

            spinner: "spinner4",

            stopLoop: "off",
            stopAfterLoops: -1,
            stopAtSlide: -1,

            shuffle: "off",

            autoHeight: "off",
            forceFullWidth: "off",



            hideThumbsOnMobile: "off",
            hideNavDelayOnMobile: 1500,
            hideBulletsOnMobile: "off",
            hideArrowsOnMobile: "off",
            hideThumbsUnderResolution: 0,

            hideSliderAtLimit: 0,
            hideCaptionAtLimit: 0,
            hideAllCaptionAtLilmit: 0,
            startWithSlide: 0,
            fullScreenOffsetContainer: ""
        });
    }); //ready
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (document.querySelector(".mmw-product-main-image")) {
            return;
        }

        if (window.VenoBox) {
            new VenoBox({
                selector: ".venobox",
                numeration: true,
                infinigall: true,
                spinner: "wave"
            });
        }
    });
</script>

</body>

</html>
