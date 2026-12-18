const initThemeToggles = () => {
    if (document.querySelector('[data-workspace]')) {
        return;
    }

    const toggles = Array.from(document.querySelectorAll('[data-theme-toggle]'));
    if (!toggles.length) {
        return;
    }

    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

    const getResolvedDark = () => {
        const meta = document.querySelector('meta[name="color-scheme"]');
        const content = meta?.getAttribute('content') || 'light dark';
        if (content === 'dark') {
            return true;
        }
        if (content === 'light') {
            return false;
        }
        return mediaQuery.matches;
    };

    const syncToggles = () => {
        const dark = getResolvedDark();
        toggles.forEach((toggle) => {
            toggle.checked = dark;
        });
    };

    toggles.forEach((toggle) => {
        toggle.addEventListener('change', () => {
            const meta = document.querySelector('meta[name="color-scheme"]');
            const targetScheme = toggle.checked ? 'dark' : 'light';
            const systemScheme = mediaQuery.matches ? 'dark' : 'light';

            try {
                if (targetScheme === systemScheme) {
                    localStorage.removeItem('neocode-color-scheme');
                    if (meta) {
                        meta.setAttribute('content', 'light dark');
                    }
                } else {
                    localStorage.setItem('neocode-color-scheme', targetScheme);
                    if (meta) {
                        meta.setAttribute('content', targetScheme);
                    }
                }
            } catch (e) {
                if (meta) {
                    meta.setAttribute('content', targetScheme);
                }
            }

            syncToggles();
        });
    });

    mediaQuery.addEventListener('change', syncToggles);
    window.addEventListener('storage', (event) => {
        if (event.key === 'neocode-color-scheme') {
            const meta = document.querySelector('meta[name="color-scheme"]');
            if (meta) {
                meta.setAttribute('content', event.newValue || 'light dark');
            }
            syncToggles();
        }
    });

    syncToggles();
};

const initTooltips = () => {
    const tooltips = Array.from(document.querySelectorAll('[data-tooltip]'));
    if (!tooltips.length) {
        return;
    }

    let activeTooltip = null;
    const pinnedState = new WeakSet();

    const positionTooltip = (wrapper) => {
        const panel = wrapper.querySelector('[data-tooltip-panel]');
        if (!panel) {
            return;
        }

        wrapper.dataset.align = 'center';
        const rect = panel.getBoundingClientRect();
        const gutter = 16;

        if (rect.left < gutter) {
            wrapper.dataset.align = 'start';
        } else if (rect.right > window.innerWidth - gutter) {
            wrapper.dataset.align = 'end';
        }
    };

    const closeTooltip = (wrapper) => {
        if (!wrapper) {
            return;
        }
        wrapper.dataset.open = 'false';
        const trigger = wrapper.querySelector('[data-tooltip-trigger]');
        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
        }
        pinnedState.delete(wrapper);
        if (activeTooltip === wrapper) {
            activeTooltip = null;
        }
    };

    const openTooltip = (wrapper, pinned = false) => {
        if (activeTooltip && activeTooltip !== wrapper) {
            closeTooltip(activeTooltip);
        }
        wrapper.dataset.open = 'true';
        const trigger = wrapper.querySelector('[data-tooltip-trigger]');
        if (trigger) {
            trigger.setAttribute('aria-expanded', 'true');
        }
        if (pinned) {
            pinnedState.add(wrapper);
        }
        activeTooltip = wrapper;
        positionTooltip(wrapper);
    };

    tooltips.forEach((wrapper) => {
        const trigger = wrapper.querySelector('[data-tooltip-trigger]');
        if (!trigger) {
            return;
        }

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            if (wrapper.dataset.open === 'true' && pinnedState.has(wrapper)) {
                closeTooltip(wrapper);
            } else {
                openTooltip(wrapper, true);
            }
        });

        wrapper.addEventListener('pointerenter', (event) => {
            if (event.pointerType === 'mouse') {
                openTooltip(wrapper, false);
            }
        });

        wrapper.addEventListener('pointerleave', (event) => {
            if (event.pointerType === 'mouse' && !pinnedState.has(wrapper)) {
                closeTooltip(wrapper);
            }
        });

        wrapper.addEventListener('focusin', () => {
            openTooltip(wrapper, false);
        });

        wrapper.addEventListener('focusout', (event) => {
            if (!wrapper.contains(event.relatedTarget)) {
                closeTooltip(wrapper);
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (activeTooltip && !activeTooltip.contains(event.target)) {
            closeTooltip(activeTooltip);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && activeTooltip) {
            const trigger = activeTooltip.querySelector('[data-tooltip-trigger]');
            closeTooltip(activeTooltip);
            trigger?.focus();
        }
    });
};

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

    const passwordChecks = {
        length: (value) => value.length >= 8 && value.length <= 72,
        uppercase: (value) => /[A-Z]/.test(value),
        lowercase: (value) => /[a-z]/.test(value),
        number: (value) => /\d/.test(value),
        symbol: (value) => /[^A-Za-z0-9\s]/.test(value),
    };

    const syncPasswordChecklist = (input) => {
        if (!input.id) {
            return;
        }
        const rulesList = document.querySelector(`[data-password-rules="${input.id}"]`);
        if (!rulesList) {
            return;
        }
        rulesList.querySelectorAll('[data-rule]').forEach((item) => {
            const check = passwordChecks[item.dataset.rule];
            if (check) {
                item.dataset.met = String(check(input.value));
            }
        });
    };

    const validateCustomConstraints = (input) => {
        if (input.dataset.passwordRule === 'strong') {
            syncPasswordChecklist(input);
            const value = input.value;

            if (value.length >= 8) {
                if (!passwordChecks.uppercase(value)) {
                    input.setCustomValidity('Kata sandi harus memuat minimal 1 huruf besar.');
                } else if (!passwordChecks.lowercase(value)) {
                    input.setCustomValidity('Kata sandi harus memuat minimal 1 huruf kecil.');
                } else if (!passwordChecks.number(value)) {
                    input.setCustomValidity('Kata sandi harus memuat minimal 1 angka.');
                } else if (!passwordChecks.symbol(value)) {
                    input.setCustomValidity('Kata sandi harus memuat minimal 1 simbol.');
                } else {
                    input.setCustomValidity('');
                }
            } else {
                input.setCustomValidity('');
            }
        }

        const matchTargetId = input.dataset.passwordMatch;
        if (matchTargetId) {
            const target = document.getElementById(matchTargetId);
            if (target && input.value !== '' && input.value !== target.value) {
                input.setCustomValidity('Konfirmasi kata sandi tidak sesuai dengan kata sandi.');
            } else {
                input.setCustomValidity('');
            }
        }
    };

    forms.forEach((form) => {
        form.querySelectorAll('input').forEach((input) => {
            if (input.type !== 'checkbox' && !input.hasAttribute('aria-invalid')) {
                input.setAttribute('aria-invalid', 'false');
            }
        });

        form.addEventListener('blur', (event) => {
            const input = event.target;
            if (!input.matches?.('input:not([type="checkbox"])')) {
                return;
            }
            validateCustomConstraints(input);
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
            if (!input.matches?.('input:not([type="checkbox"])')) {
                return;
            }
            if (input.getAttribute('aria-invalid') === 'true' && !flagged.has(input)) {
                input.setAttribute('aria-invalid', 'false');
                linkError(input, false);
            }
            validateCustomConstraints(input);
            if (input.id) {
                const dependent = form.querySelector(`[data-password-match="${input.id}"]`);
                if (dependent && dependent.value !== '') {
                    validateCustomConstraints(dependent);
                    syncAria(dependent, false);
                }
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

        form.addEventListener('submit', (event) => {
            form.querySelectorAll('input:not([type="checkbox"])').forEach(validateCustomConstraints);
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
                return;
            }
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = submitButton.dataset.submitLabel || 'Memproses...';
            }
        });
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
    initThemeToggles();
    initTooltips();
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
