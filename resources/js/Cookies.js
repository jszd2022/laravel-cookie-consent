import axios from "axios";

class LaravelCookieConsent {
    config;

    constructor(config) {
        this.config = config;

        document.addEventListener('submit', (event) => {
            if (!event.target.matches('form[data-cookie-action="manage"]')) {
                return;
            }

            event.preventDefault();
            this.manage(event.target);
        });
    }

    acceptAll() {
        return this.request(this.config['accept.all'])
            .then((response) => this.addScripts(response.data));
    }

    acceptEssentials() {
        return this.request(this.config['accept.essentials'])
            .then((response) => this.addScripts(response.data));
    }

    configure(data) {
        return this.request(this.config['accept.configuration'], data)
            .then((response) => this.addScripts(response.data));
    }

    manage(trigger) {
        this.manageTrigger = trigger;

        return this.request(this.config['manage'])
            .then((response) => this.addManageModal(response.data));
    }

    reset() {
        return this.request(this.config['reset'])
            .then((response) => this.addNotice(response.data));
    }

    request(url, data = null) {
        return axios.post(url, data);
    }

    addScripts(data) {
        if (!data.scripts) {
            return;
        }

        data.scripts.forEach(script => {
            const scriptRegex = /<script[^]*<\/script>/;
            if (!scriptRegex.test(script)) {
                console.error('Invalid script tag: ' + script);
            }
            let tmp = document.createElement('div');
            tmp.innerHTML = script;

            let tag = document.createElement('script');
            tag.textContent = tmp.querySelector('script').textContent;
            for (const attr of tmp.querySelector('script').attributes) {
                tag.setAttribute(attr.name, attr.value);
            }
            tag.setAttribute('data-cookie-consent', true);

            document.head.appendChild(tag);
        });
    }

    addNotice(data) {
        if (!data.notice) {
            return;
        }

        let tmp = document.createElement('div');
        tmp.innerHTML = data.notice;

        let cookies = tmp.querySelector('#cookies-policy')
        document.body.appendChild(cookies);

        let tags = tmp.querySelectorAll('[data-cookie-consent]');

        if (!tags.length) {
            return;
        }

        tags.forEach(tag => {
            if (tag.nodeName === 'SCRIPT') {
                const script = document.createElement('script');
                script.textContent = tag.textContent;
                document.body.appendChild(script);
            } else {
                document.body.appendChild(tag);
            }
        });
    }

    addManageModal(data) {
        if (!data.modal) {
            return;
        }

        document.querySelector('#cookies-policy-manage')?.remove();

        const tmp = document.createElement('div');
        tmp.innerHTML = data.modal;

        const modal = tmp.querySelector('#cookies-policy-manage');
        const styles = tmp.querySelector('#cookie-consent-manage-styles');

        if (styles && !document.querySelector('#cookie-consent-manage-styles')) {
            document.head.appendChild(styles);
        }

        document.body.appendChild(modal);

        requestAnimationFrame(() => requestAnimationFrame(() => {
            if (modal.isConnected) {
                modal.classList.add('cookiesManage--show');
            }
        }));

        modal.addEventListener('click', (event) => {
            const close = event.target.closest('[data-manage-close]');
            const tab = event.target.closest('[data-manage-tab]');

            if (close) {
                this.closeManageModal();
            }

            if (tab) {
                this.selectManageTab(modal, tab.dataset.manageTab);
            }
        });

        modal.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                this.closeManageModal();
            }
        });

        modal.querySelectorAll('input[role="switch"]').forEach((input) => {
            input.addEventListener('change', () => input.setAttribute('aria-checked', input.checked));
            input.setAttribute('aria-checked', input.checked);
        });

        modal.querySelector('[data-manage-form]').addEventListener('submit', (event) => {
            event.preventDefault();

            const submit = event.target.querySelector('button[type="submit"]');
            submit.disabled = true;

            this.configure(new FormData(event.target))
                .then(() => this.closeManageModal())
                .finally(() => { submit.disabled = false; });
        });

        modal.querySelector('[role="dialog"]').focus();
    }

    selectManageTab(modal, selectedIndex) {
        modal.querySelectorAll('[data-manage-tab]').forEach((tab) => {
            const selected = tab.dataset.manageTab === selectedIndex;
            tab.setAttribute('aria-selected', selected);
            tab.tabIndex = selected ? 0 : -1;
        });

        modal.querySelectorAll('[data-manage-panel]').forEach((panel) => {
            panel.hidden = panel.dataset.managePanel !== selectedIndex;
        });
    }

    closeManageModal() {
        const modal = document.querySelector('#cookies-policy-manage');

        if (!modal || modal.classList.contains('cookiesManage--closing')) {
            return;
        }

        modal.classList.remove('cookiesManage--show');
        modal.classList.add('cookiesManage--closing');

        setTimeout(() => {
            if (!modal.isConnected) {
                return;
            }

            modal.remove();
            this.manageTrigger?.querySelector('button')?.focus();
            this.manageTrigger = null;
        }, 200);
    }
}

window.addEventListener('DOMContentLoaded', () => {
    window.LaravelCookieConsent = new LaravelCookieConsent('__LARAVEL_COOKIE_CONSENT_CONFIG__');
});