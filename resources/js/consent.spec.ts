import { afterEach, beforeEach, describe, expect, it } from 'vitest';
import { allows, CONSENT_KEY, needsDecision, reloadConsent, saveConsent } from '@/consent';
import { setLocale } from '@/i18n';

function setGlobalPrivacyControl(value: boolean | undefined): void {
    Object.defineProperty(navigator, 'globalPrivacyControl', { value, configurable: true });
}

describe('cookie consent', () => {
    beforeEach(() => {
        localStorage.clear();
        setGlobalPrivacyControl(undefined);
        reloadConsent();
    });

    afterEach(async () => {
        await setLocale('en');
        localStorage.clear();
        setGlobalPrivacyControl(undefined);
        reloadConsent();
    });

    it('asks first and allows no optional storage before a choice', () => {
        expect(needsDecision.value).toBe(true);
        expect(allows('preferences')).toBe(false);
    });

    it('remembers the language on this device only after it is allowed', async () => {
        await setLocale('ja');
        expect(localStorage.getItem('ctw.locale')).toBeNull();

        saveConsent(true);
        await setLocale('ko');
        expect(localStorage.getItem('ctw.locale')).toBe('ko');
        expect(needsDecision.value).toBe(false);
    });

    it('removes optional items when they are refused', () => {
        saveConsent(true);
        localStorage.setItem('ctw.locale', 'es');

        saveConsent(false);

        expect(allows('preferences')).toBe(false);
        expect(localStorage.getItem('ctw.locale')).toBeNull();
        expect(JSON.parse(localStorage.getItem(CONSENT_KEY) ?? '{}')).toMatchObject({ version: 1, preferences: false });
    });

    it('treats a Global Privacy Control signal as a refusal without asking', () => {
        setGlobalPrivacyControl(true);
        reloadConsent();

        expect(needsDecision.value).toBe(false);
        expect(allows('preferences')).toBe(false);
    });

    it('asks again when the saved choice is from an older version', () => {
        localStorage.setItem(CONSENT_KEY, JSON.stringify({ version: 0, preferences: true }));
        reloadConsent();

        expect(needsDecision.value).toBe(true);
        expect(allows('preferences')).toBe(false);
    });
});
