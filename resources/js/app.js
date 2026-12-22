import './bootstrap';
import { initAiChatPage, initAiChatWidget } from './ai-chat';
import { applyLanguageToSubtree, getCurrentLang, initSiteLanguage } from './i18n';
import { initMobileBottomNavSpa } from './mobile-spa';
import { createPageSkeletonController, initSlowImageSkeletons } from './skeleton-loader';

document.addEventListener('DOMContentLoaded', () => {
    initSiteLanguage();
    initAiChatWidget();
    initAiChatPage();
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Scroll Progress Bar & Floating Navbar State (Zero-Reflow Cached Metrics + rAF throttled)
    const progressEl = document.getElementById('scrollProgress');
    const navWrap = document.getElementById('siteNav');
    let ticking = false;
    let cachedMaxScroll = 1;
    let lastScrolled = null;

    const refreshScrollMetrics = () => {
        cachedMaxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    };

    const updateScrollUI = () => {
        const y = window.scrollY || 0;
        if (navWrap) {
            const scrolled = y > 56;
            if (scrolled !== lastScrolled) {
                navWrap.classList.toggle('is-scrolled', scrolled);
                lastScrolled = scrolled;
            }
        }
        if (progressEl) {
            const ratio = Math.min(1, Math.max(0, y / cachedMaxScroll));
            progressEl.style.transform = `scaleX(${ratio})`;
        }
        ticking = false;
    };

    refreshScrollMetrics();
    window.addEventListener('resize', () => {
        refreshScrollMetrics();
        if (!ticking) {
            window.requestAnimationFrame(updateScrollUI);
            ticking = true;
        }
    }, { passive: true });

    if ('ResizeObserver' in window) {
        const bodyResizeObs = new ResizeObserver(() => {
            refreshScrollMetrics();
        });
        bodyResizeObs.observe(document.body);
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(updateScrollUI);
            ticking = true;
        }
    }, { passive: true });

    const escapeHtml = (str) => String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const initPageInteractiveUi = (scope = document, signal = null) => {
        refreshScrollMetrics();
        updateScrollUI();
        initSlowImageSkeletons(scope, signal);
        if (getCurrentLang() === 'en') {
            applyLanguageToSubtree(document.body, 'en');
        }
        const listenerOpts = signal ? { signal } : undefined;

        // 2. Reusable Mobile Collapsible Sections ([data-mobile-toggle="targetId"])
        scope.querySelectorAll('[data-mobile-toggle]').forEach((btn) => {
            const targetId = btn.dataset.mobileToggle;
            const target = targetId ? document.getElementById(targetId) : null;
            if (!target) return;

            const labelEl = btn.querySelector('[data-toggle-label]');
            const openText = btn.dataset.labelOpen || 'Ringkas';
            const closedText = btn.dataset.labelClosed || (labelEl ? labelEl.textContent.trim() : 'Lihat selengkapnya');

            btn.addEventListener('click', () => {
                const expanded = btn.getAttribute('aria-expanded') === 'true';
                const nextExpanded = !expanded;
                btn.setAttribute('aria-expanded', nextExpanded ? 'true' : 'false');
                target.classList.toggle('hidden', !nextExpanded);
                if (labelEl) {
                    labelEl.textContent = nextExpanded ? openText : closedText;
                }
            });
        });

        // 3. Lightweight IntersectionObserver Scroll Reveals
        const revealEls = scope.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
        if (revealEls.length > 0) {
            if (reducedMotion || !('IntersectionObserver' in window)) {
                revealEls.forEach((el) => el.classList.add('is-visible', 'is-revealed'));
            } else {
                const io = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            const target = entry.target;
                            target.classList.add('is-visible');
                            window.setTimeout(() => target.classList.add('is-revealed'), 900);
                            obs.unobserve(target);
                        }
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
                revealEls.forEach((el) => io.observe(el));
                signal?.addEventListener('abort', () => io.disconnect(), { once: true });
            }
        }

        // 4. Smooth Numeric Counters ([data-counter])
        const counters = scope.querySelectorAll('[data-counter]');
        if (counters.length > 0 && 'IntersectionObserver' in window) {
            const countObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    obs.unobserve(el);
                    const target = parseFloat(el.dataset.counter || '0');
                    const decimals = parseInt(el.dataset.decimals || '0', 10);
                    const suffix = el.dataset.suffix || '';
                    if (reducedMotion) {
                        el.textContent = target.toLocaleString('id-ID', { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
                        return;
                    }
                    const duration = 1100;
                    const start = performance.now();
                    const tick = (now) => {
                        const p = Math.min(1, (now - start) / duration);
                        const eased = 1 - Math.pow(1 - p, 4);
                        const current = target * eased;
                        el.textContent = current.toLocaleString('id-ID', {
                            minimumFractionDigits: decimals,
                            maximumFractionDigits: decimals,
                        }) + suffix;
                        if (p < 1) {
                            requestAnimationFrame(tick);
                        }
                    };
                    requestAnimationFrame(tick);
                });
            }, { threshold: 0.3 });
            counters.forEach((el) => countObserver.observe(el));
            signal?.addEventListener('abort', () => countObserver.disconnect(), { once: true });
        }

        // 5. Subtle Hero Pointer Parallax (Desktop Only, rAF-throttled + Cached Rect)
        const heroStage = scope.querySelector('[data-parallax-stage]');
        if (heroStage && !reducedMotion && window.innerWidth >= 1024) {
            const layers = Array.from(heroStage.querySelectorAll('[data-parallax-depth]')).map((el) => ({
                el,
                depth: parseFloat(el.dataset.parallaxDepth || '12'),
            }));
            let stageRect = null;
            let pRaf = 0;
            let lastX = 0;
            let lastY = 0;

            const applyParallax = () => {
                pRaf = 0;
                if (!stageRect || stageRect.width <= 0 || stageRect.height <= 0) return;
                const nx = (lastX - stageRect.left) / stageRect.width - 0.5;
                const ny = (lastY - stageRect.top) / stageRect.height - 0.5;
                for (let i = 0; i < layers.length; i++) {
                    const { el, depth } = layers[i];
                    el.style.transform = `translate3d(${(nx * depth).toFixed(1)}px, ${(ny * depth * 0.6).toFixed(1)}px, 0)`;
                }
            };

            heroStage.addEventListener('pointerenter', () => {
                stageRect = heroStage.getBoundingClientRect();
            }, { passive: true, ...(signal ? { signal } : {}) });

            heroStage.addEventListener('pointermove', (e) => {
                if (!stageRect) stageRect = heroStage.getBoundingClientRect();
                lastX = e.clientX;
                lastY = e.clientY;
                if (!pRaf) {
                    pRaf = window.requestAnimationFrame(applyParallax);
                }
            }, { passive: true, ...(signal ? { signal } : {}) });

            heroStage.addEventListener('pointerleave', () => {
                if (pRaf) {
                    window.cancelAnimationFrame(pRaf);
                    pRaf = 0;
                }
                stageRect = null;
                for (let i = 0; i < layers.length; i++) {
                    layers[i].el.style.transform = 'translate3d(0, 0, 0)';
                }
            }, { passive: true, ...(signal ? { signal } : {}) });
        }

        // 7. Horizontal Carousel Scroll Buttons ([data-carousel-prev] / [data-carousel-next])
        scope.querySelectorAll('[data-carousel-wrap]').forEach((wrap) => {
            const track = wrap.querySelector('[data-carousel-track]');
            const prev = wrap.querySelector('[data-carousel-prev]');
            const next = wrap.querySelector('[data-carousel-next]');
            if (!track) return;
            const step = () => Math.max(280, Math.round(track.clientWidth * 0.75));
            prev?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
            next?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
        });

        // 8. Reusable Inline Video Theater (No Popup + Dynamic Quick Summary + True Fullscreen)
        scope.querySelectorAll('[data-inline-video-theater]').forEach((theater) => {
            const videos = JSON.parse(theater.dataset.inlineVideos || '[]');
            if (!videos.length) return;

            const isDarkSelector = theater.dataset.ivSelectorTheme === 'dark';
            const stepActiveClass = theater.dataset.ivStepActiveClass || 'bg-[#F7F5EE] ring-1 ring-[#1A3524]/15';

            const stageEl = theater.querySelector('[data-iv-stage]');
            const coverEl = theater.querySelector('[data-iv-cover]');
            const playerWrap = theater.querySelector('[data-iv-player]');
            const thumbEl = theater.querySelector('[data-iv-thumb]');
            const catEl = theater.querySelector('[data-iv-cat]');
            const durEl = theater.querySelector('[data-iv-dur]');
            const titleEl = theater.querySelector('[data-iv-title]');
            const subEl = theater.querySelector('[data-iv-sub]');
            const cardBtns = Array.from(theater.querySelectorAll('[data-iv-card]'));

            const summaryCard = theater.querySelector('[data-iv-summary-card]');
            const summaryTitleEl = theater.querySelector('[data-iv-summary-title]');
            const summaryBadgeEl = theater.querySelector('[data-iv-summary-badge]');
            const summaryStepsEl = theater.querySelector('[data-iv-summary-steps]');
            const summaryLinkEl = theater.querySelector('[data-iv-summary-link]');
            const playTriggers = Array.from(theater.querySelectorAll('[data-iv-play-trigger]'));

            const fsBtn = theater.querySelector('[data-iv-fs-btn]');
            const fsExpandIcon = theater.querySelector('[data-iv-fs-expand]');
            const fsExitIcon = theater.querySelector('[data-iv-fs-exit]');
            const fsLabel = theater.querySelector('[data-iv-fs-label]');

            let activeVideoIdx = 0;
            let isPlaying = false;
            let activeStepIdx = 0;
            let stepTimer = null;
            let autoAdvance = true;

            const stopTimer = () => {
                if (stepTimer) {
                    window.clearInterval(stepTimer);
                    stepTimer = null;
                }
            };
            signal?.addEventListener('abort', stopTimer, { once: true });

            const activeClasses = stepActiveClass.split(/\s+/).filter(Boolean);

            const highlightSteps = (stepIdx) => {
                theater.querySelectorAll('[data-iv-step-row]').forEach((row) => {
                    const idx = parseInt(row.dataset.ivStepRow || '-1', 10);
                    const on = isPlaying && idx === stepIdx;
                    activeClasses.forEach((cls) => row.classList.toggle(cls, on));
                });
            };

            const bindStepRows = () => {
                theater.querySelectorAll('[data-iv-step-row]').forEach((row) => {
                    if (row.dataset.ivBound === '1') return;
                    row.dataset.ivBound = '1';
                    row.addEventListener('click', () => {
                        const idx = parseInt(row.dataset.ivStepRow || '0', 10);
                        if (!isPlaying) {
                            playInline(activeVideoIdx, idx);
                        } else {
                            setGuideStep(idx);
                            startTimer();
                        }
                    });
                });
            };

            const syncCardsUI = (selectedIdx) => {
                cardBtns.forEach((btn, idx) => {
                    const isActive = idx === selectedIdx;
                    btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    if (isDarkSelector) {
                        btn.className = isActive
                            ? 'flex flex-col gap-1.5 sm:gap-2 p-1.5 sm:p-3 rounded-xl sm:rounded-2xl border transition-all duration-300 text-center sm:text-left cursor-pointer group bg-[#DFC89F] border-[#DFC89F] text-[#13281B] shadow-md'
                            : 'flex flex-col gap-1.5 sm:gap-2 p-1.5 sm:p-3 rounded-xl sm:rounded-2xl border transition-all duration-300 text-center sm:text-left cursor-pointer group bg-white/8 hover:bg-white/14 border-white/15 text-white';
                    } else {
                        btn.className = isActive
                            ? 'flex flex-col gap-1.5 sm:gap-2 p-1.5 sm:p-3 rounded-xl sm:rounded-2xl border transition-all duration-300 text-center sm:text-left cursor-pointer group bg-[#1A3524] border-[#1A3524] text-white shadow-md'
                            : 'flex flex-col gap-1.5 sm:gap-2 p-1.5 sm:p-3 rounded-xl sm:rounded-2xl border transition-all duration-300 text-center sm:text-left cursor-pointer group bg-white border-[#E0D8C8] text-[#1A3524] hover:border-[#1A3524]';
                    }

                    const badge = btn.querySelector('[data-iv-card-badge]');
                    const shortEl = btn.querySelector('[data-iv-card-short]');
                    const catElCard = btn.querySelector('[data-iv-card-cat]');
                    const titleElCard = btn.querySelector('[data-iv-card-title]');

                    if (badge) {
                        badge.textContent = isActive ? (isPlaying ? '● Diputar' : '▶ Aktif') : '0' + (idx + 1);
                        badge.className = isActive
                            ? (isDarkSelector
                                ? 'absolute top-1 left-1 sm:top-2 sm:left-2 px-1.5 sm:px-2 py-0.5 rounded-full text-[8.5px] sm:text-[9.5px] font-bold leading-none bg-[#1A3524] text-[#DFC89F]'
                                : 'absolute top-1 left-1 sm:top-2 sm:left-2 px-1.5 sm:px-2 py-0.5 rounded-full text-[8.5px] sm:text-[9.5px] font-bold leading-none bg-[#DFC89F] text-[#13281B]')
                            : 'absolute top-1 left-1 sm:top-2 sm:left-2 px-1.5 sm:px-2 py-0.5 rounded-full text-[8.5px] sm:text-[9.5px] font-bold leading-none bg-black/55 text-white backdrop-blur-xs';
                    }
                    if (shortEl) {
                        shortEl.className = isActive
                            ? (isDarkSelector ? 'sm:hidden text-[10px] font-bold leading-tight truncate text-[#13281B]' : 'sm:hidden text-[10px] font-bold leading-tight truncate text-[#DFC89F]')
                            : (isDarkSelector ? 'sm:hidden text-[10px] font-bold leading-tight truncate text-white' : 'sm:hidden text-[10px] font-bold leading-tight truncate text-[#1A3524]');
                    }
                    if (catElCard) {
                        catElCard.className = isActive
                            ? (isDarkSelector ? 'hidden sm:block text-[10px] font-bold uppercase tracking-wider truncate text-[#13281B]/75' : 'hidden sm:block text-[10px] font-bold uppercase tracking-wider truncate text-[#DFC89F]')
                            : (isDarkSelector ? 'hidden sm:block text-[10px] font-bold uppercase tracking-wider truncate text-[#DFC89F]' : 'hidden sm:block text-[10px] font-bold uppercase tracking-wider truncate text-[#9A7120]');
                    }
                    if (titleElCard) {
                        titleElCard.className = isActive
                            ? (isDarkSelector ? 'hidden sm:block text-xs font-bold line-clamp-2 leading-snug text-[#13281B]' : 'hidden sm:block text-xs font-bold line-clamp-2 leading-snug text-white')
                            : (isDarkSelector ? 'hidden sm:block text-xs font-bold line-clamp-2 leading-snug text-white' : 'hidden sm:block text-xs font-bold line-clamp-2 leading-snug text-[#1A3524]');
                    }
                });
            };

            const renderSummary = (video) => {
                if (!summaryStepsEl) return;
                const steps = Array.isArray(video.steps) ? video.steps : [];
                summaryStepsEl.innerHTML = steps.map((s, idx) => `
                    <div data-iv-step-row="${idx}" class="flex items-start gap-3 sm:gap-3.5 p-2 -mx-2 rounded-xl transition-colors duration-200 border-b border-[#ECE5D8] last:border-0 cursor-pointer hover:bg-[#F7F5EE]">
                        <span class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-[#1A3524] text-[#DFC89F] font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0 mt-0.5">
                            ${escapeHtml(s.step || ('0' + (idx + 1)))}
                        </span>
                        <div class="min-w-0">
                            <h4 class="font-sans font-bold text-xs sm:text-sm text-[#1A3524]">${escapeHtml(s.title)}</h4>
                            <p class="text-[11px] sm:text-sm text-[#5B6B60] leading-relaxed mt-0.5">${escapeHtml(s.description)}</p>
                        </div>
                    </div>
                `).join('');

                if (summaryTitleEl) summaryTitleEl.textContent = video.summary_title || video.title;
                if (summaryBadgeEl) summaryBadgeEl.textContent = video.category || 'Panduan';
                if (summaryLinkEl && video.product_url) summaryLinkEl.href = video.product_url;

                if (summaryCard) {
                    summaryCard.classList.remove('home-video-fade');
                    void summaryCard.offsetWidth;
                    summaryCard.classList.add('home-video-fade');
                }
                bindStepRows();
                highlightSteps(activeStepIdx);
            };

            const syncPlayTriggerLabels = () => {
                playTriggers.forEach((btn) => {
                    const openLbl = btn.dataset.ivLabelPlay || '▶ Putar di Sini';
                    const stopLbl = btn.dataset.ivLabelStop || '⏹ Kembali ke Sampul';
                    btn.textContent = isPlaying ? stopLbl : openLbl;
                });
            };

            const exitInline = () => {
                stopTimer();
                isPlaying = false;
                if (playerWrap) {
                    playerWrap.innerHTML = '';
                    playerWrap.classList.add('hidden');
                }
                coverEl?.classList.remove('hidden');
                syncPlayTriggerLabels();
                syncCardsUI(activeVideoIdx);
                highlightSteps(-1);
            };

            const setGuideStep = (stepIdx) => {
                const video = videos[activeVideoIdx];
                if (!video || !playerWrap) return;
                const steps = Array.isArray(video.steps) ? video.steps : [];
                if (!steps.length) return;
                activeStepIdx = ((stepIdx % steps.length) + steps.length) % steps.length;
                const s = steps[activeStepIdx];

                const numEl = playerWrap.querySelector('[data-iv-g-num]');
                const tEl = playerWrap.querySelector('[data-iv-g-title]');
                const dEl = playerWrap.querySelector('[data-iv-g-desc]');
                const cEl = playerWrap.querySelector('[data-iv-g-count]');
                const bodyBox = playerWrap.querySelector('[data-iv-g-body]');

                if (numEl) numEl.textContent = s.step || ('0' + (activeStepIdx + 1));
                if (tEl) tEl.textContent = s.title || '';
                if (dEl) dEl.textContent = s.description || '';
                if (cEl) cEl.textContent = `Langkah ${activeStepIdx + 1} / ${steps.length}`;
                if (bodyBox) {
                    bodyBox.classList.remove('home-video-fade');
                    void bodyBox.offsetWidth;
                    bodyBox.classList.add('home-video-fade');
                }

                playerWrap.querySelectorAll('[data-iv-g-seg]').forEach((seg, i) => {
                    seg.className = i === activeStepIdx
                        ? 'h-1.5 flex-1 rounded-full bg-[#DFC89F] transition-all cursor-pointer'
                        : (i < activeStepIdx
                            ? 'h-1.5 flex-1 rounded-full bg-[#DFC89F]/60 hover:bg-[#DFC89F]/85 transition-all cursor-pointer'
                            : 'h-1.5 flex-1 rounded-full bg-white/25 hover:bg-white/45 transition-all cursor-pointer');
                });

                highlightSteps(activeStepIdx);
            };

            const startTimer = () => {
                stopTimer();
                if (!autoAdvance) return;
                stepTimer = window.setInterval(() => setGuideStep(activeStepIdx + 1), 4800);
            };

            const playInline = (idx = activeVideoIdx, startStep = 0) => {
                const video = videos[idx];
                if (!video || !playerWrap) return;

                stopTimer();
                isPlaying = true;
                activeStepIdx = startStep;
                coverEl?.classList.add('hidden');
                playerWrap.classList.remove('hidden');

                if (video.video_file_url) {
                    playerWrap.innerHTML = `
                        <video src="${escapeHtml(video.video_file_url)}" poster="${escapeHtml(video.thumbnail_url)}" controls autoplay playsinline class="w-full h-full object-contain bg-black"></video>
                        <button type="button" data-iv-stop aria-label="Tutup pemutar" class="absolute top-3 left-3 sm:top-4 sm:left-4 z-30 inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-black/55 hover:bg-black/80 text-white text-[11px] font-bold backdrop-blur-md border border-white/20 cursor-pointer">
                            <span>←</span><span>Sampul</span>
                        </button>
                    `;
                } else if (video.embed_url) {
                    const sep = video.embed_url.includes('?') ? '&' : '?';
                    playerWrap.innerHTML = `
                        <iframe src="${escapeHtml(video.embed_url)}${sep}autoplay=1" class="w-full h-full bg-black" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen></iframe>
                        <button type="button" data-iv-stop aria-label="Tutup pemutar" class="absolute top-3 left-3 sm:top-4 sm:left-4 z-30 inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-black/55 hover:bg-black/80 text-white text-[11px] font-bold backdrop-blur-md border border-white/20 cursor-pointer">
                            <span>←</span><span>Sampul</span>
                        </button>
                    `;
                } else {
                    const steps = Array.isArray(video.steps) ? video.steps : [];
                    const segsHtml = steps.map((_, i) => `<button type="button" data-iv-g-seg="${i}" aria-label="Langkah ${i + 1}" class="h-1.5 flex-1 rounded-full bg-white/25 transition-all cursor-pointer"></button>`).join('');
                    playerWrap.innerHTML = `
                        <div class="relative w-full h-full flex flex-col justify-between p-3 sm:p-7 text-[#F7F5EE] overflow-hidden select-none">
                            <img src="${escapeHtml(video.thumbnail_url)}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-30 scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0D1E14]/95 via-[#13281B]/72 to-[#0D1E14]/75"></div>

                            <div class="relative z-10 flex items-center gap-1.5 sm:gap-2 pr-16 sm:pr-28">
                                <span class="px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full bg-[#DFC89F] text-[#13281B] text-[9.5px] sm:text-[11px] font-bold truncate">${escapeHtml(video.category)}</span>
                                <span data-iv-g-count class="text-[10px] sm:text-xs font-semibold text-[#DFC89F]/90 shrink-0"></span>
                            </div>

                            <div data-iv-g-body class="relative z-10 max-w-2xl space-y-1 sm:space-y-2.5 my-auto py-1">
                                <div class="flex items-center gap-2 sm:gap-3">
                                    <span data-iv-g-num class="w-7 h-7 sm:w-11 sm:h-11 rounded-full bg-[#DFC89F] text-[#13281B] font-bold text-[11px] sm:text-base flex items-center justify-center shrink-0 shadow-md">01</span>
                                    <h4 data-iv-g-title class="font-display text-sm sm:text-2xl md:text-3xl text-white leading-tight line-clamp-2"></h4>
                                </div>
                                <p data-iv-g-desc class="text-[11.5px] sm:text-sm md:text-base text-[#F7F5EE]/90 leading-snug sm:leading-relaxed line-clamp-3 sm:line-clamp-none pl-0 sm:pl-14"></p>
                            </div>

                            <div class="relative z-10 space-y-2 sm:space-y-2.5">
                                <div class="flex items-center gap-1.5">${segsHtml}</div>
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5 sm:gap-2">
                                        <button type="button" data-iv-g-prev aria-label="Langkah sebelumnya" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/12 hover:bg-white/25 text-white flex items-center justify-center text-xs sm:text-sm transition cursor-pointer">‹</button>
                                        <button type="button" data-iv-g-toggle class="px-2.5 sm:px-3 py-1 rounded-full bg-[#DFC89F] text-[#13281B] text-[10px] sm:text-xs font-bold transition cursor-pointer">⏸ Jeda</button>
                                        <button type="button" data-iv-g-next aria-label="Langkah berikutnya" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/12 hover:bg-white/25 text-white flex items-center justify-center text-xs sm:text-sm transition cursor-pointer">›</button>
                                    </div>
                                    <button type="button" data-iv-stop class="px-2.5 sm:px-3 py-1 rounded-full bg-white/12 hover:bg-white/25 text-[#F7F5EE] text-[10px] sm:text-xs font-semibold transition cursor-pointer">✕ Tutup</button>
                                </div>
                            </div>
                        </div>
                    `;

                    autoAdvance = true;
                    setGuideStep(startStep);
                    startTimer();

                    playerWrap.querySelector('[data-iv-g-prev]')?.addEventListener('click', () => {
                        setGuideStep(activeStepIdx - 1);
                        startTimer();
                    });
                    playerWrap.querySelector('[data-iv-g-next]')?.addEventListener('click', () => {
                        setGuideStep(activeStepIdx + 1);
                        startTimer();
                    });
                    const toggleBtn = playerWrap.querySelector('[data-iv-g-toggle]');
                    toggleBtn?.addEventListener('click', () => {
                        autoAdvance = !autoAdvance;
                        toggleBtn.textContent = autoAdvance ? '⏸ Jeda' : '▶ Lanjut';
                        if (autoAdvance) startTimer();
                        else stopTimer();
                    });
                    playerWrap.querySelectorAll('[data-iv-g-seg]').forEach((seg) => {
                        seg.addEventListener('click', () => {
                            setGuideStep(parseInt(seg.dataset.ivGSeg || '0', 10));
                            startTimer();
                        });
                    });
                }

                playerWrap.querySelector('[data-iv-stop]')?.addEventListener('click', exitInline);
                syncPlayTriggerLabels();
                syncCardsUI(activeVideoIdx);
            };

            const selectVideo = (idx) => {
                if (!videos[idx]) return;
                const wasPlaying = isPlaying;
                activeVideoIdx = idx;
                activeStepIdx = 0;
                const v = videos[idx];

                if (thumbEl) {
                    thumbEl.src = v.thumbnail_url;
                    thumbEl.alt = v.title;
                }
                if (catEl) catEl.textContent = v.category;
                if (durEl) durEl.textContent = v.duration_label;
                if (titleEl) titleEl.textContent = v.title;
                if (subEl) subEl.textContent = v.subtitle || '';

                renderSummary(v);

                if (wasPlaying) {
                    playInline(idx, 0);
                } else {
                    exitInline();
                    if (coverEl) {
                        coverEl.classList.remove('home-video-fade');
                        void coverEl.offsetWidth;
                        coverEl.classList.add('home-video-fade');
                    }
                }
            };

            cardBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const idx = parseInt(btn.dataset.ivCard || '0', 10);
                    if (idx === activeVideoIdx && !isPlaying) {
                        playInline(idx, 0);
                    } else {
                        selectVideo(idx);
                    }
                });
            });

            coverEl?.addEventListener('click', () => playInline(activeVideoIdx, 0));
            coverEl?.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    playInline(activeVideoIdx, 0);
                }
            });

            playTriggers.forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (isPlaying) exitInline();
                    else playInline(activeVideoIdx, 0);
                });
            });

            const syncFsUI = () => {
                const nativeFs = document.fullscreenElement === stageEl || document.webkitFullscreenElement === stageEl;
                const pseudoFs = stageEl?.classList.contains('is-pseudo-fullscreen');
                const isFs = Boolean(nativeFs || pseudoFs);
                fsExpandIcon?.classList.toggle('hidden', isFs);
                fsExitIcon?.classList.toggle('hidden', !isFs);
                if (fsLabel) fsLabel.textContent = isFs ? 'Keluar' : 'Full';
                fsBtn?.setAttribute('aria-label', isFs ? 'Keluar dari layar penuh' : 'Perbesar video layar penuh');
                if (!isFs) document.body.style.overflow = '';
            };

            fsBtn?.addEventListener('click', async (e) => {
                e.stopPropagation();
                if (!stageEl) return;

                const nativeFs = document.fullscreenElement === stageEl || document.webkitFullscreenElement === stageEl;
                const pseudoFs = stageEl.classList.contains('is-pseudo-fullscreen');

                if (nativeFs) {
                    try {
                        if (document.exitFullscreen) await document.exitFullscreen();
                        else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
                    } catch {}
                    return;
                }
                if (pseudoFs) {
                    stageEl.classList.remove('is-pseudo-fullscreen');
                    document.body.style.overflow = '';
                    syncFsUI();
                    return;
                }
                if (!isPlaying) playInline(activeVideoIdx, 0);

                if (stageEl.requestFullscreen) {
                    try {
                        await stageEl.requestFullscreen();
                        syncFsUI();
                        return;
                    } catch {}
                } else if (stageEl.webkitRequestFullscreen) {
                    try {
                        stageEl.webkitRequestFullscreen();
                        syncFsUI();
                        return;
                    } catch {}
                }
                stageEl.classList.add('is-pseudo-fullscreen');
                document.body.style.overflow = 'hidden';
                syncFsUI();
            });

            document.addEventListener('fullscreenchange', syncFsUI, listenerOpts);
            document.addEventListener('webkitfullscreenchange', syncFsUI, listenerOpts);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && stageEl?.classList.contains('is-pseudo-fullscreen')) {
                    stageEl.classList.remove('is-pseudo-fullscreen');
                    document.body.style.overflow = '';
                    syncFsUI();
                }
            }, listenerOpts);

            bindStepRows();
        });
    };

    const initialAbort = new AbortController();
    const pageSkeleton = createPageSkeletonController();
    initPageInteractiveUi(document, initialAbort.signal);
    initMobileBottomNavSpa({
        initialAbort,
        pageSkeleton,
        onPageMount: (mainEl, signal) => initPageInteractiveUi(mainEl, signal),
    });

    // 6. Global Interactive Video Modal (Supports MP4 file, YouTube/Vimeo Embed, OR Interactive 4-Step Visual Guide!)
    const videoModal = document.getElementById('globalVideoModal');
    const videoContainer = document.getElementById('globalVideoContainer');
    const videoTitleEl = document.getElementById('globalVideoTitle');
    const videoDescEl = document.getElementById('globalVideoDesc');
    const videoBadgeEl = document.getElementById('globalVideoBadge');

    const closeVideoModal = () => {
        if (!videoModal) return;
        videoModal.classList.add('hidden');
        document.body.style.overflow = '';
        if (videoContainer) {
            videoContainer.innerHTML = '';
        }
    };

    const buildInteractiveGuideHTML = (thumbUrl, title) => {
        const steps = [
            { num: '01', title: 'Cek pH Tanah', desc: 'Gunakan pH meter tanah di beberapa titik lahan. Tanah dengan pH di bawah 6,0 membutuhkan pengapuran agar unsur hara kembali tersedia.', tip: 'Target ideal: pH 6,2 – 6,8' },
            { num: '02', title: 'Tebar Bubuk Merata', desc: 'Takar dosis bubuk cangkang kerang sesuai kondisi pH (rata-rata 1–2 ton/ha atau 100–200 g/m²), lalu tebar merata saat angin tenang.', tip: 'Gunakan varian Halus 10–50 µm untuk reaksi cepat' },
            { num: '03', title: 'Aduk ke Lapisan Olah', desc: 'Campurkan bubuk ke lapisan tanah atas (15–20 cm) dengan cangkul atau traktor agar bereaksi maksimal bersama kelembapan tanah.', tip: 'Lahan lembap mempercepat reaksi kalsium' },
            { num: '04', title: 'Diamkan 2–4 Minggu', desc: 'Tunggu 2–4 minggu sebelum menanam atau memberi pupuk susulan supaya pH tanah stabil dan akar tumbuh lebih kuat.', tip: 'Siap tanam dengan penyerapan pupuk lebih efisien' },
        ];
        return `
            <div class="relative w-full h-full bg-[#13281B] text-[#F7F5EE] flex flex-col justify-between overflow-hidden rounded-xl" data-storyboard>
                <img src="${thumbUrl}" alt="${title}" class="absolute inset-0 w-full h-full object-cover opacity-25">
                <div class="relative z-10 p-5 sm:p-8 flex-1 flex flex-col justify-between">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full bg-[#DFC89F]/20 text-[#DFC89F] border border-[#DFC89F]/30">
                            <span class="w-2 h-2 rounded-full bg-[#DFC89F] animate-pulse"></span>
                            Panduan Visual Interaktif · Siap Diganti Video YouTube/MP4 di Admin
                        </span>
                        <span class="text-xs text-[#F7F5EE]/70" data-sb-counter>Langkah 1 dari 4</span>
                    </div>

                    <div class="my-auto py-4 max-w-2xl">
                        <div class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-[#DFC89F] text-[#13281B] font-bold text-sm mb-4" data-sb-num>${steps[0].num}</div>
                        <h4 class="font-display text-2xl sm:text-3xl text-white mb-2" data-sb-title>${steps[0].title}</h4>
                        <p class="text-sm sm:text-base text-[#F7F5EE]/85 leading-relaxed mb-4" data-sb-desc>${steps[0].desc}</p>
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 text-xs font-medium text-[#DFC89F]" data-sb-tip>
                            ✦ ${steps[0].tip}
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="grid grid-cols-4 gap-2">
                            ${steps.map((s, idx) => `
                                <button type="button" data-sb-step="${idx}" class="text-left p-2.5 rounded-xl border transition ${idx === 0 ? 'bg-[#DFC89F] text-[#13281B] border-[#DFC89F]' : 'bg-white/5 text-white/80 border-white/15 hover:bg-white/10'}">
                                    <div class="text-[11px] font-bold opacity-75">${s.num}</div>
                                    <div class="text-xs font-semibold truncate">${s.title}</div>
                                </button>
                            `).join('')}
                        </div>
                    </div>
                </div>
            </div>
        `;
    };

    const bindStoryboard = (root) => {
        const steps = [
            { num: '01', title: 'Cek pH Tanah', desc: 'Gunakan pH meter tanah di beberapa titik lahan. Tanah dengan pH di bawah 6,0 membutuhkan pengapuran agar unsur hara kembali tersedia.', tip: 'Target ideal: pH 6,2 – 6,8' },
            { num: '02', title: 'Tebar Bubuk Merata', desc: 'Takar dosis bubuk cangkang kerang sesuai kondisi pH (rata-rata 1–2 ton/ha atau 100–200 g/m²), lalu tebar merata saat angin tenang.', tip: 'Gunakan varian Halus 10–50 µm untuk reaksi cepat' },
            { num: '03', title: 'Aduk ke Lapisan Olah', desc: 'Campurkan bubuk ke lapisan tanah atas (15–20 cm) dengan cangkul atau traktor agar bereaksi maksimal bersama kelembapan tanah.', tip: 'Lahan lembap mempercepat reaksi kalsium' },
            { num: '04', title: 'Diamkan 2–4 Minggu', desc: 'Tunggu 2–4 minggu sebelum menanam atau memberi pupuk susulan supaya pH tanah stabil dan akar tumbuh lebih kuat.', tip: 'Siap tanam dengan penyerapan pupuk lebih efisien' },
        ];
        const btns = root.querySelectorAll('[data-sb-step]');
        const numEl = root.querySelector('[data-sb-num]');
        const titleEl = root.querySelector('[data-sb-title]');
        const descEl = root.querySelector('[data-sb-desc]');
        const tipEl = root.querySelector('[data-sb-tip]');
        const countEl = root.querySelector('[data-sb-counter]');

        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const idx = parseInt(btn.dataset.sbStep, 10);
                const s = steps[idx];
                numEl.textContent = s.num;
                titleEl.textContent = s.title;
                descEl.textContent = s.desc;
                tipEl.textContent = '✦ ' + s.tip;
                countEl.textContent = `Langkah ${idx + 1} dari ${steps.length}`;
                btns.forEach((b, i) => {
                    if (i === idx) {
                        b.className = 'text-left p-2.5 rounded-xl border transition bg-[#DFC89F] text-[#13281B] border-[#DFC89F]';
                    } else {
                        b.className = 'text-left p-2.5 rounded-xl border transition bg-white/5 text-white/80 border-white/15 hover:bg-white/10';
                    }
                });
            });
        });
    };

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-video-trigger]');
        if (trigger && videoModal && videoContainer) {
            e.preventDefault();
            const title = trigger.dataset.videoTitle || 'Video Tutorial Pemakaian';
            const desc = trigger.dataset.videoDesc || '';
            const category = trigger.dataset.videoCategory || 'Tutorial Pemakaian';
            const fileUrl = trigger.dataset.videoFile || '';
            const embedUrl = trigger.dataset.videoEmbed || '';
            const thumbUrl = trigger.dataset.videoThumb || '/images/site/farm-application.jpg';

            if (videoTitleEl) videoTitleEl.textContent = title;
            if (videoDescEl) videoDescEl.textContent = desc;
            if (videoBadgeEl) videoBadgeEl.textContent = category;

            if (fileUrl) {
                videoContainer.innerHTML = `<video src="${fileUrl}" controls autoplay playsinline class="w-full h-full rounded-xl bg-black object-contain"></video>`;
            } else if (embedUrl) {
                const sep = embedUrl.includes('?') ? '&' : '?';
                videoContainer.innerHTML = `<iframe src="${embedUrl}${sep}autoplay=1" class="w-full h-full rounded-xl bg-black" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
            } else {
                videoContainer.innerHTML = buildInteractiveGuideHTML(thumbUrl, title);
                const sb = videoContainer.querySelector('[data-storyboard]');
                if (sb) bindStoryboard(sb);
            }

            const scrollSelector = trigger.dataset.videoScroll;
            if (scrollSelector) {
                const scrollTarget = document.querySelector(scrollSelector);
                if (scrollTarget) {
                    const targetTop = scrollTarget.getBoundingClientRect().top + window.scrollY - 80;
                    window.scrollTo({ top: Math.max(0, targetTop), behavior: 'instant' });
                }
            }

            videoModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        if (e.target.closest('[data-video-close]') || e.target === videoModal) {
            closeVideoModal();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeVideoModal();
    });
});
