const THEME_STORAGE_KEY = 'theme.preference';

const themeOrder = ['light', 'dark', 'system'];

let saveTimer = null;
let booted = false;
let themeSyncRegistered = false;

function readStoredPreference() {
    return localStorage.getItem(THEME_STORAGE_KEY)
        ?? window.__theme?.server
        ?? localStorage.getItem('flux.appearance')
        ?? 'system';
}

function queueServerSave(preference) {
    if (! window.__theme?.saveUrl) {
        return;
    }

    clearTimeout(saveTimer);

    saveTimer = setTimeout(async () => {
        const token = document.querySelector('meta[name="csrf-token"]')?.content;

        if (! token) {
            return;
        }

        try {
            const response = await fetch(window.__theme.saveUrl, {
                method: 'PATCH',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ prefer_theme: preference }),
            });

            if (! response.ok) {
                return;
            }

            window.__theme.server = preference;
        } catch {
            //
        }
    }, 400);
}

export function persistAppearance(appearance) {
    if (! themeOrder.includes(appearance)) {
        return;
    }

    localStorage.setItem(THEME_STORAGE_KEY, appearance);

    if (appearance === 'system') {
        localStorage.removeItem('flux.appearance');
    } else {
        localStorage.setItem('flux.appearance', appearance);
    }

    queueServerSave(appearance);
}

function applyInitialAppearance() {
    if (typeof Alpine === 'undefined' || ! Alpine.flux) {
        return false;
    }

    const initial = readStoredPreference();

    Alpine.flux.appearance = initial;
    localStorage.setItem(THEME_STORAGE_KEY, initial);

    return true;
}

function registerThemeSync() {
    if (typeof Alpine === 'undefined' || themeSyncRegistered) {
        return;
    }

    themeSyncRegistered = true;

    Alpine.data('themeSync', () => ({
        setTheme(appearance) {
            if (typeof Alpine === 'undefined' || ! Alpine.flux) {
                return;
            }

            Alpine.flux.appearance = appearance;

            this.$nextTick(() => {
                persistAppearance(appearance);
            });
        },
    }));
}

export function bootTheme() {
    if (booted) {
        return;
    }

    registerThemeSync();

    if (! applyInitialAppearance()) {
        return;
    }

    booted = true;
}

document.addEventListener('alpine:init', registerThemeSync);
