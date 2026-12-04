import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { Auth } from '@/types';

export function usePermissions() {
    const page = usePage<{ auth: Auth }>();

    const user = computed(() => page.props.auth?.user ?? null);
    const roles = computed(() => page.props.auth?.roles ?? []);
    const permissions = computed(() => page.props.auth?.permissions ?? []);

    function isSuperAdmin(): boolean {
        return roles.value.includes('super-admin');
    }

    function can(permission: string): boolean {
        if (!user.value) {
            return false;
        }
        if (isSuperAdmin()) {
            return true;
        }
        return permissions.value.includes(permission);
    }

    function canAny(list: string[]): boolean {
        return list.some((perm) => can(perm));
    }

    return {
        user,
        roles,
        permissions,
        isSuperAdmin,
        can,
        canAny,
    };
}
