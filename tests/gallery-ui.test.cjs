const {test} = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const {JSDOM} = require('jsdom');
const source = fs.readFileSync('src/gallery.js', 'utf8').replace(/^import .*;\n/gm, '').replace('export function', 'function');
function markup(id) {
    const controls = '<button data-gallery-prev aria-label="Previous"></button><button data-gallery-next aria-label="Next"></button>';
    return '<section data-book-gallery="' + id + '"><div data-gallery-stage>' + controls + '<div class="swiper book-gallery-main"><div class="swiper-wrapper">' + ['a', 'b', 'c'].map(name => '<div class="swiper-slide"><img src="https://books.test/' + name + '.png"></div>').join('') + '</div></div></div><span data-gallery-counter data-position="Photo %1$d of %2$d"></span><button data-gallery-expand>Enlarge</button><dialog><button data-gallery-close>Close</button><span data-gallery-dialog-counter data-position="Photo %1$d of %2$d"></span><div data-gallery-dialog-stage>' + controls + '<div data-gallery-dialog-content></div></div></dialog></section>';
}
function setup(count = 1) {
    const dom = new JSDOM(Array.from({length: count}, (_, index) => markup(index)).join(''), {url: 'https://books.test', runScripts: 'outside-only'});
    const {window} = dom;
    window.matchMedia = () => ({matches: false});
    const instances = [];
    // Exercise controller lifecycle independently of Swiper's layout engine.
    window.Swiper = class {
        constructor(main, options) {
            this.options = options;
            this.realIndex = options.initialSlide;
            this.allowClick = true;
            this.handlers = {};
            this.count = main.querySelectorAll('.swiper-slide').length;
            this.initialOrder = [...main.querySelectorAll('img')].map(image => image.src);
            this.events = [];
            for (const [button, delta] of [[options.navigation.prevEl, -1], [options.navigation.nextEl, 1]]) {
                const handler = () => this.move(delta);
                button?.addEventListener('click', handler);
                this.events.push([button, handler]);
            }
            // Loop mode reorders the live DOM; the lightbox must use pristine markup.
            const wrapper = main.querySelector('.swiper-wrapper');
            wrapper.append(wrapper.firstElementChild);
            instances.push(this);
        }
        on(name, handler) { this.handlers[name] = handler; }
        move(delta) { this.realIndex = (this.realIndex + delta + this.count) % this.count; this.handlers.realIndexChange?.(); }
        slideNext() { this.move(1); }
        slidePrev() { this.move(-1); }
        slideToLoop(index) { this.realIndex = index; this.handlers.realIndexChange?.(); }
        destroy() { this.destroyed = true; for (const [button, handler] of this.events) button?.removeEventListener('click', handler); }
    };
    window.A11y = window.Navigation = window.Zoom = {};
    for (const dialog of window.document.querySelectorAll('dialog')) {
        dialog.showModal = () => { dialog.open = true; dialog.querySelector('[data-gallery-close]').focus(); };
        dialog.close = () => { dialog.open = false; dialog.dispatchEvent(new window.Event('close')); };
    }
    window.eval(source);
    return {dom, window, instances, roots: [...window.document.querySelectorAll('[data-book-gallery]')]};
}

test('lightbox opens the current original photo, isolates navigation and synchronizes on close', () => {
    const {dom, window, instances, roots: [root]} = setup();
    const stage = root.querySelector('[data-gallery-stage]');
    stage.querySelector('[data-gallery-prev]').click();
    assert.equal(instances[0].realIndex, 2);
    const expand = root.querySelector('[data-gallery-expand]');
    expand.click();
    assert.equal(instances[1].options.initialSlide, 2);
    assert.deepEqual(instances[1].initialOrder, instances[0].initialOrder);
    const dialog = root.querySelector('dialog');
    dialog.querySelector('[data-gallery-next]').click();
    assert.equal(instances[1].realIndex, 0);
    assert.equal(instances[0].realIndex, 2);
    dialog.querySelector('[data-gallery-close]').click();
    assert.equal(instances[0].realIndex, 0);
    assert.equal(instances[1].destroyed, true);
    assert.equal(dialog.querySelector('[data-gallery-dialog-content]').children.length, 0);
    assert.equal(window.document.activeElement, expand);
    assert.equal(root.querySelector('[data-gallery-counter]').getAttribute('aria-label'), 'Photo 1 of 3');
    dom.window.close();
});

test('reopening never accumulates keyboard handlers or duplicates initialized galleries', () => {
    const {dom, window, instances, roots: [root]} = setup();
    window.eval('initializeGalleries();');
    assert.equal(instances.length, 1);
    for (let i = 0; i < 3; i++) {
        root.querySelector('[data-gallery-expand]').click();
        const current = instances.at(-1);
        const previous = current.realIndex;
        const dialog = root.querySelector('dialog');
        dialog.dispatchEvent(new window.KeyboardEvent('keydown', {key: 'ArrowRight', bubbles: true}));
        assert.equal(current.realIndex, (previous + 1) % 3);
        dialog.close();
        assert.equal(current.destroyed, true);
    }
    assert.equal(instances[0].realIndex, 0);
    dom.window.close();
});

test('multiple galleries keep independent controls and swipes do not trigger the lightbox', () => {
    const {dom, instances, roots} = setup(2);
    roots[0].querySelector('[data-gallery-next]').click();
    assert.equal(instances[0].realIndex, 1);
    assert.equal(instances[1].realIndex, 0);
    instances[0].allowClick = false;
    roots[0].querySelector('img').click();
    assert.equal(roots[0].querySelector('dialog').open, false);
    instances[0].allowClick = true;
    roots[0].querySelector('img').click();
    assert.equal(roots[0].querySelector('dialog').open, true);
    assert.equal(roots[1].querySelector('dialog').open, false);
    dom.window.close();
});
