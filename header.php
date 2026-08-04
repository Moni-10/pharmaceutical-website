<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$canonicalBaseUrl = 'https://www.pharmaceuticalfoilprintingmachine.com';
$siteRoot = rtrim(str_replace('\\', '/', __DIR__), '/');
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
$scriptDir = $scriptPath !== '' ? dirname($scriptPath) : '';
$rootPrefix = ($scriptDir !== '' && strcasecmp($scriptDir, $siteRoot) !== 0) ? '../' : '';
$relativeScriptPath = ($scriptPath !== '' && stripos($scriptPath, $siteRoot . '/') === 0)
    ? substr($scriptPath, strlen($siteRoot) + 1)
    : ltrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
$relativeScriptPath = str_replace('\\', '/', $relativeScriptPath);
$relativeScriptPath = preg_replace('#(^|/)index\.php$#i', '$1', $relativeScriptPath);
$canonicalPath = trim($relativeScriptPath, '/') === ''
    ? '/'
    : '/' . trim($relativeScriptPath, '/') . (substr($relativeScriptPath, -1) === '/' ? '/' : '');
$canonicalUrl = rtrim($canonicalBaseUrl, '/') . '/' . ltrim($canonicalPath, '/');
$pageTitle = $pageTitle ?? 'Pharmaceutical Foil Printing Machines';
$pageDescription = $pageDescription ?? 'Pharmaceutical foil printing machines for blister foil, Alu Alu foil, strip foil and pharma packaging applications.';
$pageKeywords = $pageKeywords ?? 'pharmaceutical foil printing machine, blister foil printing machine, alu alu foil printing machine, pharma packaging printing machine';
$pageImage = $pageImage ?? $canonicalBaseUrl . '/assets/images/process/pharma-packaging-products-banner.fast.webp';
$pageRobots = $pageRobots ?? 'index, follow';
$isProductPage = $isProductPage ?? ($currentPage === 'products.php' || strpos($currentPage, 'machine') !== false);
$isBlogPage = $isBlogPage ?? ($currentPage === 'blog.php');
function nav_active($condition)
{
    return $condition ? ' class="active"' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>
    </title>
    <meta name="google-site-verification" content="Cv33tub8XvJf__8TFyh_1dlI38i2fjhhsZJmXMYLOOs" />
    <meta name="description"
        content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="keywords"
        content="<?php echo htmlspecialchars($pageKeywords, ENT_QUOTES, 'UTF-8'); ?>">

    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>" />

    <!-- DNS Preconnect / Preconnect for third-party resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://translate.google.com" crossorigin>
    <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://translate.google.com">
    <link rel="dns-prefetch" href="https://www.googletagmanager.com">
    <?php if ($currentPage === 'index.php') : ?>
        <link rel="preload" href="<?php echo $rootPrefix; ?>assets/images/mobile/banner-1.webp" as="image" type="image/webp" media="(max-width: 767px)" fetchpriority="high">
        <link rel="preload" href="<?php echo $rootPrefix; ?>assets/images/banner/Banner.webp" as="image" type="image/webp" media="(min-width: 768px)" fetchpriority="high">
    <?php endif; ?>

    <!-- Favicon -->
    <link rel="icon" href="/assets/images/favicon.ico" type="image/x-icon" sizes="any">
    <link rel="icon" href="/assets/images/fav.png" type="image/png" sizes="48x48">
    <link rel="apple-touch-icon" href="/assets/images/fav.png">
    <meta name="author" content="Pharmaceutical Foil Printing Machines">
    <meta name="publisher" content="Pharmaceutical Foil Printing Machines | https://pharmaceuticalfoilprintingmachine.com/">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#1A3925">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="format-detection" content="telephone=no">

    <!-- OPEN GRAPH SEO -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Pharmaceutical Foil Printing Machines">
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($pageImage, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:locale" content="en_US">

    <!-- TWITTER CARD SEO -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($pageImage, ENT_QUOTES, 'UTF-8'); ?>">

    <!-- Bootstrap core CSS -->
    <link href="<?php echo $rootPrefix; ?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font  -->
    <link
        href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,500,500i,600,600i,700,700i|Roboto:400,400i,500,500i,700,700i&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,500,500i,600,600i,700,700i|Roboto:400,400i,500,500i,700,700i&display=swap"
            rel="stylesheet">
    </noscript>

    <!-- flaticon icon -->
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/fonts/icon-font.min.css">
    <!-- icofont icon -->
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/fonts/icofont.css">
    <!--- meanmenu Css-->
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/css/meanmenu.min.css" media="all" />
    <!-- animate CSS -->
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/css/animate.css" media="print" onload="this.media='all'">
    <!-- SLIDER REVOLUTION 4.x CSS SETTINGS -->
    <link rel="stylesheet" type="text/css" href="<?php echo $rootPrefix; ?>assets/css/extralayers.css" media="print" onload="this.media='screen'" />
    <!-- venobox -->
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/venobox/css/venobox.css" media="print" onload="this.media='all'" />
    <!-- prettyphoto -->
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/prettyphoto/css/prettyPhoto.css" media="print" onload="this.media='all'" />
    <!--- owl carousel Css-->
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/owlcarousel/css/owl.carousel.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/owlcarousel/css/owl.theme.default.min.css" media="print" onload="this.media='all'">
    <!-- Style CSS -->
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/css/style.css?v=20260729-11">
    <!-- Responsive  CSS -->
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/css/mobile-final.css?v=20260622-5">
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/css/brand-system.css?v=20260702-1">
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/css/tractor-showroom.css?v=20260730-62">
    <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/css/mobile-viewport-fix.css?v=20260730-2">
    <noscript>
        <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/css/animate.css">
        <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/css/extralayers.css">
        <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/venobox/css/venobox.css">
        <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/prettyphoto/css/prettyPhoto.css">
        <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/owlcarousel/css/owl.carousel.min.css">
        <link rel="stylesheet" href="<?php echo $rootPrefix; ?>assets/owlcarousel/css/owl.theme.default.min.css">
    </noscript>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        function mmwLoadAnalytics() {
            if (window.mmwAnalyticsLoaded) {
                return;
            }
            window.mmwAnalyticsLoaded = true;
            var script = document.createElement('script');
            script.src = 'https://www.googletagmanager.com/gtag/js?id=G-3SCS1TMZSR';
            script.async = true;
            document.head.appendChild(script);
            gtag('js', new Date());
            gtag('config', 'G-3SCS1TMZSR');
        }

        if ('requestIdleCallback' in window) {
            requestIdleCallback(mmwLoadAnalytics, {
                timeout: 3500
            });
        } else {
            setTimeout(mmwLoadAnalytics, 2500);
        }
    </script>

    <!-- Organization / Local Business Schema -->
    <script type="application/ld+json">
        <?php
        $schema = [
            "@context" => "https://schema.org",
            "@type" => "LocalBusiness",
            "@id" => $canonicalBaseUrl . "/#organization",
            "name" => "Mohindra Mechanical Works",
            "url" => $canonicalBaseUrl,
            "logo" => $canonicalBaseUrl . "/assets/images/favicon.ico",
            "image" => $canonicalBaseUrl . "/assets/images/favicon.ico",
            "telephone" => "+91-9988440777",
            "email" => "info@mohindraroto.com",
            "address" => [
                "@type" => "PostalAddress",
                "streetAddress" => "RZ-73, Nursing Garden, Near Khyala Village",
                "addressLocality" => "New Delhi",
                "addressRegion" => "Delhi",
                "postalCode" => "110018",
                "addressCountry" => "IN"
            ],
            "contactPoint" => [[
                "@type" => "ContactPoint",
                "telephone" => "+91-9988440777",
                "contactType" => "customer service",
                "areaServed" => "IN",
                "availableLanguage" => [
                    "English",
                    "Hindi"
                ]
            ]],
            "openingHoursSpecification" => [[
                "@type" => "OpeningHoursSpecification",
                "dayOfWeek" => [
                    "Monday",
                    "Tuesday",
                    "Wednesday",
                    "Thursday",
                    "Friday",
                    "Saturday"
                ],
                "opens" => "09:00",
                "closes" => "21:00"
            ]]
        ];

        echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        ?>
    </script>

    <!-- WebSite Schema -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "@id": "<?php echo $canonicalBaseUrl; ?>/#website",
            "url": "<?php echo $canonicalBaseUrl; ?>",
            "name": "Pharmaceutical Foil Printing Machines",
            "description": "Pharmaceutical foil printing machines manufacturer, supplier and exporter in India for blister foil, Alu Alu foil, strip foil and pharma packaging materials.",
            "inLanguage": "en-US",
            "publisher": {
                "@id": "<?php echo $canonicalBaseUrl; ?>/#organization"
            }
        }
    </script>

    <!-- BreadcrumbList Schema -->
    <script type="application/ld+json">
        <?php
        $breadcrumbItems = [[
            "@type" => "ListItem",
            "position" => 1,
            "name" => "Home",
            "item" => $canonicalBaseUrl . "/"
        ]];
        $pathParts = explode('/', trim($canonicalPath, '/'));
        $accumulated = '';
        foreach ($pathParts as $part) {
            if ($part === '' || $part === './') continue;
            $accumulated .= '/' . $part;
            $name = ucwords(str_replace(['-', '_', '.php'], [' ', ' ', ''], $part));
            if ($name === '' || $name === 'Php') continue;
            $breadcrumbItems[] = [
                "@type" => "ListItem",
                "position" => count($breadcrumbItems) + 1,
                "name" => $name,
                "item" => $canonicalBaseUrl . $accumulated
            ];
        }

        echo json_encode([
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "@id" => $canonicalUrl . "#breadcrumb",
            "itemListElement" => $breadcrumbItems
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        ?>
    </script>

    <!-- FAQ Schema -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [{
                    "@type": "Question",
                    "name": "What is a Pharmaceutical Foil Printing Machine?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "A Pharmaceutical Foil Printing Machine is specially designed for printing on aluminum foil used in pharmaceutical blister packaging. It ensures high-quality printing of batch numbers, manufacturing details, branding, and regulatory information with excellent accuracy and consistency."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Do you provide customized Pharmaceutical Foil Printing Machines?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. We offer customized machine solutions based on printing width, number of colors, production capacity, material specifications, and specific pharmaceutical packaging requirements."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Can the machine print batch numbers, expiry dates, and product details?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. The machine is designed to print pharmaceutical packaging information such as batch numbers, expiry dates, manufacturing details, logos, branding elements, and other essential product information with high clarity."
                    }
                }
            ]
        }
    </script>
</head>

<body>
    <a class="mmw-skip-link" href="#page-content">Skip to main content</a>

    <header class="main-header header-2">


        <!-- START LOGO AREA -->
        <div class="logo-area">
            <div class="auto-container">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-12 col-sm-12 col-12">
                        <div class="logo">
                            <a href="<?php echo $rootPrefix; ?>./">
                                <img class="img-fluid site-logo " src="<?php echo $rootPrefix; ?>assets/images/logo-transparent-fast.webp"
                                    alt="Pharmaceutical Foil Printing Machines"
                                    title="Pharmaceutical Foil Printing Machines" width="180" height="120" loading="eager" decoding="async">
                            </a>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-lg-9 col-md-12 col-sm-12 col-12">
                        <div class="mmw-header-contact">
                            <a class="mmw-header-item" href="mailto:info@mohindraroto.com" data-quote-modal>
                                <span class="mmw-header-icon"><i class="lnr lnr-envelope"></i></span>
                                <span><small>Email Us</small><strong>info@mohindraroto.com</strong></span>
                            </a>
                            <a class="mmw-header-item" href="tel:+919988440777">
                                <span class="mmw-header-icon"><i class="lnr lnr-phone"></i></span>
                                <span><small>Call Our Experts</small><strong>+91-99884 40777</strong></span>
                            </a>
                            <a class="mmw-header-quote mmw-market-toplink" href="<?php echo $rootPrefix; ?>marketare.php">
                                Market Area <i class="icofont icofont-long-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <!-- end col -->
                </div>
            </div>
        </div>
        <!-- END LOGO AREA -->

        <!-- START NAVIGATION AREA -->
        <div class="sticky-menu">
            <div class="mainmenu-area">
                <div class="auto-container">
                    <div class="row">
                        <div class="col-lg-9 d-none d-lg-block d-md-none">
                            <nav class="navbar navbar-expand-lg justify-content-left">
                                <ul class="navbar-nav">
                                    <li<?php echo nav_active($currentPage === './' && $rootPrefix === ''); ?>><a
                                            href="<?php echo $rootPrefix; ?>./" class="nav-link">Home</a></li>
                                        <li<?php echo nav_active($currentPage === 'about.php'); ?>><a
                                                href="<?php echo $rootPrefix; ?>about.php" class="nav-link">Company
                                                Profile
                                            </a></li>
                                            <li
                                                class="dropdown product-menu<?php echo $isProductPage ? ' active' : ''; ?>">
                                                <a href="<?php echo $rootPrefix; ?>products.php"
                                                    class="nav-link">Products</a>
                                                <ul class="dropdown-menu product-mega-menu">
                                                    <li class="menu-heading">Pharmaceutical Foil Printing Machines</li>

                                                    <li><a href="pharmaceutical-blister-foil-printing-machine.php">Pharmaceutical
                                                            Blister Foil Printing Machine</a></li>
                                                    <li><a href="alu-alu-packaging-foil-printing-machine.php">Alu Alu
                                                            Packaging
                                                            Foil Printing Machine</a></li>
                                                    <li><a href="aluminum-foil-printing-machine-for-pharma.php">Aluminum
                                                            Foil
                                                            Printing Machine For Pharma</a></li>
                                                    <li><a href="medicine-foil-printing-machine.php">Medicine Foil
                                                            Printing
                                                            Machine</a></li>
                                                    <li><a href="blister-foil-printing-machine.php">Blister Foil
                                                            Printing
                                                            Machine</a></li>
                                                    <li><a href="pharma-packaging-printing-machine.php">Pharma Packaging
                                                            Printing Machine</a></li>
                                                    <li><a href="pharma-blister-packing-printing-machine.php">Pharma
                                                            Blister
                                                            Packing Printing Machine</a></li>
                                                    <li><a href="pharma-strip-packing-foil-printing-machine.php">Pharma
                                                            Strip
                                                            Packing Foil Printing Machine</a></li>
                                                    <li><a href="capsule-packaging-foil-printing-machine.php">Capsule
                                                            Packaging
                                                            Foil Printing Machine</a></li>
                                                    <li><a href="pharmaceutical-aluminum-foil-printing-machine.php">Pharmaceutical
                                                            Aluminum Foil Printing Machine</a></li>

                                                    <li><a href="automatic-pharmaceutical-foil-printing-machine.php">Automatic
                                                            Pharmaceutical Foil Printing Machine</a></li>
                                                    <li><a href="high-speed-blister-foil-printing-machine.php">High-Speed
                                                            Blister Foil Printing Machine</a></li>
                                                    <li><a href="industrial-pharma-foil-printing-machine.php">Industrial
                                                            Pharma
                                                            Foil Printing Machine</a></li>

                                                    <li><a href="pvc-film-printing-machine.php">PVC Film Printing
                                                            Machine</a>
                                                    </li>
                                                    <li><a href="pvdc-coated-film-printing-machine.php">PVDC Coated Film
                                                            Printing Machine</a></li>
                                                    <li><a href="alu-alu-foil-printing-machine.php">Alu Alu Foil
                                                            Printing
                                                            Machine</a></li>
                                                    <li><a href="cold-form-foil-printing-machine.php">Cold Form Foil
                                                            Printing
                                                            Machine</a></li>
                                                    <li><a href="pet-film-printing-machine.php">PET Film Printing
                                                            Machine</a>
                                                    </li>
                                                    <li><a href="polyester-film-printing-machine.php">Polyester Film
                                                            Printing
                                                            Machine</a></li>
                                                    <li><a href="bopp-film-printing-machine.php">BOPP Film Printing
                                                            Machine</a>
                                                    </li>
                                                    <li><a href="ldpe-film-printing-machine.php">LDPE Film Printing
                                                            Machine</a>
                                                    </li>
                                                    <li><a href="polypropylene-printing-machine.php">Polypropylene
                                                            Printing
                                                            Machine</a></li>
                                                    <li><a href="laminated-foil-printing-machine.php">Laminated Foil
                                                            Printing
                                                            Machine</a></li>
                                                    <li><a href="alu-alu-blister-foil-printing-machine.php">Alu-Alu
                                                            Blister Foil
                                                            Printing Machine</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="javascript:void(0);"
                                                    class="nav-link" data-catalogue-modal>Catelogue</a>
                                            </li>

                                            <li<?php echo nav_active($currentPage === 'exhibition.php'); ?>><a
                                                    href="<?php echo $rootPrefix; ?>exhibition.php"
                                                    class="nav-link">Exhibition</a></li>
                                                <li<?php echo nav_active($isBlogPage); ?>><a
                                                        href="<?php echo $rootPrefix; ?>blog.php"
                                                        class="nav-link">Blog</a></li>
                                                    <li<?php echo nav_active($currentPage === 'contact.php'); ?>><a
                                                            href="<?php echo $rootPrefix; ?>contact.php"
                                                            class="nav-link">Contact Us</a></li>
                                </ul>
                                <button type="button" class="header-enquiry-btn">
                                    Enquiry
                                </button>
                            </nav>
                        </div>
                        <div class="col-lg-3 col-md-12 d-lg-block d-md-block">
                            <div class="header-search">
                                <div class="mmw-header-tools">
                                    <form class="mmw-header-search-form" action="<?php echo $rootPrefix; ?>products.php"
                                        method="get">
                                        <div class="form-group">
                                            <input class="form-control" name="search"
                                                value="<?php echo htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                placeholder="Search products..." type="search">
                                            <button type="submit" class="btn mmw-search-submit"
                                                aria-label="Search">Search</button>
                                        </div>
                                    </form>
                                    <div class="mmw-translate-wrap">
                                        <button class="mmw-translate-toggle" type="button"
                                            aria-label="Translate website">
                                            <i class="icofont icofont-globe"></i>
                                        </button>
                                        <div id="google_translate_element" class="mmw-google-translate"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--- END CONTAINER -->
            </div>
            <!-- END NAVIGATION AREA -->

            <!-- MOBILE-MENU-AREA START -->
            <div class="mobile-menu-area d-block d-lg-none d-md-block">
                <div class="col-md-7">
                    <div class="mobile-menu">
                        <nav id="dropdown">
                            <ul class="navbar-nav">
                                <li class="mmw-mobile-search-item">
                                    <form class="mmw-mobile-search-form" action="<?php echo $rootPrefix; ?>products.php"
                                        method="get">
                                        <input name="search"
                                            value="<?php echo htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            placeholder="Search products..." type="search">
                                        <button type="submit">Search</button>
                                    </form>
                                    <div class="mmw-mobile-translate-wrap">
                                        <button class="mmw-mobile-translate-toggle" type="button"
                                            aria-label="Translate website">
                                            <i class="icofont icofont-globe"></i>
                                        </button>
                                        <div id="google_translate_element_mobile" class="mmw-google-translate"></div>
                                    </div>
                                </li>
                                <li<?php echo nav_active($currentPage === './' && $rootPrefix === ''); ?>><a
                                        href="<?php echo $rootPrefix; ?>./">Home</a>
                                    </li>
                                    <li<?php echo nav_active($currentPage === 'about.php'); ?>>
                                        <a href="<?php echo $rootPrefix; ?>about.php">Company Profile</a>
                                        </li>
                                        <li<?php echo nav_active($isProductPage); ?>><a
                                                href="<?php echo $rootPrefix; ?>products.php">Products</a>
                                            <ul>

                                                <li><a href="pharmaceutical-blister-foil-printing-machine.php">Pharmaceutical
                                                        Blister Foil Printing Machine</a></li>
                                                <li><a href="alu-alu-packaging-foil-printing-machine.php">Alu Alu
                                                        Packaging Foil
                                                        Printing Machine</a></li>
                                                <li><a href="aluminum-foil-printing-machine-for-pharma.php">Aluminum
                                                        Foil
                                                        Printing Machine For Pharma</a></li>
                                                <li><a href="medicine-foil-printing-machine.php">Medicine Foil
                                                        Printing
                                                        Machine</a></li>
                                                <li><a href="blister-foil-printing-machine.php">Blister Foil
                                                        Printing
                                                        Machine</a></li>
                                                <li><a href="pharma-packaging-printing-machine.php">Pharma Packaging
                                                        Printing
                                                        Machine</a></li>
                                                <li><a href="pharma-blister-packing-printing-machine.php">Pharma
                                                        Blister Packing
                                                        Printing Machine</a></li>
                                                <li><a href="pharma-strip-packing-foil-printing-machine.php">Pharma
                                                        Strip
                                                        Packing Foil Printing Machine</a></li>
                                                <li><a href="capsule-packaging-foil-printing-machine.php">Capsule
                                                        Packaging Foil
                                                        Printing Machine</a></li>
                                                <li><a href="pharmaceutical-aluminum-foil-printing-machine.php">Pharmaceutical
                                                        Aluminum Foil Printing Machine</a></li>

                                                <li><a href="automatic-pharmaceutical-foil-printing-machine.php">Automatic
                                                        Pharmaceutical Foil Printing Machine</a></li>
                                                <li><a href="high-speed-blister-foil-printing-machine.php">High-Speed
                                                        Blister
                                                        Foil Printing Machine</a></li>
                                                <li><a href="industrial-pharma-foil-printing-machine.php">Industrial
                                                        Pharma Foil
                                                        Printing Machine</a></li>

                                                <li><a href="pvc-film-printing-machine.php">PVC Film Printing
                                                        Machine</a></li>
                                                <li><a href="pvdc-coated-film-printing-machine.php">PVDC Coated Film
                                                        Printing
                                                        Machine</a></li>
                                                <li><a href="alu-alu-foil-printing-machine.php">Alu Alu Foil
                                                        Printing
                                                        Machine</a></li>
                                                <li><a href="cold-form-foil-printing-machine.php">Cold Form Foil
                                                        Printing
                                                        Machine</a></li>
                                                <li><a href="pet-film-printing-machine.php">PET Film Printing
                                                        Machine</a></li>
                                                <li><a href="polyester-film-printing-machine.php">Polyester Film
                                                        Printing
                                                        Machine</a></li>
                                                <li><a href="bopp-film-printing-machine.php">BOPP Film Printing
                                                        Machine</a></li>
                                                <li><a href="ldpe-film-printing-machine.php">LDPE Film Printing
                                                        Machine</a></li>
                                                <li><a href="polypropylene-printing-machine.php">Polypropylene
                                                        Printing
                                                        Machine</a></li>
                                                <li><a href="laminated-foil-printing-machine.php">Laminated Foil
                                                        Printing
                                                        Machine</a></li>
                                                <li><a href="alu-alu-blister-foil-printing-machine.php">Alu-Alu
                                                        Blister Foil
                                                        Printing Machine</a></li>
                                            </ul>
                                            </li>

                                            <li<?php echo nav_active($currentPage === 'exhibition.php'); ?>><a
                                                    href="<?php echo $rootPrefix; ?>exhibition.php">Exhibition</a></li>
                                                <li<?php echo nav_active($isBlogPage); ?>>
                                                    <a href="<?php echo $rootPrefix; ?>blog.php">Blog</a>
                                                    </li>
                                                    <li<?php echo nav_active($currentPage === 'contact.php'); ?>>
                                                        <a href="<?php echo $rootPrefix; ?>contact.php">Contact Us</a>
                                                        </li>
                                                        <li<?php echo nav_active($currentPage === 'marketare.php'); ?>>
                                                            <a href="<?php echo $rootPrefix; ?>marketare.php">Market
                                                                Area</a>
                                                            </li>

                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- MOBILE-MENU-AREA END -->
    </header>
