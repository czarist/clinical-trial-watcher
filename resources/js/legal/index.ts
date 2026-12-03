import { ref } from 'vue';
import { api } from '@/api/client';
import type { LocaleCode } from '@/i18n';

/** A paragraph, or a bulleted list. */
export type LegalBlock = string | { list: string[] };

export interface LegalSection {
    /** Stable anchor, the same in every language. */
    id: string;
    heading: string;
    body: LegalBlock[];
}

export interface LegalDocument {
    title: string;
    summary: string;
    sections: LegalSection[];
}

/** The terms of use, privacy policy and cookie policy in one language. */
export interface LegalDocuments {
    terms: LegalDocument;
    privacy: LegalDocument;
    cookies: LegalDocument;
}

export type LegalDocumentName = keyof LegalDocuments;

/** Public facts from GET /api/legal the documents are filled with. */
export interface LegalInfo {
    version: string;
    reviewed: boolean;
    minimum_age: number;
    app_name: string;
    operator: Record<string, string | null>;
}

const loaders = import.meta.glob<{ default: LegalDocuments }>('./documents/*.ts');

/** The documents in a language, falling back to English when a translation is missing. */
export async function loadLegalDocuments(code: LocaleCode): Promise<LegalDocuments> {
    const loader = loaders[`./documents/${code}.ts`] ?? loaders['./documents/en.ts'];
    if (!loader) throw new Error('The English legal documents are missing.');
    return (await loader()).default;
}

const info = ref<LegalInfo | null>(null);
let pending: Promise<LegalInfo> | null = null;

/** Loads the operator details once per page load. */
export function loadLegalInfo(): Promise<LegalInfo> {
    pending ??= api.get<{ data: LegalInfo }>('/legal').then((response) => (info.value = response.data));
    pending.catch(() => (pending = null));
    return pending;
}

/** Placeholders a document may use, and the operator field each one reads. */
const OPERATOR_FIELDS: Record<string, string> = {
    operator: 'name',
    address: 'address',
    country: 'country',
    registration: 'registration',
    contactEmail: 'contact_email',
    privacyEmail: 'privacy_email',
    dpo: 'data_protection_officer',
    euRepresentative: 'eu_representative',
    ukRepresentative: 'uk_representative',
    koreaAgent: 'korea_domestic_agent',
    chinaRepresentative: 'china_representative',
    governingLaw: 'governing_law',
};

/**
 * Fills {placeholders} with the operator details; a detail the operator has not configured
 * is shown with the given marker, so a missing value is visible instead of silently blank.
 */
export function fillLegalText(text: string, facts: LegalInfo, missing: string): string {
    return text.replace(/\{(\w+)\}/g, (match, name: string) => {
        if (name === 'app') return facts.app_name;
        if (name === 'minimumAge') return String(facts.minimum_age);
        if (name === 'version') return facts.version;
        const field = OPERATOR_FIELDS[name];
        if (field === undefined) return match;
        return facts.operator[field] ?? missing;
    });
}

/** Every placeholder name the documents may use (checked by the tests). */
export const LEGAL_PLACEHOLDERS = ['app', 'minimumAge', 'version', ...Object.keys(OPERATOR_FIELDS)];
