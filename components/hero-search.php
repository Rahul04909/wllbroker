<!-- components/hero-search.php -->
<section class="wb-hero-search-section">
  <div class="wb-container">
    <div class="wb-hero-search-card">
      <div class="wb-hero-header">
        <h1 class="wb-hero-headline">Welcome back! Let's continue your search</h1>
        <p class="wb-hero-sub">Over 50,000+ verified properties for Sale & Rent in Gurgaon & NCR</p>
      </div>

      <!-- Search Category Tabs -->
      <div class="wb-search-tabs-wrapper">
        <div class="wb-search-tabs">
          <button type="button" class="wb-search-tab active" data-type="buy">Buy</button>
          <button type="button" class="wb-search-tab" data-type="rent">Rent</button>
          <button type="button" class="wb-search-tab" data-type="commercial">Commercial</button>
          <button type="button" class="wb-search-tab" data-type="plots">Plots / Land</button>
          <button type="button" class="wb-search-tab" data-type="pg">PG / Co-living</button>
        </div>
        <div class="wb-hero-tag-link">
          <a href="#owner-properties"><i class="fa-solid fa-bolt"></i> Zero Brokerage Properties</a>
        </div>
      </div>

      <!-- Main Search Bar -->
      <form id="wbSearchForm" class="wb-search-bar" action="#search" method="GET" onsubmit="event.preventDefault(); alert('Searching verified properties in ' + document.getElementById('wbLocationInput').value);">
        <!-- Location Input Field -->
        <div class="wb-search-field wb-field-location">
          <i class="fa-solid fa-magnifying-glass wb-field-icon"></i>
          <div class="wb-field-content">
            <span class="wb-location-badge">
              Gurgaon <button type="button" class="wb-badge-remove">&times;</button>
            </span>
            <input type="text" id="wbLocationInput" class="wb-location-input" placeholder="Add more localities, landmarks, builders..." value="">
          </div>
        </div>

        <!-- Property Type Filter Dropdown -->
        <div class="wb-search-field wb-field-dropdown">
          <div class="wb-field-trigger" data-dropdown-toggle="wbPropTypeMenu">
            <div class="wb-field-label">Flat / Apartment</div>
            <i class="fa-solid fa-chevron-down wb-field-arrow"></i>
          </div>
          <div id="wbPropTypeMenu" class="wb-dropdown-menu wb-filter-popover">
            <div class="wb-filter-title">Select Property Type</div>
            <div class="wb-filter-options">
              <label class="wb-checkbox-label">
                <input type="checkbox" checked> <span>Flat / Apartment</span>
              </label>
              <label class="wb-checkbox-label">
                <input type="checkbox"> <span>Builder Floor</span>
              </label>
              <label class="wb-checkbox-label">
                <input type="checkbox"> <span>Independent House / Villa</span>
              </label>
              <label class="wb-checkbox-label">
                <input type="checkbox"> <span>Penthouse</span>
              </label>
              <label class="wb-checkbox-label">
                <input type="checkbox"> <span>Residential Plot</span>
              </label>
            </div>
            <div class="wb-filter-bhk">
              <span class="wb-bhk-title">BHK Configurations</span>
              <div class="wb-bhk-chips">
                <span class="wb-chip active">1 BHK</span>
                <span class="wb-chip active">2 BHK</span>
                <span class="wb-chip active">3 BHK</span>
                <span class="wb-chip">4 BHK</span>
                <span class="wb-chip">5+ BHK</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Budget Dropdown -->
        <div class="wb-search-field wb-field-dropdown">
          <div class="wb-field-trigger" data-dropdown-toggle="wbBudgetMenu">
            <div class="wb-field-label">Budget (All)</div>
            <i class="fa-solid fa-chevron-down wb-field-arrow"></i>
          </div>
          <div id="wbBudgetMenu" class="wb-dropdown-menu wb-filter-popover wb-budget-popover">
            <div class="wb-filter-title">Select Budget Range</div>
            <div class="wb-budget-selects">
              <div class="wb-budget-col">
                <label>Min Budget</label>
                <select class="wb-select">
                  <option>Min</option>
                  <option>₹ 20 Lac</option>
                  <option>₹ 40 Lac</option>
                  <option>₹ 60 Lac</option>
                  <option>₹ 80 Lac</option>
                  <option>₹ 1.0 Cr</option>
                  <option>₹ 1.5 Cr</option>
                </select>
              </div>
              <span class="wb-budget-to">to</span>
              <div class="wb-budget-col">
                <label>Max Budget</label>
                <select class="wb-select">
                  <option>₹ 5.0+ Cr</option>
                  <option>₹ 3.0 Cr</option>
                  <option>₹ 2.0 Cr</option>
                  <option>₹ 1.5 Cr</option>
                  <option>₹ 1.0 Cr</option>
                  <option>₹ 80 Lac</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <!-- Search Action Button -->
        <div class="wb-search-action">
          <button type="submit" class="wb-btn-search">
            <span>Search</span>
            <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </form>

      <!-- Popular Quick Search Suggestions -->
      <div class="wb-hero-suggestions">
        <span class="wb-sugg-title">Popular:</span>
        <div class="wb-sugg-pills">
          <a href="#sohna-road" class="wb-sugg-pill">Sohna Road</a>
          <a href="#golf-course-ext" class="wb-sugg-pill">Golf Course Ext Road</a>
          <a href="#dwarka-exp" class="wb-sugg-pill">Dwarka Expressway</a>
          <a href="#cyber-city" class="wb-sugg-pill">DLF Cyber City</a>
          <a href="#new-gurgaon" class="wb-sugg-pill">New Gurgaon (Sec 82-95)</a>
          <a href="#owner" class="wb-sugg-pill wb-sugg-highlight"><i class="fa-solid fa-certificate"></i> Verified Owners Only</a>
        </div>
      </div>
    </div>
  </div>
</section>
