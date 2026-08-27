/**
 * app.js — Aadeo Vibes Core JavaScript
 *
 * Contains:
 * - Utility functions
 * - Toast notification system
 * - Cart sidebar
 * - Wishlist toggle
 * - Mobile drawer
 * - Header scroll behavior
 * - Announcement bar
 * - Quantity selector
 */

'use strict';

/* ============================================================
   UTILITIES
   ============================================================ */

const AV = {
  // Make AJAX request (JSON)
  async fetch(url, options = {}) {
    const defaults = {
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || '',
      },
    };

    const response = await fetch(url, { ...defaults, ...options });
    const data = await response.json();
    return data;
  },

  // POST JSON
  async post(url, body = {}) {
    return this.fetch(url, {
      method: 'POST',
      body: JSON.stringify(body),
    });
  },

  // Format price in INR
  formatPrice(amount) {
    return '₹' + Number(amount).toLocaleString('en-IN', {
      minimumFractionDigits: 0,
      maximumFractionDigits: 0,
    });
  },

  // Debounce
  debounce(fn, delay = 300) {
    let timer;
    return (...args) => {
      clearTimeout(timer);
      timer = setTimeout(() => fn(...args), delay);
    };
  },

  // Get element
  $(selector, ctx = document) {
    return ctx.querySelector(selector);
  },

  $$(selector, ctx = document) {
    return [...ctx.querySelectorAll(selector)];
  },

  // Trap focus in a modal/drawer
  trapFocus(el) {
    const focusable = el.querySelectorAll(
      'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])'
    );
    const first = focusable[0];
    const last  = focusable[focusable.length - 1];

    el.addEventListener('keydown', (e) => {
      if (e.key !== 'Tab') return;
      if (e.shiftKey) {
        if (document.activeElement === first) { e.preventDefault(); last?.focus(); }
      } else {
        if (document.activeElement === last) { e.preventDefault(); first?.focus(); }
      }
    });
  },
};

/* ============================================================
   TOAST SYSTEM
   ============================================================ */

const Toast = (() => {
  let container = null;

  const icons = {
    success: '✓',
    error:   '✕',
    warning: '⚠',
    info:    'ℹ',
  };

  function getContainer() {
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      container.setAttribute('aria-live', 'polite');
      container.setAttribute('aria-atomic', 'false');
      document.body.appendChild(container);
    }
    return container;
  }

  function show(message, type = 'success', duration = 4000) {
    const el = document.createElement('div');
    el.className = `toast toast--${type}`;
    el.setAttribute('role', 'alert');
    el.innerHTML = `
      <span class="toast__icon" aria-hidden="true">${icons[type] || icons.info}</span>
      <div class="toast__content">
        <div class="toast__message">${message}</div>
      </div>
      <button class="toast__close" aria-label="Dismiss notification">&times;</button>
    `;

    el.querySelector('.toast__close').addEventListener('click', () => dismiss(el));

    getContainer().appendChild(el);

    // Auto dismiss
    const timer = setTimeout(() => dismiss(el), duration);
    el._timer = timer;

    return el;
  }

  function dismiss(el) {
    clearTimeout(el._timer);
    el.style.animation = 'toastOut 300ms ease forwards';
    el.addEventListener('animationend', () => el.remove());
  }

  return {
    success: (msg, dur)  => show(msg, 'success', dur),
    error:   (msg, dur)  => show(msg, 'error',   dur),
    warning: (msg, dur)  => show(msg, 'warning',  dur),
    info:    (msg, dur)  => show(msg, 'info',     dur),
  };
})();

/* ============================================================
   CART SIDEBAR
   ============================================================ */

const CartSidebar = (() => {
  let sidebar = null;
  let isOpen = false;

  function init() {
    sidebar = document.getElementById('cart-sidebar');
    if (!sidebar) return;

    const overlay = sidebar.querySelector('.cart-sidebar__overlay');
    const closeBtn = sidebar.querySelector('.cart-sidebar__close');

    overlay?.addEventListener('click', close);
    closeBtn?.addEventListener('click', close);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && isOpen) close();
    });

    // Open triggers
    document.querySelectorAll('[data-cart-open]').forEach(btn => {
      btn.addEventListener('click', open);
    });
  }

  function open() {
    if (!sidebar) return;
    isOpen = true;
    sidebar.classList.add('cart-sidebar--open');
    document.body.style.overflow = 'hidden';
    AV.trapFocus(sidebar);
    loadCart();
  }

  function close() {
    if (!sidebar) return;
    isOpen = false;
    sidebar.classList.remove('cart-sidebar--open');
    document.body.style.overflow = '';
  }

  async function loadCart() {
    const body = sidebar.querySelector('.cart-sidebar__body');
    if (!body) return;

    body.innerHTML = '<div class="empty-state"><div class="spinner spinner--lg"></div></div>';

    try {
      const data = await AV.fetch('/api/cart');
      if (data.success) {
        renderCart(data.data);
      }
    } catch (e) {
      body.innerHTML = '<div class="empty-state"><p>Could not load cart.</p></div>';
    }
  }

  function renderCart(cart) {
    const body = sidebar.querySelector('.cart-sidebar__body');
    if (!cart.items?.length) {
      body.innerHTML = `
        <div class="empty-state">
          <div class="empty-state__icon">🛍️</div>
          <div class="empty-state__title">Your cart is empty</div>
          <div class="empty-state__description">Add some items to get started.</div>
        </div>`;
      return;
    }

    body.innerHTML = cart.items.map(item => `
      <div class="cart-item" data-item-id="${item.id}">
        <img class="cart-item__img" src="${item.image}" alt="${item.name}" loading="lazy">
        <div class="cart-item__info">
          <div class="cart-item__name">${item.name}</div>
          <div class="cart-item__variant">${item.color || ''} ${item.size ? '/ ' + item.size : ''}</div>
          <div class="cart-item__price">${AV.formatPrice(item.total)}</div>
        </div>
      </div>
    `).join('');
  }

  async function addItem(variantId, quantity = 1) {
    try {
      const data = await AV.post('/api/cart/add', { variant_id: variantId, quantity });
      if (data.success) {
        updateCartCount(data.data.cart_count);
        Toast.success(data.data.message || 'Added to cart');
        open();
      } else {
        Toast.error(data.message || 'Could not add to cart');
      }
    } catch (e) {
      Toast.error('Something went wrong. Please try again.');
    }
  }

  function updateCartCount(count) {
    document.querySelectorAll('[data-cart-count]').forEach(el => {
      el.textContent = count;
      el.style.display = count > 0 ? 'flex' : 'none';
    });
  }

  return { init, open, close, addItem };
})();

/* ============================================================
   WISHLIST
   ============================================================ */

const Wishlist = (() => {
  function init() {
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-wishlist-product]');
      if (!btn) return;

      const productId = btn.dataset.wishlistProduct;
      toggle(btn, productId);
    });
  }

  async function toggle(btn, productId) {
    btn.disabled = true;

    try {
      const data = await AV.post('/api/wishlist/toggle', { product_id: productId });

      if (data.success) {
        const isWishlisted = data.data.wishlisted;
        btn.classList.toggle('wishlist-btn--active', isWishlisted);
        btn.setAttribute('aria-pressed', isWishlisted ? 'true' : 'false');
        btn.setAttribute('aria-label', isWishlisted ? 'Remove from wishlist' : 'Add to wishlist');
        Toast.success(isWishlisted ? 'Added to wishlist' : 'Removed from wishlist');
      } else if (data.redirect) {
        window.location.href = data.redirect;
      } else {
        Toast.error(data.message || 'Could not update wishlist');
      }
    } catch (e) {
      Toast.error('Something went wrong.');
    } finally {
      btn.disabled = false;
    }
  }

  return { init };
})();

/* ============================================================
   MOBILE DRAWER
   ============================================================ */

const MobileDrawer = (() => {
  let drawer = null;
  let isOpen = false;

  function init() {
    drawer = document.getElementById('mobile-drawer');
    if (!drawer) return;

    const overlay  = drawer.querySelector('.mobile-drawer__overlay');
    const closeBtn = drawer.querySelector('.mobile-drawer__close');
    const openBtn  = document.querySelector('[data-mobile-menu]');

    openBtn?.addEventListener('click', open);
    overlay?.addEventListener('click', close);
    closeBtn?.addEventListener('click', close);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && isOpen) close();
    });
  }

  function open() {
    if (!drawer) return;
    isOpen = true;
    drawer.classList.add('mobile-drawer--open');
    document.body.style.overflow = 'hidden';
  }

  function close() {
    if (!drawer) return;
    isOpen = false;
    drawer.classList.remove('mobile-drawer--open');
    document.body.style.overflow = '';
  }

  return { init };
})();

/* ============================================================
   HEADER SCROLL BEHAVIOR
   ============================================================ */

const Header = (() => {
  function init() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    let lastScroll = 0;

    window.addEventListener('scroll', () => {
      const scroll = window.scrollY;
      header.classList.toggle('site-header--scrolled', scroll > 20);
      lastScroll = scroll;
    }, { passive: true });
  }

  return { init };
})();

/* ============================================================
   ANNOUNCEMENT BAR
   ============================================================ */

const AnnouncementBar = (() => {
  function init() {
    const bar = document.getElementById('announcement-bar');
    if (!bar) return;

    // Check if dismissed this session
    if (sessionStorage.getItem('av_announcement_closed')) {
      bar.remove();
      return;
    }

    const closeBtn = bar.querySelector('.announcement-bar__close');
    closeBtn?.addEventListener('click', () => {
      bar.style.height = '0';
      bar.style.overflow = 'hidden';
      bar.style.transition = 'height 300ms ease';
      setTimeout(() => bar.remove(), 300);
      sessionStorage.setItem('av_announcement_closed', '1');
    });
  }

  return { init };
})();

/* ============================================================
   QUANTITY SELECTOR
   ============================================================ */

const QtySelector = (() => {
  function init() {
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('.qty-selector__btn');
      if (!btn) return;

      const wrap = btn.closest('.qty-selector');
      if (!wrap) return;

      const input = wrap.querySelector('.qty-selector__input');
      if (!input) return;

      const min = parseInt(input.min) || 1;
      const max = parseInt(input.max) || 99;
      let val   = parseInt(input.value) || min;

      if (btn.dataset.action === 'decrease') val = Math.max(min, val - 1);
      if (btn.dataset.action === 'increase') val = Math.min(max, val + 1);

      input.value = val;

      // Update button states
      wrap.querySelector('[data-action="decrease"]')?.toggleAttribute('disabled', val <= min);
      wrap.querySelector('[data-action="increase"]')?.toggleAttribute('disabled', val >= max);

      // Fire change event for listeners
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  }

  return { init };
})();

/* ============================================================
   ADD TO CART BUTTONS
   ============================================================ */

function initAddToCartButtons() {
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-add-to-cart]');
    if (!btn) return;

    const variantId = btn.dataset.addToCart;
    const qty = parseInt(btn.dataset.qty || '1');

    if (!variantId) {
      Toast.warning('Please select a size and color first.');
      return;
    }

    CartSidebar.addItem(variantId, qty);
  });
}

/* ============================================================
   LIVE SEARCH
   ============================================================ */

const LiveSearch = (() => {
  let input = null;
  let dropdown = null;

  function init() {
    input = document.getElementById('search-input-main');
    dropdown = document.getElementById('search-suggestions');
    if (!input || !dropdown) return;

    input.addEventListener('input', AV.debounce(handleInput, 350));
    input.addEventListener('focus', () => { if (input.value.length >= 2) handleInput(); });
    input.addEventListener('blur', () => setTimeout(close, 200));

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') close();
    });
  }

  async function handleInput() {
    const q = input.value.trim();
    if (q.length < 2) { close(); return; }

    try {
      const data = await AV.fetch(`/api/search/suggest?q=${encodeURIComponent(q)}`);
      if (data.success && data.data.length) {
        renderSuggestions(data.data);
      } else {
        close();
      }
    } catch (e) {
      // Silently fail
    }
  }

  function renderSuggestions(items) {
    dropdown.innerHTML = items.map(item => `
      <a href="/products/${item.slug}" class="search-suggestion">
        <img src="${item.image}" alt="${item.name}" loading="lazy">
        <div>
          <div class="search-suggestion__name">${item.name}</div>
          <div class="search-suggestion__price">${AV.formatPrice(item.price)}</div>
        </div>
      </a>
    `).join('');
    dropdown.hidden = false;
  }

  function close() {
    if (dropdown) dropdown.hidden = true;
  }

  return { init };
})();

/* ============================================================
   INIT ON DOM READY
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {
  Header.init();
  AnnouncementBar.init();
  MobileDrawer.init();
  CartSidebar.init();
  Wishlist.init();
  QtySelector.init();
  LiveSearch.init();
  initAddToCartButtons();
});

// Expose globally for PHP-generated inline scripts
window.AV     = AV;
window.Toast  = Toast;
window.CartSidebar = CartSidebar;
