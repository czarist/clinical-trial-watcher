import { mount } from '@vue/test-utils';
import { afterEach, describe, expect, it, vi } from 'vitest';
import ThemeSelect from '@/components/ThemeSelect.vue';
import { saveConsent } from '@/consent';
import { effectiveTheme, setTheme, startTheme, theme, THEME_KEY } from '@/theme';

function deviceDark(dark: boolean): void {
    vi.stubGlobal('matchMedia', (query: string) => ({ matches: dark && query.includes('dark'), media: query, addEventListener: vi.fn() }));
}

describe('color theme', () => {
    afterEach(() => {
        setTheme('system');
        localStorage.clear();
        vi.unstubAllGlobals();
    });

    it('follows the device for "system" and the choice otherwise', () => {
        deviceDark(true);
        expect(effectiveTheme('system')).toBe('dark');
        expect(effectiveTheme('light')).toBe('light');

        startTheme();
        expect(document.documentElement.dataset.theme).toBe('dark');

        setTheme('light');
        expect(document.documentElement.dataset.theme).toBe('light');
    });

    it('remembers the choice only when preferences storage is allowed', () => {
        deviceDark(false);
        saveConsent(false);
        setTheme('dark');
        expect(localStorage.getItem(THEME_KEY)).toBeNull();
        expect(document.documentElement.dataset.theme).toBe('dark');

        saveConsent(true);
        setTheme('dark');
        expect(localStorage.getItem(THEME_KEY)).toBe('dark');

        saveConsent(false);
        expect(localStorage.getItem(THEME_KEY)).toBeNull();
    });

    it('offers light, dark and system, or one button that moves to the next choice', async () => {
        deviceDark(false);
        const group = mount(ThemeSelect);
        await group.get('button[aria-label="Dark"]').trigger('click');
        expect(theme.value).toBe('dark');
        expect(group.get('button[aria-label="Dark"]').attributes('aria-pressed')).toBe('true');

        const compact = mount(ThemeSelect, { props: { compact: true } });
        expect(compact.get('button').attributes('aria-label')).toBe('Theme: Dark');
        await compact.get('button').trigger('click');
        expect(theme.value).toBe('system');
        await compact.get('button').trigger('click');
        expect(theme.value).toBe('light');
    });
});
