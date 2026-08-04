<?php
$pageTitle = "Contact Us | Pharmaceutical Foil Printing Machine Manufacturer";
$pageDescription = "Contact Mohindra Mechanical Works for pharmaceutical foil printing machines. Get expert assistance, quotations, technical details and export inquiries.";
$pageKeywords = "contact pharmaceutical foil printing machine manufacturer, contact pharma foil printing machine supplier, pharmaceutical foil printing machines inquiry, blister foil printing machine manufacturer, alu alu foil printing machine supplier, pharma packaging printing machine manufacturer";
include('header.php');
?>

<section class="mmw-inner-banner mmw-contact-banner" aria-label="Contact page banner">
    <div class="auto-container">
        <div class="mmw-inner-banner-content">
            <span>Machine Enquiry</span>
            <h1>Contact For Pharmaceutical Foil Printing &amp; Lamination Machines</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<section class="section-padding mmw-contact-page" id="contact-page">
    <div class="auto-container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>Contact Us</h2><span class="line"></span>
                    <p>Get in touch with Mohindra Pharmaceutical Foil Printing Machine for advanced pharmaceutical foil printing machines. We offer customized solutions for blister foil, Alu Alu foil, strip foil, PVC, PVDC, PET, and laminated pharmaceutical film printing applications.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mmw-contact-card mmw-contact-details-card">
                    <span class="mmw-contact-eyebrow">Get In Touch</span>
                    <h3>Contact Details</h3>

                    <div class="mmw-office-block">
                        <h4>Main Office - Delhi</h4>
                        <a class="mmw-office-link"
                            href="https://maps.google.com/?q=MOHINDRA+MECHANICAL+WORKS"
                            target="_blank" rel="noopener noreferrer">
                            RZ-73, Nursingh Garden, Near Khayala Village, New Delhi, Delhi – 110018
                        </a>
                    </div>

                    <div class="mmw-office-block">
                        <h4>Other Offices</h4>

                        <ul class="mmw-office-list">

                            <li>
                                <a href="https://maps.google.com/?q=MMW+Mohindra+Machine+Company+Bawana"
                                    target="_blank" rel="noopener noreferrer">
                                    B-143, DSIIDC Industrial Area, Sector-1, Bawana, Delhi – 110039
                                </a>
                            </li>

                            <li>
                                <a href="https://maps.google.com/?q=Mohindra+Engineering+Works+Barhi"
                                    target="_blank" rel="noopener noreferrer">
                                    Plot No. 414, HSIIDC, Phase-1, Barhi Industrial Area, Sonipat, Haryana – 131101
                                </a>
                            </li>

                            <li>
                                <a href="https://maps.google.com/?q=Mohindra+Machine+Company+IMT+Kharkhoda"
                                    target="_blank" rel="noopener noreferrer">
                                    Plot No. 130, HSIIDC, IMT Kharkhoda, Phase-IV, Sector-53, Sonipat, Haryana – 131402
                                </a>
                            </li>

                        </ul>
                    </div>

                    <p><strong>Working Hours</strong><br>
                        Monday to Saturday: 10:00 AM - 6:30 PM
                    </p>

                    <div class="mmw-page-actions">
                        <a class="mmw-hero-primary-btn" href="tel:+919988440777">Call Now</a>
                        <a class="mmw-hero-outline-btn"
                            href="https://wa.me/919988440777"
                            target="_blank" rel="noopener">
                            WhatsApp Us
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mmw-contact-form-box">
                    <span class="mmw-contact-eyebrow">Quick Enquiry</span>
                    <h3>Send Your Requirement</h3>
                    <p>Share your product, material, roll width, speed requirement and automation needs. Our team
                        will suggest the right machine configuration.</p>
                    <form action="sendmail.php" method="post" autocomplete="off">
                        <input type="hidden" name="subject" value="Pharmaceutical Foil Printing Machines Contact Page Enquiry">
                        <input type="hidden" name="source" value="contact">
                        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true"
                            style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;">

                        <div class="row g-3">
                            <div class="col-12 ">
                                <div class="form-floating">
                                    <input class="form-control" id="contactName" type="text" name="name"
                                        placeholder="Your Name" required>
                                    <label for="contactName">Your Name</label>
                                </div>
                            </div>
                            <div class="col-12 ">
                                <div class="form-floating">
                                    <input class="form-control" id="contactEmail" type="email" name="email"
                                        placeholder="Your Email" required>
                                    <label for="contactEmail">Your Email</label>
                                </div>
                            </div>
                            <div class="col-12 ">
                                <div class="form-floating">
                                    <input class="form-control" id="contactPhone" type="tel" name="phone"
                                        placeholder="Phone" required pattern="[0-9]{10}" maxlength="10" minlength="10"
                                        title="Please enter valid 10 digit number">
                                    <label for="contactPhone">Your Phone</label>
                                </div>
                            </div>
                            <div class="col-12 ">
                                <div class="form-floating">
                                    <input class="form-control" id="contactCompany" type="text" name="company"
                                        placeholder="Company Name">
                                    <label for="contactCompany">Company Name</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <select class="form-control" id="contactProduct" name="product" required>
                                        <?php include __DIR__ . '/product-options.php'; ?>
                                    </select>
                                    <label for="contactProduct">Products</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" id="contactMessage" name="message"
                                        placeholder="Leave a message here" required></textarea>
                                    <label for="contactMessage">Message</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn quote-submit-btn w-100 py-3" type="submit">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-padding bg-gray">
    <div class="auto-container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>Find Us</h2><span class="line"></span>
                    <p>Visit or contact our New Delhi office for machine consultation, quotations and support.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="mmw-contact-mini"><i class="icofont icofont-phone"></i>
                    <h4>Call</h4>
                    <p><a href="tel:+919988440777">+91-99884 40777</a></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="mmw-contact-mini"><i class="icofont icofont-envelope"></i>
                    <h4>Email</h4>
                    <p><a href="mailto:info@mohindraroto.com">info@mohindraroto.com</a></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="mmw-contact-mini"><i class="icofont icofont-social-whatsapp"></i>
                    <h4>WhatsApp</h4>
                    <p><a href="https://wa.me/919988440777" target="_blank" rel="noopener">Send Message</a></p>
                </div>
            </div>
            <div class="container-fluid p-0 mt-5">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d112031.32099736526!2d76.9578481!3d28.660354!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d0480c0000001%3A0x42074c2c8ead93e9!2sMOHINDRA%20MECHANICAL%20WORKS!5e0!3m2!1sen!2sin!4v1782281603978!5m2!1sen!2sin"
                    width="100%" height="450" style="border:0; width:100%; height:450px; display:block;"
                    allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php') ?>