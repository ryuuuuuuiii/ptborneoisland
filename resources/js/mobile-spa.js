const CACHE_TTL_MS = 300_000;

function normalizePath(urlObj) {
    const p = urlObj.pathname.replace(/\/+$/, '');
    return p === '' ? '/' : p;
}

function resolveNavKey(pathname) {
    const clean = pathname
        .replace(/\/index\.html$/i, '')
        .replace(/\.html$/i, '')
        .replace(/\/+$/, '') || '/';
    if (/(^|\/)(katalog|lacak)$/.test(clean) || /(^|\/)produk([/-]|$)/.test(clean)) return 'catalog';
    if (/(^|\/)ulasan$/.test(clean)) return 'reviews';
    if (/(^|\/)kontak$/.test(clean)) return 'contact';
    return 'home';
}

export function initMobileBottomNavSpa({ onPageMount, initialAbort = null, pageSkeleton = null } = {}) {
    const bottomNav = document.querySelector('.mobile-bottom-nav');
    const mainEl = document.getElementById('siteMain');
    const scriptsHost = document.getElementById('sitePageScripts');

    if (!bottomNav || !mainEl || !scriptsHost || !('fetch' in window) || !window.history?.pushState) {
        return;
    }

    const navLinks = Array.from(bottomNav.querySelectorAll('a[data-mobile-nav-link]'));
    if (navLinks.length === 0) return;

    const pageCache = new Map();
    const inflight = new Map();
    let activeAbort = initialAbort;
    let activeIntervals = [];
    let currentNavToken = 0;

    // Seed initial history state so browser Back works smoothly to the starting page
    if (!window.history.state?.mobileSpa) {
        window.history.replaceState(
            { mobileSpa: true, url: window.location.href },
            '',
            window.location.href
        );
    }

    const cleanupPreviousPage = () => {
        if (activeAbort) {
            activeAbort.abort();
            activeAbort = null;
        }
        activeIntervals.forEach((id) => window.clearInterval(id));
        activeIntervals = [];

        // Ensure body scroll lock & global video modal are reset on tab change
        document.body.style.overflow = '';
        const videoModal = document.getElementById('globalVideoModal');
        const videoContainer = document.getElementById('globalVideoContainer');
        if (videoModal && !videoModal.classList.contains('hidden')) {
            videoModal.classList.add('hidden');
            if (videoContainer) videoContainer.innerHTML = '';
        }
    };

    const setActiveNavUI = (targetUrl) => {
        let key = null;
        try {
            key = resolveNavKey(new URL(targetUrl, window.location.origin).pathname);
        } catch {
            key = null;
        }

        navLinks.forEach((link) => {
            const isActive = link.dataset.navKey === key;
            link.classList.toggle('text-[#1A3524]', isActive);
            link.classList.toggle('font-bold', isActive);
            link.classList.toggle('text-[#5B6B60]', !isActive);
            link.classList.toggle('font-medium', !isActive);

            const pill = link.querySelector('[data-nav-icon]');
            if (pill) {
                pill.classList.toggle('bg-[#1A3524]', isActive);
                pill.classList.toggle('text-[#DFC89F]', isActive);
            }
        });

        // Also keep desktop nav active underline in sync if resized
        document.querySelectorAll('#siteNav .nav-link').forEach((el) => {
            const href = el.getAttribute('href');
            if (!href) return;
            try {
                const linkKey = resolveNavKey(new URL(href, window.location.origin).pathname);
                el.classList.toggle('is-active', Boolean(key && linkKey === key));
            } catch {
                // ignore
            }
        });
    };

    const fetchPageHtml = (url, { bypassCache = false } = {}) => {
        const cacheKey = url;
        if (!bypassCache && pageCache.has(cacheKey)) {
            const cached = pageCache.get(cacheKey);
            if (Date.now() - cached.ts < CACHE_TTL_MS) {
                return Promise.resolve(cached.html);
            }
            pageCache.delete(cacheKey);
        }

        if (inflight.has(cacheKey)) {
            return inflight.get(cacheKey);
        }

        const promise = fetch(url, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-Mobile-SPA': '1',
                'Accept': 'text/html',
            },
        })
            .then(async (res) => {
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                const ct = res.headers.get('content-type') || '';
                if (!ct.includes('text/html')) throw new Error('Non-HTML response');
                // If server redirected away (e.g. login/external), fall back cleanly
                const finalUrl = new URL(res.url, window.location.origin);
                if (finalUrl.origin !== window.location.origin) {
                    throw new Error('Cross-origin redirect');
                }
                const html = await res.text();
                pageCache.set(cacheKey, { html, ts: Date.now() });
                return html;
            })
            .finally(() => {
                inflight.delete(cacheKey);
            });

        inflight.set(cacheKey, promise);
        return promise;
    };

    const executePageScripts = (scriptNodes, controller) => {
        const signal = controller.signal;
        const origDocAdd = document.addEventListener.bind(document);
        const origWinAdd = window.addEventListener.bind(window);
        const origSetInterval = window.setInterval.bind(window);
        const queuedReadyCallbacks = [];

        const mergeSignal = (options) => {
            if (typeof options === 'boolean') {
                return { capture: options, signal };
            }
            if (options && typeof options === 'object') {
                return { ...options, signal };
            }
            return { signal };
        };

        document.addEventListener = (type, listener, options) => {
            if (type === 'DOMContentLoaded' && typeof listener === 'function') {
                queuedReadyCallbacks.push(listener);
                return;
            }
            return origDocAdd(type, listener, mergeSignal(options));
        };

        window.addEventListener = (type, listener, options) => {
            return origWinAdd(type, listener, mergeSignal(options));
        };

        window.setInterval = (...args) => {
            const id = origSetInterval(...args);
            activeIntervals.push(id);
            return id;
        };

        try {
            scriptsHost.innerHTML = '';
            scriptNodes.forEach((oldScript) => {
                if (oldScript.src) return; // Global bundles already loaded
                const code = oldScript.textContent || '';
                if (!code.trim()) return;
                // Execute inside isolated scope so const/let never collide across swaps
                const runner = new Function(code);
                runner();
            });

            // Invoke captured DOMContentLoaded handlers while shims are still active
            while (queuedReadyCallbacks.length > 0) {
                const cb = queuedReadyCallbacks.shift();
                try {
                    cb(new Event('DOMContentLoaded'));
                } catch (err) {
                    console.error('[MobileSPA] Page script callback error:', err);
                }
            }
        } catch (err) {
            console.error('[MobileSPA] Page script execution error:', err);
        } finally {
            document.addEventListener = origDocAdd;
            window.addEventListener = origWinAdd;
            window.setInterval = origSetInterval;
        }
    };

    const navigateTo = async (rawUrl, { pushHistory = true, bypassCache = false } = {}) => {
        const target = new URL(rawUrl, window.location.origin);
        const current = new URL(window.location.href);

        // Tapping the already-open tab smoothly scrolls to top instead of reloading
        if (
            pushHistory &&
            normalizePath(target) === normalizePath(current) &&
            target.search === current.search &&
            !target.hash
        ) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }

        const token = ++currentNavToken;
        setActiveNavUI(target.href);
        mainEl.classList.add('is-swapping');
        pageSkeleton?.showFor(target.href, { delayMs: 140 });

        try {
            const html = await fetchPageHtml(target.href, { bypassCache });
            if (token !== currentNavToken) return; // Superseded by a newer tap

            const parsed = new DOMParser().parseFromString(html, 'text/html');
            const nextMain = parsed.getElementById('siteMain');
            if (!nextMain) {
                pageSkeleton?.resetImmediate();
                window.location.href = target.href;
                return;
            }

            // Tear down old page timers & document/window listeners
            cleanupPreviousPage();
            activeAbort = new AbortController();

            // Update page metadata & CSRF token
            if (parsed.title) {
                document.title = parsed.title;
            }
            const nextCsrf = parsed.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (nextCsrf) {
                document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', nextCsrf);
            }

            // Preserve horizontal scroll position of product pill strip across SPA swaps so it glides smoothly
            const prevSwitchStrip = document.getElementById('productSwitchStrip');
            if (prevSwitchStrip) {
                window.__prevProductSwitchScrollLeft = prevSwitchStrip.scrollLeft;
            }

            // Update URL before swapping innerHTML so relative assets always resolve cleanly
            if (pushHistory) {
                window.history.pushState({ mobileSpa: true, url: target.href }, '', target.href);
            }

            // Swap main content
            mainEl.innerHTML = nextMain.innerHTML;

            // Scroll to top or hash target
            if (target.hash) {
                const hashEl = document.getElementById(target.hash.slice(1));
                if (hashEl) {
                    hashEl.scrollIntoView({ behavior: 'instant' });
                } else {
                    window.scrollTo({ top: 0, behavior: 'instant' });
                }
            } else {
                window.scrollTo({ top: 0, behavior: 'instant' });
            }

            // Extract page-specific @push('scripts') before fading out skeleton
            const nextScriptsWrap = parsed.getElementById('sitePageScripts');
            const scriptNodes = nextScriptsWrap ? Array.from(nextScriptsWrap.querySelectorAll('script')) : [];

            const finishMount = () => {
                if (token !== currentNavToken) return;

                // Re-initialize global interactive UI for new content so default entrance animations (.reveal, counters) play cleanly
                if (typeof onPageMount === 'function') {
                    onPageMount(mainEl, activeAbort.signal);
                }

                // Execute page-specific @push('scripts') safely
                executePageScripts(scriptNodes, activeAbort);

                requestAnimationFrame(() => {
                    if (token !== currentNavToken) return;
                    mainEl.classList.remove('is-swapping');
                });

                scheduleMainPrefetch();
            };

            if (pageSkeleton) {
                pageSkeleton.hide(finishMount);
            } else {
                finishMount();
            }
        } catch {
            if (token !== currentNavToken) return;
            pageSkeleton?.resetImmediate();
            mainEl.classList.remove('is-swapping');
            window.location.href = target.href;
        }
    };

    // Intercept bottom nav taps for zero-refresh transitions
    navLinks.forEach((link) => {
        link.addEventListener('click', (e) => {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                return;
            }
            e.preventDefault();
            navigateTo(link.href, { pushHistory: true });
        });

        // Warm cache on touchstart for instant swap
        link.addEventListener(
            'touchstart',
            () => {
                const href = link.href;
                if (href && href !== window.location.href) {
                    fetchPageHtml(href).catch(() => {});
                }
            },
            { passive: true }
        );
    });

    // Intercept in-page [data-spa-link] clicks (e.g. product detail switcher & back button) on mobile & desktop
    mainEl.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
            return;
        }
        const link = e.target?.closest?.('a[data-spa-link]');
        if (!link || !link.href) return;
        try {
            const dest = new URL(link.href, window.location.origin);
            if (dest.origin !== window.location.origin) return;
        } catch {
            return;
        }
        e.preventDefault();
        navigateTo(link.href, { pushHistory: true });
    });

    const warmSpaAnchor = (e) => {
        const link = e.target?.closest?.('a[data-spa-link]');
        if (!link || !link.href) return;
        try {
            const dest = new URL(link.href, window.location.origin);
            const cur = new URL(window.location.href);
            if (dest.origin !== window.location.origin) return;
            if (normalizePath(dest) === normalizePath(cur) && dest.search === cur.search) return;
            fetchPageHtml(dest.href).catch(() => {});
        } catch {
            // ignore
        }
    };

    mainEl.addEventListener('pointerenter', warmSpaAnchor, { capture: true, passive: true });
    mainEl.addEventListener('touchstart', warmSpaAnchor, { capture: true, passive: true });

    // Support browser/phone Back & Forward gestures without full refresh
    window.addEventListener('popstate', (e) => {
        if (e.state?.mobileSpa) {
            navigateTo(window.location.href, { pushHistory: false });
        } else {
            window.location.reload();
        }
    });

    // Clear cache if user submits a form so fresh state (reviews/inquiries) always loads
    document.addEventListener('submit', () => {
        pageCache.clear();
    });

    const canBackgroundPrefetch = () => {
        const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
        if (conn?.saveData) return false;
        if (conn?.effectiveType && /^(slow-2g|2g)$/i.test(conn.effectiveType)) return false;
        return true;
    };

    const enqueueStaggeredPrefetch = (urls, intervalMs = 650) => {
        if (!canBackgroundPrefetch() || urls.length === 0) return;
        let idx = 0;
        const step = () => {
            if (idx >= urls.length) return;
            const url = urls[idx++];
            fetchPageHtml(url).catch(() => {});
            if (idx < urls.length) {
                window.setTimeout(step, intervalMs);
            }
        };
        step();
    };

    const prefetchMainLinks = () => {
        if (!canBackgroundPrefetch()) return;
        const currentUrl = new URL(window.location.href);
        const urls = [];
        mainEl.querySelectorAll('a[data-spa-prefetch]').forEach((link) => {
            try {
                const u = new URL(link.href, window.location.origin);
                if (u.origin === window.location.origin && normalizePath(u) !== normalizePath(currentUrl)) {
                    urls.push(u.href);
                }
            } catch {
                // ignore
            }
        });
        enqueueStaggeredPrefetch(Array.from(new Set(urls)), 650);
    };

    const scheduleMainPrefetch = () => {
        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(prefetchMainLinks, { timeout: 2200 });
        } else {
            window.setTimeout(prefetchMainLinks, 900);
        }
    };

    // Quietly prefetch sibling bottom-nav tabs on mobile (staggered so serverless & DB aren't hammered at once)
    const schedulePrefetch = () => {
        if (!canBackgroundPrefetch()) return;
        prefetchMainLinks();
        if (window.innerWidth >= 1024) return;
        const currentUrl = new URL(window.location.href);
        const urls = [];
        navLinks.forEach((link) => {
            try {
                const u = new URL(link.href, window.location.origin);
                if (normalizePath(u) !== normalizePath(currentUrl)) {
                    urls.push(u.href);
                }
            } catch {
                // ignore
            }
        });
        enqueueStaggeredPrefetch(Array.from(new Set(urls)), 850);
    };

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(schedulePrefetch, { timeout: 3000 });
    } else {
        window.setTimeout(schedulePrefetch, 1800);
    }
}
