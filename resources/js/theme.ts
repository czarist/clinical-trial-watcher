import { ref } from 'vue';
import { allows } from '@/consent';

/**
 * Light, dark or system color theme. The choice sets `data-theme` on the root element, which
 * switches the color tokens in app.css; "system" follows the device setting and its changes.
 * The choice is remembered on this device only when preferences storage is allowed; an early
 * script in app.blade.php applies it before the page draws, so it never flashes.
 */
export type ThemeChoice = 'light' | 'dark' | 'system';

export const THEME_KEY = 'ctw.theme';
export const THEMES: ThemeChoice[] = ['light', 'dark', 'system'];

function saved(): ThemeChoice {
    try {
        const value = globalThis.localStorage?.getItem(THEME_KEY);
        return THEMES.includes(value as ThemeChoice) ? (value as ThemeChoice) : 'system';
    } catch {
        return 'system';
    }
}

export const theme = ref<ThemeChoice>(saved());

function systemPrefersDark(): boolean {
    return globalThis.matchMedia?.('(prefers-color-scheme: dark)').matches ?? false;
}

/** The theme actually shown: the choice, or the device setting for "system". */
export function effectiveTheme(choice: ThemeChoice = theme.value): 'light' | 'dark' {
    if (choice === 'system') return systemPrefersDark() ? 'dark' : 'light';
    return choice;
}

function apply(): void {
    globalThis.document?.documentElement.setAttribute('data-theme', effectiveTheme());
}

export function setTheme(choice: ThemeChoice): void {
    theme.value = choice;
    try {
        if (allows('preferences') && choice !== 'system') globalThis.localStorage?.setItem(THEME_KEY, choice);
        else globalThis.localStorage?.removeItem(THEME_KEY);
    } catch {
        // Storage can be unavailable (private mode); the choice then lasts for this page only.
    }
    apply();
}

/** Applies the theme and follows the device setting while the choice is "system". */
export function startTheme(): void {
    apply();
    globalThis.matchMedia?.('(prefers-color-scheme: dark)').addEventListener?.('change', apply);
}
