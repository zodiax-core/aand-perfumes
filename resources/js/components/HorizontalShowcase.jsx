import React, { useEffect, useRef, useState } from 'react';
import { Button, Glass } from 'glisse';

// Quintic ease-in-out: noticeably slower at start, fast in the middle, slower at end
function easeInOutQuint(t) {
  return t < 0.5 ? 16 * t * t * t * t * t : 1 - Math.pow(-2 * t + 2, 5) / 2;
}

export default function HorizontalShowcase({ products = [], shopUrl = '/shop' }) {
  const sectionRef = useRef(null);
  const trackRef = useRef(null);
  const targetOffsetRef = useRef(0);
  const currentOffsetRef = useRef(0);
  const [progress, setProgress] = useState(0);

  useEffect(() => {
    const section = sectionRef.current;
    const track = trackRef.current;
    if (!section || !track) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return;

    let rafId = null;

    const updateTarget = () => {
      const rect = section.getBoundingClientRect();
      const totalScrollable = Math.max(1, section.offsetHeight - window.innerHeight);
      const raw = Math.min(1, Math.max(0, -rect.top / totalScrollable));
      const eased = easeInOutQuint(raw);
      const maxTranslate = Math.max(0, track.scrollWidth - track.parentElement.clientWidth);
      targetOffsetRef.current = eased * maxTranslate;
      setProgress(eased);
    };

    const tick = () => {
      const diff = targetOffsetRef.current - currentOffsetRef.current;
      if (Math.abs(diff) > 0.1) {
        currentOffsetRef.current += diff * 0.095;
        track.style.transform = `translate3d(${-currentOffsetRef.current}px, 0, 0)`;

        // Subtle differential parallax on each card's inner image
        const cards = track.querySelectorAll('.hscroll-card-media img');
        const maxTranslate = Math.max(1, track.scrollWidth - track.parentElement.clientWidth);
        const norm = currentOffsetRef.current / maxTranslate;
        cards.forEach((img, i) => {
          const shift = (norm - 0.5) * (18 + (i % 3) * 4);
          img.style.transform = `scale(1.06) translate3d(${-shift}px, 0, 0)`;
        });
      }
      rafId = requestAnimationFrame(tick);
    };

    updateTarget();
    window.addEventListener('scroll', updateTarget, { passive: true });
    window.addEventListener('resize', updateTarget, { passive: true });
    rafId = requestAnimationFrame(tick);

    return () => {
      window.removeEventListener('scroll', updateTarget);
      window.removeEventListener('resize', updateTarget);
      if (rafId) cancelAnimationFrame(rafId);
    };
  }, [products.length]);

  const scrollByStep = (dir) => {
    const section = sectionRef.current;
    if (!section) return;
    const totalScrollable = Math.max(1, section.offsetHeight - window.innerHeight);
    const step = totalScrollable * 0.28 * dir;
    window.scrollBy({ top: step, behavior: 'smooth' });
  };

  if (!products.length) return null;

  return (
    <section ref={sectionRef} className="hscroll-section" aria-label="Curated Scent Gallery">
      <div className="hscroll-sticky">
        <div className="wrap hscroll-head">
          <div>
            <span className="hscroll-eyebrow">Olfactory Archive</span>
            <h2 className="hscroll-title">Move through the collection</h2>
          </div>
          <div className="hscroll-controls">
            <Button
              variant="glass"
              size="sm"
              aria-label="Scroll left"
              onClick={() => scrollByStep(-1)}
              icon={
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round">
                  <path d="M15 18l-6-6 6-6" />
                </svg>
              }
            />
            <Button
              variant="glass"
              size="sm"
              aria-label="Scroll right"
              onClick={() => scrollByStep(1)}
              icon={
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round">
                  <path d="M9 18l6-6-6-6" />
                </svg>
              }
            />
            <a href={shopUrl} className="hscroll-all-link">View all</a>
          </div>
        </div>

        <div className="hscroll-viewport">
          <div ref={trackRef} className="hscroll-track">
            {products.map((p, idx) => (
              <article key={p.id} className="hscroll-card">
                <a href={p.url} className="hscroll-card-media">
                  {p.image ? (
                    <img src={p.image} alt={p.name} loading="lazy" decoding="async" />
                  ) : (
                    <div className="hscroll-card-empty">AAND</div>
                  )}
                  <Glass className="hscroll-index-pill" interactive={false}>
                    <span>0{idx + 1}</span>
                  </Glass>
                </a>
                <div className="hscroll-card-body">
                  <span className="hscroll-card-cat">{p.category || p.gender || 'Eau de Parfum'}</span>
                  <h3><a href={p.url}>{p.name}</a></h3>
                  <p className="hscroll-card-notes">{p.notes_top || p.short_desc}</p>
                  <div className="hscroll-card-foot">
                    <span className="hscroll-price">{p.price_formatted}</span>
                    <a href={p.url} className="hscroll-card-cta">Discover</a>
                  </div>
                </div>
              </article>
            ))}
          </div>
        </div>

        <div className="wrap hscroll-progress-wrap">
          <div className="hscroll-progress-track">
            <div
              className="hscroll-progress-bar"
              style={{ transform: `scaleX(${Math.max(0.08, progress)})` }}
            />
          </div>
        </div>
      </div>
    </section>
  );
}
