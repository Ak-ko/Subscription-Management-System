import { Passkeys } from '@laravel/passkeys';

let booted = false;

export function bootPasskeys() {
    if (booted) {
        return;
    }

    booted = true;
    window.Passkeys = Passkeys;
    window.dispatchEvent(new CustomEvent('passkeys:ready'));
}

bootPasskeys();
