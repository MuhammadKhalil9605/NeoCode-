const initPasswordToggles = () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const inputId = button.dataset.passwordToggle;
        const input = inputId ? document.getElementById(inputId) : null;
        if (!input) {
            return;
        }

        button.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(isHidden));
            button.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
        });
    });
};

const initAuthValidation = () => {
    const forms = document.querySelectorAll('[data-auth-form]');
    if (!forms.length) {
        return;
    }

    const supportsUserInvalid = CSS.supports('selector(:user-invalid)');
    const dirtyState = new WeakMap();
    const flagged = new WeakSet();
    const announced = new WeakSet();

    const announcer = document.createElement('div');
    announcer.setAttribute('aria-live', 'polite');
    announcer.classList.add('visually-hidden');
    document.body.append(announcer);

    let announceTimer;
    let announcedField;

    const linkError = (el, shown) => {
        const errorId = el.dataset.error;
        if (!errorId) {
            return;
        }
        const ids = (el.getAttribute('aria-describedby') || '')
            .split(/\s+/)
            .filter((id) => id && id !== errorId);
        if (shown) {
            ids.push(errorId);
        }
        if (ids.length) {
            el.setAttribute('aria-describedby', ids.join(' '));
        } else {
            el.removeAttribute('aria-describedby');
        }
    };

    const announceError = (el) => {
        const error = document.getElementById(el.dataset.error);
        if (!error) {
            return;
        }
        const label = el.labels?.[0] ? `${el.labels[0].textContent.trim()}: ` : '';
        clearTimeout(announceTimer);
        announcer.textContent = '';
        announcedField = el;
        announceTimer = setTimeout(() => {
            announcer.textContent = label + error.textContent.replace(/\s+/g, ' ').trim();
        }, 450);
    };

    const syncAria = (el, shouldAnnounce = false) => {
        if (!el.matches?.('input')) {
            return;
        }

        const isInvalid = supportsUserInvalid
            ? el.matches(':user-invalid')
            : el.classList.contains('user-invalid-fallback');

        if (isInvalid) {
            if (shouldAnnounce && !announced.has(el)) {
                announceError(el);
                announced.add(el);
            }
            el.setAttribute('aria-invalid', 'true');
            linkError(el, true);
            flagged.add(el);
        } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
            el.setAttribute('aria-invalid', 'false');
            linkError(el, false);
            flagged.delete(el);
            announced.delete(el);
            if (announcedField === el) {
                clearTimeout(announceTimer);
                announcer.textContent = '';
            }
        }
    };

    forms.forEach((form) => {
        form.querySelectorAll('input').forEach((input) => {
            if (!input.hasAttribute('aria-invalid')) {
                input.setAttribute('aria-invalid', 'false');
            }
        });

        form.addEventListener('blur', (event) => {
            const input = event.target;
            if (!input.matches?.('input')) {
                return;
            }
            if (!supportsUserInvalid) {
                const state = dirtyState.get(input) || { interacted: false, blurred: false };
                state.blurred = true;
                dirtyState.set(input, state);
                if (state.interacted) {
                    input.classList.toggle('user-invalid-fallback', !input.validity.valid);
                }
            }
            syncAria(input, true);
        }, true);

        form.addEventListener('input', (event) => {
            const input = event.target;
            if (!input.matches?.('input')) {
                return;
            }
            // Clear server-side error highlight once user edits the field
            if (input.getAttribute('aria-invalid') === 'true' && !flagged.has(input)) {
                input.setAttribute('aria-invalid', 'false');
                linkError(input, false);
            }
            if (!supportsUserInvalid) {
                const state = dirtyState.get(input) || { interacted: false, blurred: false };
                state.interacted = true;
                dirtyState.set(input, state);
                if (state.blurred) {
                    input.classList.toggle('user-invalid-fallback', !input.validity.valid);
                }
            }
            syncAria(input, false);
        });

        form.addEventListener('invalid', (event) => {
            const input = event.target;
            if (!supportsUserInvalid) {
                dirtyState.set(input, { interacted: true, blurred: true });
                input.classList.add('user-invalid-fallback');
            }
            announced.add(input);
            syncAria(input, false);
        }, true);
    });
};

const initMissionCards = () => {
    const list = document.querySelector('[data-mission-list]');
    if (!list) {
        return;
    }

    const cards = Array.from(list.querySelectorAll('[data-mission-card]'));
    const lockNotice = document.querySelector('[data-mission-lock-notice]');

    const selectCard = (targetCard) => {
        if (targetCard.dataset.locked === 'true') {
            if (lockNotice) {
                const req = targetCard.dataset.requires || 'misi sebelumnya';
                lockNotice.textContent = `Misi ini masih terkunci. Selesaikan ${req} terlebih dahulu untuk membukanya.`;
                lockNotice.classList.remove('hidden');
            }
            return;
        }

        if (lockNotice) {
            lockNotice.classList.add('hidden');
        }

        cards.forEach((card) => {
            if (card.dataset.locked === 'true') {
                return;
            }
            const isSelected = card === targetCard;
            card.dataset.selected = String(isSelected);

            const trigger = card.querySelector('.mission-select-trigger');
            if (trigger) {
                trigger.setAttribute('aria-pressed', String(isSelected));
            }

            const ctaWrap = card.querySelector('.mission-cta-wrap');
            if (ctaWrap) {
                ctaWrap.hidden = !isSelected;
            }
        });
    };

    cards.forEach((card) => {
        const trigger = card.querySelector('.mission-select-trigger');
        if (!trigger) {
            return;
        }
        trigger.addEventListener('click', () => {
            selectCard(card);
        });
    });
};

const boot = () => {
    initPasswordToggles();
    initAuthValidation();
    initMissionCards();

    if (document.querySelector('[data-workspace]')) {
        import('./workspace').then(({ initWorkspace }) => initWorkspace());
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
