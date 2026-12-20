import React from 'react';
import { createRoot } from 'react-dom/client';
import barba from '@barba/core';
import SplitType from 'split-type';
import Lenis from 'lenis';
import LiquidNavbar from './components/LiquidNavbar';
import HeroStage from './components/HeroStage';
import CinematicIntro from './components/CinematicIntro';

const mountedRoots = new Map();
let lenisInstance = null;
let parallaxCleanup = null;
let carouselCleanup = null;

function mountIsland(id, Component) {
  const el = document.getElementById(id);
  if (!el) return;

  if (mountedRoots.has(id)) {
    try {
      mountedRoots.get(id).unmount();
    } catch {
      // ignore
    }
    mountedRoots.delete(id);
  }

  let props = {};
  const raw = el.getAttribute('data-props');
  if (raw) {
    try {
      props = JSON.parse(raw);
    } catch (err) {
      console.error(`Failed to parse props for #${id}`, err);
    }
  }
  const root = createRoot(el);
  root.render(<Component {...props} />);
  mountedRoots.set(id, root);
}

function initSmoothScroll() {
  if (lenisInstance) return lenisInstance;
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced) return null;

  lenisInstance = new Lenis({
    lerp: 0.085,
    smoothWheel: true,
    wheelMultiplier: 0.95,
  });

  function raf(time) {
    lenisInstance.raf(time);
    requestAnimationFrame(raf);
  }
  requestAnimationFrame(raf);
  return lenisInstance;
}

function initSplitTexts(scope = document) {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const targets = scope.querySelectorAll('[data-split]');
  if (!targets.length) return;

  targets.forEach((el) => {
    if (el.dataset.splitDone) return;
    el.dataset.splitDone = '1';
    const split = new SplitType(el, { types: 'lines,words,chars' });
    if (prefersReduced) {
      el.classList.add('is-split-visible');
      return;
    }

    (split.chars || []).forEach((char, i) => {
      char.style.transitionDelay = `${Math.min(i * 22, 520)}ms`;
    });

    // Force initial layout paint so translateY(-120%) is committed before observing
    void el.offsetHeight;

    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            requestAnimationFrame(() => {
              requestAnimationFrame(() => {
                el.classList.add('is-split-visible');
              });
            });
            io.unobserve(el);
          }
        });
      },
      { threshold: 0.1, rootMargin: '0px 0px -20px 0px' }
    );
    io.observe(el);
  });
}

function initBestSellerCarousel(scope = document) {
  if (carouselCleanup) {
    carouselCleanup();
    carouselCleanup = null;
  }

  const root = scope.querySelector('[data-bs-carousel]');
  if (!root) return;

  const viewport = root.querySelector('.bestseller-viewport');
  const track = root.querySelector('.bestseller-track');
  const slides = Array.from(root.querySelectorAll('.bestseller-slide'));
  const section = root.closest('.bestseller-section');
  const prevBtn = section?.querySelector('.bs-prev');
  const nextBtn = section?.querySelector('.bs-next');
  if (!viewport || !track || !slides.length) return;

  let currentX = 0;
  let targetX = 0;
  let isDragging = false;
  let hasDragged = false;
  let startPointerX = 0;
  let startTargetX = 0;
  let velocity = 0;
  let lastPointerX = 0;
  let rafId = null;

  const getBounds = () => {
    const vpW = viewport.clientWidth;
    const first = slides[0];
    const last = slides[slides.length - 1];
    const maxOffset = vpW / 2 - (first.offsetLeft + first.offsetWidth / 2);
    const minOffset = vpW / 2 - (last.offsetLeft + last.offsetWidth / 2);
    return { minOffset, maxOffset };
  };

  const clampX = (x) => {
    const { minOffset, maxOffset } = getBounds();
    return Math.max(minOffset, Math.min(maxOffset, x));
  };

  const centerOffsetForIndex = (idx) => {
    const vpW = viewport.clientWidth;
    const s = slides[idx];
    return vpW / 2 - (s.offsetLeft + s.offsetWidth / 2);
  };

  const snapToNearest = (projectedX) => {
    const vpCenter = viewport.clientWidth / 2;
    let bestIdx = 0;
    let bestDist = Infinity;
    slides.forEach((s, i) => {
      const slideCenter = s.offsetLeft + s.offsetWidth / 2 + projectedX;
      const d = Math.abs(slideCenter - vpCenter);
      if (d < bestDist) {
        bestDist = d;
        bestIdx = i;
      }
    });
    targetX = clampX(centerOffsetForIndex(bestIdx));
  };

  // Start centered on middle-ish item (index 1 or 2 if 3+ items)
  const initialIdx = slides.length >= 3 ? 1 : 0;
  currentX = targetX = clampX(centerOffsetForIndex(initialIdx));

  const updateVisuals = () => {
    track.style.transform = `translate3d(${currentX.toFixed(2)}px, 0, 0)`;
    const vpCenter = viewport.clientWidth / 2;
    const falloff = Math.max(280, slides[0].offsetWidth * 1.35);

    slides.forEach((s) => {
      const slideCenter = s.offsetLeft + s.offsetWidth / 2 + currentX;
      const dist = Math.abs(slideCenter - vpCenter);
      const t = Math.min(1, dist / falloff);
      const scale = 1.07 - t * 0.16; // middle 1.07 -> flanks 0.91
      const opacity = 1 - t * 0.28;
      s.style.transform = `scale(${scale.toFixed(4)})`;
      s.style.opacity = opacity.toFixed(3);
      s.classList.toggle('is-center', t < 0.28);
    });
  };

  const tick = () => {
    if (!isDragging) {
      currentX += (targetX - currentX) * 0.1;
    } else {
      currentX += (targetX - currentX) * 0.38;
    }
    updateVisuals();
    rafId = requestAnimationFrame(tick);
  };
  rafId = requestAnimationFrame(tick);

  const onPointerDown = (e) => {
    if (e.button !== 0 && e.pointerType === 'mouse') return;
    if (e.target.closest('button.wish')) return;
    isDragging = true;
    hasDragged = false;
    startPointerX = lastPointerX = e.clientX;
    startTargetX = targetX;
    velocity = 0;
    viewport.classList.add('is-dragging');
    viewport.setPointerCapture(e.pointerId);
  };

  const onPointerMove = (e) => {
    if (!isDragging) return;
    const dx = e.clientX - startPointerX;
    if (Math.abs(dx) > 6) hasDragged = true;
    velocity = e.clientX - lastPointerX;
    lastPointerX = e.clientX;
    targetX = clampX(startTargetX + dx);
  };

  const onPointerUp = (e) => {
    if (!isDragging) return;
    isDragging = false;
    viewport.classList.remove('is-dragging');
    try { viewport.releasePointerCapture(e.pointerId); } catch {}
    snapToNearest(targetX + velocity * 7);
  };

  const onClickCapture = (e) => {
    if (hasDragged) {
      e.preventDefault();
      e.stopPropagation();
      hasDragged = false;
    }
  };

  const stepBy = (dir) => {
    const vpCenter = viewport.clientWidth / 2;
    let curIdx = 0;
    let bestDist = Infinity;
    slides.forEach((s, i) => {
      const d = Math.abs(s.offsetLeft + s.offsetWidth / 2 + targetX - vpCenter);
      if (d < bestDist) { bestDist = d; curIdx = i; }
    });
    const nextIdx = Math.max(0, Math.min(slides.length - 1, curIdx + dir));
    targetX = clampX(centerOffsetForIndex(nextIdx));
  };

  const onPrev = () => stepBy(-1);
  const onNext = () => stepBy(1);
  const onResize = () => { snapToNearest(targetX); };

  viewport.addEventListener('pointerdown', onPointerDown);
  viewport.addEventListener('pointermove', onPointerMove);
  viewport.addEventListener('pointerup', onPointerUp);
  viewport.addEventListener('pointercancel', onPointerUp);
  viewport.addEventListener('click', onClickCapture, true);
  prevBtn?.addEventListener('click', onPrev);
  nextBtn?.addEventListener('click', onNext);
  window.addEventListener('resize', onResize, { passive: true });

  carouselCleanup = () => {
    if (rafId) cancelAnimationFrame(rafId);
    viewport.removeEventListener('pointerdown', onPointerDown);
    viewport.removeEventListener('pointermove', onPointerMove);
    viewport.removeEventListener('pointerup', onPointerUp);
    viewport.removeEventListener('pointercancel', onPointerUp);
    viewport.removeEventListener('click', onClickCapture, true);
    prevBtn?.removeEventListener('click', onPrev);
    nextBtn?.removeEventListener('click', onNext);
    window.removeEventListener('resize', onResize);
  };
}

function initParallaxAndReveals(scope = document) {
  if (parallaxCleanup) {
    parallaxCleanup();
    parallaxCleanup = null;
  }

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const revealEls = scope.querySelectorAll('[data-reveal]');

  if (prefersReduced) {
    revealEls.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1, rootMargin: '0px 0px -30px 0px' }
  );

  revealEls.forEach((el) => io.observe(el));

  const parallaxEls = scope.querySelectorAll('[data-parallax]');
  if (!parallaxEls.length) return;

  let rafId = null;
  const updateParallax = () => {
    const vh = window.innerHeight;
    parallaxEls.forEach((el) => {
      const speed = parseFloat(el.getAttribute('data-parallax')) || 0.05;
      const rect = el.getBoundingClientRect();
      const center = rect.top + rect.height / 2;
      const delta = (center - vh / 2) * speed;
      el.style.transform = `translate3d(0, ${delta.toFixed(2)}px, 0)`;
    });
    rafId = null;
  };

  const onScroll = () => {
    if (!rafId) rafId = requestAnimationFrame(updateParallax);
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  updateParallax();

  parallaxCleanup = () => {
    window.removeEventListener('scroll', onScroll);
    if (rafId) cancelAnimationFrame(rafId);
  };
}

function initBarbaTransitions() {
  const wrapper = document.querySelector('[data-barba="wrapper"]');
  if (!wrapper) return;

  barba.init({
    cacheIgnore: true,
    prevent: ({ el, href }) => {
      if (!href) return true;
      if (el && el.hasAttribute('data-barba-prevent')) return true;
      const blocked = ['/admin', '/store', '/login', '/register', '/logout', '/checkout'];
      try {
        const url = new URL(href, window.location.origin);
        return blocked.some((prefix) => url.pathname.startsWith(prefix));
      } catch {
        return true;
      }
    },
    transitions: [
      {
        name: 'liquid-zoom-morph',
        leave({ current }) {
          return new Promise((resolve) => {
            current.container.classList.add('barba-leaving');
            setTimeout(resolve, 360);
          });
        },
        enter({ next }) {
          window.scrollTo(0, 0);
          if (lenisInstance) lenisInstance.scrollTo(0, { immediate: true });
          next.container.classList.add('barba-entering');
          requestAnimationFrame(() => {
            requestAnimationFrame(() => {
              next.container.classList.remove('barba-entering');
              next.container.classList.add('barba-entered');
            });
          });
          mountIsland('hero-stage-root', HeroStage);
          initSplitTexts(next.container);
          initBestSellerCarousel(next.container);
          initParallaxAndReveals(next.container);
          if (window.aandInitPage) window.aandInitPage();
          setTimeout(() => {
            next.container.classList.remove('barba-entered');
          }, 550);
        },
      },
    ],
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initSmoothScroll();
  mountIsland('cinematic-intro-root', CinematicIntro);
  mountIsland('liquid-navbar-root', LiquidNavbar);
  mountIsland('hero-stage-root', HeroStage);
  initSplitTexts(document);
  initBestSellerCarousel(document);
  initParallaxAndReveals(document);
  initBarbaTransitions();
});
