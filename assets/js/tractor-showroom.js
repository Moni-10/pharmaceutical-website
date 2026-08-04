(function () {
  'use strict';

  var locations = {
    'Maharashtra':        ['Mumbai', 'Pune', 'Aurangabad', 'Nashik', 'Nagpur', 'Kolhapur', 'Thane', 'Tarapur', 'Boisar', 'Satara'],
    'Telangana':          ['Hyderabad', 'Secunderabad', 'Jeedimetla', 'Balanagar', 'Patancheru', 'Bollaram', 'Pashamylaram', 'Shamirpet', 'Genome Valley', 'Medchal', 'Kompally'],
    'Gujarat':            ['Ahmedabad', 'Vadodara', 'Ankleshwar', 'Bharuch', 'Vapi', 'Surat', 'Rajkot', 'Mehsana', 'Sanand', 'Halol', 'Dahej', 'Gandhinagar'],
    'Himachal Pradesh':   ['Baddi', 'Nalagarh', 'Solan', 'Parwanoo', 'Kala Amb', 'Paonta Sahib'],
    'Uttarakhand':        ['Haridwar', 'Dehradun', 'Roorkee', 'Pantnagar', 'Rudrapur', 'Kashipur'],
    'Karnataka':          ['Bangalore', 'Mysore', 'Mangalore', 'Hubli', 'Dharwad'],
    'Andhra Pradesh':     ['Visakhapatnam', 'Anakapalle', 'Kakinada', 'Nellore', 'Tirupati'],
    'Tamil Nadu':         ['Chennai', 'Hosur', 'Coimbatore', 'Madurai', 'Salem', 'Cuddalore'],
    'Goa':                ['Verna', 'Ponda'],
    'West Bengal':        ['Kolkata', 'Howrah', 'Durgapur', 'Kalyani'],
    'Punjab':             ['Chandigarh', 'Mohali', 'Ludhiana', 'Amritsar', 'Jalandhar', 'Derabassi'],
    'Haryana':            ['Gurgaon', 'Faridabad', 'Sonipat', 'Panipat', 'Ambala', 'Yamunanagar'],
    'Rajasthan':          ['Bhiwadi', 'Neemrana', 'Jaipur', 'Udaipur'],
    'Madhya Pradesh':     ['Indore', 'Pithampur', 'Bhopal', 'Gwalior'],
    'Odisha':             ['Bhubaneswar', 'Cuttack']
  };

  var stateSlugMap = {};
  var statePathMap = {};
  var citySlugMap = {};
  var cityPathMap = {};
  var cityToState = {};

  function buildMaps() {
    for (var state in locations) {
      if (!locations.hasOwnProperty(state)) continue;
      var sSlug = slugify(state);
      stateSlugMap[sSlug] = state;
      statePathMap[sSlug] = pathSegment(state);

      locations[state].forEach(function (city) {
        var cSlug = slugify(city);
        citySlugMap[cSlug] = city;
        cityPathMap[cSlug] = pathSegment(city);
        cityToState[cSlug] = state;
      });
    }
  }
  buildMaps();

  function slugify(str) {
    return str.toLowerCase().replace(/\s+/g, '_');
  }

  function pathSegment(str) {
    return str.replace(/\s+/g, '_');
  }

  function esc(str) {
    var d = document.createElement('div');
    d.appendChild(document.createTextNode(str));
    return d.innerHTML;
  }

  function getPathInfo() {
    var path = window.location.pathname.replace(/\/+$/, '');
    var parts = path.split('/').filter(Boolean);

    var filename = parts.length > 0 ? parts[parts.length - 1] : '';
    var productSlug = filename.replace(/\.php$/i, '');

    var stateSlug = '';
    var citySlug = '';
    var displayState = '';
    var displayCity = '';

    if (parts.length >= 3) {
      var p3 = parts[parts.length - 3].toLowerCase();
      var p2 = parts[parts.length - 2].toLowerCase();
      if (citySlugMap[p2] && stateSlugMap[p3]) {
        stateSlug = p3;
        citySlug = p2;
      }
    }

    if (!stateSlug && parts.length >= 2) {
      var p2 = parts[parts.length - 2].toLowerCase();
      if (citySlugMap[p2]) {
        citySlug = p2;
        var st = cityToState[p2];
        if (st) stateSlug = slugify(st);
      } else if (stateSlugMap[p2]) {
        stateSlug = p2;
      }
    }

    if (stateSlug && stateSlugMap[stateSlug]) displayState = stateSlugMap[stateSlug];
    if (citySlug && citySlugMap[citySlug]) displayCity = citySlugMap[citySlug];

    return {
      stateSlug: stateSlug,
      citySlug: citySlug,
      productSlug: productSlug,
      displayState: displayState,
      displayCity: displayCity
    };
  }

  function sitePrefix() {
    var parts = window.location.pathname.replace(/\/+$/, '').split('/').filter(Boolean);
    if (parts.length === 0) return '/';
    var first = parts[0].toLowerCase();
    if (!stateSlugMap[first] && !citySlugMap[first]) {
      return '/' + parts[0] + '/';
    }
    return '/';
  }

  function stateUrl(stateSlug) {
    return sitePrefix() + (statePathMap[stateSlug] || stateSlug) + '/./';
  }

  function cityUrl(stateSlug, citySlug) {
    return sitePrefix() + (cityPathMap[citySlug] || citySlug) + '/./';
  }

  var SVG_EXT = '<svg width="11" height="11" viewBox="0 0 11 11" fill="none"><path d="M1 10L10 1M10 1H4M10 1V7" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

  function stateIcon(state) {
    return state.split(' ')[0].charAt(0).toUpperCase();
  }

  function buildSidebarHtml(currentStateSlug, currentCitySlug, productSlug) {
    var stateName = stateSlugMap[currentStateSlug];
    if (!stateName) return '';
    var cities = locations[stateName] || [];
    var icon = esc(stateIcon(stateName));
    var count = cities.length;

    var html = '<div class="tractor-wrapper">';
    html += '<h3 class="tractor-heading">We Served Cities</h3>';
    html += '<div class="tractor-underline"></div>';
    html += '<p class="tractor-subtitle">Available in <strong>' + esc(count) + ' cities</strong> across ' + esc(stateName) + '</p>';
    html += '<div class="tractor-card">';
    html += '<a class="tractor-state-header" href="' + esc(stateUrl(currentStateSlug)) + '">';
    html += '<span class="tractor-state-icon">' + icon + '</span>';
    html += '<span class="tractor-state-name">' + esc(stateName) + '</span>';
    html += '</a>';
    html += '<div class="tractor-state-body">';
    html += '<div class="tractor-city-grid">';

    html += '<a class="tractor-city-link tractor-view-all" href="' + esc(stateUrl(currentStateSlug)) + '"><span class="tractor-ext-icon">' + SVG_EXT + '</span> View All Cities</a>';

    cities.forEach(function (city) {
      var cSlug = slugify(city);
      var isCityActive = cSlug === currentCitySlug;
      html += '<a class="tractor-city-link' + (isCityActive ? ' tractor-city-active' : '') + '" href="' + esc(cityUrl(currentStateSlug, cSlug)) + '">' + esc(city) + '<span class="tractor-ext-icon">' + SVG_EXT + '</span></a>';
    });

    html += '</div></div></div>';
    html += '</div></div>';
    return html;
  }

  function injectSidebar() {
    var container = document.querySelector('.mmw-product-page-layout > .auto-container');
    if (!container) return;

    var info = getPathInfo();
    if (!info.stateSlug) return;

    if (container.querySelector('.product-page-sidebar')) return;

    var sidebarHtml = buildSidebarHtml(info.stateSlug, info.citySlug, info.productSlug);
    if (!sidebarHtml) return;

    var layout = container.closest('.mmw-product-page-layout');
    if (layout) {
      layout.classList.add('has-tractor-sidebar');
    }

    var main = document.createElement('div');
    main.className = 'product-page-main';
    while (container.firstChild) {
      main.appendChild(container.firstChild);
    }
    container.appendChild(main);

    var aside = document.createElement('aside');
    aside.className = 'product-page-sidebar';
    aside.innerHTML = sidebarHtml;
    container.appendChild(aside);
  }

  function injectLocationIndexCities() {
    var cityContent = document.querySelector('.mmw-city-content-section');
    if (!cityContent || document.querySelector('.mmw-location-city-directory')) return;

    var currentFile = (window.location.pathname.split('/').pop() || './').toLowerCase();
    if (currentFile !== './' && currentFile !== '' && currentFile !== './') return;

    var info = getPathInfo();
    if (!info.stateSlug) return;

    var directory = document.createElement('section');
    directory.className = 'mmw-location-city-directory';
    directory.setAttribute('aria-label', 'Cities served in ' + info.displayState);

    var container = document.createElement('div');
    container.className = 'auto-container';
    container.innerHTML = buildSidebarHtml(info.stateSlug, info.citySlug, '');

    var heading = container.querySelector('.tractor-heading');
    if (heading) heading.textContent = 'Cities We Serve in ' + info.displayState;

    var subtitle = container.querySelector('.tractor-subtitle');
    if (subtitle) {
      subtitle.innerHTML = 'Machine supply and support available across <strong>' +
        esc((locations[info.displayState] || []).length) + ' industrial cities</strong>';
    }

    directory.appendChild(container);
    cityContent.insertAdjacentElement('afterend', directory);
  }

  function arrangeLocationCityDirectory() {
    var contentSection = document.querySelector('.mmw-city-content-section');
    var directory = document.querySelector('.mmw-location-city-directory');
    if (!contentSection || !directory || directory.classList.contains('is-content-sidebar')) return;

    var contentContainer = contentSection.querySelector(':scope > .auto-container');
    if (!contentContainer) return;

    contentSection.classList.add('has-city-directory');
    directory.classList.add('is-content-sidebar');
    contentContainer.appendChild(directory);
  }

  function fixProductPages() {
    document.querySelectorAll('.mmw-products-simple-image.venobox').forEach(function (link) {
      link.classList.remove('venobox');
      link.removeAttribute('data-gall');
      var card = link.closest('.mmw-products-simple-card, article');
      if (card) {
        var viewLink = card.querySelector('.mmw-products-simple-body a[href$=".php"]');
        if (viewLink) {
          link.href = viewLink.getAttribute('href');
        }
      }
    });

    document.querySelectorAll('.mmw-products-simple-card').forEach(function (card) {
      var viewLink = card.querySelector('.mmw-products-simple-body a[href$=".php"]');
      var title = card.querySelector('.mmw-products-simple-body h3, .mmw-products-simple-body h5');
      if (!viewLink || !title) return;

      var href = viewLink.getAttribute('href');
      var imageLink = card.querySelector('.mmw-products-simple-image');
      if (imageLink) imageLink.href = href;

      if (title.tagName.toLowerCase() !== 'h5') {
        var h5 = document.createElement('h5');
        h5.className = title.className;
        h5.innerHTML = title.innerHTML;
        title.parentNode.replaceChild(h5, title);
        title = h5;
      }

      if (!title.querySelector('a')) {
        var titleLink = document.createElement('a');
        titleLink.href = href;
        titleLink.textContent = title.textContent;
        title.textContent = '';
        title.appendChild(titleLink);
      }

      var body = card.querySelector('.mmw-products-simple-body');
      if (body && !body.querySelector('.mmw-products-simple-actions')) {
        var actions = document.createElement('div');
        actions.className = 'mmw-products-simple-actions';

        viewLink.classList.add('mmw-products-view-btn');
        actions.appendChild(viewLink);

        var enquiry = document.createElement('a');
        enquiry.className = 'mmw-products-enquiry-btn mmw-product-enquiry';
        enquiry.href = '#quoteModal';
        enquiry.setAttribute('data-quote-modal', '');
        enquiry.setAttribute('data-product', title.textContent.trim());
        enquiry.textContent = 'Send Enquiry';
        actions.appendChild(enquiry);

        body.appendChild(actions);
      }

      card.setAttribute('tabindex', '0');
      card.addEventListener('click', function (event) {
        if (event.target.closest('a')) return;
        window.location.href = href;
      });
      card.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
          window.location.href = href;
        }
      });
    });

    document.querySelectorAll('.mmw-related-product-card').forEach(function (card) {
      var link = card.querySelector('.mmw-related-product-media[href], .mmw-related-product-body h3 a[href], .mmw-related-product-body h5 a[href]');
      if (!link) return;
      var href = link.getAttribute('href');
      card.setAttribute('tabindex', '0');
      card.addEventListener('click', function (event) {
        if (event.target.closest('a')) return;
        window.location.href = href;
      });
      card.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
          window.location.href = href;
        }
      });
    });

    document.querySelectorAll('.mmw-youtube-card-actions').forEach(function (el) {
      el.remove();
    });

    /* 3. Output grid images → venobox lightbox */
    document.querySelectorAll('.mmw-site-output-grid article img').forEach(function (img) {
      if (img.parentNode.classList.contains('venobox')) return;
      var src = img.getAttribute('src');
      if (!src) return;
      var link = document.createElement('a');
      link.className = 'venobox';
      link.href = src;
      link.setAttribute('data-gall', 'site-output');
      img.parentNode.insertBefore(link, img);
      link.appendChild(img);
    });
  }

  function transformProductPage() {
    if (document.querySelector('.mmw-product-details-section')) return;
    if (!document.querySelector('.mmw-product-page-layout')) return;

    var catEl = document.querySelector('.mmw-product-info > span') || document.querySelector('.mmw-inner-banner-content > span');
    var titleEl = document.querySelector('.mmw-inner-banner-content h1') || document.querySelector('.mmw-product-profile .mmw-product-info h2');
    var imgLink = document.querySelector('.mmw-product-main-image');
    var imgEl = imgLink ? imgLink.querySelector('img') : null;
    var actionsEl = document.querySelector('.mmw-product-actions');
    var enquiryLink = actionsEl ? actionsEl.querySelector('a.mmw-product-enquiry') : null;
    var breadcrumbEl = document.querySelector('.mmw-inner-banner-content nav[aria-label="breadcrumb"]');

    var catText = catEl ? catEl.textContent.trim() : '';
    var titleText = titleEl ? titleEl.textContent.trim() : '';
    var imgSrc = imgEl ? imgEl.getAttribute('src') : '';
    var imgAlt = imgEl ? imgEl.getAttribute('alt') : '';
    var enquiryHref = enquiryLink ? enquiryLink.getAttribute('href') : 'contact.php';
    var detailsHref = '#product-details';
    var breadcrumbHtml = breadcrumbEl ? breadcrumbEl.outerHTML : '';

    var pathInfo = getPathInfo();
    if (pathInfo.displayCity || pathInfo.displayState) {
      catText = pathInfo.displayCity || pathInfo.displayState;
      titleText = titleText.replace(/\s+in\s+.*$/, '') + ' in ' + (pathInfo.displayCity || pathInfo.displayState);
    }

    var section = document.createElement('section');
    section.className = 'mmw-product-details-section';
    var container = document.createElement('div');
    container.className = 'auto-container';
    var card = document.createElement('article');
    card.className = 'mmw-product-detail-card';
    card.innerHTML =
      '<div class="mmw-product-detail-banner">' +
        '<div class="mmw-product-detail-copy">' +
          '<span>' + esc(catText) + '</span>' +
          '<h1>' + esc(titleText) + '</h1>' +
          breadcrumbHtml +
          '<div class="mmw-product-detail-actions">' +
            '<a href="' + esc(enquiryHref) + '" class="mmw-product-enquiry"><i class="icofont icofont-envelope"></i> Send Enquiry</a>' +
            '<a href="' + detailsHref + '" class="mmw-product-video mmw-product-view-details"><i class="icofont icofont-eye"></i> View Details</a>' +
          '</div>' +
        '</div>' +
        '<figure class="mmw-product-detail-image">' +
          '<a class="venobox" href="' + esc(imgSrc) + '" data-gall="product-detail">' +
            '<img src="' + esc(imgSrc) + '" alt="' + esc(imgAlt) + '" loading="lazy">' +
          '</a>' +
        '</figure>' +
      '</div>';

    container.appendChild(card);
    section.appendChild(container);

    var productLayout = document.querySelector('.mmw-product-page-layout');
    if (!productLayout.id) {
      productLayout.id = 'product-details';
    }
    productLayout.parentNode.insertBefore(section, productLayout);

    var banner = document.querySelector('.mmw-inner-banner');
    if (banner) banner.style.display = 'none';
  }

  function setupProductFilter() {
    var filterContainer = document.querySelector('.mmw-product-filter');
    var targetContainer = document.querySelector('.mmw-product-range');
    if (!filterContainer || !targetContainer) return;

    var buttons = filterContainer.querySelectorAll('.filter');
    var cards = targetContainer.querySelectorAll('.mmw-product-card');
    if (!buttons.length || !cards.length) return;

    function applyFilter(btn) {
      var filter = btn.getAttribute('data-filter');
      if (!filter) return;

      buttons.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');

      cards.forEach(function (card) {
        var shouldShow = filter === 'all';
        if (!shouldShow) {
          var cats = (card.getAttribute('data-category') || '').split(/\s+/);
          shouldShow = cats.indexOf(filter) !== -1;
        }

        card.classList.toggle('is-hidden', !shouldShow);
        card.hidden = !shouldShow;
        card.style.display = shouldShow ? '' : 'none';
      });
    }

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        applyFilter(btn);
      });

      btn.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          applyFilter(btn);
        }
      });
    });
  }

  function setProductBannerImage() {
    var banner = document.querySelector('.mmw-inner-banner');
    var mainImage = document.querySelector('.mmw-product-main-image img');
    if (!banner) return;

    var pageImageMap = {
      'about.php': 'assets/images/aboutus.webp',
      'products.php': 'assets/images/process/pharma-packaging-products-banner.fast.webp',
      'catalogue.php': 'assets/images/process/pharma-foil-rolls-catalog.webp',
      'catelogue.php': 'assets/images/process/pharma-foil-rolls-catalog.webp',
      'exhibition.php': 'assets/images/exhibition/ex-10th-april.webp',
      'blog.php': 'assets/images/process/pharma-foil-packaging-process.fast.webp',
      'contact.php': 'assets/images/mohindra_machine_workers_banner.webp',
      'marketare.php': 'assets/images/process/pharma-packaging-products-banner.fast.webp',
      'privacy-policy.php': 'assets/images/faq.fast.webp',
      'terms-conditions.php': 'assets/images/process/pharma-foil-rolls-catalog.webp',
      'disclaimer.php': 'assets/images/process/pharma-blister-sealing-use.fast.webp',
      'sitemap.php': 'assets/images/process/pharma-machine-with-output.webp'
    };

    var currentPage = (window.location.pathname.split('/').pop() || '').toLowerCase();
    var productImage = mainImage ? (mainImage.currentSrc || mainImage.getAttribute('src')) : '';
    var mappedImage = pageImageMap[currentPage];
    var isProductPage = Boolean(document.querySelector('.mmw-product-page-layout'));
    var src = isProductPage
      ? sitePrefix() + 'assets/images/process/pharma-packaging-products-banner.fast.webp'
      : productImage || (mappedImage ? sitePrefix() + mappedImage : '');
    if (!src) return;

    banner.classList.add('mmw-has-product-banner-image');
    if (isProductPage) {
      banner.classList.add('mmw-reference-product-banner');
    } else if (productImage) {
      banner.classList.add('mmw-product-page-banner');
    } else if (mappedImage) {
      banner.classList.add('mmw-static-page-banner');
    }
    banner.style.setProperty('--mmw-banner-image', 'url("' + src.replace(/"/g, '\\"') + '")');
  }

  function cleanProductPageSections() {
    if (!document.querySelector('.mmw-product-page-layout')) return;

    document.querySelectorAll('.pharma-b2b-content, .mmw-site-pharma-showcase').forEach(function (section) {
      section.remove();
    });

    var productInfo = document.querySelector('.mmw-product-info');
    if (productInfo) {
      var productTitle = productInfo.querySelector('.mmw-product-h2');
      var productImage = document.querySelector('.mmw-product-main-image img');
      var productTitleText = productTitle
        ? productTitle.textContent.trim()
        : (productImage ? productImage.getAttribute('alt').trim() : '');
      var productDescription = Array.prototype.find.call(productInfo.children, function (child) {
        return child.tagName === 'P' &&
          !child.classList.contains('mmw-product-h2') &&
          !child.classList.contains('mmw-product-h3') &&
          !child.classList.contains('mmw-product-note');
      });
      if (productTitleText && productDescription &&
          /ready for the final detailed content|ready for the final content/i.test(productDescription.textContent)) {
        var pathInfo = getPathInfo();
        var place = pathInfo.displayCity || pathInfo.displayState || 'India';
        productDescription.innerHTML = '<strong>' + esc(productTitleText) + '</strong> is engineered ' +
          'for clean print transfer, accurate registration and controlled roll handling in pharmaceutical packaging. ' +
          'Its production configuration can be matched to the required substrate, web width, colour stations and ' +
          'drying demand for dependable operation in ' + esc(place) + '.';
      }
    }

    document.querySelectorAll('.mmw-product-rich-content .mmw-product-description').forEach(function (section) {
      var heading = section.querySelector('h3, h4');
      if (heading && /^why choose/i.test(heading.textContent.trim())) {
        section.classList.add('mmw-why-choose-product');
      }
    });

    document.querySelectorAll(
      '.mmw-product-profile .mmw-product-description p, ' +
      '.mmw-product-profile .mmw-product-description li, ' +
      '.mmw-product-profile .mmw-product-info > p'
    ).forEach(function (element) {
      if (element.querySelector('strong') || element.dataset.mmwKeywords === 'ready') return;
      element.dataset.mmwKeywords = 'ready';

      var terms = [
        'Mohindra Mechanical Works',
        'pharmaceutical foil printing machine',
        'pharmaceutical packaging',
        'Alu Alu Foil',
        'blister foil',
        'accurate registration',
        'web tension'
      ];
      var walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT);
      var nodes = [];
      var node;
      while ((node = walker.nextNode())) nodes.push(node);

      nodes.some(function (textNode) {
        var value = textNode.nodeValue || '';
        for (var i = 0; i < terms.length; i++) {
          var position = value.toLowerCase().indexOf(terms[i].toLowerCase());
          if (position === -1) continue;

          var fragment = document.createDocumentFragment();
          fragment.appendChild(document.createTextNode(value.slice(0, position)));
          var strong = document.createElement('strong');
          strong.className = 'mmw-content-keyword';
          strong.textContent = value.slice(position, position + terms[i].length);
          fragment.appendChild(strong);
          fragment.appendChild(document.createTextNode(value.slice(position + terms[i].length)));
          textNode.parentNode.replaceChild(fragment, textNode);
          return true;
        }
        return false;
      });
    });
  }

  function enhanceTechnicalSpecifications() {
    var table = document.querySelector('.mmw-product-spec-table table');
    if (!table) return;
    var body = table.querySelector('tbody');
    if (!body || body.dataset.mmwEnhanced === 'ready') return;
    body.dataset.mmwEnhanced = 'ready';

    var existingLabels = Array.prototype.map.call(body.querySelectorAll('tr > :first-child'), function (cell) {
      return cell.textContent.trim().toLowerCase();
    });
    var details = [
      ['Printing Process', 'Rotogravure roll-to-roll printing'],
      ['Operating Mode', 'Continuous production with adjustable machine speed'],
      ['Control Interface', 'PLC / HMI control options according to configuration'],
      ['Registration Control', 'Manual or automatic registration according to print requirement'],
      ['Safety Provision', 'Emergency stop, drive protection and guarding provisions'],
      ['Service Support', 'Installation guidance, operator training and spare parts assistance']
    ];

    details.forEach(function (detail) {
      if (existingLabels.indexOf(detail[0].toLowerCase()) !== -1) return;
      var row = document.createElement('tr');
      var label = document.createElement('td');
      var value = document.createElement('td');
      label.textContent = detail[0];
      value.textContent = detail[1];
      row.appendChild(label);
      row.appendChild(value);
      body.appendChild(row);
    });
  }

  function openProductImagePopup(src, alt) {
    if (!src) return;

    var existing = document.querySelector('.mmw-gallery-overlay');
    if (existing && existing.parentNode) {
      existing.parentNode.removeChild(existing);
    }
    document.body.classList.add('mmw-gallery-open');

    var overlay = document.createElement('div');
    overlay.className = 'mmw-gallery-overlay';

    var popup = document.createElement('div');
    popup.className = 'mmw-gallery-popup';

    var closeBtn = document.createElement('button');
    closeBtn.className = 'mmw-gallery-close';
    closeBtn.textContent = '\u00D7';
    closeBtn.setAttribute('aria-label', 'Close');

    var img = document.createElement('img');
    img.className = 'mmw-gallery-image';
    img.src = src;
    img.alt = alt || '';

    popup.appendChild(closeBtn);
    popup.appendChild(img);
    overlay.appendChild(popup);
    document.body.appendChild(overlay);

    requestAnimationFrame(function () {
      overlay.classList.add('active');
    });

    function closePopup() {
      overlay.classList.remove('active');
      document.body.classList.remove('mmw-gallery-open');
      setTimeout(function () {
        if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
      }, 300);
      document.removeEventListener('keydown', onKey);
    }

    overlay.addEventListener('click', closePopup);
    popup.addEventListener('click', closePopup);
    closeBtn.addEventListener('click', function (event) {
      event.stopPropagation();
      closePopup();
    });

    function onKey(event) {
      if (event.key === 'Escape') closePopup();
    }
    document.addEventListener('keydown', onKey);
  }

  function enhanceProductIntroContent() {
    var info = document.querySelector('.mmw-product-info');
    if (!info || info.querySelector('.mmw-product-generated-copy')) return;

    var titleEl = info.querySelector('h1, h2');
    var desc = info.querySelector('p');
    if (!titleEl || !desc) return;

    var title = titleEl.textContent.trim();
    var lowerTitle = title.toLowerCase();
    var material = lowerTitle.indexOf('film') !== -1 ? 'film and flexible packaging materials' : 'pharmaceutical foil and blister packaging materials';
    var process = lowerTitle.indexOf('packaging') !== -1 ? 'packaging output' : 'print output';

    if (desc.textContent.length > 360 && desc.textContent.indexOf('ready for the final detailed content') === -1) return;

    var copy = document.createElement('p');
    copy.className = 'mmw-product-generated-copy';
    copy.textContent = title + ' is built for manufacturers who need dependable daily production, clean registration, and consistent ' + process + ' on ' + material + '. The machine supports practical operation, smooth roll handling, clear brand and batch information, and configuration options that can be matched with material width, colour requirement, speed, and production capacity.';
    desc.insertAdjacentElement('afterend', copy);

    var supportCopy = document.createElement('p');
    supportCopy.className = 'mmw-product-generated-copy';
    supportCopy.textContent = 'It is suitable for new production lines as well as capacity upgrades where operators need stable web movement, easy maintenance access, and repeatable print quality through longer runs. Mohindra Mechanical Works can guide buyers on machine layout, material suitability, installation support, and after-sales service so the selected model works smoothly with the required pharma packaging process.';
    copy.insertAdjacentElement('afterend', supportCopy);
  }

  function normalizeSingleH1() {
    var headings = document.querySelectorAll('h1');
    headings.forEach(function (heading, index) {
      if (index === 0) return;

      var replacement = document.createElement('h3');
      Array.prototype.slice.call(heading.attributes).forEach(function (attr) {
        replacement.setAttribute(attr.name, attr.value);
      });
      replacement.innerHTML = heading.innerHTML;
      heading.parentNode.replaceChild(replacement, heading);
    });

    document.querySelectorAll('h2').forEach(function (heading, index) {
      if (index === 0) return;

      var replacement = document.createElement('h3');
      Array.prototype.slice.call(heading.attributes).forEach(function (attr) {
        replacement.setAttribute(attr.name, attr.value);
      });
      replacement.innerHTML = heading.innerHTML;
      heading.parentNode.replaceChild(replacement, heading);
    });
  }

  function colorizeHeadingFirstWord() {
    var sectionTitleSelector = [
      '.mmw-home-section-title',
      '#about .mmw-company-content h2',
      '.mmw-capabilities .mmw-capability-intro h2',
      '.mmw-home-industries h2',
      '#testimonial .section-title h2',
      '.section-title > h1:not(.section-title-white)',
      '.section-title > h2:not(.section-title-white)',
      '.section-title > h3:not(.section-title-white)',
      '.mmw-products-simple-head > h2',
      '.mmw-location-city-directory .tractor-heading'
    ].join(', ');

    document.querySelectorAll(sectionTitleSelector).forEach(function (heading) {
      if (heading.querySelector('.mmw-heading-first-word')) return;

      var walker = document.createTreeWalker(
        heading,
        NodeFilter.SHOW_TEXT,
        {
          acceptNode: function (node) {
            return /\S/.test(node.nodeValue || '')
              ? NodeFilter.FILTER_ACCEPT
              : NodeFilter.FILTER_SKIP;
          }
        }
      );
      var textNode = walker.nextNode();
      if (!textNode) return;

      var match = textNode.nodeValue.match(/^(\s*)(\S+)([\s\S]*)$/);
      if (!match) return;

      var fragment = document.createDocumentFragment();
      if (match[1]) fragment.appendChild(document.createTextNode(match[1]));

      var firstWord = document.createElement('span');
      firstWord.className = 'mmw-heading-first-word';
      firstWord.textContent = match[2];
      fragment.appendChild(firstWord);

      if (match[3]) fragment.appendChild(document.createTextNode(match[3]));
      textNode.parentNode.replaceChild(fragment, textNode);
    });
  }

  function setupMobileTrackCarousels() {
    var sliders = [
      { track: '#machines .mmw-product-range', item: '.mmw-product-card', label: 'Machine range' },
      { track: '.mmw-home-video-section .mv-video-grid', item: '.mv-video-box', label: 'Machine videos' },
      { track: '.mmw-home-industries .mmw-industry-list', item: 'article', label: 'Industries' },
      { track: '.cert-gallery-sec .cert-gallery-wrap', item: '.cert-gallery-card', label: 'Certificates' },
      { track: '.mmw-related-product-images .mmw-related-product-grid', item: '.mmw-related-product-item', label: 'Related products' }
    ];

    sliders.forEach(function (config) {
      var track = document.querySelector(config.track);
      if (!track || track.dataset.mmwMobileCarousel === 'ready') return;

      var items = Array.prototype.slice.call(track.querySelectorAll(':scope > ' + config.item));
      if (items.length < 2) return;
      track.dataset.mmwMobileCarousel = 'ready';

      var controls = document.createElement('div');
      controls.className = 'mmw-mobile-track-controls';
      controls.setAttribute('aria-label', config.label + ' slider controls');

      var prev = document.createElement('button');
      prev.type = 'button';
      prev.className = 'mmw-mobile-track-arrow mmw-mobile-track-prev';
      prev.setAttribute('aria-label', 'Previous ' + config.label);
      prev.innerHTML = '&#8592;';

      var dots = document.createElement('div');
      dots.className = 'mmw-mobile-track-dots';

      var next = document.createElement('button');
      next.type = 'button';
      next.className = 'mmw-mobile-track-arrow mmw-mobile-track-next';
      next.setAttribute('aria-label', 'Next ' + config.label);
      next.innerHTML = '&#8594;';

      var dotButtons = items.map(function (_, index) {
        var dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'mmw-mobile-track-dot' + (index === 0 ? ' is-active' : '');
        dot.setAttribute('aria-label', 'Show slide ' + (index + 1));
        dots.appendChild(dot);
        return dot;
      });

      controls.appendChild(prev);
      controls.appendChild(dots);
      controls.appendChild(next);
      track.insertAdjacentElement('afterend', controls);

      var activeIndex = 0;
      var timer = null;

      function goTo(index, smooth) {
        activeIndex = (index + items.length) % items.length;
        track.scrollTo({
          left: items[activeIndex].offsetLeft - Math.max(0, (track.clientWidth - items[activeIndex].offsetWidth) / 2),
          behavior: smooth === false ? 'auto' : 'smooth'
        });
        dotButtons.forEach(function (dot, dotIndex) {
          dot.classList.toggle('is-active', dotIndex === activeIndex);
        });
      }

      function restartAutoPlay() {
        if (timer) window.clearInterval(timer);
        if (window.matchMedia('(max-width: 767px)').matches &&
            !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          timer = window.setInterval(function () { goTo(activeIndex + 1); }, 4500);
        }
      }

      prev.addEventListener('click', function () { goTo(activeIndex - 1); restartAutoPlay(); });
      next.addEventListener('click', function () { goTo(activeIndex + 1); restartAutoPlay(); });
      dotButtons.forEach(function (dot, index) {
        dot.addEventListener('click', function () { goTo(index); restartAutoPlay(); });
      });
      track.addEventListener('scroll', function () {
        window.requestAnimationFrame(function () {
          var center = track.scrollLeft + track.clientWidth / 2;
          var nearest = 0;
          var distance = Infinity;
          items.forEach(function (item, index) {
            var itemCenter = item.offsetLeft + item.offsetWidth / 2;
            var currentDistance = Math.abs(center - itemCenter);
            if (currentDistance < distance) {
              distance = currentDistance;
              nearest = index;
            }
          });
          activeIndex = nearest;
          dotButtons.forEach(function (dot, index) {
            dot.classList.toggle('is-active', index === activeIndex);
          });
        });
      }, { passive: true });
      track.addEventListener('pointerdown', function () {
        if (timer) window.clearInterval(timer);
      }, { passive: true });
      track.addEventListener('pointerup', restartAutoPlay, { passive: true });
      window.addEventListener('resize', restartAutoPlay);
      restartAutoPlay();
    });
  }

  function fixProductGallery() {
    var mainLink = document.querySelector('.mmw-product-main-image');
    var thumbs = document.querySelectorAll('.mmw-product-thumbs img');
    if (!mainLink) return;

    var mainImg = mainLink.querySelector('img');
    if (!mainImg) return;

    mainLink.classList.remove('venobox');
    mainLink.removeAttribute('data-gall');

    function setActiveThumb(active) {
      thumbs.forEach(function (t) { t.classList.remove('is-active'); });
      active.classList.add('is-active');
    }

    thumbs.forEach(function (thumb) {
      if (!thumb.closest('a')) {
        var thumbLink = document.createElement('a');
        thumbLink.className = 'mmw-product-thumb-link';
        thumbLink.href = thumb.getAttribute('src') || '#';
        thumb.parentNode.insertBefore(thumbLink, thumb);
        thumbLink.appendChild(thumb);
      }

      thumb.addEventListener('click', function (event) {
        var parentLink = thumb.closest('a');
        event.preventDefault();
        event.stopImmediatePropagation();
        var src = thumb.getAttribute('src');
        if (!src) return;
        mainImg.setAttribute('src', src);
        mainLink.setAttribute('href', src);
        if (parentLink) parentLink.href = src;
        setActiveThumb(thumb);
        openProductImagePopup(src, thumb.getAttribute('alt') || mainImg.getAttribute('alt') || '');
      }, true);
    });

    if (thumbs.length) {
      setActiveThumb(thumbs[0]);
    }

    function openCurrentMainImage(e) {
      e.preventDefault();
      e.stopImmediatePropagation();
      var src = mainImg.currentSrc || mainImg.getAttribute('src') || mainLink.getAttribute('href');
      openProductImagePopup(src, mainImg.getAttribute('alt') || '');
    }

    mainLink.addEventListener('click', openCurrentMainImage, true);
    mainImg.addEventListener('click', openCurrentMainImage, true);
  }

  function buildLocationSeoSection() {
    var section = document.querySelector('.pharma-b2b-content');
    var productTitle = document.querySelector('.mmw-product-info .mmw-product-h2, .mmw-product-info h2, .mmw-product-info h1');
    var pageHeading = document.querySelector('.mmw-inner-banner h1');
    if (!section || !productTitle || !pageHeading) return;

    var product = productTitle.textContent.trim();
    var headingText = pageHeading.textContent.trim();
    var location = headingText
      .replace(product, '')
      .replace(/\b(?:manufacturer|supplier|exporter)\b/gi, '')
      .replace(/\s+in\s+/i, ' ')
      .trim();

    if (!location) {
      var pathPart = window.location.pathname.split('/').filter(Boolean);
      location = pathPart.length > 1 ? pathPart[pathPart.length - 2] : 'India';
    }
    location = location.replace(/_/g, ' ').replace(/\b\w/g, function (letter) {
      return letter.toUpperCase();
    });

    var keyword = product + ' Manufacturer';
    var isFilm = /film|bopp|pet|polyester|polypropylene|pvc|pvdc|ldpe/i.test(product);
    var materials = isFilm
      ? 'PVC, PVDC-coated film, PET, BOPP, polypropylene, LDPE and compatible flexible webs'
      : 'pharmaceutical aluminium foil, blister foil, strip foil, laminated foil and Alu-Alu cold-form structures';
    var applications = isFilm
      ? 'flexible packaging, pharmaceutical overwrap, labels, sachets and converted roll-stock production'
      : 'tablet and capsule blister packs, strip packs, medicine foils, batch coding and branded pharmaceutical packaging';

    var blocks = [
      {
        h: product + ' Manufacturer in ' + location,
        p: 'Mohindra Mechanical Works manufactures reliable and high-performance ' + product + ' for packaging converters and industrial customers in ' + location + '. Each machine is engineered around product quality, consistent industrial performance and a long service life. Strong fabrication, accurately machined rollers, advanced control technology and carefully selected drive components help the equipment maintain dependable output during regular and extended shifts. As a manufacturer, supplier and exporter with more than 40 years of practical experience, we focus on machines that are straightforward to operate, easy to maintain and suitable for the customer’s actual production conditions.'
      },
      {
        h: 'Leading ' + product + ' Manufacturers in ' + location,
        p: 'Among experienced ' + product + ' Manufacturers in ' + location + ', Mohindra Mechanical Works is known for rigid machine construction, stable web movement and repeatable print quality. A heavy-duty frame supports precision rollers, controlled unwinding and rewinding, balanced ink transfer and an efficient drying arrangement. These systems work together to deliver accurate registration, uniform impressions and controlled tension while reducing wrinkles, smudging and avoidable substrate waste. The machine can be configured for ' + materials + '. Buyers searching for a dependable ' + keyword + ' can select a model according to print repeat, web thickness, roll diameter, colour requirement and expected line speed. Operator-friendly controls and accessible service points also improve changeover efficiency and daily operating performance.'
      },
      {
        h: product + ' Suppliers in ' + location,
        p: 'Mohindra Mechanical Works supplies ' + product + ' to pharmaceutical manufacturers, packaging companies, printers and industrial converters throughout ' + location + '. Supply planning covers the machine configuration, production trials, safe dispatch and timely delivery. Our team provides installation assistance, commissioning guidance and operator training so customers can begin production with correct roller settings, tension parameters, ink controls and drying temperatures. Technical support continues after handover, with maintenance guidance and spare parts availability for essential mechanical and electrical components. Customized machine options are discussed before manufacture, allowing every ' + keyword + ' solution to fit the customer’s material, floor space, utilities and output target instead of forcing the plant to adapt to a standard machine.'
      },
      {
        h: 'Industrial ' + product + ' in ' + location,
        p: 'The industrial ' + product + ' is used for ' + applications + ' in ' + location + '. It handles roll-fed production processes that require controlled unwinding, consistent ink or coating transfer, effective drying and accurately aligned rewinding. Depending on the selected configuration, the equipment can print brand graphics, product information, logos, registration marks, batch details, manufacturing dates and expiry data. Its web-handling arrangement is matched to ' + materials + ', with suitable tension and drying controls selected for the substrate. This technically matched approach helps pharmaceutical and flexible-packaging plants maintain legibility, adhesion, repeatability and cleaner roll formation across short jobs as well as continuous production runs.'
      },
      {
        h: 'Customized ' + product + ' Solutions',
        p: 'No two production lines have exactly the same material or capacity requirement, so Mohindra Mechanical Works offers customized ' + product + ' solutions for customers in ' + location + '. Specifications may be tailored for working width, operating speed, automation level, one or multiple colours, unwind and rewind roll diameter, web-tension control and print registration. Relevant options can include servo or variable-frequency drives, PLC and HMI controls, pneumatic loading, corona treatment, inspection provisions, hot-air or electric heating, specialized drying and coating systems. As an established ' + keyword + ', we also consider available power, plant layout, upstream and downstream equipment and future capacity expansion before recommending the final web-handling configuration.'
      },
      {
        h: 'Why Choose Mohindra Mechanical Works?',
        p: 'Customers choose Mohindra Mechanical Works for more than 40 years of manufacturing knowledge and a practical understanding of foil, film and roll-to-roll production. Every ' + product + ' is built with heavy-duty construction, advanced control technology and machine configurations tailored to the application. We support customers with installation, commissioning and operator training, followed by reliable after-sales service and spare parts assistance. Our manufacturing, supply and export capability serves businesses across India as well as international markets. For buyers in ' + location + ' evaluating a proven ' + keyword + ', this combination of engineering flexibility, production-focused design and long-term technical support provides dependable value throughout the machine’s working life.'
      }
    ];

    var container = document.createElement('div');
    container.className = 'pharma-b2b-container';
    var text = document.createElement('div');
    text.className = 'pharma-b2b-text';
    blocks.forEach(function (block, index) {
      var heading = document.createElement(index === 0 ? 'h2' : 'h3');
      heading.className = 'pharma-b2b-heading';
      heading.textContent = block.h;
      var paragraph = document.createElement('p');
      paragraph.className = 'pharma-b2b-description';
      paragraph.textContent = block.p;
      text.appendChild(heading);
      text.appendChild(paragraph);
    });
    container.appendChild(text);
    section.replaceChildren(container);

    var productImage = document.querySelector('.mmw-product-main-image img, .mmw-banner-product-visual img');
    if (productImage) {
      section.style.setProperty('--pharma-seo-bg', 'url("' + (productImage.currentSrc || productImage.src) + '")');
    }
  }

  function init() {
    setupProductFilter();
    setProductBannerImage();
    cleanProductPageSections();
    enhanceProductIntroContent();
    enhanceTechnicalSpecifications();
    fixProductGallery();
    fixProductPages();
    injectSidebar();
    injectLocationIndexCities();
    arrangeLocationCityDirectory();
    buildLocationSeoSection();
    normalizeSingleH1();
    colorizeHeadingFirstWord();
    setupMobileTrackCarousels();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
