(function () {
    'use strict';

    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Mobile navigation drawer */
    var menu = document.querySelector('[data-menu]');
    var openButton = document.querySelector('[data-menu-open]');

    if (menu && openButton) {
        var panel = menu.querySelector('.mobile-nav__panel');
        var closeButton = menu.querySelector('.mobile-nav__close');

        var background = document.querySelectorAll('.site-header, #main, .site-footer, .back-to-top');

        var setMenu = function (open) {
            menu.classList.toggle('is-open', open);
            document.body.classList.toggle('menu-open', open);
            openButton.setAttribute('aria-expanded', String(open));
            // Keep pointer, keyboard and assistive technology out of the page behind the drawer.
            background.forEach(function (el) { el.inert = open; });
            if (open) {
                closeButton.focus();
            } else {
                openButton.focus();
            }
        };

        openButton.addEventListener('click', function (event) {
            event.preventDefault();
            setMenu(true);
        });

        menu.querySelectorAll('[data-menu-close]').forEach(function (el) {
            el.addEventListener('click', function (event) {
                event.preventDefault();
                setMenu(false);
            });
        });

        // Links styled as buttons should also respond to the space bar.
        [openButton, closeButton].forEach(function (el) {
            el.addEventListener('keydown', function (event) {
                if (event.key === ' ') {
                    event.preventDefault();
                    el.click();
                }
            });
        });

        // Keep keyboard focus inside the open drawer.
        panel.addEventListener('keydown', function (event) {
            if (event.key !== 'Tab') { return; }
            var focusable = panel.querySelectorAll('a[href]');
            var first = focusable[0];
            var last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && menu.classList.contains('is-open')) {
                setMenu(false);
            }
        });

        window.matchMedia('(min-width: 992px)').addEventListener('change', function (event) {
            if (event.matches && menu.classList.contains('is-open')) {
                setMenu(false);
            }
        });
    }

    /* Desktop dropdowns: click and Escape on top of the CSS hover/focus behaviour */
    var dropdowns = document.querySelectorAll('[data-dropdown]');

    var closeDropdowns = function (except) {
        dropdowns.forEach(function (dropdown) {
            if (dropdown !== except) {
                dropdown.classList.remove('is-open');
                dropdown.querySelector('button').setAttribute('aria-expanded', 'false');
            }
        });
    };

    dropdowns.forEach(function (dropdown) {
        var toggle = dropdown.querySelector('button');

        toggle.addEventListener('click', function () {
            var open = !dropdown.classList.contains('is-open');
            closeDropdowns(dropdown);
            dropdown.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', String(open));
        });

        dropdown.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDropdowns();
                dropdown.classList.add('is-dismissed');
                toggle.focus();
            }
        });

        dropdown.addEventListener('focusout', function (event) {
            if (!dropdown.contains(event.relatedTarget)) {
                dropdown.classList.remove('is-open', 'is-dismissed');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        dropdown.addEventListener('mouseleave', function () {
            dropdown.classList.remove('is-dismissed');
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('[data-dropdown]')) {
            closeDropdowns();
        }
    });

    /* Header shadow and back-to-top visibility */
    var header = document.querySelector('[data-header]');
    var backToTop = document.querySelector('[data-back-to-top]');

    var onScroll = function () {
        var y = window.scrollY;
        if (header) { header.classList.toggle('is-scrolled', y > 8); }
        if (backToTop) { backToTop.classList.toggle('is-visible', y > 900); }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* Photo carousels: previous/next buttons over a native scrolling row */
    document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
        var track = carousel.querySelector('[data-carousel-track]');
        var slides = track.children;
        var controls = carousel.querySelector('[data-carousel-controls]');
        var prev = carousel.querySelector('[data-carousel-prev]');
        var next = carousel.querySelector('[data-carousel-next]');
        var status = carousel.querySelector('[data-carousel-status]');
        if (slides.length < 2) { return; }

        var step = function () {
            return slides[1].offsetLeft - slides[0].offsetLeft;
        };

        var update = function () {
            var max = track.scrollWidth - track.clientWidth;
            // Nothing to scroll (all photos fit in one line): no buttons needed
            controls.hidden = max <= 2;
            var first = Math.min(slides.length, Math.round(track.scrollLeft / step()) + 1);
            var visible = Math.max(1, Math.round(track.clientWidth / step()));
            var last = track.scrollLeft >= max - 2 ? slides.length : Math.min(slides.length, first + visible - 1);
            // aria-disabled rather than disabled, so a button keeps keyboard focus at either end
            prev.setAttribute('aria-disabled', String(track.scrollLeft <= 2));
            next.setAttribute('aria-disabled', String(track.scrollLeft >= max - 2));
            var text = (last > first ? first + '–' + last : String(last)) + ' / ' + slides.length;
            if (status.textContent !== text) { status.textContent = text; }
        };

        var move = function (direction) {
            var visible = Math.max(1, Math.floor(track.clientWidth / step()));
            track.scrollBy({ left: direction * visible * step(), behavior: reducedMotion ? 'auto' : 'smooth' });
        };

        prev.addEventListener('click', function () { move(-1); });
        next.addEventListener('click', function () { move(1); });

        var pending = false;
        track.addEventListener('scroll', function () {
            if (pending) { return; }
            pending = true;
            window.requestAnimationFrame(function () { pending = false; update(); });
        }, { passive: true });
        window.addEventListener('resize', update);

        controls.hidden = false;
        update();
    });

    /* Category filter for listings (articles, speeches) */
    document.querySelectorAll('[data-filter]').forEach(function (filter) {
        var bar = filter.querySelector('[data-filter-bar]');
        if (!bar) { return; }

        var noun = filter.getAttribute('data-filter-noun') || 'article';

        var buttons = bar.querySelectorAll('[data-filter-value]');
        var items = filter.querySelectorAll('[data-category]');
        var empty = filter.querySelector('[data-filter-empty]');
        var status = filter.querySelector('[data-filter-status]');

        bar.hidden = false;

        bar.addEventListener('click', function (event) {
            var button = event.target.closest('[data-filter-value]');
            if (!button) { return; }

            var value = button.getAttribute('data-filter-value');
            var shown = 0;

            buttons.forEach(function (other) {
                other.setAttribute('aria-pressed', String(other === button));
            });

            items.forEach(function (item) {
                var match = value === '' || item.getAttribute('data-category') === value;
                item.hidden = !match;
                if (match) { shown += 1; }
            });

            if (empty) { empty.hidden = shown > 0; }
            if (status) {
                status.textContent = shown + ' ' + noun + (shown === 1 ? '' : 's') + ' shown' +
                    (value === '' ? '.' : ' under ' + value + '.');
            }
        });
    });

    /* Full-size photo viewer for gallery thumbnails ([data-lightbox] links inside a
       [data-lightbox-group]). Without JavaScript, or without <dialog>, the links
       simply open the image. Arrow keys and swipes move between photographs. */
    var lightboxGroups = document.querySelectorAll('[data-lightbox-group]');

    if (lightboxGroups.length && typeof HTMLDialogElement === 'function') {
        var box = document.createElement('dialog');
        box.className = 'lightbox';
        box.setAttribute('aria-label', 'Photograph viewer');
        box.innerHTML =
            '<div class="lightbox__bar">' +
                '<span class="lightbox__counter" aria-live="polite" data-lb-counter></span>' +
                '<button class="lightbox__button" type="button" aria-label="Close viewer" data-lb-close><i class="bi bi-x-lg" aria-hidden="true"></i></button>' +
            '</div>' +
            '<div class="lightbox__stage">' +
                '<button class="lightbox__button lightbox__nav lightbox__nav--prev" type="button" aria-label="Previous photograph" data-lb-prev><i class="bi bi-arrow-left" aria-hidden="true"></i></button>' +
                '<img class="lightbox__image" alt="" data-lb-image>' +
                '<button class="lightbox__button lightbox__nav lightbox__nav--next" type="button" aria-label="Next photograph" data-lb-next><i class="bi bi-arrow-right" aria-hidden="true"></i></button>' +
            '</div>' +
            '<p class="lightbox__caption" data-lb-caption></p>';
        document.body.appendChild(box);

        var lbImage = box.querySelector('[data-lb-image]');
        var lbCounter = box.querySelector('[data-lb-counter]');
        var lbCaption = box.querySelector('[data-lb-caption]');
        var lbPrev = box.querySelector('[data-lb-prev]');
        var lbNext = box.querySelector('[data-lb-next]');
        var lbLinks = [];
        var lbIndex = 0;
        var lbOpener = null;

        var lbShow = function (index) {
            lbIndex = (index + lbLinks.length) % lbLinks.length;
            var link = lbLinks[lbIndex];
            var thumb = link.querySelector('img');
            lbImage.src = link.getAttribute('href');
            lbImage.alt = thumb ? thumb.alt : '';
            lbCaption.textContent = link.getAttribute('data-caption') || (thumb ? thumb.alt : '');
            lbCounter.textContent = (lbIndex + 1) + ' / ' + lbLinks.length;
            lbPrev.hidden = lbNext.hidden = lbLinks.length < 2;
            // Load the neighbours so moving through the gallery feels immediate.
            if (lbLinks.length > 1) {
                [lbIndex + 1, lbIndex - 1].forEach(function (n) {
                    new Image().src = lbLinks[(n + lbLinks.length) % lbLinks.length].getAttribute('href');
                });
            }
        };

        var lbClose = function () {
            if (box.open) { box.close(); }
        };

        box.addEventListener('close', function () {
            document.body.classList.remove('lightbox-open');
            lbImage.removeAttribute('src');
            if (lbOpener) { lbOpener.focus(); }
        });

        lightboxGroups.forEach(function (group) {
            var links = Array.prototype.slice.call(group.querySelectorAll('[data-lightbox]'));
            links.forEach(function (link, index) {
                link.addEventListener('click', function (event) {
                    if (event.metaKey || event.ctrlKey || event.shiftKey || event.button === 1) { return; }
                    event.preventDefault();
                    lbLinks = links;
                    lbOpener = link;
                    lbShow(index);
                    box.showModal();
                    document.body.classList.add('lightbox-open');
                });
            });
        });

        box.querySelector('[data-lb-close]').addEventListener('click', lbClose);
        lbPrev.addEventListener('click', function () { lbShow(lbIndex - 1); });
        lbNext.addEventListener('click', function () { lbShow(lbIndex + 1); });

        // A click on the dark surround (not the photograph or a button) closes the viewer.
        box.addEventListener('click', function (event) {
            if (event.target === box || event.target.classList.contains('lightbox__stage')) { lbClose(); }
        });

        box.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft' && lbLinks.length > 1) { lbShow(lbIndex - 1); }
            if (event.key === 'ArrowRight' && lbLinks.length > 1) { lbShow(lbIndex + 1); }
        });

        var touchX = null;
        box.addEventListener('touchstart', function (event) {
            touchX = event.touches.length === 1 ? event.touches[0].clientX : null;
        }, { passive: true });
        box.addEventListener('touchend', function (event) {
            if (touchX === null || lbLinks.length < 2) { return; }
            var dx = event.changedTouches[0].clientX - touchX;
            if (Math.abs(dx) > 50) { lbShow(lbIndex + (dx < 0 ? 1 : -1)); }
            touchX = null;
        }, { passive: true });
    }

    /* Move focus to a form result message so it is announced and visible.
       Done after load because the browser resets focus when it scrolls to the #fragment. */
    var result = document.querySelector('[data-focus]');
    if (result) {
        window.addEventListener('load', function () {
            window.setTimeout(function () { result.focus(); }, 0);
        });
    }

    /* Reveal on scroll */
    var revealItems = document.querySelectorAll('.reveal');

    if (reducedMotion || !('IntersectionObserver' in window)) {
        revealItems.forEach(function (el) { el.classList.add('is-visible'); });
    } else {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

        revealItems.forEach(function (el) { observer.observe(el); });
    }
})();
