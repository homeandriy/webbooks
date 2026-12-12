const {test} = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const {JSDOM} = require('jsdom');
const source = fs.readFileSync('assets/js/ajax-filter.js', 'utf8').replace('export function', 'function');
const partial = fs.readFileSync('template-parts/download-status.php', 'utf8').replace(/<\?php[\s\S]*?\?>/g, '');
const flush = () => new Promise(resolve => setImmediate(resolve));
function setup(id = '9051') {
    const dom = new JSDOM('<section class="download-panel">' + partial + '<div id="js-content"></div></section><div id="advertisement">Ad</div>', {url: 'https://books.test/download/?count=' + id, runScripts: 'outside-only'});
    const {window} = dom;
    const messages = {counting: 'Waiting', 'loading-link': 'Checking', ready: 'Ready', error: 'Failed', seconds: 'Wait %d seconds', retry: 'Retry', reload: 'Reload', networkError: 'Offline', unavailable: 'Unavailable', invalid: 'Invalid', home: 'Home', expired: 'Expired'};
    window.webbooksAjax = {admin_ajax: '/ajax', download_nonce: 'download-token', home_url: '/', downloadMessages: messages};
    let clock = 100000;
    let interval;
    const calls = [];
    window.Date.now = () => clock;
    window.setInterval = callback => {interval = callback; return 1;};
    window.clearInterval = () => {interval = undefined;};
    window.WebBooksAjax = {wpRequest: config => new Promise((resolve, reject) => calls.push({config, resolve, reject}))};
    window.eval(source + '\ninitializeDownload();');
    const query = role => window.document.querySelector('[data-role="' + role + '"]');
    return {dom, window, query, calls, advance(milliseconds) {clock += milliseconds; interval?.();}};
}
const success = {success: true, data: {html: '<a class="download-links__button" href="https://files.test/book.pdf">Download PDF</a>'}};

test('countdown shows real remaining time, hides errors, and requests the link once after 20 seconds', async () => {
    const ctx = setup();
    const {query, calls, window} = ctx;
    assert.equal(query('status').textContent, 'Waiting');
    assert.equal(query('error').hidden, true);
    assert.equal(query('retry').hidden, true);
    assert.equal(query('progress').value, 0);
    ctx.advance(5000);
    assert.equal(query('seconds').textContent, 'Wait 15 seconds');
    assert.equal(query('progress').value, 5);
    assert.equal(calls.length, 0);
    // A background tab may skip timer ticks; elapsed time still completes the wait.
    ctx.advance(25000);
    assert.equal(calls.length, 1);
    assert.equal(calls[0].config.action, 'return_link_to_book');
    assert.equal(calls[0].config._nonce, 'download-token');
    assert.equal(query('status').textContent, 'Checking');
    assert.equal(query('progress').hidden, true);
    assert.equal(window.document.querySelector('#js-content').getAttribute('aria-busy'), 'true');
    calls[0].resolve(success); await flush();
    assert.equal(query('status').textContent, 'Ready');
    assert.equal(query('seconds').hidden, true);
    assert.equal(query('error').hidden, true);
    assert.equal(query('retry').hidden, true);
    assert.equal(window.document.querySelector('#js-content').getAttribute('aria-busy'), 'false');
    assert.ok(window.document.querySelector('.download-links__button'));
    ctx.advance(10000);
    assert.equal(calls.length, 1);
    ctx.dom.window.close();
});

test('network failure shows its message and retry requests immediately without another countdown', async () => {
    const ctx = setup(); ctx.advance(20000);
    ctx.calls[0].reject(new Error('offline')); await flush();
    assert.equal(ctx.query('error').hidden, false);
    assert.equal(ctx.query('error').textContent, 'Offline');
    assert.equal(ctx.query('progress').hidden, true);
    ctx.query('retry').click();
    assert.equal(ctx.calls.length, 2);
    assert.equal(ctx.query('retry').hidden, true);
    ctx.calls[1].resolve(success); await flush();
    assert.equal(ctx.query('status').textContent, 'Ready');
    assert.equal(ctx.query('error').hidden, true);
    ctx.dom.window.close();
});

test('expired nonce offers reload; an unavailable source never reports ready', async () => {
    const ctx = setup(); ctx.advance(20000);
    ctx.calls[0].reject({status: 403}); await flush();
    assert.equal(ctx.query('retry').textContent, 'Reload');
    assert.equal(ctx.query('error').textContent, 'Expired');
    ctx.dom.window.close();
    const missing = setup(); missing.advance(20000);
    missing.calls[0].resolve({success: true, data: {html: '<p>No sources</p>'}}); await flush();
    assert.equal(missing.query('status').textContent, 'Failed');
    assert.equal(missing.query('error').textContent, 'Unavailable');
    missing.dom.window.close();
});

test('invalid book identifiers do not start a timer or issue a request', () => {
    for (const id of ['', '0', '-1', 'not-a-book']) {
        const ctx = setup(id); ctx.advance(30000);
        assert.equal(ctx.calls.length, 0);
        assert.equal(ctx.query('error').textContent, 'Invalid');
        assert.equal(ctx.query('retry').hidden, true);
        assert.equal(ctx.window.document.querySelector('#js-content a').textContent, 'Home');
        ctx.dom.window.close();
    }
});

test('initialization is idempotent and links precede the advertisement in the actual PHP template', () => {
    const ctx = setup(); ctx.window.eval('initializeDownload();'); ctx.advance(20000);
    assert.equal(ctx.calls.length, 1);
    const template = fs.readFileSync('download.php', 'utf8');
    assert.ok(template.indexOf('id="js-content"') < template.indexOf('webbooks_partner_banner()'));
    assert.equal((template.match(/id="js-content"/g) || []).length, 1);
    ctx.dom.window.close();
});

 test('download card places the generated illustration between source and description', () => {
    const template = fs.readFileSync('template-parts/download-links.php', 'utf8');
    assert.ok(template.indexOf('download-links__source') < template.indexOf('download-links__illustration'));
    assert.ok(template.indexOf('download-links__illustration') < template.indexOf('download-links__description'));
    assert.ok(template.indexOf('download-links__description') < template.indexOf('download-links__button'));
    assert.ok(fs.statSync('assets/images/cloud-book-download.webp').size < 30000);
});
