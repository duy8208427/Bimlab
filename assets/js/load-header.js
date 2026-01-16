/**
 * Load Header from external file
 * This script loads the header.html file and inserts it into the page
 * It also adjusts paths based on the current page location
 */

(function() {
  'use strict';

  // Determine the base path based on current page location
  function getBasePath() {
    const path = window.location.pathname;
    const segments = path.split('/').filter(p => p);
    
    // Remove the HTML file name
    const htmlFile = segments[segments.length - 1];
    if (htmlFile && htmlFile.endsWith('.html')) {
      segments.pop();
    }
    
    // If we're in root (only domain or just one segment which is the HTML file)
    if (segments.length === 0 || (segments.length === 1 && segments[0].endsWith('.html'))) {
      return '';
    }
    
    // Build relative path - each directory level needs one '../'
    let basePath = '';
    for (let i = 0; i < segments.length; i++) {
      basePath += '../';
    }
    
    return basePath;
  }

  // Adjust paths in loaded HTML
  function adjustPaths(html, basePath) {
    if (basePath === '') return html;
    
    // Adjust asset paths
    html = html.replace(/href="(assets|\.\/assets)/g, `href="${basePath}$1`);
    html = html.replace(/src="(assets|\.\/assets)/g, `src="${basePath}$1`);
    html = html.replace(/data-flag="(assets|\.\/assets)/g, `data-flag="${basePath}$1`);
    
    // Adjust navigation links
    html = html.replace(/href="(index\.html|about\/|services\/|projects\.html|careers\.html|blog\/|contact\.html)/g, (match, path) => {
      // Don't adjust if it's already a relative path
      if (path.startsWith('../')) return match;
      return `href="${basePath}${path}`;
    });
    
    return html;
  }

  // Set active navigation item
  function setActiveNavItem() {
    const currentPath = window.location.pathname;
    const currentPage = currentPath.split('/').pop() || 'index.html';
    
    // Remove all active classes
    document.querySelectorAll('.navbar a, .navbar .dropdown > a').forEach(link => {
      link.classList.remove('active');
    });
    
    // Set active based on current page
    if (currentPage === 'index.html' || currentPath.endsWith('/')) {
      const homeLink = document.querySelector('.nav-link-home');
      if (homeLink) homeLink.classList.add('active');
    } else if (currentPath.includes('/about/')) {
      const aboutLink = document.querySelector('.navbar .dropdown > a[href="#"]');
      if (aboutLink) aboutLink.classList.add('active');
      
      // Also check specific about pages
      const specificLink = document.querySelector(`.nav-link-about[href*="${currentPage}"]`);
      if (specificLink) specificLink.classList.add('active');
    } else if (currentPath.includes('/services/')) {
      const servicesLink = document.querySelector('.navbar .dropdown > a[href="#"]');
      if (servicesLink && servicesLink.textContent.includes('Services')) {
        servicesLink.classList.add('active');
      }
      
      // Check if it's education dropdown
      if (currentPath.includes('education') || currentPath.includes('bim-') || 
          currentPath.includes('tekla') || currentPath.includes('robot') || 
          currentPath.includes('etabs') || currentPath.includes('plaxis') || 
          currentPath.includes('corporate')) {
        const educationLink = document.querySelector('.navbar .dropdown > a[href="#"]');
        if (educationLink && educationLink.textContent.includes('Education')) {
          educationLink.classList.add('active');
        }
      }
      
      // Set active on specific service page
      const specificLink = document.querySelector(`.nav-link-services[href*="${currentPage}"], .nav-link-education[href*="${currentPage}"]`);
      if (specificLink) specificLink.classList.add('active');
    } else if (currentPage === 'projects.html') {
      const projectsLink = document.querySelector('.nav-link-projects');
      if (projectsLink) projectsLink.classList.add('active');
    } else if (currentPage === 'careers.html') {
      const careersLink = document.querySelector('.nav-link-careers');
      if (careersLink) careersLink.classList.add('active');
    } else if (currentPath.includes('/blog/')) {
      const newsLink = document.querySelector('.nav-link-news');
      if (newsLink) newsLink.classList.add('active');
    } else if (currentPage === 'contact.html') {
      const contactLink = document.querySelector('.nav-link-contact');
      if (contactLink) contactLink.classList.add('active');
    }
  }

  // Load header
  function loadHeader() {
    const basePath = getBasePath();
    const headerPath = basePath + 'assets/includes/header.html';
    
    fetch(headerPath)
      .then(response => {
        if (!response.ok) {
          throw new Error('Failed to load header');
        }
        return response.text();
      })
      .then(html => {
        // Adjust paths
        const adjustedHtml = adjustPaths(html, basePath);
        
        // Find header container
        let headerContainer = document.getElementById('header-container');
        if (!headerContainer) {
          // Try to find existing header
          const existingHeader = document.querySelector('header#header');
          if (existingHeader) {
            existingHeader.outerHTML = adjustedHtml;
            headerContainer = document.getElementById('header-container') || document.querySelector('header#header').parentElement;
          } else {
            // Create new container before body content
            headerContainer = document.createElement('div');
            headerContainer.id = 'header-container';
            document.body.insertBefore(headerContainer, document.body.firstChild);
            headerContainer.innerHTML = adjustedHtml;
          }
        } else {
          // Remove any existing fallback header
          const fallbackHeader = headerContainer.querySelector('header#header');
          if (fallbackHeader) {
            fallbackHeader.remove();
          }
          headerContainer.innerHTML = adjustedHtml;
        }
        
        // Set active navigation item
        setTimeout(setActiveNavItem, 100);
        
        // Initialize language switcher
        initLanguageSwitcher();
      })
      .catch(error => {
        console.error('Error loading header:', error);
        // Fallback: Use existing header if available
        const headerContainer = document.getElementById('header-container');
        if (headerContainer) {
          const fallbackHeader = headerContainer.querySelector('header#header');
          if (fallbackHeader) {
            // Fallback header already exists and is visible, just initialize language switcher
            console.log('Using fallback header');
            setTimeout(initLanguageSwitcher, 100);
          } else {
            // No fallback available, show error
            headerContainer.innerHTML = '<div style="padding: 20px; background: #f8f9fa; border-bottom: 1px solid #dee2e6;"><p style="color: #dc3545; margin: 0;">⚠️ Header could not be loaded. Please check console for errors.</p></div>';
          }
        }
      });
  }

  // Initialize language switcher
  function initLanguageSwitcher() {
    const langDropdown = document.getElementById('languageDropdown');
    if (!langDropdown) return;
    
    const langItems = document.querySelectorAll('.language-switcher .dropdown-item');
    const currentLangFlag = document.getElementById('currentLangFlag');
    const currentLangText = document.getElementById('currentLangText');
    
    if (langItems.length > 0) {
      langItems.forEach(item => {
        item.addEventListener('click', function(e) {
          e.preventDefault();
          const lang = this.getAttribute('data-lang');
          const flagPath = this.getAttribute('data-flag');
          const text = lang === 'vi' ? 'VI' : 'EN';
          
          // Update dropdown toggle
          if (currentLangFlag) currentLangFlag.src = flagPath;
          if (currentLangText) currentLangText.textContent = text;
          
          // Update active state
          langItems.forEach(li => li.classList.remove('active'));
          this.classList.add('active');
          
          // Close dropdown
          const dropdown = bootstrap.Dropdown.getInstance(langDropdown);
          if (dropdown) dropdown.hide();
          
          // Here you can add language switching logic
          console.log('Language changed to:', lang);
        });
      });
    }
  }

  // Load header when DOM is ready
  // Use defer attribute or wait for DOM
  function init() {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', loadHeader);
    } else {
      // DOM already loaded
      loadHeader();
    }
  }
  
  // Initialize immediately if script is deferred, or wait for DOM
  if (document.readyState === 'complete' || document.readyState === 'interactive') {
    // Script loaded after DOM, run immediately
    setTimeout(loadHeader, 0);
  } else {
    // Wait for DOM
    init();
  }
})();
