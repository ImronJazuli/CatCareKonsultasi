(() => {
    const live = document.documentElement.hasAttribute('data-cc-live');
    const measures = new Set();
    let queued = false;

    const run = (fn) => {
        try {
            fn();
        } catch (error) {
            console.error('[motion-kit] measure failed', error);
        }
    };

    const realign = () => {
        if (!document.getAnimations) return;
        document.getAnimations().forEach((animation) => {
            if (
                animation.timeline &&
                animation.timeline !== document.timeline &&
                animation.playState === 'running'
            ) {
                animation.pause();
                animation.play();
            }
        });
    };

    const remeasure = () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(() => {
            queued = false;
            measures.forEach(run);
            realign();
        });
    };

    window.motionKit = {
        live,
        box(element) {
            if (!(element instanceof HTMLElement)) {
                const r = element.getBoundingClientRect();
                return { x: r.left + scrollX, y: r.top + scrollY, w: r.width, h: r.height };
            }
            let x = 0;
            let y = 0;
            let node = element;
            while (node) {
                x += node.offsetLeft;
                y += node.offsetTop;
                node = node.offsetParent;
            }
            return { x, y, w: element.offsetWidth, h: element.offsetHeight };
        },
        set(element, vars) {
            for (const [name, value] of Object.entries(vars)) {
                element.style.setProperty(name, String(value));
            }
        },
        measure(fn) {
            if (!live) return;
            measures.add(fn);
            run(fn);
        },
        track() {},
    };

    // Auto-hide sticky app navbar on downward scroll, reveal on upward scroll
    const navbar = document.querySelector('.app-navbar');
    if (navbar instanceof HTMLElement) {
        let last = scrollY;
        let travel = 0;
        let frame = 0;
        const updateNav = () => {
            frame = 0;
            const y = scrollY;
            const delta = y - last;
            last = y;
            if (!delta) return;
            travel = Math.sign(delta) === Math.sign(travel) ? travel + delta : delta;
            if (y < 120 || travel < -24) {
                navbar.dataset.hidden = 'false';
            } else if (travel > 24 && !navbar.contains(document.activeElement)) {
                navbar.dataset.hidden = 'true';
            }
        };
        addEventListener(
            'scroll',
            () => {
                if (!frame) frame = requestAnimationFrame(updateNav);
            },
            { passive: true },
        );
        navbar.addEventListener('focusin', () => {
            navbar.dataset.hidden = 'false';
        });
    }

    if (!live) {
        window.motionReady = Promise.resolve();
        return;
    }

    // Index staggered items (--i / --n)
    const numberItems = () => {
        document.querySelectorAll('[data-cc-items]').forEach((group) => {
            let items;
            try {
                items = [...group.querySelectorAll(group.getAttribute('data-cc-items'))];
            } catch {
                return;
            }
            items.forEach((item, index) => {
                item.style.setProperty('--i', String(index));
                item.style.setProperty('--n', String(items.length));
            });
        });
    };
    numberItems();
    measures.add(numberItems);

    if (typeof ResizeObserver === 'function' && document.body) {
        new ResizeObserver(remeasure).observe(document.body);
    }
    document.fonts?.ready.then(remeasure);
    addEventListener('load', remeasure);

    // Smooth wheel lerp for fine pointers (skips open modals, inputs, and scrollable containers)
    if (matchMedia('(pointer: fine)').matches) {
        let target = scrollY;
        let current = scrollY;
        let lastTs = 0;
        let running = false;
        let paused = false;

        const isInnerScrollable = (node, dy) => {
            for (; node && node !== document.body && node !== document.documentElement; node = node.parentElement) {
                if (node.tagName === 'DIALOG' || node.tagName === 'TEXTAREA' || node.tagName === 'SELECT') {
                    return true;
                }
                if (!/(auto|scroll)/.test(getComputedStyle(node).overflowY) || node.scrollHeight <= node.clientHeight) {
                    continue;
                }
                if (dy > 0 ? node.scrollTop + node.clientHeight < node.scrollHeight - 1 : node.scrollTop > 0) {
                    return true;
                }
            }
            return false;
        };

        const step = (now) => {
            const dt = Math.min(0.05, Math.max(0.001, (now - lastTs) / 1000));
            current += (target - current) * (1 - Math.exp(-5.3 * dt));
            lastTs = now;
            if (Math.abs(target - current) < 0.5) current = target;
            scrollTo({ top: current, behavior: 'instant' });
            if (current !== target) {
                requestAnimationFrame(step);
            } else {
                running = false;
            }
        };

        addEventListener(
            'wheel',
            (event) => {
                if (
                    paused ||
                    event.ctrlKey ||
                    document.querySelector('dialog[open]') ||
                    Math.abs(event.deltaX) > Math.abs(event.deltaY) ||
                    isInnerScrollable(event.target, event.deltaY)
                ) {
                    return;
                }
                const maxScroll = document.documentElement.scrollHeight - innerHeight;
                if (maxScroll <= 0) return;
                event.preventDefault();
                if (!running) target = current = scrollY;
                const unit = event.deltaMode === 1 ? 40 : event.deltaMode === 2 ? innerHeight : 1;
                target = Math.max(0, Math.min(maxScroll, target + event.deltaY * unit * 0.95));
                if (!running) {
                    running = true;
                    lastTs = performance.now();
                    requestAnimationFrame(step);
                }
            },
            { passive: false },
        );

        window.motionKit.wheel = {
            stop() {
                paused = true;
            },
            start() {
                paused = false;
            },
        };
    }

    // Reveal trigger matching threshold check
    const thresholdFor = (element) => {
        const own = /^(\d{1,3}(?:\.\d+)?)%$/.exec((element.getAttribute('data-cc-enter') || '').trim());
        return own && +own[1] <= 100 ? +own[1] / 100 : 0.92;
    };

    let pendingReveals = [...document.querySelectorAll('[data-cc-motion]')].map((element) => ({
        element,
        y: 0,
        at: thresholdFor(element),
    }));
    let revealQueued = false;

    const checkReveals = () => {
        revealQueued = false;
        pendingReveals = pendingReveals.filter((item) => {
            if (item.y > scrollY + innerHeight * item.at) return true;
            item.element.classList.add('is-in');
            return false;
        });
    };

    const queueReveals = () => {
        if (!revealQueued) {
            revealQueued = true;
            requestAnimationFrame(checkReveals);
        }
    };

    window.motionKit.measure(() => {
        pendingReveals.forEach((item) => {
            item.y = window.motionKit.box(item.element).y;
        });
        queueReveals();
    });
    addEventListener('scroll', queueReveals, { passive: true });

    // Split text into lines / words / chars for crisp mask-rise animation
    if (document.adoptedStyleSheets && typeof CSSStyleSheet === 'function') {
        const splitSheet = new CSSStyleSheet();
        splitSheet.replaceSync(
            '.line{display:block;overflow:clip;padding-block:.12em;margin-block:-.12em}' +
            '.line:not(:last-child){margin-bottom:0}' +
            '.line+.line{margin-top:-.24em}' +
            '.line+.line>.line__in{text-indent:0}' +
            ':where(h1,h2,h3,h4,h5,h6,p,div,blockquote,figcaption,dd,dt):where([data-cc-split="lines"]:has(>.line)){display:flow-root}' +
            '.line__in{display:block}' +
            '.kit-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap}'
        );
        document.adoptedStyleSheets = [...document.adoptedStyleSheets, splitSheet];
    }

    const sources = new WeakMap();
    const widths = new WeakMap();
    const graphemes =
        typeof Intl !== 'undefined' && typeof Intl.Segmenter === 'function'
            ? (text) => [...new Intl.Segmenter(undefined, { granularity: 'grapheme' }).segment(text)].map((p) => p.segment)
            : (text) => [...text];

    const span = (className, text) => {
        const el = document.createElement('span');
        el.className = className;
        if (text != null) el.textContent = text;
        return el;
    };

    const splitElement = (element) => {
        const mode = element.getAttribute('data-cc-split');
        if (sources.has(element)) {
            element.innerHTML = sources.get(element);
        } else {
            sources.set(element, element.innerHTML);
        }

        const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT);
        const texts = [];
        while (walker.nextNode()) texts.push(walker.currentNode);

        let index = 0;
        for (const node of texts) {
            const fragment = document.createDocumentFragment();
            for (const piece of node.data.split(/(\s+)/)) {
                if (!piece) continue;
                if (/^\s+$/.test(piece)) {
                    fragment.append(piece);
                    continue;
                }
                const word = span('w');
                if (mode === 'chars') {
                    word.setAttribute('aria-hidden', 'true');
                    for (const ch of graphemes(piece)) {
                        const c = span('c', ch);
                        c.style.setProperty('--i', String(index++));
                        word.append(c);
                    }
                } else {
                    word.textContent = piece;
                    if (mode === 'words') word.style.setProperty('--i', String(index++));
                }
                fragment.append(word);
            }
            node.replaceWith(fragment);
        }

        if (mode === 'chars') {
            element.append(span('kit-sr', element.textContent.replace(/\s+/g, ' ').trim()));
        }

        if (mode === 'lines') {
            const lines = [];
            let top = null;
            for (const child of [...element.childNodes]) {
                const probe = child.nodeType === 1 ? child : null;
                const at = probe ? probe.getBoundingClientRect().top : top;
                if (probe && (top === null || Math.abs(at - top) > 2)) {
                    lines.push([]);
                    top = at;
                }
                if (!lines.length) lines.push([]);
                lines.at(-1).push(child);
            }
            lines.forEach((nodes, i) => {
                const line = span('line');
                const inner = span('line__in');
                line.style.setProperty('--i', String(i));
                nodes[0].before(line);
                inner.append(...nodes);
                line.append(inner);
            });
            index = lines.length;
            widths.set(element, element.clientWidth);
        }

        element.style.setProperty('--n', String(index));
    };

    const splitQueue = [];
    let splitBusy = false;
    const drainSplits = () => {
        if (splitBusy) return;
        const element = splitQueue.shift();
        if (!element) return;
        splitBusy = true;
        requestAnimationFrame(() => {
            try {
                splitElement(element);
            } catch (error) {
                console.error('[motion-kit] split failed', error);
            }
            splitBusy = false;
            drainSplits();
        });
    };

    if (typeof IntersectionObserver === 'function') {
        const nearObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    nearObserver.unobserve(entry.target);
                    splitQueue.push(entry.target);
                    drainSplits();
                });
            },
            { rootMargin: '100% 0px 100% 0px' },
        );
        (document.fonts?.ready ?? Promise.resolve()).then(() => {
            document.querySelectorAll('[data-cc-split]').forEach((el) => nearObserver.observe(el));
        });
    }

    window.motionKit.measure(() => {
        document.querySelectorAll('[data-cc-split="lines"]').forEach((el) => {
            if (sources.has(el) && widths.get(el) !== el.clientWidth) {
                splitQueue.push(el);
                drainSplits();
            }
        });
    });

    // Expose scroll track helper
    const namedPoints = { top: 0, center: 0.5, bottom: 1 };
    const parsePoint = (text) => text.trim().split(/\s+/).map((w) => namedPoints[w] ?? parseFloat(w) / 100);
    window.motionKit.track = (element, start, end, fn) => {
        const [s0, v0] = parsePoint(start);
        const [s1, v1] = parsePoint(end);
        let q = false;
        const calc = () => {
            q = false;
            const box = element.getBoundingClientRect();
            const vh = innerHeight;
            const d0 = box.top + box.height * s0 - vh * v0;
            const d1 = box.top + box.height * s1 - vh * v1;
            fn(d1 === d0 ? (d0 <= 0 ? 1 : 0) : Math.min(1, Math.max(0, -d0 / (d1 - d0))));
        };
        addEventListener(
            'scroll',
            () => {
                if (!q) {
                    q = true;
                    requestAnimationFrame(calc);
                }
            },
            { passive: true },
        );
        window.motionKit.measure(calc);
    };

    window.motionReady = (document.fonts?.ready ?? Promise.resolve()).then(
        () => new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve))),
    );
})();
