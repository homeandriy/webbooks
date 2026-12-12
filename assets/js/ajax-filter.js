const DOWNLOAD_COUNTDOWN_SECONDS = 20;
const ONE_SECOND_MS = 1_000;

export function initializeDownload() {
    const container = document.querySelector('#countdown');
    const links = document.querySelector('#js-content');
    if (!container || !links || container.dataset.initialized) return;
    container.dataset.initialized = 'true';

    const messages = window.webbooksAjax?.downloadMessages || {};
    const status = container.querySelector('[data-role="status"]');
    const seconds = container.querySelector('[data-role="seconds"]');
    const progress = container.querySelector('[data-role="progress"]');
    const error = container.querySelector('[data-role="error"]');
    const retry = container.querySelector('[data-role="retry"]');
    const params = new URLSearchParams(window.location.search);
    const parameters = {id: params.get('count') || '', key: params.get('key') || ''};
    let timer;
    let reloadRequired = false;

    function setState(state, message = '') {
        container.dataset.state = state;
        links.setAttribute('aria-busy', String(state === 'loading-link'));
        error.hidden = state !== 'error';
        error.textContent = message;
        retry.hidden = state !== 'error';
        retry.textContent = reloadRequired ? messages.reload : messages.retry;
        progress.hidden = state !== 'counting';
        seconds.hidden = state !== 'counting';
        status.textContent = messages[state] || '';
    }

    function showError(requestError, response) {
        reloadRequired = requestError?.status === 403;
        links.replaceChildren();
        setState('error', response?.data?.message || (reloadRequired ? messages.expired : messages.networkError));
    }

    async function requestLink() {
        setState('loading-link');
        try {
            const response = await window.WebBooksAjax.wpRequest({
                url: window.webbooksAjax.admin_ajax,
                action: 'return_link_to_book',
                parameters,
                _nonce: window.webbooksAjax.download_nonce
            });
            if (!response?.success || !response.data?.html) {
                showError(null, response);
                return;
            }
            links.innerHTML = response.data.html;
            if (!links.querySelector('a[href]')) {
                showError(null, {data: {message: messages.unavailable}});
                return;
            }
            setState('ready');
        } catch (requestError) {
            showError(requestError);
        }
    }

    if (!/^[1-9][0-9]*$/.test(parameters.id)) {
        setState('error', messages.invalid);
        retry.hidden = true;
        const home = document.createElement('a');
        home.href = window.webbooksAjax?.home_url || '/';
        home.textContent = messages.home;
        links.replaceChildren(home);
        return;
    }

    retry.addEventListener('click', () => {
        if (reloadRequired) window.location.reload();
        else requestLink();
    });
    const deadline = Date.now() + DOWNLOAD_COUNTDOWN_SECONDS * ONE_SECOND_MS;
    function updateCountdown() {
        const remaining = Math.max(0, Math.ceil((deadline - Date.now()) / ONE_SECOND_MS));
        progress.value = DOWNLOAD_COUNTDOWN_SECONDS - remaining;
        seconds.textContent = (messages.seconds || '').replace('%d', String(remaining));
        if (remaining === 0) {
            window.clearInterval(timer);
            requestLink();
        }
    }
    setState('counting');
    updateCountdown();
    timer = window.setInterval(updateCountdown, ONE_SECOND_MS);
}
