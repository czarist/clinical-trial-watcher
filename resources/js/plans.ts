import type { Plan } from '@/api/types';
import { formatPrice, t, type MessageKey } from '@/i18n';

/** What each current plan adds, in the order shown (account page and public pricing page). */
export const planFeatures: Record<string, MessageKey[]> = {
    Free: ['account.features.free.search', 'account.features.free.history', 'account.features.free.alerts'],
    'Pro AI': ['account.features.proAi.everything', 'account.features.proAi.digests', 'account.features.proAi.languages'],
    'Team AI': ['account.features.teamAi.everything', 'account.features.teamAi.team', 'account.features.teamAi.reports'],
};

/** "$19/month", or "$99/month per team" for the team plan, in the reader's language. */
export function planPrice(plan: Plan): string {
    if (plan.is_free) return formatPrice(0, plan.currency);
    const price = formatPrice(plan.price, plan.currency);
    return plan.name === 'Team AI' ? t('account.perTeamMonth', { price }) : t('account.perMonth', { price });
}
