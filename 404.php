<?php
$pageTitle = 'Page Not Found | Pharmaceutical Foil Printing Machines';
$pageDescription = 'The requested page could not be found.';
$pageRobots = 'noindex, follow';
include('header.php');
?>

<section class="mmw-inner-banner mmw-products-hero" aria-label="Page not found">
    <div class="auto-container">
        <div class="mmw-inner-banner-content">
            <span>404 Error</span>
            <h1>Page Not Found</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo $rootPrefix; ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Page Not Found</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<main class="section-padding">
    <div class="auto-container text-center">
        <h2>We could not find that page.</h2>
        <p>The page may have moved, or the URL may be incorrect. You can continue from our main product range.</p>
        <a class="mmw-primary-action" href="<?php echo $rootPrefix; ?>products.php">View Products
            <i class="icofont icofont-long-arrow-right"></i></a>
    </div>
</main>

<?php include('footer.php'); ?>
