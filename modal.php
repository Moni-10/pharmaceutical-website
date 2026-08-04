<?php
if (defined('MMW_QUOTE_MODAL_INCLUDED')) {
  return;
}

define('MMW_QUOTE_MODAL_INCLUDED', true);
?>

<div class="modal fade quote-modal" id="quoteModal" tabindex="-1" aria-labelledby="quoteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="quote-modal-confetti" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span><span></span><span></span>
      </div>
      <div class="quote-modal-header">
        <span>Quick Machine Enquiry</span>
        <h4 id="quoteModalLabel">Send Enquiry</h4>
        <button type="button" class="quote-modal-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>

      <div class="quote-modal-body">
        <aside class="quote-modal-aside">
          <div class="quote-modal-orbits" aria-hidden="true">
            <span></span><span></span><span></span><span></span>
          </div>
          <div class="quote-modal-illustration" aria-hidden="true">
            <img class="quote-modal-machine" src="<?php echo htmlspecialchars(($siteRoot ?? '') . 'assets/images/process/pharma-foil-machine-use.fast.webp', ENT_QUOTES, 'UTF-8'); ?>" alt="">
            <img class="quote-modal-float quote-modal-mail" src="<?php echo htmlspecialchars(($siteRoot ?? '') . 'icon/gmail.png', ENT_QUOTES, 'UTF-8'); ?>" alt="">
            <img class="quote-modal-float quote-modal-call" src="<?php echo htmlspecialchars(($siteRoot ?? '') . 'icon/call.png', ENT_QUOTES, 'UTF-8'); ?>" alt="">
            <img class="quote-modal-float quote-modal-whatsapp" src="<?php echo htmlspecialchars(($siteRoot ?? '') . 'icon/whatsapp.png', ENT_QUOTES, 'UTF-8'); ?>" alt="">
          </div>
          <span>Manufacturer in India</span>
          <p>Share your machine requirement and our team will suggest a suitable pharmaceutical foil printing solution.</p>
          <div class="quote-modal-contact">
            <a href="tel:+919988440777">Call: +91-99884 40777</a>
            <a href="mailto:info@mohindraroto.com">info@mohindraroto.com</a>
          </div>
        </aside>
        <form method="POST" action="<?php echo htmlspecialchars(($siteRoot ?? '') . 'sendmail.php', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
          <div class="quote-modal-social-bg" aria-hidden="true">
            <img class="quote-social-one" src="<?php echo htmlspecialchars(($siteRoot ?? '') . 'icon/gmail.png', ENT_QUOTES, 'UTF-8'); ?>" alt="">
            <img class="quote-social-two" src="<?php echo htmlspecialchars(($siteRoot ?? '') . 'icon/whatsapp.png', ENT_QUOTES, 'UTF-8'); ?>" alt="">
            <img class="quote-social-three" src="<?php echo htmlspecialchars(($siteRoot ?? '') . 'icon/youtube.png', ENT_QUOTES, 'UTF-8'); ?>" alt="">
            <img class="quote-social-four" src="<?php echo htmlspecialchars(($siteRoot ?? '') . 'icon/instagram.png', ENT_QUOTES, 'UTF-8'); ?>" alt="">
          </div>
          <input type="hidden" name="subject" value="Pharmaceutical Foil Printing Machines Website Enquiry">
          <input type="hidden" name="source" value="modal">

          <div class="quote-modal-form-head">
            <span>Enquiry Form</span>
            <h5>Send Machine Enquiry</h5>
          </div>

          <div class="row g-3">
            <div class="col-12 col-md-6">
              <div class="form-floating">
                <input type="text" class="form-control" id="quoteName" name="name" placeholder="Your Name" required>
                <label for="quoteName">Your Name</label>
              </div>
            </div>

            <div class="col-12 col-md-6">
              <div class="form-floating">
                <input type="email" class="form-control" id="quoteEmail" name="email" placeholder="Your Email" required>
                <label for="quoteEmail">Your Email</label>
              </div>
            </div>

            <div class="col-12 col-md-6">
              <div class="form-floating">
                <input type="tel" class="form-control" id="quotePhone" name="phone" placeholder="Phone" required pattern="[0-9]{10}" maxlength="10" minlength="10" title="Please enter valid 10 digit number">
                <label for="quotePhone">Your Phone</label>
              </div>
            </div>

            <div class="col-12 col-md-6">
              <div class="form-floating">
                <input type="text" class="form-control" id="quoteCompany" name="company" placeholder="Company Name">
                <label for="quoteCompany">Company Name</label>
              </div>
            </div>

            <div class="col-12">
              <div class="form-floating">




                <select id="quoteProduct" name="product" class="form-control" required>
                  <option value="" disabled selected>Select Product</option>

                  <optgroup label="Rotogravure Printing Machine">
                    <option value="Shaftless Rotogravure Printing Machine">Shaftless Rotogravure Printing Machine</option>
                    <option value="Pharmaceutical Foil Printing Machine">Pharmaceutical Foil Printing Machine</option>
                    <option value="Paper Printing Machine">Paper Printing Machine</option>
                    <option value="Butter Paper Printing Machine">Butter Paper Printing Machine</option>
                    <option value="MLS Rotogravure Printing Machine">MLS Rotogravure Printing Machine</option>
                    <option value="ELS Rotogravure Printing Machine">ELS Rotogravure Printing Machine</option>
                  </optgroup>

                  <optgroup label="Lamination Machine">
                    <option value="Solventless Lamination Machine">Solventless Lamination Machine</option>
                    <option value="Solventbase Lamination Machine">Solventbase Lamination Machine</option>
                    <option value="Paper Plate Lamination Machine">Paper Plate Lamination Machine</option>
                    <option value="Adhesive Lamination Machine">Adhesive Lamination Machine</option>
                    <option value="Foil Lamination Machine">Foil Lamination Machine</option>
                    <option value="Fabric Lamination Machine">Fabric Lamination Machine</option>
                    <option value="HDPE Lamination Machine">HDPE Lamination Machine</option>
                    <option value="Heat Press Lamination Machine">Heat Press Lamination Machine</option>
                    <option value="Poly to Poly Lamination Machine">Poly to Poly Lamination Machine</option>
                    <option value="High Speed Lamination Machine">High Speed Lamination Machine</option>
                  </optgroup>

                  <optgroup label="Slitting Machines">
                    <option value="High Speed Cantilever Slitting Machine">High Speed Cantilever Slitting Machine</option>
                    <option value="BOPP Tape Slitting Machine">BOPP Tape Slitting Machine</option>
                    <option value="Paper Slitting Machine">Paper Slitting Machine</option>
                    <option value="Foil Slitting Machine">Foil Slitting Machine</option>
                    <option value="Slitting & Rewinding Machine">Slitting & Rewinding Machine</option>
                    <option value="Drum Type Slitting Machine">Drum Type Slitting Machine</option>
                    <option value="Duplex Shaft Slitting Machine">Duplex Shaft Slitting Machine</option>
                    <option value="Double Shaft Slitting Machine">Double Shaft Slitting Machine</option>
                    <option value="Automatic Slitting Machine">Automatic Slitting Machine</option>
                    <option value="Rewinding Machine">Rewinding Machine</option>
                  </optgroup>

                  <optgroup label="Flexo Printing Machine">
                    <option value="Flexographic Printing Machine">Flexographic Printing Machine</option>
                    <option value="Hdpe Bag Printing Machine">Hdpe Bag Printing Machine</option>
                    <option value="Woven Printing Machine">Woven Printing Machine</option>
                    <option value="Pp Bag Printing Machine">Pp Bag Printing Machine</option>
                    <option value="Non-Woven Bag Printing Machine">Non-Woven Bag Printing Machine</option>
                    <option value="Paper Cup Printing Machine">Paper Cup Printing Machine</option>
                  </optgroup>

                  <optgroup label="Paper Bag Making Machine">
                    <option value="Paper Bag Making Machine">Paper Bag Making Machine</option>
                    <option value="Carry Bag Making Machine">Carry Bag Making Machine</option>
                    <option value="Automatic Paper Bag Making Machine">Automatic Paper Bag Making Machine</option>
                    <option value="Medium Paper Bag Making Machine">Medium Paper Bag Making Machine</option>
                    <option value="Small Paper Bag Making Machine">Small Paper Bag Making Machine</option>
                  </optgroup>

                  <optgroup label="Sheet Cutting Machine">
                    <option value="Servo Sheet Cutting Machine">Servo Sheet Cutting Machine</option>
                    <option value="Sheet Cutting Machine">Sheet Cutting Machine</option>
                    <option value="Automatic Sheet Cutting Machine">Automatic Sheet Cutting Machine</option>
                    <option value="Roll To Sheet Cutting Machine">Roll To Sheet Cutting Machine</option>
                  </optgroup>

                  <optgroup label="Embossing Machine">
                    <option value="Paper Embossing Machine">Paper Embossing Machine</option>
                    <option value="Foil Embossing Machine">Foil Embossing Machine</option>
                    <option value="Automatic Embossing Machine">Automatic Embossing Machine</option>
                    <option value="Roll To Roll Embossing Machine">Roll To Roll Embossing Machine</option>
                    <option value="Sheet To Sheet Cutting Machine">Sheet To Sheet Cutting Machine</option>
                    <option value="Hydraulic Embossing Machine">Hydraulic Embossing Machine</option>
                    <option value="Graining/Embossing Machine">Graining/Embossing Machine</option>
                  </optgroup>

                  <optgroup label="Rewinding Machine">
                    <option value="Kitchen Foil Rewinding Machine">Kitchen Foil Rewinding Machine</option>
                    <option value="Butter Paper Rewinding Machine">Butter Paper Rewinding Machine</option>
                    <option value="Cantilever Doctoring Machine">Cantilever Doctoring Machine</option>
                    <option value="Inspection Machine">Inspection Machine</option>
                  </optgroup>

                  <optgroup label="Tissue Paper/Napkin Machine">
                    <option value="Tissue Paper Napkin Machine">Tissue Paper Napkin Machine</option>
                    <option value="Toilet Paper Roll Making Machine">Toilet Paper Roll Making Machine</option>
                    <option value="Slicer Machine For Toilet Roll">Slicer Machine For Toilet Roll</option>
                  </optgroup>

                  <optgroup label="Coating Machine">
                    <option value="Flourocent paper">Flourocent paper</option>
                    <option value="Carbonless paper">Carbonless paper</option>
                    <option value="Cromo paper">Cromo paper</option>
                    <option value="Pastel paper">Pastel paper</option>
                    <option value="Kraft paper white liner">Kraft paper white liner</option>
                    <option value="Cup Board Coating Machine">Cup Board Coating Machine</option>
                    <option value="Sublimation coating machine">Sublimation coating machine</option>
                    <option value="Air knife coating machine">Air knife coating machine</option>
                    <option value="Paper cup/paper plate coating machine">Paper cup/paper plate coating machine</option>
                    <option value="Silicon/release paper coating machine">Silicon/release paper coating machine</option>
                    <option value="VMCH & HSL coating machine">VMCH & HSL coating machine</option>
                    <option value="Comma coating machine">Comma coating machine</option>
                    <option value="Gum sticker coating machine">Gum sticker coating machine</option>
                    <option value="BOPP tape coating machine">BOPP tape coating machine</option>
                    <option value="Surface protection film coating machine">Surface protection film coating machine</option>
                    <option value="Gravure coating machine">Gravure coating machine</option>
                    <option value="Paper coating machine">Paper coating machine</option>
                    <option value="Foil coating machine">Foil coating machine</option>
                    <option value="Foam tape coating machine">Foam tape coating machine</option>
                    <option value="Release paper coating machine">Release paper coating machine</option>
                    <option value="Thermal coating machine">Thermal coating machine</option>
                    <option value="Dip daying making machine">Dip daying making machine</option>
                    <option value="Pulp coating machine">Pulp coating machine</option>
                    <option value="Metallic coating machine">Metallic coating machine</option>
                    <option value="Wedding card coating machine">Wedding card coating machine</option>
                  </optgroup>

                  <optgroup label="Other">
                    <option value="Metalized Film Window Machine">Metalized Film Window Machine</option>
                    <option value="Hot Foil Stamping Machine">Hot Foil Stamping Machine</option>
                    <option value="Multi Core Cutting Machine">Multi Core Cutting Machine</option>
                    <option value="Creasing Machine">Creasing Machine</option>
                    <option value="Handle Gumming Machine">Handle Gumming Machine</option>
                  </optgroup>
                </select>
              </div>
            </div>

            <div class="col-12">
              <div class="form-floating">
                <textarea class="form-control" id="quoteMessage" name="message" placeholder="Leave a message here" required></textarea>
                <label for="quoteMessage">Message</label>
              </div>
            </div>

            <div class="col-12">
              <button type="submit" class="btn quote-submit-btn w-100 py-3">Send Message</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const quotePhone = document.getElementById("quotePhone");
    const quoteModal = document.getElementById("quoteModal");
    const quoteProduct = document.getElementById("quoteProduct");
    const quoteForm = quoteModal ? quoteModal.querySelector("form") : null;
    const catalogueUrl = "<?php echo htmlspecialchars(($siteRoot ?? '') . 'assets/images/brochure.pdf', ENT_QUOTES, 'UTF-8'); ?>";
    let pendingCatalogueDownload = false;

    if (quotePhone) {
      quotePhone.addEventListener("input", function() {
        this.value = this.value.replace(/\D/g, "").slice(0, 10);
      });
    }

    function normalizeProductName(text) {
      return (text || "")
        .toLowerCase()
        .replace(/&/g, "and")
        .replace(/[^a-z0-9]+/g, " ")
        .replace(/\s+/g, " ")
        .trim();
    }

    function getCurrentProductName() {
      const title = document.querySelector(".machine-hero-content h1, .machine-product-title, .page-titles .heading, .heading, h1");
      return title ? title.textContent : "";
    }

    function selectCurrentProduct() {
      if (!quoteProduct || quoteProduct.value) return;

      const currentProduct = normalizeProductName(getCurrentProductName());
      if (!currentProduct) return;

      Array.from(quoteProduct.options).some(function(option) {
        if (normalizeProductName(option.textContent) === currentProduct) {
          quoteProduct.value = option.value;
          return true;
        }

        return false;
      });
    }

    function requestCatalogueDownload() {
      const link = document.createElement("a");
      link.href = catalogueUrl;
      link.download = "pharmaceutical-foil-printing-machines-catalogue.pdf";
      link.style.display = "none";
      document.body.appendChild(link);
      link.click();
      link.remove();
    }

    function openQuoteModal(event) {
      const trigger = event.target.closest("[data-quote-modal], [data-catalogue-modal], .header-enquiry-btn, .mmw-product-enquiry, .mmw-related-quote-btn, .mmw-youtube-catalog");

      if (!trigger || !quoteModal) return;

      event.preventDefault();
      pendingCatalogueDownload = !!trigger.closest("[data-catalogue-modal], .mmw-youtube-catalog");
      selectCurrentProduct();

      if (window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(quoteModal).show();
        return;
      }

      if (window.jQuery && window.jQuery.fn && window.jQuery.fn.modal) {
        window.jQuery(quoteModal).modal("show");
      }
    }

    document.addEventListener("click", openQuoteModal);

    if (quoteForm) {
      quoteForm.addEventListener("submit", function() {
        if (pendingCatalogueDownload) requestCatalogueDownload();
      });
    }

    if (quoteModal) {
      quoteModal.addEventListener("show.bs.modal", selectCurrentProduct);

      quoteModal.addEventListener("hidden.bs.modal", function() {
        pendingCatalogueDownload = false;
        if (quoteForm) quoteForm.reset();
      });
    }
  });
</script>
