import { useI18n } from './useI18n';

export function useValidation() {
    const { t } = useI18n();

    function isRequired(
        value: string | number | null | undefined,
    ): string | null {
        if (value === null || value === undefined || `${value}`.trim() === '') {
            return t('validation.required_field');
        }
        return null;
    }

    function isEmail(value: string, required = false): string | null {
        const trimmed = value.trim();
        if (!trimmed) {
            return required ? t('validation.required_field') : null;
        }
        const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmed);
        return ok ? null : t('validation.invalid_email');
    }

    function isPhone(value: string, required = false): string | null {
        const trimmed = value.trim();
        if (!trimmed) {
            return required ? t('validation.required_field') : null;
        }
        const ok = /^[0-9+\-\s()]{7,40}$/.test(trimmed);
        return ok ? null : t('validation.invalid_phone');
    }

    function isNonNegativeInt(value: unknown): string | null {
        const num = Number(value);
        if (!Number.isInteger(num) || num < 0) {
            return t('validation.non_negative_int');
        }
        return null;
    }

    function validateMediaFile(file: File | null): string | null {
        if (!file) {
            return t('validation.required_field');
        }
        const allowed = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'application/pdf',
        ];
        if (!allowed.includes(file.type)) {
            return t('validation.invalid_file_type');
        }
        if (file.size > 5 * 1024 * 1024) {
            return t('validation.file_too_large');
        }
        return null;
    }

    function slugify(input: string, suffix = ''): string {
        const base = input
            .trim()
            .toLowerCase()
            .replace(/[\s_]+/g, '-')
            .replace(/[^\p{L}\p{N}\p{M}-]+/gu, '')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
        return suffix && base ? `${base}-${suffix}` : base;
    }

    return {
        isRequired,
        isEmail,
        isPhone,
        isNonNegativeInt,
        validateMediaFile,
        slugify,
    };
}
