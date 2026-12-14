<?php
// includes/header.php
require_once __DIR__ . '/bootstrap.php';

// Define base paths if needed
$base_url = './';
$logo_src = file_exists('assets/images/logo-brand.png') ? 'assets/images/logo-brand.png' : 'asstes/images/logo.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WellBroker | Real Estate, Buy, Rent & Sell Properties in India</title>
  <meta name="description" content="WellBroker - India's smartest property portal. Buy, rent, and sell flats, villas, plots, and commercial spaces with zero brokerage options.">
  
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="<?php echo $logo_src; ?>">
  
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <!-- Global Core CSS -->
  <link rel="stylesheet" href="assets/css/global.css">
  
  <!-- Header & Footer CSS -->
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/footer.css">
  
  <!-- Component Specific CSS Files -->
  <link rel="stylesheet" href="assets/css/hero-search.css">
  <link rel="stylesheet" href="assets/css/quick-promo-banners.css">
  <link rel="stylesheet" href="assets/css/featured-projects.css">
  <link rel="stylesheet" href="assets/css/owner-properties.css">
  <link rel="stylesheet" href="assets/css/top-agents.css">
  <link rel="stylesheet" href="assets/css/prime-banner.css">
  <link rel="stylesheet" href="assets/css/home-loans.css">
  <link rel="stylesheet" href="assets/css/post-property-cta.css">
  <link rel="stylesheet" href="assets/css/commercial-properties.css">
  <link rel="stylesheet" href="assets/css/top-localities.css">
  <link rel="stylesheet" href="assets/css/new-launches.css">
  <link rel="stylesheet" href="assets/css/property-services.css">
  <link rel="stylesheet" href="assets/css/campaign-banners.css">
  <link rel="stylesheet" href="assets/css/news-advice.css">
  <link rel="stylesheet" href="assets/css/budget-luxury.css">
  <link rel="stylesheet" href="assets/css/seo-directory.css">
</head>
<body>

<!-- Header Navigation -->
<header class="wb-header-wrapper">
  <!-- Top Utility Bar (Brand color red) -->
  <div class="wb-top-bar">
    <div class="wb-container wb-top-inner">
      <div class="wb-top-left">
        <!-- Logo -->
        <a href="index.php" class="wb-brand-logo">
          <img src="<?php echo $logo_src; ?>" alt="WellBroker Real Estate" class="wb-logo-img">
        </a>
        
        <!-- City Selector Dropdown -->
        <div class="wb-city-selector-wrap">
          <button type="button" class="wb-city-btn" data-dropdown-toggle="wbCityDropdown">
            <span class="wb-city-current"><i class="fa-solid fa-location-dot"></i> Gurgaon</span>
            <i class="fa-solid fa-chevron-down wb-caret"></i>
          </button>
          
          <div id="wbCityDropdown" class="wb-dropdown-menu wb-city-menu">
            <div class="wb-city-menu-header">Popular Cities</div>
            <div class="wb-city-grid">
              <a href="#gurgaon" class="wb-city-item active"><i class="fa-solid fa-building"></i> Gurgaon</a>
              <a href="#delhi" class="wb-city-item"><i class="fa-solid fa-landmark"></i> Delhi / NCR</a>
              <a href="#noida" class="wb-city-item"><i class="fa-solid fa-city"></i> Noida</a>
              <a href="#mumbai" class="wb-city-item"><i class="fa-solid fa-bridge-water"></i> Mumbai</a>
              <a href="#bangalore" class="wb-city-item"><i class="fa-solid fa-laptop-code"></i> Bangalore</a>
              <a href="#pune" class="wb-city-item"><i class="fa-solid fa-tree-city"></i> Pune</a>
              <a href="#hyderabad" class="wb-city-item"><i class="fa-solid fa-monument"></i> Hyderabad</a>
              <a href="#kolkata" class="wb-city-item"><i class="fa-solid fa-archway"></i> Kolkata</a>
              <a href="#chennai" class="wb-city-item"><i class="fa-solid fa-umbrella-beach"></i> Chennai</a>
              <a href="#ahmedabad" class="wb-city-item"><i class="fa-solid fa-hotel"></i> Ahmedabad</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Navigation Menu -->
      <nav class="wb-main-nav">
        <ul class="wb-nav-list">
          <!-- Buy Dropdown -->
          <li class="wb-nav-item wb-has-dropdown">
            <a href="#buy" class="wb-nav-link">Buy <i class="fa-solid fa-chevron-down wb-nav-arrow"></i></a>
            <div class="wb-mega-menu">
              <div class="wb-mega-col">
                <span class="wb-mega-heading">Residential</span>
                <a href="#ready-to-move" class="wb-mega-link">Ready to Move Flats</a>
                <a href="#owner-properties" class="wb-mega-link">Owner Properties <span class="wb-badge-free">Zero Brokerage</span></a>
                <a href="#budget-homes" class="wb-mega-link">Budget Homes (< ₹50 Lakh)</a>
                <a href="#luxury-homes" class="wb-mega-link">Luxury Apartments & Penthouses</a>
                <a href="#villas" class="wb-mega-link">Independent Houses / Villas</a>
                <a href="#builder-floors" class="wb-mega-link">Builder Floors in Gurgaon</a>
              </div>
              <div class="wb-mega-col">
                <span class="wb-mega-heading">Land & Commercial</span>
                <a href="#plots" class="wb-mega-link">Residential Plots / Land</a>
                <a href="#commercial-offices" class="wb-mega-link">Office Spaces for Sale</a>
                <a href="#commercial-shops" class="wb-mega-link">Retail Shops / Showrooms</a>
                <a href="#sco-plots" class="wb-mega-link">Commercial SCO Plots</a>
              </div>
              <div class="wb-mega-col wb-mega-promo">
                <div class="wb-mega-promo-box">
                  <span class="wb-promo-tag">NEW LAUNCH</span>
                  <h4>DLF Privana West</h4>
                  <p>Sector 76, Gurgaon • 4 BHK Luxury</p>
                  <a href="#explore" class="wb-promo-btn">Explore Now</a>
                </div>
              </div>
            </div>
          </li>

          <!-- Rent Dropdown -->
          <li class="wb-nav-item wb-has-dropdown">
            <a href="#rent" class="wb-nav-link">Rent <i class="fa-solid fa-chevron-down wb-nav-arrow"></i></a>
            <div class="wb-mega-menu">
              <div class="wb-mega-col">
                <span class="wb-mega-heading">Rental Homes</span>
                <a href="#owner-rent" class="wb-mega-link">Owner Properties for Rent</a>
                <a href="#furnished-flats" class="wb-mega-link">Furnished Apartments</a>
                <a href="#studio-apartments" class="wb-mega-link">Studio Flats & 1 BHK</a>
                <a href="#family-flats" class="wb-mega-link">2 & 3 BHK for Families</a>
                <a href="#pg" class="wb-mega-link">PG & Co-living Spaces</a>
              </div>
              <div class="wb-mega-col">
                <span class="wb-mega-heading">Commercial Rent</span>
                <a href="#rent-office" class="wb-mega-link">Office Space for Rent</a>
                <a href="#rent-coworking" class="wb-mega-link">Coworking Desks</a>
                <a href="#rent-shops" class="wb-mega-link">Shops on Rent</a>
              </div>
            </div>
          </li>

          <!-- Sell -->
          <li class="wb-nav-item wb-has-dropdown">
            <a href="#sell" class="wb-nav-link">Sell <i class="fa-solid fa-chevron-down wb-nav-arrow"></i></a>
            <div class="wb-mega-menu wb-compact-menu">
              <div class="wb-mega-col">
                <a href="#post-property" class="wb-mega-link"><i class="fa-solid fa-bullhorn"></i> Post Property for Free</a>
                <a href="#valuation" class="wb-mega-link"><i class="fa-solid fa-chart-line"></i> Check Property Valuation</a>
                <a href="#find-agent" class="wb-mega-link"><i class="fa-solid fa-user-tie"></i> Find a Trusted Agent</a>
              </div>
            </div>
          </li>

          <!-- Home Loans -->
          <li class="wb-nav-item wb-has-dropdown">
            <a href="#home-loans" class="wb-nav-link">Home Loans <i class="fa-solid fa-chevron-down wb-nav-arrow"></i></a>
            <div class="wb-mega-menu wb-compact-menu">
              <div class="wb-mega-col">
                <a href="#loan-rates" class="wb-mega-link"><i class="fa-solid fa-percent"></i> Best Home Loan Rates (from 8.40%)</a>
                <a href="#eligibility" class="wb-mega-link"><i class="fa-solid fa-calculator"></i> Check Loan Eligibility</a>
                <a href="#emi-calc" class="wb-mega-link"><i class="fa-solid fa-hand-holding-dollar"></i> EMI Calculator</a>
                <a href="#balance-transfer" class="wb-mega-link"><i class="fa-solid fa-arrow-right-arrow-left"></i> Home Loan Balance Transfer</a>
              </div>
            </div>
          </li>

          <!-- Property Services -->
          <li class="wb-nav-item wb-has-dropdown">
            <a href="#property-services" class="wb-nav-link">Property Services <i class="fa-solid fa-chevron-down wb-nav-arrow"></i></a>
            <div class="wb-mega-menu wb-compact-menu">
              <div class="wb-mega-col">
                <a href="#interiors" class="wb-mega-link"><i class="fa-solid fa-couch"></i> Home Interior Design</a>
                <a href="#packers" class="wb-mega-link"><i class="fa-solid fa-truck-moving"></i> Packers & Movers</a>
                <a href="#legal" class="wb-mega-link"><i class="fa-solid fa-scale-balanced"></i> Legal Title Check & Agreement</a>
                <a href="#vastu" class="wb-mega-link"><i class="fa-solid fa-compass"></i> Vastu Consultation</a>
              </div>
            </div>
          </li>

          <!-- WB Advice -->
          <li class="wb-nav-item">
            <a href="#news-advice" class="wb-nav-link">WB Advice</a>
          </li>

          <!-- Help -->
          <li class="wb-nav-item">
            <a href="#help" class="wb-nav-link">Help</a>
          </li>
        </ul>
      </nav>

      <!-- Right Utility Actions -->
      <div class="wb-top-right">
        <!-- Prime Link -->
        <a href="#prime-banner" class="wb-prime-link">
          <i class="fa-solid fa-crown"></i> Prime
        </a>

        <!-- Post Property FREE Button -->
        <a href="#post-property-cta" class="wb-post-property-btn">
          Post Property <span class="wb-free-pill">FREE</span>
        </a>

        <!-- User Login Trigger -->
        <div class="wb-user-action">
          <button type="button" class="wb-login-btn" data-dropdown-toggle="wbLoginDropdown">
            <i class="fa-regular fa-circle-user"></i>
            <span class="wb-login-text">Login</span>
            <i class="fa-solid fa-chevron-down wb-caret"></i>
          </button>
          
          <div id="wbLoginDropdown" class="wb-dropdown-menu wb-login-menu">
            <div class="wb-login-menu-header">
              <h6>My WellBroker Account</h6>
              <p>Sign in to manage shortlisted properties and inquiries</p>
              <a href="#login" class="wb-btn wb-btn-primary wb-btn-sm" style="width:100%;margin-top:8px;">Sign In / Sign Up</a>
            </div>
            <div class="wb-login-menu-links">
              <a href="#dashboard"><i class="fa-solid fa-list-check"></i> My Activity & Inquiries</a>
              <a href="#saved"><i class="fa-regular fa-heart"></i> Saved Properties</a>
              <a href="#searches"><i class="fa-solid fa-magnifying-glass"></i> Recent Searches</a>
              <a href="#owner-dashboard"><i class="fa-solid fa-house-chimney-user"></i> Owner Dashboard</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>
