/* United Travels — interactions and motion. No dependencies. */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    /* ---------- Preloader ---------- */
    function hidePreloader() {
        var pre = $('.ut-preloader');
        if (pre) { pre.classList.add('is-done'); }
        document.documentElement.classList.add('is-ready');
        document.body.classList.add('is-ready');
        if (window.utStartWhatsAppIntro) { window.utStartWhatsAppIntro(); }
    }
    // Reveal the page as soon as the HTML is ready — images keep loading
    // behind skeletons instead of holding the whole page behind the preloader.
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { setTimeout(hidePreloader, 60); });
    } else {
        setTimeout(hidePreloader, 60);
    }

    /* ---------- Lazy loading & skeletons (IntersectionObserver) ---------- */
    // Background images: <div data-bg="url"> is filled in when it nears the viewport.
    // Images inside .ut-skel show a shimmer until they finish loading.
    function loadBackground(el) {
        var src = el.getAttribute('data-bg');
        if (!src || el.__utLoading) { return; }
        el.__utLoading = true;
        var img = new Image();
        img.decoding = 'async';
        img.onload = img.onerror = function () {
            el.style.backgroundImage = 'url("' + src + '")';
            el.removeAttribute('data-bg');
            el.removeAttribute('data-bg-defer');
        };
        img.src = src;
    }

    var lazyBackgrounds = $$('[data-bg]:not([data-bg-defer])');
    if ('IntersectionObserver' in window) {
        var bgObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    loadBackground(entry.target);
                    bgObserver.unobserve(entry.target);
                }
            });
        }, { rootMargin: '400px 0px' });
        lazyBackgrounds.forEach(function (el) { bgObserver.observe(el); });
    } else {
        lazyBackgrounds.forEach(loadBackground);
    }

    // Deferred backgrounds (later hero slides) load once everything else is done.
    function loadDeferredBackgrounds() { $$('[data-bg-defer]').forEach(loadBackground); }
    if (document.readyState === 'complete') { setTimeout(loadDeferredBackgrounds, 300); }
    else { window.addEventListener('load', function () { setTimeout(loadDeferredBackgrounds, 300); }); }

    // Skeleton wrappers: mark loaded when the image or iframe inside has loaded.
    $$('.ut-skel').forEach(function (wrap) {
        var media = wrap.querySelector('img, iframe');
        var done = function () { wrap.classList.add('is-loaded'); };
        if (!media) { done(); return; }
        if (media.tagName === 'IMG' && media.complete && media.naturalWidth) { done(); return; }
        media.addEventListener('load', done);
        media.addEventListener('error', done);
    });

    /* ---------- Header state, scroll progress, back-to-top ---------- */
    var header = $('.ut-header');
    var progress = $('.ut-progress');
    var toTop = $('.ut-float__btn--top');
    var ticking = false;

    /* Smooth sticky header.
       - stickAt: scrolled a little past the header → it becomes fixed and slides in (compact).
       - releaseAt: back at the header's own position → it returns to the flow seamlessly.
       The spacer holds the header's height so content never jumps. */
    var spacer = null;
    var headerTop = 0;
    var headerHeight = 0;
    var isSticky = false;
    function measureHeader() {
        if (!header || isSticky) { return; }
        headerTop = header.getBoundingClientRect().top + window.scrollY;
        headerHeight = header.offsetHeight;
    }
    if (header) {
        spacer = document.createElement('div');
        spacer.className = 'ut-header-spacer';
        spacer.setAttribute('aria-hidden', 'true');
        header.parentNode.insertBefore(spacer, header.nextSibling);
        measureHeader();
        window.addEventListener('resize', measureHeader);
    }
    function updateHeader(y) {
        var stickAt = headerTop + headerHeight + 120;
        if (!isSticky && y > stickAt) {
            isSticky = true;
            spacer.style.height = headerHeight + 'px';
            spacer.classList.add('is-active');
            header.classList.add('is-sticky');
        } else if (isSticky && y <= headerTop) {
            isSticky = false;
            header.classList.remove('is-sticky');
            spacer.classList.remove('is-active');
        }
    }

    function onScroll() {
        var y = window.scrollY;
        var max = document.documentElement.scrollHeight - window.innerHeight;
        if (header) { updateHeader(y); }
        if (progress) { progress.style.transform = 'scaleX(' + (max > 0 ? y / max : 0) + ')'; }
        if (toTop) { toTop.classList.toggle('is-visible', y > 600); }
        ticking = false;
    }
    window.addEventListener('scroll', function () {
        if (!ticking) { window.requestAnimationFrame(onScroll); ticking = true; }
    }, { passive: true });
    onScroll();
    // Browsers may restore the previous scroll position (reload, back button, #anchor) after this runs.
    window.addEventListener('load', function () { measureHeader(); onScroll(); });

    /* WhatsApp: show the "Chat on WhatsApp" bubble on arrival, then hide it.
       Hovering still shows it afterwards. */
    var waBtn = $('.ut-float__btn--wa');
    var waIntroStarted = false;
    window.utStartWhatsAppIntro = function () {
        if (!waBtn || waIntroStarted) { return; }
        waIntroStarted = true;
        // Starts once the preloader has faded out, so the bubble is not hidden under it.
        setTimeout(function () { waBtn.classList.add('is-intro'); }, 900);
        setTimeout(function () { waBtn.classList.remove('is-intro'); }, 7900);
    };

    if (toTop) {
        toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }); });
    }

    /* ---------- Mobile drawer ---------- */
    var drawer = $('.ut-drawer');
    if (drawer) {
        var openBtn = $('.ut-burger');
        var setDrawer = function (open) {
            drawer.classList.toggle('is-open', open);
            document.body.style.overflow = open ? 'hidden' : '';
            if (openBtn) { openBtn.setAttribute('aria-expanded', open ? 'true' : 'false'); }
            if (open) { var c = $('.ut-drawer__close', drawer); if (c) { c.focus(); } }
        };
        if (openBtn) { openBtn.addEventListener('click', function () { setDrawer(true); }); }
        $$('.ut-drawer__close, .ut-drawer__overlay', drawer).forEach(function (el) {
            el.addEventListener('click', function () { setDrawer(false); });
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { setDrawer(false); } });
        $$('.ut-drawer__nav button', drawer).forEach(function (btn) {
            btn.addEventListener('click', function () {
                var li = btn.parentElement;
                var open = !li.classList.contains('is-open');
                li.classList.toggle('is-open', open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        });
    }

    /* ---------- Hero slideshow ---------- */
    var slides = $$('.ut-hero__slide');
    var dots = $$('.ut-hero__dots button');
    if (slides.length > 1) {
        var current = 0;
        var timer = null;
        var show = function (i) {
            slides[current].classList.remove('is-active');
            if (dots[current]) { dots[current].classList.remove('is-active'); }
            current = (i + slides.length) % slides.length;
            slides[current].classList.add('is-active');
            if (dots[current]) { dots[current].classList.add('is-active'); }
        };
        var start = function () {
            if (reduceMotion) { return; }
            clearInterval(timer);
            timer = setInterval(function () { show(current + 1); }, 7000);
        };
        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () { show(i); start(); });
        });
        start();
    }

    /* ---------- Word-by-word headline reveal ---------- */
    $$('[data-ut-words]').forEach(function (el) {
        var i = 0;
        var walk = function (node) {
            Array.prototype.slice.call(node.childNodes).forEach(function (child) {
                if (child.nodeType === 3) {
                    var frag = document.createDocumentFragment();
                    child.textContent.split(/(\s+)/).forEach(function (part) {
                        if (!part) { return; }
                        if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
                        var outer = document.createElement('span');
                        outer.className = 'ut-word';
                        var inner = document.createElement('span');
                        inner.style.setProperty('--i', i++);
                        inner.textContent = part;
                        outer.appendChild(inner);
                        frag.appendChild(outer);
                    });
                    node.replaceChild(frag, child);
                } else if (child.nodeType === 1) {
                    walk(child);
                }
            });
        };
        walk(el);
        el.setAttribute('aria-label', el.textContent.replace(/\s+/g, ' ').trim());
    });

    /* ---------- In-view observer (words, process line) ---------- */
    var inViewTargets = $$('[data-ut-words], .ut-process');
    if ('IntersectionObserver' in window && !reduceMotion) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add(entry.target.classList.contains('ut-process') ? 'is-visible' : 'is-in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });
        inViewTargets.forEach(function (el) { io.observe(el); });
    } else {
        inViewTargets.forEach(function (el) { el.classList.add('is-in', 'is-visible'); });
    }

    /* ---------- Pointer glow + tilt on destination cards ---------- */
    if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
        $$('.ut-dest, [data-ut-tilt]').forEach(function (card) {
            card.addEventListener('mousemove', function (e) {
                var r = card.getBoundingClientRect();
                var x = (e.clientX - r.left) / r.width;
                var y = (e.clientY - r.top) / r.height;
                card.style.setProperty('--mx', (x * 100) + '%');
                card.style.setProperty('--my', (y * 100) + '%');
                card.style.transform = 'translateY(-10px) perspective(900px) rotateX(' + ((0.5 - y) * 6) + 'deg) rotateY(' + ((x - 0.5) * 8) + 'deg)';
            });
            card.addEventListener('mouseleave', function () { card.style.transform = ''; });
        });

        /* Magnetic primary buttons */
        $$('.ut-btn--primary, .ut-btn--gold').forEach(function (btn) {
            btn.addEventListener('mousemove', function (e) {
                var r = btn.getBoundingClientRect();
                var x = e.clientX - r.left - r.width / 2;
                var y = e.clientY - r.top - r.height / 2;
                btn.style.transform = 'translate(' + x * 0.12 + 'px,' + (y * 0.25 - 3) + 'px)';
            });
            btn.addEventListener('mouseleave', function () { btn.style.transform = ''; });
        });

        /* Gentle parallax on elements with data-ut-parallax="speed" */
        var para = $$('[data-ut-parallax]');
        if (para.length) {
            var onPara = function () {
                var vh = window.innerHeight;
                para.forEach(function (el) {
                    var r = el.getBoundingClientRect();
                    if (r.bottom < 0 || r.top > vh) { return; }
                    var speed = parseFloat(el.getAttribute('data-ut-parallax')) || 0.1;
                    el.style.transform = 'translate3d(0,' + ((r.top + r.height / 2 - vh / 2) * -speed) + 'px,0)';
                });
            };
            window.addEventListener('scroll', function () { window.requestAnimationFrame(onPara); }, { passive: true });
            onPara();
        }
    }

    /* ---------- Region filter for destination cards ---------- */
    $$('[data-ut-filter]').forEach(function (tabs) {
        var grid = $(tabs.getAttribute('data-ut-filter'));
        if (!grid) { return; }
        $$('button', tabs).forEach(function (btn) {
            btn.addEventListener('click', function () {
                var region = btn.getAttribute('data-region');
                $$('button', tabs).forEach(function (b) {
                    b.classList.toggle('is-active', b === btn);
                    b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
                });
                $$('.ut-dest', grid).forEach(function (card) {
                    var match = region === 'all' || card.getAttribute('data-region') === region;
                    card.classList.toggle('is-hidden', !match);
                });
                if (window.AOS) { window.AOS.refresh(); }
            });
        });
    });

    /* ---------- FAQ accordion ---------- */
    $$('.ut-faq__q').forEach(function (q) {
        q.addEventListener('click', function () {
            var item = q.closest('.ut-faq__item');
            var open = !item.classList.contains('is-open');
            item.classList.toggle('is-open', open);
            q.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    /* ---------- Hero finder: jump to the chosen destination ---------- */
    var finder = $('#ut-finder');
    if (finder) {
        finder.addEventListener('submit', function (e) {
            var dest = finder.querySelector('[name="destination"]').value;
            if (dest) {
                e.preventDefault();
                var cat = finder.querySelector('[name="category"]').value;
                window.location.href = dest + (cat ? '?category=' + encodeURIComponent(cat) : '') + '#assessment';
            }
        });
    }

    /* ---------- Prevent double form submission ---------- */
    $$('form[data-ut-form]').forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Sending…';
            }
        });
    });

    /* ---------- Release elements from AOS after their entrance ----------
       AOS keeps its own transition (1s duration + stagger delay, opacity/transform
       only) on every [data-aos] element. That made hover effects on cards lag,
       start late and change in pieces. Once the entrance has finished we remove
       the AOS attributes, so each element's own hover transitions apply again. */
    var AOS_ATTRS = ['data-aos', 'data-aos-delay', 'data-aos-duration', 'data-aos-easing', 'data-aos-offset', 'data-aos-anchor', 'data-aos-anchor-placement', 'data-aos-once'];
    function releaseAos(el) {
        if (el.__utReleasing) { return; }
        el.__utReleasing = true;
        var wait = (parseInt(el.getAttribute('data-aos-delay'), 10) || 0) + (parseInt(el.getAttribute('data-aos-duration'), 10) || 1000) + 80;
        setTimeout(function () {
            AOS_ATTRS.forEach(function (a) { el.removeAttribute(a); });
            el.classList.remove('aos-init', 'aos-animate');
        }, wait);
    }
    if ('MutationObserver' in window) {
        new MutationObserver(function (mutations) {
            mutations.forEach(function (m) {
                var el = m.target;
                if (el.classList && el.classList.contains('aos-animate') && el.hasAttribute('data-aos')) { releaseAos(el); }
            });
        }).observe(document.documentElement, { subtree: true, attributes: true, attributeFilter: ['class'] });
    }

    /* ---------- AOS ---------- */
    if (window.AOS) {
        window.AOS.init({ duration: 1000, easing: 'ease-out-cubic', once: true, offset: 60, disable: reduceMotion });
    }
})();
