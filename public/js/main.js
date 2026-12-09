/**
 * HF Games - Client Main Script
 * Lightweight vanilla JavaScript with zero framework overhead
 */

try {
  localStorage.removeItem('hf_admin_token');
  sessionStorage.removeItem('hf_admin_token');
} catch (error) {
  console.error('[HF Games] Could not clear a deprecated admin token.', error);
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('img[data-image-fallback]').forEach(image => {
    image.addEventListener('error', () => {
      image.src = image.dataset.imageFallback;
    }, { once: true });
  });

  const toc = document.querySelector('.vi-toc');
  if (toc) {
    const tocLinks = Array.from(toc.querySelectorAll('a[href^="#"]'));
    const tocDetails = toc.querySelector('.vi-toc-disclosure');
    const tocCurrent = toc.querySelector('[data-toc-current]');
    const mobileTocQuery = window.matchMedia('(max-width: 700px)');
    let isMobileToc = mobileTocQuery.matches;
    if (tocDetails && isMobileToc) tocDetails.open = false;

    window.addEventListener('resize', () => {
      const isMobile = mobileTocQuery.matches;
      if (tocDetails && isMobile !== isMobileToc) tocDetails.open = !isMobile;
      isMobileToc = isMobile;
    });

    tocLinks.forEach(link => {
      link.addEventListener('click', () => {
        if (tocDetails && mobileTocQuery.matches) tocDetails.open = false;
      });
    });

    const sections = tocLinks
      .map(link => document.getElementById(link.hash.slice(1)))
      .filter(Boolean);

    if (sections.length) {
      let scrollUpdateScheduled = false;
      let previousActiveSectionId = null;
      const updateActiveSection = () => {
        if (scrollUpdateScheduled) return;
        scrollUpdateScheduled = true;
        window.requestAnimationFrame(() => {
          const activationPoint = Math.min(140, window.innerHeight * 0.24);
          let activeSection = sections[0];
          for (const section of sections) {
            if (section.getBoundingClientRect().top > activationPoint) break;
            activeSection = section;
          }

          const activeSectionChanged = activeSection.id !== previousActiveSectionId;
          tocLinks.forEach(link => {
            const isActive = link.hash === `#${activeSection.id}`;
            link.classList.toggle('is-active', isActive);
            if (isActive) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
          });
          if (activeSectionChanged) {
            previousActiveSectionId = activeSection.id;
            const activeLink = tocLinks.find(link => link.hash === `#${activeSection.id}`);
            if (activeLink && tocCurrent) {
              tocCurrent.textContent = activeLink.textContent.trim();
            }
          }
          scrollUpdateScheduled = false;
        });
      };

      window.addEventListener('scroll', updateActiveSection, { passive: true });
      window.addEventListener('resize', updateActiveSection);
      updateActiveSection();
    }
  }

  const copyTextToClipboard = async text => {
    if (navigator.clipboard?.writeText) {
      try {
        await navigator.clipboard.writeText(text);
        return;
      } catch (error) {
        if (typeof document.execCommand !== 'function') throw error;
      }
    }

    const temporaryInput = document.createElement('textarea');
    temporaryInput.value = text;
    temporaryInput.setAttribute('readonly', '');
    temporaryInput.style.position = 'fixed';
    temporaryInput.style.left = '-9999px';
    document.body.appendChild(temporaryInput);
    let copied = false;
    try {
      temporaryInput.select();
      copied = document.execCommand('copy');
    } finally {
      temporaryInput.remove();
    }
    if (!copied) throw new Error('The browser did not allow copying to the clipboard.');
  };

  document.querySelectorAll('[data-copy-code]').forEach(button => {
    const wrapper = button.closest('.vi-code-block');
    const code = wrapper?.querySelector('pre code');
    const icon = button.querySelector('i');
    const status = wrapper?.querySelector('[data-copy-status]');
    let resetTimer;

    button.addEventListener('click', async () => {
      if (!code || !icon || !status) {
        console.error('[HF VI] Could not find the code block copy controls.');
        return;
      }

      try {
        await copyTextToClipboard(code.textContent || '');
        status.textContent = 'Code copied to clipboard.';
        button.setAttribute('aria-label', 'Code copied');
        button.title = 'Code copied';
        button.classList.add('is-copied');
        icon.className = 'fa-solid fa-check';
      } catch (error) {
        console.error('[HF VI] Could not copy guide code.', error);
        status.textContent = 'Could not copy code. Select and copy it manually.';
        button.setAttribute('aria-label', 'Copy failed');
        button.title = 'Copy failed';
        button.classList.add('is-error');
        icon.className = 'fa-solid fa-triangle-exclamation';
      }

      window.clearTimeout(resetTimer);
      resetTimer = window.setTimeout(() => {
        button.classList.remove('is-copied', 'is-error');
        button.setAttribute('aria-label', 'Copy code');
        button.title = 'Copy code';
        icon.className = 'fa-regular fa-copy';
        status.textContent = '';
      }, 2000);
    });
  });

  const heroCarousel = document.querySelector('[data-hero-carousel]');
  if (heroCarousel) {
    const slides = Array.from(heroCarousel.querySelectorAll('[data-hero-slide]'));
    const indicators = Array.from(heroCarousel.querySelectorAll('[data-hero-slide-to]'));
    const previousButton = heroCarousel.querySelector('[data-hero-prev]');
    const nextButton = heroCarousel.querySelector('[data-hero-next]');
    const hero = heroCarousel.querySelector('.hf-hero');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let activeSlide = 0;
    let autoplayTimer;
    let isHovered = false;
    let isFocused = false;
    let touchStart;
    let suppressSwipeClick = false;
    let swipeClickTimer;

    const clearAutoplay = () => {
      window.clearInterval(autoplayTimer);
      autoplayTimer = undefined;
    };

    const showSlide = (index) => {
      activeSlide = (index + slides.length) % slides.length;
      slides.forEach((slide, slideIndex) => {
        const isActive = slideIndex === activeSlide;
        slide.classList.toggle('is-active', isActive);
        slide.setAttribute('aria-hidden', String(!isActive));
        slide.inert = !isActive;
      });
      indicators.forEach((indicator, indicatorIndex) => {
        const isActive = indicatorIndex === activeSlide;
        indicator.classList.toggle('is-active', isActive);
        indicator.setAttribute('aria-current', String(isActive));
      });
    };

    const startAutoplay = () => {
      clearAutoplay();
      if (slides.length < 2 || reducedMotion.matches || isHovered || isFocused || document.hidden) return;
      autoplayTimer = window.setInterval(() => showSlide(activeSlide + 1), 5000);
    };

    const changeSlide = (index) => {
      showSlide(index);
      startAutoplay();
    };

    if (previousButton) {
      previousButton.addEventListener('click', (event) => {
        changeSlide(activeSlide - 1);
        previousButton.classList.add('is-dismissed');
        if (event.detail > 0) previousButton.blur();
      });
      previousButton.addEventListener('pointerleave', () => {
        previousButton.classList.remove('is-dismissed');
      });
      previousButton.addEventListener('focusout', () => {
        previousButton.classList.remove('is-dismissed');
      });
    }
    if (nextButton) {
      nextButton.addEventListener('click', (event) => {
        changeSlide(activeSlide + 1);
        nextButton.classList.add('is-dismissed');
        if (event.detail > 0) nextButton.blur();
      });
      nextButton.addEventListener('pointerleave', () => {
        nextButton.classList.remove('is-dismissed');
      });
      nextButton.addEventListener('focusout', () => {
        nextButton.classList.remove('is-dismissed');
      });
    }
    indicators.forEach((indicator) => {
      indicator.addEventListener('click', () => {
        changeSlide(Number(indicator.dataset.heroSlideTo));
      });
    });

    if (hero) {
      hero.addEventListener('touchstart', (event) => {
        suppressSwipeClick = false;
        window.clearTimeout(swipeClickTimer);
        if (event.touches.length !== 1) {
          touchStart = undefined;
          return;
        }
        const touch = event.touches[0];
        touchStart = { x: touch.clientX, y: touch.clientY };
      }, { passive: true });

      hero.addEventListener('touchend', (event) => {
        if (!touchStart || event.changedTouches.length !== 1) return;
        const touch = event.changedTouches[0];
        const deltaX = touch.clientX - touchStart.x;
        const deltaY = touch.clientY - touchStart.y;
        touchStart = undefined;

        if (Math.abs(deltaX) < 45 || Math.abs(deltaX) <= Math.abs(deltaY)) return;
        suppressSwipeClick = true;
        swipeClickTimer = window.setTimeout(() => {
          suppressSwipeClick = false;
        }, 800);
        changeSlide(activeSlide + (deltaX < 0 ? 1 : -1));
      }, { passive: true });

      hero.addEventListener('touchcancel', () => {
        touchStart = undefined;
      }, { passive: true });

      hero.addEventListener('click', (event) => {
        if (!suppressSwipeClick) return;
        suppressSwipeClick = false;
        window.clearTimeout(swipeClickTimer);
        event.preventDefault();
        event.stopPropagation();
      }, true);
    }

    heroCarousel.addEventListener('mouseenter', () => {
      isHovered = true;
      clearAutoplay();
    });
    heroCarousel.addEventListener('mouseleave', () => {
      isHovered = false;
      startAutoplay();
    });
    heroCarousel.addEventListener('focusin', () => {
      isFocused = true;
      clearAutoplay();
    });
    heroCarousel.addEventListener('focusout', (event) => {
      if (!event.relatedTarget || !heroCarousel.contains(event.relatedTarget)) {
        isFocused = false;
        startAutoplay();
      }
    });
    document.addEventListener('visibilitychange', startAutoplay);
    reducedMotion.addEventListener('change', startAutoplay);
    startAutoplay();
  }

  const cookieBanner = document.getElementById('cookieBanner');
  const cookieSettings = document.getElementById('cookie-settings');
  const cookiePreferencesToggle = document.getElementById('cookiePreferencesToggle');
  const cookieAdvertisingToggle = document.getElementById('cookieAdvertisingToggle');
  let cookiePreferencesAllowed = false;
  let advertisingAllowed = false;
  let cookieConsent = null;

  try {
    cookieConsent = JSON.parse(localStorage.getItem('hf_cookie_consent') || 'null');
    if (
      !cookieConsent ||
      cookieConsent.essential !== true ||
      typeof cookieConsent.preferences !== 'boolean'
    ) {
      cookieConsent = null;
    }
    cookiePreferencesAllowed = cookieConsent?.preferences === true;
    advertisingAllowed = cookieConsent?.advertising === true;
  } catch (error) {
    console.error('[HF Games] Could not read cookie preferences.', error);
  }

  const hasCompleteConsent = cookieConsent && typeof cookieConsent.advertising === 'boolean';
  if (cookieBanner && !hasCompleteConsent) {
    cookieBanner.hidden = false;
  }
  if (cookiePreferencesToggle) {
    cookiePreferencesToggle.checked = cookiePreferencesAllowed;
  }
  if (cookieAdvertisingToggle) {
    cookieAdvertisingToggle.checked = advertisingAllowed;
  }

  const isElementVisible = (el) => {
    if (!el) return false;
    const style = window.getComputedStyle(el);
    return style.display !== 'none' && style.visibility !== 'hidden';
  };

  let adScriptQueue = Promise.resolve();
  const loadAdSlot = (slot) => {
    if (slot.dataset.adLoaded === 'true' || slot.dataset.adLoading === 'true') return;

    slot.dataset.adLoading = 'true';
    adScriptQueue = adScriptQueue.then(() => new Promise((resolve) => {
      const aside = slot.closest('.page-side-ad');
      const group = slot.closest('.page-side-ad-group');
      if (!advertisingAllowed || !isElementVisible(aside) || !isElementVisible(group)) {
        delete slot.dataset.adLoading;
        resolve();
        return;
      }

      const optionsScript = document.createElement('script');
      optionsScript.textContent = `atOptions = {
        'key' : '9e071c8ad2c7332955b4583a76b3beec',
        'format' : 'iframe',
        'height' : 250,
        'width' : 300,
        'params' : {}
      };`;

      const adScript = document.createElement('script');
      adScript.dataset.cfasync = 'false';
      adScript.src = 'https://bauval.org/22/9e071c8ad2c7332955b4583a76b3beec';
      adScript.onload = () => {
        slot.dataset.adLoaded = 'true';
        delete slot.dataset.adLoading;
        resolve();
      };
      adScript.onerror = () => {
        delete slot.dataset.adLoading;
        console.error('[HF Games] Could not load the advertising script.');
        resolve();
      };

      slot.append(optionsScript, adScript);
    }));
  };

  const updateAdvertisingPlacements = (allowed) => {
    if (allowed) {
      document.documentElement.setAttribute('data-ads-allowed', 'true');
    } else {
      document.documentElement.removeAttribute('data-ads-allowed');
    }

    document.querySelectorAll('.page-side-ad-group').forEach((group) => {
      if (!allowed) {
        group.setAttribute('hidden', '');
      } else {
        group.removeAttribute('hidden');
      }
    });

    if (allowed) {
      document.querySelectorAll('.page-side-ad-slot').forEach((slot) => {
        const aside = slot.closest('.page-side-ad');
        const group = slot.closest('.page-side-ad-group');
        if (isElementVisible(aside) && isElementVisible(group)) {
          loadAdSlot(slot);
        }
      });
    }
  };

  const updateAdvertisingFrames = updateAdvertisingPlacements;
  updateAdvertisingPlacements(advertisingAllowed);

  let adResizeTimer = null;
  window.addEventListener('resize', () => {
    if (!advertisingAllowed) return;
    clearTimeout(adResizeTimer);
    adResizeTimer = setTimeout(() => {
      updateAdvertisingPlacements(advertisingAllowed);
    }, 200);
  });

  const closeCookieSettings = () => {
    if (cookieSettings) cookieSettings.hidden = true;
    const cookieSettingsNavLink = document.getElementById('openCookieSettingsNav');
    if (cookieSettingsNavLink) cookieSettingsNavLink.classList.remove('active');
  };

  const openCookieSettings = () => {
    if (!cookieSettings) return;
    cookieSettings.hidden = false;
    const cookieSettingsNavLink = document.getElementById('openCookieSettingsNav');
    if (cookieSettingsNavLink) cookieSettingsNavLink.classList.add('active');
    if (cookiePreferencesToggle) {
      cookiePreferencesToggle.checked = cookiePreferencesAllowed;
    }
    if (cookieAdvertisingToggle) {
      cookieAdvertisingToggle.checked = advertisingAllowed;
    }
    const closeButton = cookieSettings.querySelector('[data-cookie-close]');
    if (closeButton) closeButton.focus();
  };

  const saveCookieConsent = (allowPreferences, allowAdvertising) => {
    const consent = {
      essential: true,
      preferences: allowPreferences,
      advertising: allowAdvertising,
      updatedAt: new Date().toISOString()
    };

    try {
      localStorage.setItem('hf_cookie_consent', JSON.stringify(consent));
      cookieConsent = consent;
      cookiePreferencesAllowed = allowPreferences;
      advertisingAllowed = allowAdvertising;
      updateAdvertisingFrames(advertisingAllowed);

      if (!allowPreferences) {
        localStorage.removeItem('hf_theme');
      } else {
        localStorage.setItem('hf_theme', document.documentElement.getAttribute('data-theme') || 'dark');
      }

      if (cookieBanner) cookieBanner.hidden = true;
      closeCookieSettings();
    } catch (error) {
      console.error('[HF Games] Could not save cookie preferences.', error);
    }
  };

  document.querySelectorAll('[data-cookie-choice]').forEach((button) => {
    button.addEventListener('click', () => {
      const acceptAll = button.dataset.cookieChoice === 'all';
      saveCookieConsent(acceptAll, acceptAll);
    });
  });

  const openCookieSettingsButton = document.getElementById('openCookieSettings');
  if (openCookieSettingsButton) {
    openCookieSettingsButton.addEventListener('click', openCookieSettings);
  }
  document.querySelectorAll('[data-open-cookie-settings], #openCookieSettingsNav').forEach((button) => {
    button.addEventListener('click', (event) => {
      event.preventDefault();
      openCookieSettings();
      const navLinks = document.getElementById('navLinks');
      if (navLinks) navLinks.classList.remove('show');
    });
  });

  const saveCookieSettingsButton = document.getElementById('saveCookieSettings');
  if (saveCookieSettingsButton) {
    saveCookieSettingsButton.addEventListener('click', () => {
      saveCookieConsent(
        Boolean(cookiePreferencesToggle && cookiePreferencesToggle.checked),
        Boolean(cookieAdvertisingToggle && cookieAdvertisingToggle.checked)
      );
    });
  }

  if (cookieSettings) {
    cookieSettings.querySelectorAll('[data-cookie-close]').forEach((button) => {
      button.addEventListener('click', closeCookieSettings);
    });
    cookieSettings.addEventListener('click', (event) => {
      if (event.target === cookieSettings) closeCookieSettings();
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !cookieSettings.hidden) closeCookieSettings();
    });
  }

  // 1. Theme Management (Dark / Light)
  const themeToggleBtn = document.getElementById('themeToggleBtn');
  let savedTheme = 'dark';
  if (cookiePreferencesAllowed) {
    try {
      savedTheme = localStorage.getItem('hf_theme') || 'dark';
    } catch (error) {
      console.error('[HF Games] Could not read the saved theme.', error);
    }
  }
  document.documentElement.setAttribute('data-theme', savedTheme);
  updateThemeIcon(savedTheme);

  if (themeToggleBtn) {
    themeToggleBtn.addEventListener('click', () => {
      const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
      const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', newTheme);
      if (cookiePreferencesAllowed) {
        try {
          localStorage.setItem('hf_theme', newTheme);
        } catch (error) {
          console.error('[HF Games] Could not save the selected theme.', error);
        }
      }
      updateThemeIcon(newTheme);
    });
  }

  function updateThemeIcon(theme) {
    if (!themeToggleBtn) return;
    const icon = themeToggleBtn.querySelector('i');
    if (icon) {
      icon.className = theme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
    const themeColor = document.querySelector('meta[name="theme-color"]');
    if (themeColor) {
      themeColor.setAttribute('content', theme === 'dark' ? '#0B0C11' : '#F8F3EF');
    }
  }

  // 2. Mobile Navigation Menu Toggle
  const navToggleBtn = document.getElementById('navToggleBtn');
  const navLinks = document.getElementById('navLinks');

  if (navToggleBtn && navLinks) {
    navToggleBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      navLinks.classList.toggle('show');
    });

    document.addEventListener('click', (e) => {
      if (!navLinks.contains(e.target) && !navToggleBtn.contains(e.target)) {
        navLinks.classList.remove('show');
      }
    });
  }

  const mobileMenuBackdrop = document.getElementById('mobileMenuBackdrop');
  const mobileMenuPanel = document.getElementById('mobileMenuPanel');
  const mobileMenuOpenButton = document.querySelector('[data-mobile-menu-open]');
  const mobileMenuCloseButton = document.querySelector('[data-mobile-menu-close]');
  let mobileMenuReturnFocus = null;

  const closeMobileMenu = (restoreFocus = true) => {
    if (!mobileMenuBackdrop || mobileMenuBackdrop.hidden) return;
    mobileMenuBackdrop.hidden = true;
    document.body.classList.remove('mobile-menu-open');
    mobileMenuOpenButton?.setAttribute('aria-expanded', 'false');
    mobileMenuOpenButton?.classList.remove('is-open');
    if (restoreFocus) (mobileMenuReturnFocus || mobileMenuOpenButton)?.focus();
  };

  if (mobileMenuBackdrop && mobileMenuPanel && mobileMenuOpenButton) {
    mobileMenuOpenButton.addEventListener('click', () => {
      mobileMenuReturnFocus = document.activeElement;
      mobileMenuBackdrop.hidden = false;
      document.body.classList.add('mobile-menu-open');
      mobileMenuOpenButton.setAttribute('aria-expanded', 'true');
      mobileMenuOpenButton.classList.add('is-open');
      mobileMenuCloseButton?.focus();
    });

    mobileMenuCloseButton?.addEventListener('click', () => closeMobileMenu());
    mobileMenuBackdrop.addEventListener('click', event => {
      if (event.target === mobileMenuBackdrop) closeMobileMenu();
    });
    mobileMenuPanel.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => closeMobileMenu(false));
    });
    document.addEventListener('keydown', event => {
      if (mobileMenuBackdrop.hidden) return;
      if (event.key === 'Escape') {
        closeMobileMenu();
        return;
      }
      if (event.key !== 'Tab') return;

      const focusable = Array.from(mobileMenuPanel.querySelectorAll('a[href], button:not([disabled])'));
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last?.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first?.focus();
      }
    });
  }

  // 3. Dropdowns (Categories / Nav Dropdown)
  const dropdownToggles = document.querySelectorAll('.nav-dropdown-toggle');
  dropdownToggles.forEach(toggle => {
    toggle.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const parent = toggle.closest('.nav-dropdown');
      if (parent) {
        const isOpen = parent.classList.contains('open');
        document.querySelectorAll('.nav-dropdown.open').forEach(d => d.classList.remove('open'));
        if (!isOpen) {
          parent.classList.add('open');
        }
      }
    });
  });

  document.addEventListener('click', () => {
    document.querySelectorAll('.nav-dropdown.open').forEach(d => d.classList.remove('open'));
  });

  // 4. Desktop custom selects; native selects remain available on mobile.
  let customSelectId = 0;
  const customSelects = [];

  document.querySelectorAll('select:not([multiple]):not([size]):not([data-native-select])').forEach(select => {
    const host = document.createElement('div');
    host.className = 'hf-select-host';
    if (select.classList.contains('compact')) host.classList.add('compact');

    select.parentNode.insertBefore(host, select);
    host.appendChild(select);
    select.classList.add('hf-select-native');

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'hf-select-button';
    button.setAttribute('role', 'combobox');
    button.setAttribute('aria-haspopup', 'listbox');
    button.setAttribute('aria-expanded', 'false');
    button.setAttribute('aria-label', select.labels?.[0]?.textContent.trim() || select.name || 'Select an option');

    const label = document.createElement('span');
    label.className = 'hf-select-value';
    const arrow = document.createElement('i');
    arrow.className = 'fa-solid fa-chevron-down hf-select-arrow';
    arrow.setAttribute('aria-hidden', 'true');
    button.append(label, arrow);

    const menu = document.createElement('div');
    menu.className = 'hf-select-options';
    menu.hidden = true;
    const listbox = document.createElement('div');
    listbox.id = `hf-select-options-${++customSelectId}`;
    listbox.setAttribute('role', 'listbox');
    button.setAttribute('aria-controls', listbox.id);

    const hasSearch = select.options.length > 5 && !select.hasAttribute('data-no-search');
    let searchInput;
    if (hasSearch) {
      searchInput = document.createElement('input');
      searchInput.type = 'search';
      searchInput.className = 'hf-select-search';
      searchInput.placeholder = `Search ${select.labels?.[0]?.textContent.trim().toLowerCase() || 'options'}...`;
      searchInput.setAttribute('aria-label', searchInput.placeholder);
      menu.appendChild(searchInput);
    }

    const optionElements = Array.from(select.options).map((option, index) => {
      const item = document.createElement('div');
      item.className = 'hf-select-option';
      item.id = `${listbox.id}-option-${index}`;
      item.setAttribute('role', 'option');
      const optionLabel = document.createElement('span');
      optionLabel.className = 'hf-select-option-label';
      optionLabel.textContent = option.dataset.label || option.textContent.trim();
      item.appendChild(optionLabel);

      if (option.dataset.count !== undefined) {
        const count = document.createElement('span');
        count.className = 'hf-select-option-count';
        count.textContent = option.dataset.count;
        item.appendChild(count);
      }
      item.setAttribute('aria-selected', String(index === select.selectedIndex));

      if (option.disabled || option.parentElement.disabled) {
        item.setAttribute('aria-disabled', 'true');
      } else {
        item.addEventListener('click', () => {
          select.selectedIndex = index;
          select.dispatchEvent(new Event('change', { bubbles: true }));
          updateSelect();
          closeSelect();
          button.focus();
        });
      }

      listbox.appendChild(item);
      return item;
    });

    menu.appendChild(listbox);
    host.append(button, menu);

    let activeIndex = select.selectedIndex;

    function updateSelect() {
      const selectedOption = select.options[select.selectedIndex];
      label.replaceChildren();
      if (selectedOption) {
        label.appendChild(document.createTextNode(selectedOption.dataset.label || selectedOption.textContent.trim()));
        if (selectedOption.dataset.count !== undefined) {
          const count = document.createElement('span');
          count.className = 'hf-select-count';
          count.textContent = selectedOption.dataset.count;
          label.appendChild(count);
        }
      }
      optionElements.forEach((item, index) => {
        item.setAttribute('aria-selected', String(index === select.selectedIndex));
      });
      button.disabled = select.disabled;
    }

    function setActiveOption(index) {
      const enabledIndexes = optionElements
        .map((item, optionIndex) => item.getAttribute('aria-disabled') === 'true' || item.hidden ? -1 : optionIndex)
        .filter(optionIndex => optionIndex !== -1);
      if (!enabledIndexes.length) {
        button.removeAttribute('aria-activedescendant');
        return;
      }

      const nextIndex = enabledIndexes.reduce((closest, optionIndex) =>
        Math.abs(optionIndex - index) < Math.abs(closest - index) ? optionIndex : closest
      );
      activeIndex = nextIndex;
      button.setAttribute('aria-activedescendant', optionElements[activeIndex].id);
      optionElements[activeIndex].scrollIntoView({ block: 'nearest' });
    }

    function openSelect() {
      if (select.disabled) return;
      host.classList.add('is-open');
      button.setAttribute('aria-expanded', 'true');
      menu.hidden = false;
      if (searchInput) {
        searchInput.value = '';
        optionElements.forEach(item => { item.hidden = false; });
      }
      setActiveOption(select.selectedIndex);
      if (searchInput) searchInput.focus();
    }

    function closeSelect() {
      host.classList.remove('is-open');
      button.setAttribute('aria-expanded', 'false');
      button.removeAttribute('aria-activedescendant');
      menu.hidden = true;
    }

    function chooseActiveOption() {
      const activeOption = optionElements[activeIndex];
      if (!activeOption || activeOption.hidden || activeOption.getAttribute('aria-disabled') === 'true') return;
      select.selectedIndex = activeIndex;
      select.dispatchEvent(new Event('change', { bubbles: true }));
      updateSelect();
      closeSelect();
    }

    button.addEventListener('click', () => {
      if (menu.hidden) openSelect();
      else closeSelect();
    });

    button.addEventListener('keydown', event => {
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        if (menu.hidden) openSelect();
        else setActiveOption(activeIndex + (event.key === 'ArrowDown' ? 1 : -1));
      } else if (event.key === 'Home' || event.key === 'End') {
        event.preventDefault();
        if (menu.hidden) openSelect();
        setActiveOption(event.key === 'Home' ? 0 : optionElements.length - 1);
      } else if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        if (menu.hidden) openSelect();
        else chooseActiveOption();
      } else if (event.key === 'Escape' && !menu.hidden) {
        event.preventDefault();
        closeSelect();
      }
    });

    if (searchInput) {
      searchInput.addEventListener('input', () => {
        const query = searchInput.value.trim().toLocaleLowerCase();
        optionElements.forEach(item => {
          item.hidden = !item.textContent.toLocaleLowerCase().includes(query);
        });
        setActiveOption(select.selectedIndex);
      });

      searchInput.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
          event.preventDefault();
          closeSelect();
          button.focus();
        } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
          event.preventDefault();
          setActiveOption(activeIndex + (event.key === 'ArrowDown' ? 1 : -1));
        } else if (event.key === 'Enter') {
          event.preventDefault();
          chooseActiveOption();
          button.focus();
        }
      });
    }

    select.addEventListener('change', updateSelect);
    select.form?.addEventListener('reset', () => setTimeout(updateSelect, 0));
    customSelects.push({ host, closeSelect });
    updateSelect();
  });

  document.addEventListener('click', event => {
    customSelects.forEach(({ host, closeSelect }) => {
      if (!host.contains(event.target)) closeSelect();
    });
  });

  // 5. Live Search Modal & Autocomplete
  const searchModal = document.getElementById('navSearchModal');
  const searchOpenBtns = document.querySelectorAll('.js-open-search');
  const searchCloseBtn = document.getElementById('searchCloseBtn');
  const searchInput = document.getElementById('navSearchInput');
  const searchSuggestions = document.getElementById('searchSuggestions');

  function openSearchModal() {
    if (!searchModal) return;
    searchModal.classList.add('is-visible');
    document.body.classList.add('modal-open');
    if (searchInput) {
      setTimeout(() => searchInput.focus(), 80);
    }
  }

  function closeSearchModal() {
    if (!searchModal) return;
    searchModal.classList.remove('is-visible');
    document.body.classList.remove('modal-open');
  }

  searchOpenBtns.forEach(btn => btn.addEventListener('click', (e) => {
    e.preventDefault();
    openSearchModal();
  }));

  if (searchCloseBtn) {
    searchCloseBtn.addEventListener('click', closeSearchModal);
  }

  if (searchModal) {
    searchModal.addEventListener('click', (e) => {
      if (e.target === searchModal) {
        closeSearchModal();
      }
    });
  }

  // Handle keyboard shortcut (Ctrl+K or / to search, Esc to close)
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeSearchModal();
    }
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      openSearchModal();
    }
  });

  // Instant Search debounce
  let searchDebounceTimer;
  let searchRequest;
  if (searchInput && searchSuggestions) {
    searchInput.addEventListener('input', () => {
      clearTimeout(searchDebounceTimer);
      searchRequest?.abort();
      const query = searchInput.value.trim();
      if (query.length < 2) {
        searchSuggestions.innerHTML = '<p class="nav-search-hint">Type at least 2 characters to search launchers and tutorials...</p>';
        return;
      }

      searchDebounceTimer = setTimeout(async () => {
        const request = new AbortController();
        searchRequest = request;
        try {
          const res = await fetch(`/api/site-search?q=${encodeURIComponent(query)}`, {
            signal: request.signal
          });
          if (!res.ok) throw new Error('Search failed');
          const results = await res.json();
          if (request.signal.aborted || searchInput.value.trim() !== query) return;
          if (results.length === 0) {
            searchSuggestions.innerHTML = `<p class="nav-search-hint">No results found for "<strong>${escapeHtml(query)}</strong>"</p>`;
            return;
          }

          let html = '';
          results.forEach(result => {
            html += `
              <a href="${escapeHtml(result.href)}" class="nav-search-suggestion">
                <div class="nav-search-suggestion-main">
                  <strong>${formatBoldText(result.title)}</strong>
                  <span class="nav-search-suggestion-date">${result.type === 'tutorial' ? 'Guide' : 'Launcher'}</span>
                </div>
                <span class="nav-search-suggestion-description">${formatBoldText(result.description || '')}</span>
              </a>
            `;
          });
          searchSuggestions.innerHTML = html;
        } catch (err) {
          if (err.name !== 'AbortError' && searchInput.value.trim() === query) {
            console.error('[HF Games] Could not load search results.', err);
            searchSuggestions.innerHTML = '<p class="nav-search-hint text-danger">Failed to load search results.</p>';
          }
        }
      }, 200);
    });
  }

  // 7. Floating Overlays (About, Privacy Policy)
  const infoModals = {
    about: document.getElementById('aboutModalBubble'),
    privacy: document.getElementById('privacyModalBubble')
  };

  function openInfoModal(type) {
    const target = infoModals[type];
    if (!target) return;
    // Close other info modals
    Object.values(infoModals).forEach(m => {
      if (m) m.classList.remove('is-visible');
    });
    target.classList.add('is-visible');
    document.body.classList.add('modal-open');
  }

  function closeAllInfoModals() {
    Object.values(infoModals).forEach(m => {
      if (m) m.classList.remove('is-visible');
    });
    document.body.classList.remove('modal-open');
  }

  // Intercept click on About and Privacy Policy triggers across the page
  document.addEventListener('click', (e) => {
    // 1. Close buttons
    const closeBtn = e.target.closest('.js-modal-close, .info-modal-close');
    if (closeBtn) {
      e.preventDefault();
      closeAllInfoModals();
      return;
    }

    // 2. Click outside panel on backdrop
    if (e.target.classList && e.target.classList.contains('info-modal-backdrop')) {
      closeAllInfoModals();
      return;
    }

    // 3. Modal trigger links (Navbar, Footer, or any in-content links)
    const trigger = e.target.closest('.js-open-bubble, a[href="/about"], a[href="/privacy-policy"]');
    if (trigger) {
      if (trigger.classList.contains('js-no-modal')) {
        return; // Allow standard full-page navigation if explicitly marked
      }

      let modalType = trigger.getAttribute('data-modal');
      if (!modalType) {
        const href = trigger.getAttribute('href') || '';
        if (href.endsWith('/about')) modalType = 'about';
        else if (href.endsWith('/privacy-policy')) modalType = 'privacy';
      }

      if (modalType && infoModals[modalType]) {
        e.preventDefault();
        // Close mobile menu if open
        if (navLinks) navLinks.classList.remove('show');
        openInfoModal(modalType);
      }
    }
  });

  // ESC key to close info modals
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeAllInfoModals();
    }
  });

  function escapeHtml(str) {
    if (!str) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function formatBoldText(str) {
    return escapeHtml(str).replace(/\*\*([\s\S]+?)\*\*/g, '<strong>$1</strong>');
  }
});
