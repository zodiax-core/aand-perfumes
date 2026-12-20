import React, { useEffect, useRef, useState } from 'react';

export default function LiquidNavbar({
  brandName = 'AAND',
  homeUrl = '/',
  shopUrl = '/shop',
  newUrl = '/shop?sort=new',
  trackUrl = '/track-order',
  contactUrl = '/page/contact-us',
  accountUrl = '/login',
  isAuth = false,
  wishlistUrl = '/wishlist',
  cartUrl = '/cart',
  cartCount: initialCartCount = 0,
  categories = [],
  initialQuery = '',
}) {
  const [dropdownOpen, setDropdownOpen] = useState(false);
  const [searchOpen, setSearchOpen] = useState(Boolean(initialQuery));
  const [mobileOpen, setMobileOpen] = useState(false);
  const [cartCount, setCartCount] = useState(initialCartCount);
  const [scrolled, setScrolled] = useState(false);
  const [query, setQuery] = useState(initialQuery);
  const dropdownRef = useRef(null);
  const closeTimerRef = useRef(null);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 24);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  useEffect(() => {
    const onCartUpdate = (e) => {
      if (e.detail && typeof e.detail.count === 'number') {
        setCartCount(e.detail.count);
      }
    };
    window.addEventListener('aand:cart-updated', onCartUpdate);
    return () => window.removeEventListener('aand:cart-updated', onCartUpdate);
  }, []);

  useEffect(() => {
    const onDocClick = (e) => {
      if (dropdownRef.current && !dropdownRef.current.contains(e.target)) {
        setDropdownOpen(false);
      }
    };
    const onKey = (e) => {
      if (e.key === 'Escape') {
        setDropdownOpen(false);
        setSearchOpen(false);
        setMobileOpen(false);
      }
    };
    document.addEventListener('click', onDocClick);
    document.addEventListener('keydown', onKey);
    return () => {
      document.removeEventListener('click', onDocClick);
      document.removeEventListener('keydown', onKey);
    };
  }, []);

  const openDropdown = () => {
    if (closeTimerRef.current) clearTimeout(closeTimerRef.current);
    setDropdownOpen(true);
  };

  const scheduleCloseDropdown = () => {
    if (closeTimerRef.current) clearTimeout(closeTimerRef.current);
    closeTimerRef.current = setTimeout(() => setDropdownOpen(false), 180);
  };

  const closeMenus = () => {
    setDropdownOpen(false);
    setMobileOpen(false);
    setSearchOpen(false);
  };

  return (
    <header className={`min-nav-shell ${scrolled ? 'is-scrolled' : ''}`}>
      <div className="wrap min-nav-row">
        {/* Left Navigation */}
        <div className="min-nav-left">
          <button
            type="button"
            className="min-nav-burger"
            aria-label="Toggle menu"
            aria-expanded={mobileOpen}
            onClick={() => setMobileOpen((v) => !v)}
          >
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round">
              {mobileOpen ? (
                <path d="M6 6l12 12M18 6L6 18" />
              ) : (
                <path d="M4 7h16M4 12h16M4 17h16" />
              )}
            </svg>
          </button>

          <nav className="min-nav-links" aria-label="Primary left">
            <a href={shopUrl} className="min-nav-link" onClick={closeMenus}>Shop all</a>

            <div
              ref={dropdownRef}
              className={`min-morph-parent ${dropdownOpen ? 'is-open' : ''}`}
              onMouseEnter={openDropdown}
              onMouseLeave={scheduleCloseDropdown}
            >
              <button
                type="button"
                className="min-nav-link min-morph-trigger"
                aria-expanded={dropdownOpen}
                aria-haspopup="true"
                onClick={(e) => {
                  e.stopPropagation();
                  setDropdownOpen((v) => !v);
                }}
              >
                <span>Collections</span>
                <svg
                  className="min-chevron"
                  width="11"
                  height="11"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  strokeWidth="2"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                >
                  <path d="M6 9l6 6 6-6" />
                </svg>
              </button>

              <div className="min-morph-panel" aria-hidden={!dropdownOpen}>
                <div className="min-morph-surface">
                  <a href={shopUrl} className="min-morph-item min-morph-lead" onClick={closeMenus}>
                    <span>All Fragrances</span>
                    <small>Archive</small>
                  </a>
                  {categories.map((cat, idx) => (
                    <a
                      key={cat.slug}
                      href={`${shopUrl}?cat=${encodeURIComponent(cat.slug)}`}
                      className="min-morph-item"
                      style={{ '--item-i': idx + 1 }}
                      onClick={closeMenus}
                    >
                      <span>{cat.name}</span>
                    </a>
                  ))}
                </div>
              </div>
            </div>

            <a href={newUrl} className="min-nav-link" onClick={closeMenus}>New</a>
          </nav>
        </div>

        {/* Center Brand */}
        <a href={homeUrl} className="min-brand" onClick={closeMenus}>
          {brandName}
        </a>

        {/* Right Navigation + Actions */}
        <div className="min-nav-right">
          <nav className="min-nav-links min-nav-links-right" aria-label="Primary right">
            <a href={trackUrl} className="min-nav-link" onClick={closeMenus}>Track order</a>
            <a href={contactUrl} className="min-nav-link" onClick={closeMenus}>Contact</a>
          </nav>

          <div className="min-nav-icons">
            <button
              type="button"
              className="min-icon-btn"
              aria-label="Search perfumes"
              onClick={() => setSearchOpen((v) => !v)}
            >
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round">
                <circle cx="11" cy="11" r="7" />
                <path d="M20 20l-3.5-3.5" />
              </svg>
            </button>

            <a
              href={accountUrl}
              className="min-icon-btn"
              aria-label={isAuth ? 'My account' : 'Login'}
              title={isAuth ? 'My account' : 'Login'}
            >
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7" />
              </svg>
            </a>

            <a href={wishlistUrl} className="min-icon-btn" aria-label="Wishlist" title="Wishlist">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round">
                <path d="M12 20s-7-4.4-9-9.2C1.6 7.3 3.7 4 7 4c2 0 3.5 1 5 3 1.5-2 3-3 5-3 3.3 0 5.4 3.3 4 6.8C19 15.6 12 20 12 20z" />
              </svg>
            </a>

            <a href={cartUrl} className="min-cart-btn" aria-label="Shopping bag" title="Cart">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round">
                <path d="M5 8h14l-1 12H6L5 8z" />
                <path d="M9 8V6a3 3 0 016 0v2" />
              </svg>
              <span className="min-cart-count" id="cart-count">{cartCount}</span>
            </a>
          </div>
        </div>
      </div>

      {/* Minimal Search Bar */}
      <div className={`min-search-drawer ${searchOpen ? 'is-open' : ''}`} aria-hidden={!searchOpen}>
        <div className="wrap">
          <form action={shopUrl} method="get" className="min-search-form">
            <input
              type="search"
              name="q"
              value={query}
              onChange={(e) => setQuery(e.target.value)}
              placeholder="Search notes, oud, rose, amber..."
              aria-label="Search perfumes"
            />
            <button type="submit" className="min-search-submit">Search</button>
          </form>
        </div>
      </div>

      {/* Mobile Menu */}
      <div className={`min-mobile-drawer ${mobileOpen ? 'is-open' : ''}`} aria-hidden={!mobileOpen}>
        <div className="wrap min-mobile-links">
          <a href={shopUrl} onClick={closeMenus}>Shop all</a>
          {categories.map((cat) => (
            <a key={cat.slug} href={`${shopUrl}?cat=${encodeURIComponent(cat.slug)}`} onClick={closeMenus}>
              {cat.name}
            </a>
          ))}
          <a href={newUrl} onClick={closeMenus}>New arrivals</a>
          <a href={trackUrl} onClick={closeMenus}>Track order</a>
          <a href={contactUrl} onClick={closeMenus}>Contact</a>
        </div>
      </div>

      {/* Soft blurry bottom blend edge */}
      <div className="min-nav-blur-edge" aria-hidden="true" />
    </header>
  );
}
