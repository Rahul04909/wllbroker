<?php
/**
 * WellBroker - Property Details Page
 * Real Estate Portal Property Detail Showcase
 */

// Include Header
require_once __DIR__ . '/includes/header.php';
?>

<!-- Link Dedicated Property Detail Stylesheet -->
<link rel="stylesheet" href="assets/css/property-detail.css">

<main class="wb-detail-body">
  <div class="wb-container">
    
    <!-- Top Breadcrumb & Action Toolbar -->
    <div class="wb-detail-top-bar">
      <nav class="wb-breadcrumbs">
        <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
        <i class="fa-solid fa-chevron-right wb-breadcrumb-sep"></i>
        <a href="index.php#buy">Gurgaon Properties</a>
        <i class="fa-solid fa-chevron-right wb-breadcrumb-sep"></i>
        <a href="index.php#sector-82">Sector 82</a>
        <i class="fa-solid fa-chevron-right wb-breadcrumb-sep"></i>
        <span class="current">3 BHK Flat in Vatika India Next</span>
      </nav>

      <div class="wb-detail-tools">
        <button type="button" class="wb-tool-btn" id="wbShortlistBtn" onclick="this.classList.toggle('active'); alert('Property added to your Saved Shortlist!');">
          <i class="fa-regular fa-heart"></i> <span>Shortlist</span>
        </button>
        <button type="button" class="wb-tool-btn" onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied to clipboard!');">
          <i class="fa-solid fa-share-nodes"></i> <span>Share</span>
        </button>
        <button type="button" class="wb-tool-btn" onclick="window.print();">
          <i class="fa-solid fa-print"></i> <span>Print</span>
        </button>
        <button type="button" class="wb-tool-btn" onclick="alert('Thank you. Our compliance team will review this listing.');">
          <i class="fa-regular fa-flag"></i> <span>Report</span>
        </button>
      </div>
    </div>

    <!-- Property Header / Summary Card -->
    <div class="wb-prop-header-card">
      <div class="wb-prop-header-left">
        <div class="wb-prop-tags-row">
          <span class="wb-tag wb-tag-owner"><i class="fa-solid fa-user-check"></i> Owner Property</span>
          <span class="wb-tag wb-tag-verified"><i class="fa-solid fa-shield-check"></i> 100% Verified</span>
          <span class="wb-tag wb-tag-rera"><i class="fa-solid fa-certificate"></i> Freehold Registered</span>
          <span class="wb-tag wb-tag-exclusive"><i class="fa-solid fa-bolt"></i> Zero Brokerage</span>
        </div>
        <h1 class="wb-prop-h1">3 BHK 1,650 Sq-ft Flat for Sale in Vatika India Next, Sector 82, Gurgaon</h1>
        <p class="wb-prop-location-sub">
          <i class="fa-solid fa-location-dot"></i> Tower B, Vatika India Next, Sector 82, NH-48 Corridor, Gurgaon, Haryana 122004
        </p>
      </div>

      <div class="wb-prop-header-right">
        <div class="wb-prop-price-big">₹ 95.0 Lac</div>
        <span class="wb-prop-price-sqft">₹ 5,757 / sq.ft • Govt Registry Ready</span>
        <div class="wb-prop-emi-pill">
          <i class="fa-solid fa-calculator"></i> EMI starts at ₹ 43,075 / mo
        </div>
      </div>
    </div>

    <!-- Immersive Gallery Mosaic -->
    <div class="wb-detail-gallery">
      <!-- Big Hero Photo -->
      <div class="wb-gallery-hero">
        <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=85" alt="Spacious Living Room" id="wbMainGalleryImg">
        <div class="wb-gallery-overlay-badges">
          <button type="button" class="wb-gallery-badge-btn" onclick="alert('Viewing full photo gallery (18 high-res photos)');">
            <i class="fa-solid fa-camera"></i> 18 Photos
          </button>
          <button type="button" class="wb-gallery-badge-btn" onclick="document.getElementById('wbFloorPlanSection').scrollIntoView({behavior: 'smooth'});">
            <i class="fa-solid fa-compass-drafting"></i> Floor Plan
          </button>
          <button type="button" class="wb-gallery-badge-btn" onclick="alert('Opening 360° Virtual Walkthrough Video');">
            <i class="fa-solid fa-video"></i> Video Tour
          </button>
        </div>
      </div>

      <!-- 4 Thumbnail Grid -->
      <div class="wb-gallery-grid-thumb">
        <div class="wb-thumb-item" onclick="document.getElementById('wbMainGalleryImg').src = this.querySelector('img').src;">
          <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=80" alt="Master Bedroom">
          <span class="wb-thumb-caption">Master Bedroom</span>
        </div>
        <div class="wb-thumb-item" onclick="document.getElementById('wbMainGalleryImg').src = this.querySelector('img').src;">
          <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=600&q=80" alt="Modular Kitchen">
          <span class="wb-thumb-caption">Modular Kitchen</span>
        </div>
        <div class="wb-thumb-item" onclick="document.getElementById('wbMainGalleryImg').src = this.querySelector('img').src;">
          <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80" alt="Designer Bathroom">
          <span class="wb-thumb-caption">Modern Bath</span>
        </div>
        <div class="wb-thumb-item" onclick="document.getElementById('wbMainGalleryImg').src = this.querySelector('img').src;">
          <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=600&q=80" alt="Clubhouse & Swimming Pool">
          <span class="wb-thumb-caption">Clubhouse & Pool</span>
        </div>
      </div>
    </div>

    <!-- Key Snapshot Facts Bar -->
    <div class="wb-key-facts-bar">
      <div class="wb-fact-item">
        <div class="wb-fact-icon"><i class="fa-solid fa-ruler-combined"></i></div>
        <div class="wb-fact-text">
          <span>Super Area</span>
          <strong>1,650 sq.ft</strong>
        </div>
      </div>
      <div class="wb-fact-item">
        <div class="wb-fact-icon"><i class="fa-solid fa-bed"></i></div>
        <div class="wb-fact-text">
          <span>Configuration</span>
          <strong>3 Beds, 3 Baths</strong>
        </div>
      </div>
      <div class="wb-fact-item">
        <div class="wb-fact-icon"><i class="fa-solid fa-couch"></i></div>
        <div class="wb-fact-text">
          <span>Furnishing</span>
          <strong>Semi-Furnished</strong>
        </div>
      </div>
      <div class="wb-fact-item">
        <div class="wb-fact-icon"><i class="fa-solid fa-stairs"></i></div>
        <div class="wb-fact-text">
          <span>Floor Level</span>
          <strong>7th of 14 Floors</strong>
        </div>
      </div>
      <div class="wb-fact-item">
        <div class="wb-fact-icon"><i class="fa-solid fa-compass"></i></div>
        <div class="wb-fact-text">
          <span>Facing</span>
          <strong>North - East</strong>
        </div>
      </div>
      <div class="wb-fact-item">
        <div class="wb-fact-icon"><i class="fa-solid fa-square-parking"></i></div>
        <div class="wb-fact-text">
          <span>Car Parking</span>
          <strong>1 Covered Dedicated</strong>
        </div>
      </div>
    </div>

    <!-- Two-Column Layout -->
    <div class="wb-detail-layout">
      
      <!-- Left Main Content Column -->
      <div class="wb-detail-main">
        
        <!-- Section: Property Overview & Specs -->
        <div class="wb-detail-card">
          <h3 class="wb-card-heading">Property <span>Overview & Details</span></h3>
          <div class="wb-specs-table-grid">
            <div class="wb-specs-col">
              <h6>Property Specifics</h6>
              <div class="wb-specs-item">
                <span>Super Built-up Area:</span>
                <strong>1,650 sq.ft (153.29 sq.m)</strong>
              </div>
              <div class="wb-specs-item">
                <span>Carpet Area:</span>
                <strong>1,320 sq.ft (80% efficiency)</strong>
              </div>
              <div class="wb-specs-item">
                <span>Bedrooms / Bathrooms:</span>
                <strong>3 Bedrooms, 3 Bathrooms, 2 Balconies</strong>
              </div>
              <div class="wb-specs-item">
                <span>Possession Status:</span>
                <strong style="color:#059669;">Ready to Move In</strong>
              </div>
              <div class="wb-specs-item">
                <span>Transaction Type:</span>
                <strong>Resale (Direct Owner)</strong>
              </div>
            </div>

            <div class="wb-specs-col">
              <h6>Society & Legal Information</h6>
              <div class="wb-specs-item">
                <span>Society Name:</span>
                <strong>Vatika India Next</strong>
              </div>
              <div class="wb-specs-item">
                <span>Ownership:</span>
                <strong>Freehold Property</strong>
              </div>
              <div class="wb-specs-item">
                <span>Property Age:</span>
                <strong>4 Years (Well Maintained)</strong>
              </div>
              <div class="wb-specs-item">
                <span>Overlooking:</span>
                <strong>Clubhouse & Central Park</strong>
              </div>
              <div class="wb-specs-item">
                <span>Water Supply:</span>
                <strong>24x7 Municipal & Borewell</strong>
              </div>
            </div>
          </div>
        </div>

        <!-- Section: Floor Plan Blueprint -->
        <div class="wb-detail-card" id="wbFloorPlanSection">
          <h3 class="wb-card-heading">Floor Plan & <span>Room Dimensions</span></h3>
          <div class="wb-floor-plan-box">
            <div class="wb-floor-plan-visual">
              <img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=600&q=80" alt="Floor Plan Blueprint" class="wb-floor-plan-img">
              <span style="font-size:11px;color:#64748B;display:block;margin-top:6px;"><i class="fa-solid fa-magnifying-glass-plus"></i> Verified 3 BHK Unit Plan</span>
            </div>
            <div class="wb-floor-specs-list">
              <div class="wb-floor-spec-row">
                <span>Living & Dining Area:</span>
                <strong>18'0" x 12'6" ft</strong>
              </div>
              <div class="wb-floor-spec-row">
                <span>Master Bedroom (with attached bath):</span>
                <strong>14'0" x 12'0" ft</strong>
              </div>
              <div class="wb-floor-spec-row">
                <span>Bedroom 2:</span>
                <strong>12'0" x 11'6" ft</strong>
              </div>
              <div class="wb-floor-spec-row">
                <span>Bedroom 3 (Guest / Study):</span>
                <strong>11'0" x 10'6" ft</strong>
              </div>
              <div class="wb-floor-spec-row">
                <span>Modular Kitchen & Utility:</span>
                <strong>10'0" x 8'0" ft</strong>
              </div>
              <div class="wb-floor-spec-row">
                <span>Balcony 1 (Park Facing):</span>
                <strong>12'0" x 5'0" ft</strong>
              </div>
            </div>
          </div>
        </div>

        <!-- Section: Description Written by Owner -->
        <div class="wb-detail-card">
          <h3 class="wb-card-heading">About the <span>Property & Neighborhood</span></h3>
          <div class="wb-desc-prose">
            <p>
              Beautiful and impeccably maintained 3 BHK apartment situated on the 7th floor of Vatika India Next, Sector 82, Gurgaon. The property enjoys excellent natural sunlight and cross ventilation with breathtaking panoramic views of the landscaped central park and society clubhouse.
            </p>
            <p>
              The home comes tastefully equipped with a modular kitchen featuring branded chimney, stylish false ceiling with energy-efficient LED lights, built-in wooden wardrobes in all three bedrooms, and premium sanitary fittings. The society offers 100% DG power backup, 3-tier gated security, piped natural gas (PNG), and dedicated covered basement parking.
            </p>
          </div>

          <div class="wb-desc-highlights">
            <h6>Key Highlights of this Apartment</h6>
            <ul>
              <li><i class="fa-solid fa-check"></i> 100% Vastu Compliant East-facing main entrance</li>
              <li><i class="fa-solid fa-check"></i> High ceiling height with zero noise pollution</li>
              <li><i class="fa-solid fa-check"></i> 2 High-speed Mitsubishi lifts + dedicated service lift</li>
              <li><i class="fa-solid fa-check"></i> Just 800 meters from Sapphire 83 Shopping Mall</li>
              <li><i class="fa-solid fa-check"></i> 5 minutes direct drive to NH-48 & Cloverleaf flyover</li>
              <li><i class="fa-solid fa-check"></i> Completely clear title with all bank loan clearances</li>
            </ul>
          </div>
        </div>

        <!-- Section: Society Amenities -->
        <div class="wb-detail-card">
          <h3 class="wb-card-heading">Society <span>Amenities & Features</span></h3>
          <div class="wb-amenities-grid">
            <div class="wb-amenity-item">
              <i class="fa-solid fa-plug-circle-bolt"></i> 24x7 Power Backup
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-person-swimming"></i> Swimming Pool
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-dumbbell"></i> Modern Gymnasium
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-shield-halved"></i> 24x7 CCTV Security
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-children"></i> Kids Play Area
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-elevator"></i> 2 High-Speed Lifts
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-fire-burner"></i> Piped Gas (PNG)
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-cloud-showers-heavy"></i> Rainwater Harvesting
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-person-running"></i> Jogging Track
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-table-tennis-paddle-ball"></i> Badminton & Tennis
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-tree"></i> Central Green Park
            </div>
            <div class="wb-amenity-item">
              <i class="fa-solid fa-square-parking"></i> Reserved Car Parking
            </div>
          </div>
        </div>

        <!-- Section: Interactive Home Loan EMI Calculator -->
        <div class="wb-detail-card">
          <h3 class="wb-card-heading">Home Loan <span>EMI Calculator</span></h3>
          <div class="wb-emi-widget">
            <!-- Loan Slider -->
            <div class="wb-emi-slider-group">
              <div class="wb-slider-label-row">
                <span>Loan Amount:</span>
                <strong id="wbEmiLoanVal">₹ 75,00,000</strong>
              </div>
              <input type="range" min="1000000" max="9500000" step="100000" value="7500000" class="wb-range-input" id="wbEmiLoanSlider" oninput="updateDetailEmi()">
            </div>

            <!-- Tenure Slider -->
            <div class="wb-emi-slider-group">
              <div class="wb-slider-label-row">
                <span>Loan Tenure:</span>
                <strong id="wbEmiTenureVal">20 Years</strong>
              </div>
              <input type="range" min="5" max="30" step="1" value="20" class="wb-range-input" id="wbEmiTenureSlider" oninput="updateDetailEmi()">
            </div>

            <!-- Interest Rate Display -->
            <div class="wb-slider-label-row">
              <span>Interest Rate:</span>
              <strong style="color:#059669;">8.40% p.a. (Starting Offer)</strong>
            </div>

            <div class="wb-emi-result-box">
              <div class="wb-emi-val-big">
                <span id="wbCalculatedEmiDisplay">Estimated Monthly EMI</span>
                <strong id="wbEmiResultNumber">₹ 64,613 / mo</strong>
              </div>
              <button type="button" class="wb-btn wb-btn-primary wb-btn-sm" onclick="alert('Applying for Pre-approved Home Loan at 8.40% interest rate with SBI/HDFC Bank.');">
                Get Pre-Approved Loan <i class="fa-solid fa-arrow-right"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Section: Locality Ratings & Nearby Commute -->
        <div class="wb-detail-card">
          <h3 class="wb-card-heading">Locality Insights: <span>Sector 82, Gurgaon</span></h3>
          <div class="wb-locality-scores">
            <div class="wb-score-pill">
              <strong>4.6 ★</strong>
              <span>Connectivity</span>
            </div>
            <div class="wb-score-pill">
              <strong>4.4 ★</strong>
              <span>Safety & Security</span>
            </div>
            <div class="wb-score-pill">
              <strong>4.5 ★</strong>
              <span>Cleanliness</span>
            </div>
            <div class="wb-score-pill">
              <strong>4.7 ★</strong>
              <span>Social Infrastructure</span>
            </div>
          </div>

          <h5 style="font-size:13px;font-weight:700;margin-bottom:12px;color:var(--wb-dark);">Distances from Key Landmarks</h5>
          <div class="wb-landmarks-list">
            <div class="wb-landmark-item">
              <i class="fa-solid fa-road"></i>
              <span><strong>NH-48 Expressway:</strong> 1.5 km (4 mins drive)</span>
            </div>
            <div class="wb-landmark-item">
              <i class="fa-solid fa-bag-shopping"></i>
              <span><strong>Sapphire 83 Mall:</strong> 800 meters (2 mins walk)</span>
            </div>
            <div class="wb-landmark-item">
              <i class="fa-solid fa-graduation-cap"></i>
              <span><strong>DPS Sector 84:</strong> 1.2 km (5 mins drive)</span>
            </div>
            <div class="wb-landmark-item">
              <i class="fa-solid fa-hospital"></i>
              <span><strong>Miracles Apollo Cradle:</strong> 3.2 km (8 mins drive)</span>
            </div>
            <div class="wb-landmark-item">
              <i class="fa-solid fa-train-subway"></i>
              <span><strong>Huda City Metro:</strong> 18 km (20 mins drive)</span>
            </div>
            <div class="wb-landmark-item">
              <i class="fa-solid fa-plane-departure"></i>
              <span><strong>IGI Airport Delhi:</strong> 28 km (35 mins drive)</span>
            </div>
          </div>
        </div>

      </div>

      <!-- Right Column: Sticky Sidebar -->
      <aside class="wb-detail-sidebar">
        
        <!-- Owner Contact Box -->
        <div class="wb-owner-contact-card">
          <div class="wb-owner-profile-top">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80" alt="Sunil Verma" class="wb-owner-avatar-lg">
            <div class="wb-owner-name-meta">
              <h5>Sunil Verma</h5>
              <span class="wb-owner-role-tag"><i class="fa-solid fa-user-shield"></i> Verified Owner</span>
              <div class="wb-owner-response-time">
                <i class="fa-solid fa-bolt"></i> Responds in ~15 mins
              </div>
            </div>
          </div>

          <div class="wb-sidebar-actions">
            <!-- View Phone Number Button -->
            <button type="button" class="wb-btn-view-phone" id="wbViewPhoneBtn" onclick="revealOwnerContact()">
              <i class="fa-solid fa-phone"></i> <span id="wbPhoneText">View Owner Phone</span>
            </button>

            <!-- WhatsApp Chat Button -->
            <a href="https://wa.me/919876543210?text=Hello%20Sunil,%20I%20am%20interested%20in%20your%203%20BHK%20Flat%20in%20Vatika%20India%20Next%20on%20WellBroker" target="_blank" class="wb-btn-whatsapp-chat">
              <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
            </a>
          </div>

          <!-- Quick Lead Enquiry Form -->
          <form class="wb-sidebar-lead-form" onsubmit="event.preventDefault(); alert('Inquiry sent successfully to Owner Sunil Verma! He will call you shortly.');">
            <div class="wb-lead-form-title">Send Direct Message to Owner</div>
            <input type="text" placeholder="Your Full Name" class="wb-form-input" required>
            <input type="tel" placeholder="Your Phone Number" class="wb-form-input" required>
            <input type="email" placeholder="Your Email Address" class="wb-form-input">
            <label class="wb-form-checkbox">
              <input type="checkbox" checked required>
              <span>I agree to be contacted by WellBroker and property owner via Call & WhatsApp.</span>
            </label>
            <button type="submit" class="wb-btn-lead-submit">
              <i class="fa-solid fa-paper-plane"></i> Contact Owner Now
            </button>
          </form>
        </div>

        <!-- Pre-Approved Loan Offer Box -->
        <div class="wb-sidebar-loan-box">
          <div class="wb-loan-box-top">
            <i class="fa-solid fa-building-columns"></i>
            <span>EXCLUSIVE BANK PARTNER OFFER</span>
          </div>
          <h5>Pre-Approved Home Loan at 8.40%*</h5>
          <p>Get up to ₹ 76.0 Lac sanctioned with zero processing fees from SBI & HDFC Bank.</p>
          <a href="#loan" class="wb-btn wb-btn-outline wb-btn-sm" style="width:100%;text-align:center;" onclick="alert('Checking your home loan eligibility for this property.'); return false;">
            Check Loan Eligibility
          </a>
        </div>

        <!-- Safety Assurance Card -->
        <div class="wb-safety-card">
          <i class="fa-solid fa-shield-heart"></i>
          <div>
            <strong>100% Free & Safe Search</strong>
            <span>WellBroker does not charge any brokerage from buyers on owner listings. Never pay a token fee without visiting the property in person.</span>
          </div>
        </div>

      </aside>

    </div>

  </div>
</main>

<!-- Property Details Interactive Script -->
<script>
function revealOwnerContact() {
  const btn = document.getElementById('wbViewPhoneBtn');
  const txt = document.getElementById('wbPhoneText');
  txt.innerHTML = '+91 9810X XXXXX';
  btn.style.background = '#059669';
  alert('Owner Phone Unlocked: +91 98102 34567\nOur system has also notified Owner Sunil Verma of your interest.');
}

function updateDetailEmi() {
  const loan = parseFloat(document.getElementById('wbEmiLoanSlider').value);
  const tenureYears = parseFloat(document.getElementById('wbEmiTenureSlider').value);
  const annualRate = 8.40;

  document.getElementById('wbEmiLoanVal').innerText = '₹ ' + (loan / 100000).toFixed(1) + ' Lakhs';
  document.getElementById('wbEmiTenureVal').innerText = tenureYears + ' Years';

  const monthlyRate = (annualRate / 12) / 100;
  const totalMonths = tenureYears * 12;

  const emi = (loan * monthlyRate * Math.pow(1 + monthlyRate, totalMonths)) / (Math.pow(1 + monthlyRate, totalMonths) - 1);
  document.getElementById('wbEmiResultNumber').innerText = '₹ ' + Math.round(emi).toLocaleString('en-IN') + ' / mo';
}
</script>

<?php
// Include Footer
require_once __DIR__ . '/includes/footer.php';
?>
