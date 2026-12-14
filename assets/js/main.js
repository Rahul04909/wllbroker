/**
 * WellBroker Real Estate Portal - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
  // 1. Hero Search Tabs Switching
  const searchTabs = document.querySelectorAll('.wb-search-tab');
  const searchForm = document.getElementById('wbSearchForm');
  const searchInput = document.getElementById('wbLocationInput');

  if (searchTabs.length > 0) {
    searchTabs.forEach(tab => {
      tab.addEventListener('click', function () {
        searchTabs.forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        const searchType = this.getAttribute('data-type');
        
        // Update input placeholder based on tab
        if (searchInput) {
          switch (searchType) {
            case 'rent':
              searchInput.placeholder = 'Enter Locality / Landmark for Rent';
              break;
            case 'commercial':
              searchInput.placeholder = 'Search Commercial Offices, Shops, SCO in Gurgaon';
              break;
            case 'pg':
              searchInput.placeholder = 'Search PG / Co-living near Cyber City, Sector 48...';
              break;
            case 'plots':
              searchInput.placeholder = 'Search Residential / Commercial Plots';
              break;
            default:
              searchInput.placeholder = 'Add more localities, projects or landmarks...';
          }
        }
      });
    });
  }

  // 2. Generic Horizontal Slider Controls (Prev / Next Buttons)
  const sliderContainers = document.querySelectorAll('[data-slider]');
  sliderContainers.forEach(container => {
    const sliderId = container.getAttribute('data-slider');
    const target = document.getElementById(sliderId);
    const prevBtn = container.querySelector('[data-slide="prev"]');
    const nextBtn = container.querySelector('[data-slide="next"]');

    if (target && prevBtn && nextBtn) {
      prevBtn.addEventListener('click', () => {
        target.scrollBy({ left: -340, behavior: 'smooth' });
      });
      nextBtn.addEventListener('click', () => {
        target.scrollBy({ left: 340, behavior: 'smooth' });
      });
    }
  });

  // 3. Dropdown toggles (City Selector, Property Type, Budget)
  const dropdownTriggers = document.querySelectorAll('[data-dropdown-toggle]');
  dropdownTriggers.forEach(trigger => {
    trigger.addEventListener('click', function (e) {
      e.stopPropagation();
      const targetId = this.getAttribute('data-dropdown-toggle');
      const targetMenu = document.getElementById(targetId);

      // Close all other dropdowns
      document.querySelectorAll('.wb-dropdown-menu').forEach(menu => {
        if (menu !== targetMenu) {
          menu.classList.remove('show');
        }
      });

      if (targetMenu) {
        targetMenu.classList.toggle('show');
      }
    });
  });

  // Close dropdowns when clicking outside
  document.addEventListener('click', function () {
    document.querySelectorAll('.wb-dropdown-menu').forEach(menu => {
      menu.classList.remove('show');
    });
  });

  // Prevent dropdown menu clicks from bubbling to document
  document.querySelectorAll('.wb-dropdown-menu').forEach(menu => {
    menu.addEventListener('click', function (e) {
      e.stopPropagation();
    });
  });

  // 4. SEO Directory Tabs Switcher
  const dirTabs = document.querySelectorAll('.wb-dir-tab');
  const dirPanes = document.querySelectorAll('.wb-dir-pane');

  dirTabs.forEach(tab => {
    tab.addEventListener('click', function () {
      dirTabs.forEach(t => t.classList.remove('active'));
      dirPanes.forEach(p => p.classList.remove('active'));

      this.classList.add('active');
      const targetPane = document.getElementById(this.getAttribute('data-pane'));
      if (targetPane) {
        targetPane.classList.add('active');
      }
    });
  });

  // 5. Contact Agent / Owner Modal Mock
  const contactButtons = document.querySelectorAll('[data-contact-btn]');
  contactButtons.forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const title = this.getAttribute('data-title') || 'Property Enquiry';
      alert(`Enquiry for: "${title}". A WellBroker verified agent / owner will connect with you shortly via WhatsApp & Call!`);
    });
  });

  // 6. Sticky Header Shadow on Scroll
  const mainHeader = document.querySelector('.wb-header-wrapper');
  if (mainHeader) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 40) {
        mainHeader.classList.add('is-sticky');
      } else {
        mainHeader.classList.remove('is-sticky');
      }
    });
  }
});
