<?php
/**
 * WellBroker Real Estate Portal - Main Landing Page
 * 
 * Project Structure:
 * - index.php: Main landing page assembling header, components, and footer
 * - includes/header.php: Primary navigation, logo, city selector & search utilities
 * - includes/footer.php: Footer navigation, legal disclaimer, apps & social links
 * - components/: Modular real estate components matching portal design
 * - assets/css/: Separate CSS stylesheets for header, footer & every individual component
 * - assets/images/: Brand assets & logo
 * - assets/js/: Interactive UI behaviors (tabs, filters, sliders, modals)
 */

// Include Header
require_once __DIR__ . '/includes/header.php';
?>

<main class="wb-main-content">
  <?php
  // 1. Hero Search Section
  require_once __DIR__ . '/components/hero-search.php';

  // 2. Quick Promo Action Banners
  require_once __DIR__ . '/components/quick-promo-banners.php';

  // 3. Featured Luxury Projects Showcase
  require_once __DIR__ . '/components/featured-projects.php';

  // 4. Popular Zero-Brokerage Owner Properties
  require_once __DIR__ . '/components/owner-properties.php';

  // 5. Top RERA Verified Real Estate Agents
  require_once __DIR__ . '/components/top-agents.php';

  // 6. WellBroker Prime Exclusive Membership Banner
  require_once __DIR__ . '/components/prime-banner.php';

  // 7. Instant Home Loans & Partner Banks
  require_once __DIR__ . '/components/home-loans.php';

  // 8. Post Free Property CTA Section
  require_once __DIR__ . '/components/post-property-cta.php';

  // 9. High-Yield Commercial & Office Spaces
  require_once __DIR__ . '/components/commercial-properties.php';

  // 10. Top Growth Corridors & Localities
  require_once __DIR__ . '/components/top-localities.php';

  // 11. New Launches & Upcoming Projects
  require_once __DIR__ . '/components/new-launches.php';

  // 12. Full Lifecycle Property Services (Loans, Interiors, Legal, Movers)
  require_once __DIR__ . '/components/property-services.php';

  // 13. Dual Promotional Campaign Banners
  require_once __DIR__ . '/components/campaign-banners.php';

  // 14. Real Estate Insights, News & Video Guides
  require_once __DIR__ . '/components/news-advice.php';

  // 15. Budget & Lifestyle Curated Collections
  require_once __DIR__ . '/components/budget-luxury.php';

  // 16. Comprehensive SEO Directory & Knowledge Overview
  require_once __DIR__ . '/components/seo-directory.php';
  ?>
</main>

<?php
// Include Footer
require_once __DIR__ . '/includes/footer.php';
?>
