import React, { useEffect, useRef, useState } from 'react';
import SplitType from 'split-type';

export default function CinematicIntro({ brandName = 'AAND PERFUMES' }) {
  const [phase, setPhase] = useState('entering'); // 'entering' | 'holding' | 'exiting' | 'done'
  const titleRef = useRef(null);

  useEffect(() => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
      setPhase('done');
      window.dispatchEvent(new CustomEvent('aand:intro-done'));
      return;
    }

    document.documentElement.classList.add('intro-active');

    let splitInstance = null;
    if (titleRef.current) {
      splitInstance = new SplitType(titleRef.current, { types: 'lines,chars' });
      (splitInstance.chars || []).forEach((char, i) => {
        char.style.transitionDelay = `${Math.min(i * 34, 420)}ms`;
      });
      void titleRef.current.offsetHeight;
      requestAnimationFrame(() => {
        requestAnimationFrame(() => {
          titleRef.current?.classList.add('is-split-visible');
        });
      });
    }

    const t1 = setTimeout(() => setPhase('holding'), 120);
    const t2 = setTimeout(() => {
      setPhase('exiting');
      window.dispatchEvent(new CustomEvent('aand:intro-done'));
    }, 1550);
    const t3 = setTimeout(() => {
      setPhase('done');
      document.documentElement.classList.remove('intro-active');
    }, 2650);

    return () => {
      clearTimeout(t1);
      clearTimeout(t2);
      clearTimeout(t3);
      document.documentElement.classList.remove('intro-active');
      if (splitInstance) splitInstance.revert();
    };
  }, []);

  const handleSkip = () => {
    if (phase === 'exiting' || phase === 'done') return;
    setPhase('exiting');
    window.dispatchEvent(new CustomEvent('aand:intro-done'));
    setTimeout(() => {
      setPhase('done');
      document.documentElement.classList.remove('intro-active');
    }, 1050);
  };

  if (phase === 'done') return null;

  return (
    <div
      className={`cinematic-intro phase-${phase}`}
      role="presentation"
      aria-hidden={phase === 'exiting'}
    >
      <div className="cinematic-intro-clouds" aria-hidden="true" />
      <div className="cinematic-intro-inner">
        <span className="cinematic-intro-kicker">Maison de Parfums</span>
        <div ref={titleRef} className="cinematic-intro-brand" data-split-intro>
          {brandName}
        </div>
        <div className="cinematic-intro-line-wrap">
          <div className="cinematic-intro-line" />
        </div>
        <p className="cinematic-intro-sub">Crafted for enduring impressions</p>
      </div>

      <button type="button" className="cinematic-intro-skip" onClick={handleSkip}>
        Enter &rarr;
      </button>

      {/* Blurry blendy bottom edge as the curtain lifts */}
      <div className="cinematic-intro-blur-bottom" aria-hidden="true" />
    </div>
  );
}
