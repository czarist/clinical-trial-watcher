import ar from 'flag-icons/flags/4x3/ar.svg';
import au from 'flag-icons/flags/4x3/au.svg';
import br from 'flag-icons/flags/4x3/br.svg';
import ca from 'flag-icons/flags/4x3/ca.svg';
import cz from 'flag-icons/flags/4x3/cz.svg';
import de from 'flag-icons/flags/4x3/de.svg';
import eg from 'flag-icons/flags/4x3/eg.svg';
import es from 'flag-icons/flags/4x3/es.svg';
import eu from 'flag-icons/flags/4x3/eu.svg';
import gb from 'flag-icons/flags/4x3/gb.svg';
import jp from 'flag-icons/flags/4x3/jp.svg';
import ke from 'flag-icons/flags/4x3/ke.svg';
import kr from 'flag-icons/flags/4x3/kr.svg';
import tw from 'flag-icons/flags/4x3/tw.svg';
import ua from 'flag-icons/flags/4x3/ua.svg';
import us from 'flag-icons/flags/4x3/us.svg';
import { localeTag, t, tx } from '@/i18n';

/** Flags bundled with the app (flag-icons, MIT): no picture is loaded from another site. */
const FLAGS = { ar, au, br, ca, cz, de, eg, es, eu, gb, jp, ke, kr, tw, ua, us } as const;
type Region = keyof typeof FLAGS;

/**
 * Where each registry is kept: a country, or "eu" for the European Union's registries. A
 * registry missing here (ISRCTN, which takes studies from any country) is shown as international.
 */
const REGISTRY_REGIONS: Record<string, Region> = {
    clinicaltrials_gov: 'us',
    nci_cts: 'us',
    euctr: 'eu',
    ctis: 'eu',
    orphanet: 'eu',
    drks: 'de',
    health_canada: 'ca',
    hra: 'gb',
    mfds: 'kr',
    cris: 'kr',
    rebec: 'br',
    reec: 'es',
    renis: 'ar',
    tfda: 'tw',
    umin: 'jp',
    moz_ukraine: 'ua',
    ppb_kenya: 'ke',
    eda_egypt: 'eg',
    sukl: 'cz',
    anzctr: 'au',
};

export interface RegistryPlace {
    /** Picture of the flag, or null for an international registry. */
    flag: string | null;
    /** The country or union, in the reader's language. */
    label: string;
}

export function registryPlace(source: string): RegistryPlace {
    const region = REGISTRY_REGIONS[source];
    if (!region) return { flag: null, label: t('registry.international') };
    let label: string = region.toUpperCase();
    try {
        label = new Intl.DisplayNames([localeTag.value], { type: 'region' }).of(label) ?? label;
    } catch {
        // Keep the code when the browser has no region names.
    }
    return { flag: FLAGS[region], label };
}

/** The app address of a study: the NCT number for ClinicalTrials.gov, else its registry and identifier there. */
export function studyPath(trial: { source: string; source_id: string; nct_id: string | null }): string {
    return trial.source === 'clinicaltrials_gov' && trial.nct_id
        ? `/studies/${trial.nct_id}`
        : `/studies/${trial.source}/${encodeURIComponent(trial.source_id)}`;
}

/**
 * Readable names for ClinicalTrials.gov vocabulary, in the reader's language, and the position
 * of each recruitment status on the study lifecycle shown by StatusTrack.
 */
export const MAIN_STATUSES = [
    'NOT_YET_RECRUITING',
    'RECRUITING',
    'ENROLLING_BY_INVITATION',
    'ACTIVE_NOT_RECRUITING',
    'COMPLETED',
    'SUSPENDED',
    'TERMINATED',
    'WITHDRAWN',
] as const;

export const PHASES = ['EARLY_PHASE1', 'PHASE1', 'PHASE2', 'PHASE3', 'PHASE4', 'NA'] as const;

export const STUDY_TYPES = ['INTERVENTIONAL', 'OBSERVATIONAL', 'EXPANDED_ACCESS'] as const;

/** Lifecycle stages, as message keys. */
export const LIFECYCLE = [
    'registry.lifecycle.notYetRecruiting',
    'registry.lifecycle.recruiting',
    'registry.lifecycle.active',
    'registry.lifecycle.completed',
] as const;

export type StageTone = 'progress' | 'stopped' | 'unknown';

/**
 * Index of the lifecycle stage reached, and whether the study stopped early.
 */
export function lifecycleStage(status: string | null): { index: number; tone: StageTone } {
    switch (status) {
        case 'NOT_YET_RECRUITING':
            return { index: 0, tone: 'progress' };
        case 'RECRUITING':
        case 'ENROLLING_BY_INVITATION':
            return { index: 1, tone: 'progress' };
        case 'ACTIVE_NOT_RECRUITING':
            return { index: 2, tone: 'progress' };
        case 'COMPLETED':
            return { index: 3, tone: 'progress' };
        case 'SUSPENDED':
            return { index: 1, tone: 'stopped' };
        case 'TERMINATED':
            return { index: 2, tone: 'stopped' };
        case 'WITHDRAWN':
            return { index: 0, tone: 'stopped' };
        default:
            return { index: -1, tone: 'unknown' };
    }
}

export const statusLabel = (status: string | null): string => (status ? tx(`registry.status.${status}`, status) : t('registry.statusNotReported'));

export const phaseLabel = (phases: string[]): string => phases.map((phase) => tx(`registry.phase.${phase}`, phase)).join(' / ');

export const studyTypeLabel = (type: string): string => tx(`registry.studyType.${type}`, type);
