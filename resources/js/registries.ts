import { api } from '@/api/client';
import type { PublicRegistry } from '@/api/types';

let request: Promise<PublicRegistry[]> | null = null;

/**
 * The registries studies come from. The list changes only with a deployment, so it is fetched
 * once per visit and shared by every page; a failed request is tried again next time.
 */
export function loadRegistries(): Promise<PublicRegistry[]> {
    request ??= api
        .get<{ data: PublicRegistry[] }>('/registries')
        .then((response) => response.data)
        .catch((error: unknown) => {
            request = null;
            throw error;
        });
    return request;
}

/** Forgets the shared list (tests). */
export function forgetRegistries(): void {
    request = null;
}
