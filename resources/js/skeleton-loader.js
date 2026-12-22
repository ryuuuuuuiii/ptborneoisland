/**
 * Shimmer Fade Skeleton Loader (Zero-Flicker, Lag-Only)
 * - Shows a route-matched shimmer skeleton ONLY if page/image loading lags beyond a short grace threshold.
 * - Fades smoothly out so every page's default entrance animations (.reveal, .reveal-left, counters, etc.)
 *   still play cleanly after the skeleton clears.
 */

function resolveSkeletonTemplateKey(urlOrPath) {
    let pathname = '/';
    try {
        pathname = new URL(urlOrPath, window.location.origin).pathname;
    } catch {
        pathname = String(urlOrPath || '/');
    }

    const clean = pathname
        .replace(/\/index\.html$/i, '')
        .replace(/\.html$/i, '')
        .replace(/\/+$/, '') || '/';

    if (/(^|\/)produk([/-]|$)/.test(clean)) return 'product';
    if (/(^|\/)katalog$/.test(clean)) return 'catalog';
    if (/(^|\/)ulasan$/.test(clean)) return 'reviews';
    if (/(^|\/)kontak$/.test(clean)) return 'contact';
    if (/(^|\/)lacak$/.test(clean)) return 'tracking';
    return 'home';
}

function buildSkeletonMarkup(kind) {
    if (kind === 'product') {
        return `
            <div class="max-w-7xl mx-auto px-4 sm:px-8 pt-24 sm:pt-32 pb-16 space-y-6">
                <div class="flex items-center gap-3">
                    <div class="sk-bone h-8 w-24 rounded-full"></div>
                    <div class="sk-bone-soft h-4 w-44 rounded-full"></div>
                </div>
                <div class="grid grid-cols-3 gap-2.5 sm:gap-4">
                    <div class="sk-bone h-11 sm:h-20 rounded-full sm:rounded-2xl"></div>
                    <div class="sk-bone-soft h-11 sm:h-20 rounded-full sm:rounded-2xl"></div>
                    <div class="sk-bone-soft h-11 sm:h-20 rounded-full sm:rounded-2xl"></div>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-10 items-start pt-1">
                    <div class="lg:col-span-6 space-y-3">
                        <div class="sk-bone aspect-[4/3] w-full rounded-2xl sm:rounded-[2rem]"></div>
                        <div class="grid grid-cols-5 gap-2 sm:gap-3">
                            <div class="sk-bone-soft aspect-square rounded-xl"></div>
                            <div class="sk-bone-soft aspect-square rounded-xl"></div>
                            <div class="sk-bone-soft aspect-square rounded-xl"></div>
                            <div class="sk-bone-soft aspect-square rounded-xl"></div>
                        </div>
                    </div>
                    <div class="lg:col-span-6 space-y-4">
                        <div class="sk-bone-soft h-3.5 w-36 rounded-full"></div>
                        <div class="sk-bone h-9 sm:h-12 w-4/5 rounded-2xl"></div>
                        <div class="sk-bone-soft h-4 w-full rounded-full"></div>
                        <div class="sk-bone-soft h-4 w-3/4 rounded-full"></div>
                        <div class="bg-white/80 rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-5 space-y-3.5">
                            <div class="sk-bone h-6 w-40 rounded-xl"></div>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="sk-bone-soft h-11 rounded-xl"></div>
                                <div class="sk-bone-soft h-11 rounded-xl"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="sk-bone-soft h-11 rounded-xl"></div>
                                <div class="sk-bone-soft h-11 rounded-xl"></div>
                            </div>
                            <div class="sk-bone-soft h-16 rounded-xl"></div>
                            <div class="sk-bone h-12 w-full rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    if (kind === 'catalog') {
        return `
            <div class="max-w-7xl mx-auto px-4 sm:px-8 pt-24 sm:pt-36 pb-16 space-y-7">
                <div class="space-y-3 max-w-2xl">
                    <div class="sk-bone-soft h-3.5 w-36 rounded-full"></div>
                    <div class="sk-bone h-9 sm:h-12 w-3/4 rounded-2xl"></div>
                    <div class="sk-bone-soft h-4 w-5/6 rounded-full"></div>
                </div>
                <div class="sk-bone-soft h-12 w-full max-w-xl rounded-full"></div>
                <div class="space-y-5">
                    <div class="bg-white/80 rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-5">
                        <div class="lg:col-span-5 sk-bone aspect-[16/10] sm:aspect-[4/3] rounded-2xl"></div>
                        <div class="lg:col-span-7 space-y-3.5 py-1">
                            <div class="sk-bone-soft h-3.5 w-32 rounded-full"></div>
                            <div class="sk-bone h-8 w-2/3 rounded-xl"></div>
                            <div class="sk-bone-soft h-4 w-full rounded-full"></div>
                            <div class="sk-bone-soft h-4 w-4/5 rounded-full"></div>
                            <div class="flex gap-2 pt-1">
                                <div class="sk-bone h-9 w-20 rounded-xl"></div>
                                <div class="sk-bone-soft h-9 w-20 rounded-xl"></div>
                                <div class="sk-bone-soft h-9 w-20 rounded-xl"></div>
                            </div>
                            <div class="sk-bone h-11 w-48 rounded-full mt-2"></div>
                        </div>
                    </div>
                    <div class="bg-white/80 rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-5">
                        <div class="lg:col-span-5 sk-bone aspect-[16/10] sm:aspect-[4/3] rounded-2xl"></div>
                        <div class="lg:col-span-7 space-y-3.5 py-1">
                            <div class="sk-bone-soft h-3.5 w-28 rounded-full"></div>
                            <div class="sk-bone h-8 w-3/5 rounded-xl"></div>
                            <div class="sk-bone-soft h-4 w-full rounded-full"></div>
                            <div class="sk-bone h-11 w-44 rounded-full mt-2"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    if (kind === 'reviews') {
        return `
            <div class="max-w-7xl mx-auto px-4 sm:px-8 pt-24 sm:pt-36 pb-16 space-y-7">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-3 max-w-xl">
                        <div class="sk-bone-soft h-3.5 w-32 rounded-full"></div>
                        <div class="sk-bone h-9 sm:h-12 w-72 sm:w-96 rounded-2xl"></div>
                        <div class="sk-bone-soft h-4 w-64 sm:w-80 rounded-full"></div>
                    </div>
                    <div class="sk-bone h-14 w-52 rounded-2xl"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    ${[0, 1, 2].map(() => `
                        <div class="bg-white/80 rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-5 space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="sk-bone h-4 w-24 rounded-full"></div>
                                <div class="sk-bone-soft h-5 w-20 rounded-full"></div>
                            </div>
                            <div class="space-y-2">
                                <div class="sk-bone-soft h-3.5 w-full rounded-full"></div>
                                <div class="sk-bone-soft h-3.5 w-11/12 rounded-full"></div>
                                <div class="sk-bone-soft h-3.5 w-3/4 rounded-full"></div>
                            </div>
                            <div class="flex items-center gap-3 pt-2 border-t border-[#ECE5D8]">
                                <div class="sk-bone w-9 h-9 rounded-full shrink-0"></div>
                                <div class="space-y-1.5 flex-1">
                                    <div class="sk-bone h-3.5 w-28 rounded-full"></div>
                                    <div class="sk-bone-soft h-3 w-36 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
    }

    if (kind === 'contact') {
        return `
            <div class="max-w-7xl mx-auto px-4 sm:px-8 pt-24 sm:pt-36 pb-16 space-y-7">
                <div class="space-y-3 max-w-2xl">
                    <div class="sk-bone-soft h-3.5 w-40 rounded-full"></div>
                    <div class="sk-bone h-9 sm:h-12 w-72 sm:w-96 rounded-2xl"></div>
                    <div class="sk-bone-soft h-4 w-5/6 rounded-full"></div>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <div class="lg:col-span-7 bg-white/80 rounded-2xl sm:rounded-[2rem] border border-[#E0D8C8] p-5 sm:p-8 space-y-4">
                        <div class="sk-bone h-7 w-64 rounded-xl"></div>
                        <div class="sk-bone-soft h-11 w-full rounded-2xl"></div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="sk-bone-soft h-11 rounded-xl"></div>
                            <div class="sk-bone-soft h-11 rounded-xl"></div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="sk-bone-soft h-11 rounded-xl"></div>
                            <div class="sk-bone-soft h-11 rounded-xl"></div>
                        </div>
                        <div class="sk-bone-soft h-20 rounded-xl"></div>
                        <div class="sk-bone h-12 w-full rounded-full"></div>
                    </div>
                    <div class="lg:col-span-5 space-y-4">
                        <div class="bg-white/80 rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-5 h-28 sk-bone-soft"></div>
                        <div class="bg-white/80 rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-5 h-28 sk-bone-soft"></div>
                        <div class="bg-white/80 rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-5 h-28 sk-bone-soft"></div>
                    </div>
                </div>
            </div>
        `;
    }

    if (kind === 'tracking') {
        return `
            <div class="max-w-5xl mx-auto px-4 sm:px-8 pt-24 sm:pt-36 pb-16 space-y-6">
                <div class="sk-bone h-8 w-44 rounded-full"></div>
                <div class="space-y-3 max-w-xl">
                    <div class="sk-bone h-9 sm:h-12 w-3/4 rounded-2xl"></div>
                    <div class="sk-bone-soft h-4 w-full rounded-full"></div>
                </div>
                <div class="sk-bone-soft h-13 w-full max-w-2xl rounded-full"></div>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 pt-2">
                    <div class="lg:col-span-7 sk-bone h-[290px] sm:h-[380px] rounded-2xl sm:rounded-3xl"></div>
                    <div class="lg:col-span-5 bg-white/80 rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-5 space-y-4">
                        <div class="sk-bone h-6 w-40 rounded-xl"></div>
                        <div class="sk-bone-soft h-14 w-full rounded-xl"></div>
                        <div class="sk-bone-soft h-14 w-full rounded-xl"></div>
                        <div class="sk-bone-soft h-14 w-full rounded-xl"></div>
                    </div>
                </div>
            </div>
        `;
    }

    // Default: Home skeleton
    return `
        <div class="max-w-7xl mx-auto px-4 sm:px-8 pt-28 sm:pt-36 pb-16 space-y-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <div class="sk-bone-soft h-7 w-48 rounded-full"></div>
                    <div class="sk-bone h-11 sm:h-16 w-11/12 rounded-2xl"></div>
                    <div class="sk-bone h-11 sm:h-16 w-3/4 rounded-2xl"></div>
                    <div class="space-y-2 pt-1 max-w-xl">
                        <div class="sk-bone-soft h-4 w-full rounded-full"></div>
                        <div class="sk-bone-soft h-4 w-4/5 rounded-full"></div>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <div class="sk-bone h-12 w-36 sm:w-44 rounded-full"></div>
                        <div class="sk-bone-soft h-12 w-32 sm:w-40 rounded-full"></div>
                    </div>
                </div>
                <div class="hidden md:flex lg:col-span-5 justify-center">
                    <div class="sk-bone w-full max-w-[400px] aspect-[4/3] rounded-[2rem]"></div>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                ${[0, 1, 2].map((i) => `
                    <div class="bg-white/80 rounded-2xl sm:rounded-3xl border border-[#E0D8C8] overflow-hidden ${i === 2 ? 'hidden lg:block' : ''} ${i === 1 ? 'hidden sm:block' : ''}">
                        <div class="sk-bone aspect-[16/10] w-full"></div>
                        <div class="p-4 sm:p-5 space-y-3">
                            <div class="sk-bone-soft h-3 w-28 rounded-full"></div>
                            <div class="sk-bone h-6 w-3/4 rounded-xl"></div>
                            <div class="sk-bone-soft h-3.5 w-full rounded-full"></div>
                            <div class="sk-bone h-9 w-full rounded-full mt-2"></div>
                        </div>
                    </div>
                `).join('')}
            </div>
        </div>
    `;
}

/**
 * Page-level shimmer skeleton overlay that ONLY activates if navigation lags beyond delayMs.
 */
export function createPageSkeletonController() {
    let overlayEl = document.getElementById('siteSkeletonOverlay');
    let delayTimer = null;
    let hideTimer = null;
    let shownAt = 0;
    let isVisible = false;
    let activeKey = null;

    const ensureOverlay = () => {
        if (!overlayEl) {
            overlayEl = document.createElement('div');
            overlayEl.id = 'siteSkeletonOverlay';
            overlayEl.className = 'sk-overlay';
            overlayEl.setAttribute('aria-hidden', 'true');
            document.body.appendChild(overlayEl);
        }
        return overlayEl;
    };

    const showFor = (targetUrl, { delayMs = 150 } = {}) => {
        window.clearTimeout(delayTimer);
        window.clearTimeout(hideTimer);

        const nextKey = resolveSkeletonTemplateKey(targetUrl);
        delayTimer = window.setTimeout(() => {
            const el = ensureOverlay();
            if (activeKey !== nextKey || !el.innerHTML) {
                el.innerHTML = buildSkeletonMarkup(nextKey);
                activeKey = nextKey;
            }
            // Force style commit before triggering smooth fade-in
            void el.offsetWidth;
            el.classList.add('is-visible');
            isVisible = true;
            shownAt = performance.now();
        }, delayMs);
    };

    /**
     * Smoothly fades out the skeleton (if it was shown) and invokes onRevealed right as it clears,
     * so default entrance animations (.reveal, counters, etc.) play cleanly in view.
     */
    const hide = (onRevealed = null) => {
        window.clearTimeout(delayTimer);
        delayTimer = null;

        if (!isVisible) {
            if (typeof onRevealed === 'function') onRevealed();
            return;
        }

        const minShowMs = 170;
        const elapsed = performance.now() - shownAt;
        const waitMs = Math.max(0, minShowMs - elapsed);

        window.clearTimeout(hideTimer);
        hideTimer = window.setTimeout(() => {
            if (overlayEl) {
                overlayEl.classList.remove('is-visible');
            }
            isVisible = false;
            if (typeof onRevealed === 'function') {
                requestAnimationFrame(() => onRevealed());
            }
        }, waitMs);
    };

    const resetImmediate = () => {
        window.clearTimeout(delayTimer);
        window.clearTimeout(hideTimer);
        delayTimer = null;
        hideTimer = null;
        isVisible = false;
        if (overlayEl) {
            overlayEl.classList.remove('is-visible');
        }
    };

    // Guard against bfcache keeping overlay visible when pressing Back
    window.addEventListener('pageshow', resetImmediate);

    // Also provide lag-only shimmer skeleton for standard (non-SPA) internal link clicks
    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const link = e.target?.closest?.('a[href]');
        if (!link) return;
        if (link.hasAttribute('download') || link.target === '_blank' || link.hasAttribute('data-no-skeleton')) return;
        if (link.hasAttribute('data-mobile-nav-link') || link.hasAttribute('data-spa-link')) return;

        const rawHref = link.getAttribute('href') || '';
        if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:') || rawHref.startsWith('javascript:')) return;

        try {
            if (document.getElementById('adminSidebar')) return;
            const dest = new URL(link.href, window.location.origin);
            const cur = new URL(window.location.href);
            if (dest.origin !== window.location.origin) return;
            if (/(^|\/)(admin([/-]|\.html|$)|asisten-ai(\.html|\/|$))/i.test(dest.pathname)) return;
            if (dest.pathname === cur.pathname && dest.search === cur.search) return;

            showFor(dest.href, { delayMs: 210 });
        } catch {
            // ignore invalid URL
        }
    });

    return {
        showFor,
        hide,
        resetImmediate,
        isShown: () => isVisible,
    };
}

/**
 * Lag-only image shimmer fade veil:
 * - Zero overhead for cached/fast images (< 90ms).
 * - Preserves default card/image classes and hover/reveal animations cleanly.
 */
export function initSlowImageSkeletons(scope = document, signal = null) {
    const imgs = scope.querySelectorAll('img');
    imgs.forEach((img) => {
        if (img.dataset.skBound === '1') return;
        if (img.complete && img.naturalWidth > 0) return;

        // Skip logos, transparent cutout team portraits, decorative background textures, lightbox empty img, and SVGs
        const src = img.getAttribute('src') || '';
        const cls = typeof img.className === 'string' ? img.className : '';
        if (!src || src.endsWith('.svg') || src.includes('logo-pt')) return;
        if (img.classList.contains('team-cutout-img') || img.id === 'lightboxImg') return;
        if (img.getAttribute('aria-hidden') === 'true' || img.getAttribute('alt') === '' || /\b(pointer-events-none|opacity-(?:10|15|20|25|30))\b/.test(cls)) return;

        const host = img.parentElement;
        if (!host) return;
        const hostStyle = window.getComputedStyle(host);
        if (hostStyle.overflow !== 'hidden' && !host.classList.contains('overflow-hidden')) return;

        img.dataset.skBound = '1';
        let veil = null;
        let finished = false;

        const cleanup = () => {
            if (finished) return;
            finished = true;
            window.clearTimeout(graceTimer);

            if (img.classList.contains('sk-img-waiting')) {
                img.classList.add('sk-img-fadein');
                requestAnimationFrame(() => {
                    img.classList.remove('sk-img-waiting');
                });
                window.setTimeout(() => {
                    img.classList.remove('sk-img-fadein');
                }, 400);
            }

            if (veil) {
                veil.classList.add('is-fading');
                const v = veil;
                veil = null;
                window.setTimeout(() => {
                    v.remove();
                }, 380);
            }
        };

        // Only mount shimmer veil if the image is still loading after 90ms (lag/slow network)
        const graceTimer = window.setTimeout(() => {
            if (finished || (img.complete && img.naturalWidth > 0)) {
                cleanup();
                return;
            }
            if (hostStyle.position === 'static') {
                host.classList.add('sk-img-host');
            }
            img.classList.add('sk-img-waiting');
            veil = document.createElement('span');
            veil.className = 'sk-img-veil sk-bone is-active';
            veil.setAttribute('aria-hidden', 'true');
            host.appendChild(veil);
        }, 90);

        const listenerOpts = signal ? { once: true, signal } : { once: true };
        img.addEventListener('load', cleanup, listenerOpts);
        img.addEventListener('error', cleanup, listenerOpts);

        // Safety fallback so an image never stays hidden if browser stalls
        const safetyTimer = window.setTimeout(cleanup, 6000);
        signal?.addEventListener('abort', () => {
            window.clearTimeout(graceTimer);
            window.clearTimeout(safetyTimer);
            if (veil) veil.remove();
            img.classList.remove('sk-img-waiting', 'sk-img-fadein');
        }, { once: true });
    });

    // Also add subtle lag-only shimmer veil on Leaflet map container until first tiles render
    const mapEl = scope.querySelector('#orderTrackingMap, #staticOrderMap');
    if (mapEl && mapEl.dataset.skMapBound !== '1') {
        mapEl.dataset.skMapBound = '1';
        let mapVeil = null;
        let mapDone = false;

        const finishMap = () => {
            if (mapDone) return;
            mapDone = true;
            window.clearTimeout(mapGrace);
            window.clearTimeout(mapMax);
            obs?.disconnect();
            if (mapVeil) {
                mapVeil.classList.add('is-fading');
                const v = mapVeil;
                mapVeil = null;
                window.setTimeout(() => v.remove(), 380);
            }
        };

        const hasLoadedTile = () => Boolean(mapEl.querySelector('.leaflet-tile-loaded'));

        const mapGrace = window.setTimeout(() => {
            if (mapDone || hasLoadedTile()) {
                finishMap();
                return;
            }
            mapEl.classList.add('sk-img-host');
            mapVeil = document.createElement('span');
            mapVeil.className = 'sk-img-veil sk-bone is-active';
            mapVeil.style.zIndex = '450';
            mapVeil.setAttribute('aria-hidden', 'true');
            mapEl.appendChild(mapVeil);
        }, 140);

        const obs = 'MutationObserver' in window
            ? new MutationObserver(() => {
                if (hasLoadedTile()) finishMap();
            })
            : null;
        obs?.observe(mapEl, { childList: true, subtree: true, attributes: true, attributeFilter: ['class'] });

        const mapMax = window.setTimeout(finishMap, 3500);
        signal?.addEventListener('abort', () => {
            window.clearTimeout(mapGrace);
            window.clearTimeout(mapMax);
            obs?.disconnect();
            if (mapVeil) mapVeil.remove();
        }, { once: true });
    }
}
