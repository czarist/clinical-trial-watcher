import { computed, ref } from 'vue';

/**
 * The visitor's choice about optional browser storage. Essential items (the sign-in token,
 * the session and XSRF cookies, and this choice itself) are always used; optional items are
 * written only after the visitor allows them. The optional items are the language and the color
 * theme remembered on this device.
 *
 * Raise CONSENT_VERSION when an optional category is added, so everybody is asked again.
 */
export const CONSENT_VERSION = 1;
export const CONSENT_KEY = 'ctw.consent';

/** Optional browser storage items, by category, removed when the visitor refuses them. */
export const OPTIONAL_STORAGE: Record<ConsentCategory, string[]> = {
    preferences: ['ctw.locale', 'ctw.theme'],
};

export type ConsentCategory = 'preferences';

export interface ConsentChoice {
    version: number;
    preferences: boolean;
    decided_at: string;
}

const choice = ref<ConsentChoice | null>(read());

/** True when the browser sends a Global Privacy Control signal, which counts as a refusal. */
export function globalPrivacyControl(): boolean {
    return (globalThis.navigator as (Navigator & { globalPrivacyControl?: boolean }) | undefined)?.globalPrivacyControl === true;
}

function read(): ConsentChoice | null {
    try {
        const raw = globalThis.localStorage?.getItem(CONSENT_KEY);
        if (!raw) return null;
        const parsed = JSON.parse(raw) as Partial<ConsentChoice>;
        if (parsed.version !== CONSENT_VERSION || typeof parsed.preferences !== 'boolean') return null;
        return { version: parsed.version, preferences: parsed.preferences, decided_at: String(parsed.decided_at ?? '') };
    } catch {
        return null;
    }
}

/** The saved choice, or null when the visitor has not chosen yet (or the categories changed). */
export const consent = computed(() => choice.value);

// Read once per page load (the signal does not change while a page is open), and again on reload.
const gpc = ref(globalPrivacyControl());

/** Whether the banner should ask: no choice yet and no Global Privacy Control signal. */
export const needsDecision = computed(() => choice.value === null && !gpc.value);

/** Whether optional storage of a category may be used. Without an explicit choice the answer is no. */
export function allows(category: ConsentCategory): boolean {
    return choice.value?.[category] === true;
}

/** Saves the visitor's choice and removes optional items that are no longer allowed. */
export function saveConsent(preferences: boolean): void {
    const next: ConsentChoice = { version: CONSENT_VERSION, preferences, decided_at: new Date().toISOString() };
    choice.value = next;
    try {
        globalThis.localStorage?.setItem(CONSENT_KEY, JSON.stringify(next));
        for (const [category, keys] of Object.entries(OPTIONAL_STORAGE) as [ConsentCategory, string[]][]) {
            if (!next[category]) keys.forEach((key) => globalThis.localStorage?.removeItem(key));
        }
    } catch {
        // Storage can be unavailable (private mode); the choice then lasts for this page only.
    }
}

/** Re-reads the saved choice (tests, or another tab changed it). */
export function reloadConsent(): void {
    choice.value = read();
    gpc.value = globalPrivacyControl();
}
