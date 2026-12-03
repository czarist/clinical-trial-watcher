import { describe, expect, it } from 'vitest';
import { LOCALES } from '@/i18n';
import { fillLegalText, LEGAL_PLACEHOLDERS, type LegalBlock, type LegalDocuments, type LegalInfo } from '@/legal';
import en from '@/legal/documents/en';

const translations = import.meta.glob<{ default: LegalDocuments }>('./documents/*.ts', { eager: true });

const placeholders = (text: string): string[] => [...new Set(text.match(/\{\w+\}/g) ?? [])].sort();

/** The shape of a block: a paragraph, or a list of a given length. */
const shape = (block: LegalBlock): string => (typeof block === 'string' ? 'p' : `list:${block.list.length}`);
const texts = (block: LegalBlock): string[] => (typeof block === 'string' ? [block] : block.list);

const facts: LegalInfo = {
    version: '2026-12-02',
    reviewed: false,
    minimum_age: 18,
    app_name: 'Clinical Trial Watcher',
    operator: { name: 'Example Ltd', privacy_email: null },
};

describe('legal documents', () => {
    it('exist in every offered language with the structure and placeholders of the English text', () => {
        expect(Object.keys(translations).sort()).toEqual(LOCALES.map((item) => `./documents/${item.code}.ts`).sort());

        for (const [file, module] of Object.entries(translations)) {
            const translated = module.default;
            expect(Object.keys(translated).sort(), file).toEqual(Object.keys(en).sort());

            for (const name of Object.keys(en) as (keyof LegalDocuments)[]) {
                const source = en[name];
                const target = translated[name];
                expect(placeholders(target.title + target.summary), `${file} ${name} summary`).toEqual(placeholders(source.title + source.summary));
                expect(target.sections.map((section) => section.id), `${file} ${name}`).toEqual(source.sections.map((section) => section.id));

                source.sections.forEach((section, index) => {
                    const other = target.sections[index]!;
                    expect(other.heading.trim(), `${file} ${name} ${section.id} heading`).not.toBe('');
                    expect(other.body.map(shape), `${file} ${name} ${section.id}`).toEqual(section.body.map(shape));
                    section.body.forEach((block, blockIndex) => {
                        const translatedTexts = texts(other.body[blockIndex]!);
                        texts(block).forEach((text, textIndex) => {
                            expect(placeholders(translatedTexts[textIndex] ?? ''), `${file} ${name} ${section.id} block ${blockIndex}.${textIndex}`).toEqual(placeholders(text));
                        });
                    });
                });
            }
        }
    });

    it('only use placeholders the page can fill', () => {
        const used = new Set<string>();
        for (const document of [en.terms, en.privacy, en.cookies]) {
            [document.title, document.summary, ...document.sections.flatMap((section) => section.body.flatMap(texts))].forEach((text) =>
                placeholders(text).forEach((placeholder) => used.add(placeholder.slice(1, -1))),
            );
        }
        expect([...used].filter((name) => !LEGAL_PLACEHOLDERS.includes(name))).toEqual([]);
    });

    it('fill operator details and mark the ones not configured', () => {
        expect(fillLegalText('{app} is run by {operator} ({privacyEmail}), age {minimumAge}, {version} {unknown}', facts, '[missing]')).toBe(
            'Clinical Trial Watcher is run by Example Ltd ([missing]), age 18, 2026-12-02 {unknown}',
        );
    });
});
