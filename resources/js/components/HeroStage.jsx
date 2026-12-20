import React, { useEffect, useRef, useState } from 'react';
import SplitType from 'split-type';

const EDITIONS = [
  {
    key: 'pink',
    label: 'Pink Edition',
    title: 'Velvet Rose',
    subtitle: 'Damask Rose · Lychee · White Musk',
    swatch: '#E58FA6',
    video: '/assets/hero/pink-bg.mp4',
    bottle: '/assets/hero/pink-bottle.png',
    fallbackBg: '#F4E3E8',
  },
  {
    key: 'yellow',
    label: 'Yellow Edition',
    title: 'Saffron Gold',
    subtitle: 'Bergamot · Golden Saffron · Warm Amber',
    swatch: '#E6BF4E',
    video: '/assets/hero/yellow-bg.mp4',
    bottle: '/assets/hero/yellow-bottle.png',
    fallbackBg: '#F4ECD6',
  },
  {
    key: 'blue',
    label: 'Blue Edition',
    title: 'Citrus Lagoon',
    subtitle: 'Sea Salt · Blue Neroli · Cedarwood',
    swatch: '#5A90D6',
    video: '/assets/hero/blue-bg.mp4',
    bottle: '/assets/hero/blue-bottle.png',
    fallbackBg: '#DFEAFA',
  },
];

export default function HeroStage({ products = [], shopUrl = '/shop' }) {
  const [activeIdx, setActiveIdx] = useState(0);
  const [prevIdx, setPrevIdx] = useState(null);
  const [maskingIdx, setMaskingIdx] = useState(null);
  const [entered, setEntered] = useState(false);

  const stageRef = useRef(null);
  const bottleDepthRef = useRef(null);
  const captionDepthRef = useRef(null);
  const titleRef = useRef(null);
  const videoRefs = useRef([]);
  const timerRef = useRef(null);

  // Wait for cinematic intro curtain if present, otherwise enter immediately
  useEffect(() => {
    const hasIntro = Boolean(document.getElementById('cinematic-intro-root')?.childElementCount);
    if (!hasIntro && !document.documentElement.classList.contains('intro-active')) {
      const id = setTimeout(() => {
        requestAnimationFrame(() => setEntered(true));
      }, 60);
      return () => clearTimeout(id);
    }

    const onIntroDone = () => {
      setTimeout(() => {
        requestAnimationFrame(() => setEntered(true));
      }, 180);
    };
    window.addEventListener('aand:intro-done', onIntroDone, { once: true });

    // Safety fallback so hero never stays hidden
    const fallback = setTimeout(() => setEntered(true), 2800);
    return () => {
      window.removeEventListener('aand:intro-done', onIntroDone);
      clearTimeout(fallback);
    };
  }, []);

  // Keep all 3 videos playing continuously so switching never pauses or stutters
  useEffect(() => {
    const keepPlaying = () => {
      videoRefs.current.forEach((vid) => {
        if (!vid) return;
        if (vid.paused) vid.play().catch(() => {});
      });
    };
    keepPlaying();
    const interval = setInterval(keepPlaying, 1500);
    return () => clearInterval(interval);
  }, []);

  // Smooth mouse movement depth / parallax (RAF lerped)
  useEffect(() => {
    const stage = stageRef.current;
    if (!stage) return;
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return;

    let targetX = 0;
    let targetY = 0;
    let curX = 0;
    let curY = 0;
    let rafId = null;

    const onMove = (e) => {
      const rect = stage.getBoundingClientRect();
      targetX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
      targetY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
    };

    const onLeave = () => {
      targetX = 0;
      targetY = 0;
    };

    const tick = () => {
      curX += (targetX - curX) * 0.065;
      curY += (targetY - curY) * 0.065;

      if (bottleDepthRef.current) {
        bottleDepthRef.current.style.transform = `translate3d(${(curX * 14).toFixed(2)}px, ${(curY * 10).toFixed(2)}px, 0)`;
      }
      if (captionDepthRef.current) {
        captionDepthRef.current.style.transform = `translate3d(${(-curX * 6).toFixed(2)}px, ${(-curY * 4).toFixed(2)}px, 0)`;
      }
      rafId = requestAnimationFrame(tick);
    };

    stage.addEventListener('mousemove', onMove, { passive: true });
    stage.addEventListener('mouseleave', onLeave, { passive: true });
    rafId = requestAnimationFrame(tick);

    return () => {
      stage.removeEventListener('mousemove', onMove);
      stage.removeEventListener('mouseleave', onLeave);
      if (rafId) cancelAnimationFrame(rafId);
    };
  }, []);

  const switchEdition = (nextIdx) => {
    if (nextIdx === activeIdx || maskingIdx !== null) return;

    // Ensure target video is actively playing before revealing
    const targetVid = videoRefs.current[nextIdx];
    if (targetVid && targetVid.paused) {
      targetVid.play().catch(() => {});
    }

    setPrevIdx(activeIdx);
    setActiveIdx(nextIdx);
    setMaskingIdx(nextIdx);

    if (timerRef.current) clearTimeout(timerRef.current);
    timerRef.current = setTimeout(() => {
      setPrevIdx(null);
      setMaskingIdx(null);
    }, 920);
  };

  const currentEdition = EDITIONS[activeIdx];
  const linkedProduct = products[activeIdx] || products[0] || null;
  const targetUrl = linkedProduct?.url || shopUrl;
  const displayTitle = linkedProduct?.name || currentEdition.title;

  // Masked top-down SplitType animation on hero title on load & edition switch
  useEffect(() => {
    const el = titleRef.current;
    if (!el) return;
    el.classList.remove('is-split-visible');
    const split = new SplitType(el, { types: 'lines,words,chars' });
    (split.chars || []).forEach((char, i) => {
      char.style.transitionDelay = `${Math.min(i * 26, 450)}ms`;
    });
    void el.offsetHeight;
    const raf1 = requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        el.classList.add('is-split-visible');
      });
    });
    return () => {
      cancelAnimationFrame(raf1);
      split.revert();
    };
  }, [activeIdx, displayTitle]);

  return (
    <section
      ref={stageRef}
      className={`floral-hero ${entered ? 'is-entered' : ''}`}
      style={{ backgroundColor: currentEdition.fallbackBg }}
      aria-label="Featured fragrance showcase"
    >
      {/* All 3 videos stay at opacity: 1, stacked by z-index so browser never suspends decoding */}
      {EDITIONS.map((ed, idx) => {
        const isCurrent = idx === activeIdx;
        const isPrev = idx === prevIdx;
        const isExpanding = idx === maskingIdx;

        let layerClass = 'is-dormant';
        if (isCurrent) {
          layerClass = isExpanding ? 'is-top is-circle-expanding' : 'is-top is-full';
        } else if (isPrev) {
          layerClass = 'is-under';
        }

        return (
          <div key={ed.key} className={`floral-bg-layer ${layerClass}`} aria-hidden="true">
            <video
              ref={(el) => {
                videoRefs.current[idx] = el;
              }}
              src={ed.video}
              autoPlay
              muted
              loop
              playsInline
              preload="auto"
              onEnded={(e) => {
                e.currentTarget.currentTime = 0;
                e.currentTarget.play().catch(() => {});
              }}
            />
          </div>
        );
      })}

      {/* Blurry soft fade at bottom of hero into page background */}
      <div className="floral-bottom-fade" aria-hidden="true" />

      {/* Left-Middle 3 Color Circles */}
      <div className="floral-swatches" role="tablist" aria-label="Switch fragrance edition">
        {EDITIONS.map((ed, idx) => {
          const active = idx === activeIdx;
          return (
            <button
              key={ed.key}
              type="button"
              role="tab"
              aria-selected={active}
              aria-label={ed.label}
              title={ed.label}
              className={`floral-swatch ${active ? 'is-active' : ''}`}
              style={{ '--swatch-color': ed.swatch, '--swatch-i': idx }}
              onClick={() => switchEdition(idx)}
            />
          );
        })}
      </div>

      {/* Centerpiece Bottle hovering on flower (NO rotation, reduced top margin, mouse depth) */}
      <div className="floral-center">
        <div ref={bottleDepthRef} className="floral-bottle-depth">
          <a
            href={targetUrl}
            className="floral-bottle-stack"
            aria-label={`Explore ${linkedProduct?.name || currentEdition.title}`}
          >
            {EDITIONS.map((ed, idx) => (
              <img
                key={ed.key}
                src={ed.bottle}
                alt={idx === activeIdx ? (linkedProduct?.name || ed.title) : ''}
                className={`floral-bottle-img ${idx === activeIdx ? 'is-active' : ''}`}
                fetchPriority={idx === 0 ? 'high' : 'auto'}
                decoding="async"
              />
            ))}
          </a>
        </div>
      </div>

      {/* Bottom-Right Large Product Title & Heading (pinned to right side) */}
      <div className="floral-bottom-bar">
        <div ref={captionDepthRef} className="floral-caption-depth">
          <div className={`floral-caption ${maskingIdx !== null ? 'is-morphing' : ''}`}>
            <span className="floral-caption-tag">{currentEdition.label}</span>
            <h1 ref={titleRef} className="floral-caption-title" data-split-hero>
              {displayTitle}
            </h1>
            <p className="floral-caption-sub">{currentEdition.subtitle}</p>
            <a href={targetUrl} className="floral-caption-link">
              Explore scent
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg>
            </a>
          </div>
        </div>
      </div>
    </section>
  );
}
