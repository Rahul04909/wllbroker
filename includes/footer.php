<?php
// includes/footer.php
$logo_src = file_exists('assets/images/logo-brand.png') ? 'assets/images/logo-brand.png' : 'asstes/images/logo.png';
?>

<!-- WellBroker Main Footer -->
<footer class="wb-footer-wrapper">
  <!-- Top Highlight Section -->
  <div class="wb-footer-top">
    <div class="wb-container">
      <div class="wb-footer-top-grid">
        <div class="wb-footer-brand-info">
          <a href="index.php" class="wb-footer-logo-wrap">
            <img src="<?php echo $logo_src; ?>" alt="WellBroker" class="wb-footer-logo">
          </a>
          <p class="wb-footer-desc">
            WellBroker is India's leading full-stack real estate and property technology platform. We empower buyers, sellers, and tenants with verified property listings, zero-brokerage owner homes, instant home loans, and trusted legal services across 40+ major Indian cities.
          </p>
          <div class="wb-social-links">
            <a href="#facebook" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#twitter" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="#instagram" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="#linkedin" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#youtube" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          </div>
        </div>

        <div class="wb-footer-app-promo">
          <span class="wb-app-badge">EXPERIENCE ON THE GO</span>
          <h5>Download the WellBroker App</h5>
          <p>Get instant WhatsApp alerts, direct owner contact & RERA verified project brochures right on your phone.</p>
          <div class="wb-app-buttons">
            <a href="#playstore" class="wb-store-btn">
              <i class="fa-brands fa-google-play"></i>
              <div class="wb-store-text">
                <span>GET IT ON</span>
                <strong>Google Play</strong>
              </div>
            </a>
            <a href="#appstore" class="wb-store-btn">
              <i class="fa-brands fa-apple"></i>
              <div class="wb-store-text">
                <span>DOWNLOAD ON</span>
                <strong>App Store</strong>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Links Navigation -->
  <div class="wb-footer-links-section">
    <div class="wb-container">
      <div class="wb-footer-links-grid">
        <!-- Col 1 -->
        <div class="wb-footer-col">
          <h4 class="wb-footer-heading">Properties in Gurgaon</h4>
          <ul class="wb-footer-list">
            <li><a href="#flats-gurgaon">Flats for Sale in Gurgaon</a></li>
            <li><a href="#owner-flats">Owner Properties in Gurgaon</a></li>
            <li><a href="#rent-gurgaon">Flats for Rent in Gurgaon</a></li>
            <li><a href="#builder-floors">Builder Floors in DLF Phase 1-5</a></li>
            <li><a href="#villas-gurgaon">Luxury Villas in Sohna Road</a></li>
            <li><a href="#golf-course">Apartments in Golf Course Ext Road</a></li>
            <li><a href="#dwarka-exp">New Projects near Dwarka Expressway</a></li>
          </ul>
        </div>

        <!-- Col 2 -->
        <div class="wb-footer-col">
          <h4 class="wb-footer-heading">Top Cities</h4>
          <ul class="wb-footer-list">
            <li><a href="#delhi">Property in Delhi / NCR</a></li>
            <li><a href="#noida">Property in Noida & Greater Noida</a></li>
            <li><a href="#mumbai">Property in Mumbai MMR</a></li>
            <li><a href="#bangalore">Property in Bangalore IT Corridors</a></li>
            <li><a href="#pune">Property in Pune & Hinjewadi</a></li>
            <li><a href="#hyderabad">Property in Hyderabad HITEC City</a></li>
            <li><a href="#ahmedabad">Property in Ahmedabad SG Highway</a></li>
          </ul>
        </div>

        <!-- Col 3 -->
        <div class="wb-footer-col">
          <h4 class="wb-footer-heading">Services & Tools</h4>
          <ul class="wb-footer-list">
            <li><a href="#home-loans">Home Loan Rates from 8.40%</a></li>
            <li><a href="#emi-calc">Home Loan EMI Calculator</a></li>
            <li><a href="#legal">Legal Title Check & Drafting</a></li>
            <li><a href="#interiors">WellBroker Home Interiors</a></li>
            <li><a href="#packers">Packers & Movers Services</a></li>
            <li><a href="#valuation">PropWorth Property Valuation</a></li>
            <li><a href="#prime">WellBroker Prime Membership</a></li>
          </ul>
        </div>

        <!-- Col 4 -->
        <div class="wb-footer-col">
          <h4 class="wb-footer-heading">Company & Help</h4>
          <ul class="wb-footer-list">
            <li><a href="#about">About WellBroker</a></li>
            <li><a href="#careers">Careers <span class="wb-hiring-pill">We're Hiring</span></a></li>
            <li><a href="#news">Real Estate News & Advice</a></li>
            <li><a href="#feedback">Customer Feedback</a></li>
            <li><a href="#contact">Contact Support</a></li>
            <li><a href="#terms">Terms & Conditions</a></li>
            <li><a href="#privacy">Privacy Policy & Safety Guide</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom Legal & Disclaimer Bar -->
  <div class="wb-footer-bottom">
    <div class="wb-container">
      <div class="wb-disclaimer-box">
        <p>
          <strong>Disclaimer:</strong> WellBroker (wellbroker.in) is an advertising platform and facilitates real estate marketing solutions between sellers, builders, agents, and buyers. The information provided on this website has been collected from various sources including direct owner submissions, developer brochures, and public records. All users are advised to independently verify the RERA registration details, title deeds, and terms before entering into any transaction.
        </p>
      </div>
      <div class="wb-copyright-row">
        <span>&copy; <?php echo date('Y'); ?> WellBroker Technologies Pvt. Ltd. All Rights Reserved.</span>
        <div class="wb-rera-note">
          <i class="fa-solid fa-shield-halved"></i> 100% RERA Compliant Platform
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Core JavaScript -->
<script src="assets/js/main.js"></script>
</body>
</html>
