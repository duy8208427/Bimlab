/**
 * Language Switcher
 * Handles language switching for navigation menu items
 */

(function() {
  'use strict';

  let translations = {};
  let currentLang = localStorage.getItem('selectedLanguage') || 'vi';

  // Helper function to get base path
  function getBasePath() {
    // Try to get from window if available (set by PHP)
    if (typeof window.basePath !== 'undefined') {
      return window.basePath;
    }
    
    // Try to get from script tag
    const scripts = document.getElementsByTagName('script');
    for (let script of scripts) {
      if (script.src && script.src.includes('language-switcher.js')) {
        const match = script.src.match(/(.*\/)assets\/js\/language-switcher\.js/);
        if (match) {
          return match[1];
        }
      }
    }
    
    // Default: try to detect from current page location
    const path = window.location.pathname;
    if (path.includes('/up2/')) {
      const match = path.match(/(.*\/up2\/)/);
      if (match) return match[1];
    }
    
    return '';
  }

  // Helper function to get base path
  function getBasePath() {
    // Try to get from window if available (set by PHP)
    if (typeof window.basePath !== 'undefined') {
      return window.basePath;
    }
    
    // Try to get from script tag
    const scripts = document.getElementsByTagName('script');
    for (let script of scripts) {
      if (script.src && script.src.includes('language-switcher.js')) {
        const match = script.src.match(/(.*\/)assets\/js\/language-switcher\.js/);
        if (match) {
          return match[1];
        }
      }
    }
    
    // Default: try to detect from current page location
    const path = window.location.pathname;
    if (path.includes('/up2/')) {
      const match = path.match(/(.*\/up2\/)/);
      if (match) return match[1];
    }
    
    return '';
  }

  // Load translations from JSON file
  async function loadTranslations() {
    try {
      const basePath = getBasePath();
      const response = await fetch(basePath + 'assets/js/translations.json');
      if (!response.ok) {
        throw new Error('Failed to load translations');
      }
      translations = await response.json();
      return translations;
    } catch (error) {
      console.error('Error loading translations:', error);
      return null;
    }
  }

  // Get translation value by key path (e.g., "nav.home")
  function getTranslation(key, lang = currentLang) {
    if (!translations[lang]) return key;
    
    const keys = key.split('.');
    let value = translations[lang];
    
    for (let k of keys) {
      if (value && typeof value === 'object' && k in value) {
        value = value[k];
      } else {
        return key;
      }
    }
    
    return typeof value === 'string' ? value : key;
  }

  // Update all elements with data-translate attribute
  function updateTranslations(lang) {
    currentLang = lang;
    localStorage.setItem('selectedLanguage', lang);
    
    const elements = document.querySelectorAll('[data-translate]');
    elements.forEach(element => {
      const key = element.getAttribute('data-translate');
      const translation = getTranslation(key, lang);
      element.textContent = translation;
    });
  }

  // Initialize language switcher
  function initLanguageSwitcher() {
    const langDropdown = document.getElementById('languageDropdown');
    if (!langDropdown) return;
    
    const langItems = document.querySelectorAll('.language-switcher .dropdown-item');
    const currentLangFlag = document.getElementById('currentLangFlag');
    const currentLangText = document.getElementById('currentLangText');
    
    // Set initial language
    const savedLang = localStorage.getItem('selectedLanguage') || 'vi';
    if (savedLang === 'en') {
      const enItem = Array.from(langItems).find(item => item.getAttribute('data-lang') === 'en');
      if (enItem) {
        const flagPath = enItem.getAttribute('data-flag');
        if (currentLangFlag) currentLangFlag.src = flagPath;
        if (currentLangText) currentLangText.textContent = 'EN';
        langItems.forEach(li => li.classList.remove('active'));
        enItem.classList.add('active');
      }
    }
    
    // Update translations on page load
    loadTranslations().then(() => {
      updateTranslations(savedLang);
    });
    
    // Add click handlers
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
          
          // Update translations
          updateTranslations(lang);
          
          // Close dropdown
          const dropdown = bootstrap.Dropdown.getInstance(langDropdown);
          if (dropdown) dropdown.hide();
        });
      });
    }
  }


  // Initialize when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLanguageSwitcher);
  } else {
    initLanguageSwitcher();
  }
})();
