 // Toggle mobile menu
  function toggleMenu() {
    const mobileMenu = document.getElementById("mobileMenu");
    const mobileOverlay = document.getElementById("mobileOverlay");
    
    mobileMenu.classList.toggle("show");
    mobileOverlay.classList.toggle("show");
    
    // Prevent body scroll when menu is open
    document.body.style.overflow = mobileMenu.classList.contains("show") ? "hidden" : "";
  }
  
  // Toggle mobile dropdown
  function toggleMobileDropdown(element) {
    const content = element.nextElementSibling;
    const icon = element.querySelector('i');
    
    content.classList.toggle('show');
    icon.classList.toggle('fa-chevron-down');
    icon.classList.toggle('fa-chevron-up');
  }
  
  // Navbar scroll effect
  window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });
  
  // Close mobile menu when clicking on a link
  document.querySelectorAll('.mobile-nav-item, .mobile-dropdown-item').forEach(item => {
    item.addEventListener('click', function() {
      if (!this.classList.contains('mobile-dropdown-header')) {
        toggleMenu();
      }
    });
  });
  
  // Add animation to active nav links
  document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
      link.addEventListener('click', function() {
        navLinks.forEach(l => l.classList.remove('active'));
        this.classList.add('active');
      });
    });
  });