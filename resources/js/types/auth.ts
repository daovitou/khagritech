export type RoleSummary = {
    id: string;
    name: string;
    slug: string;
};

export type User = {
    id: string;
    row_no?: number;
    name: string;
    email: string;
    phone?: string | null;
    avatar_id?: string | null;
    avatar_url?: string | null;
    is_active: boolean;
    two_factor_enabled?: boolean;
    two_factor_confirmed_at?: string | null;
    roles: RoleSummary[];
    permissions?: string[];
    created_at?: string | null;
    deleted_at?: string | null;
};

export type Auth = {
    user: User | null;
    roles: string[];
    permissions: string[];
};
