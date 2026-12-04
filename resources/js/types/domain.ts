export type LocaleCode = 'km' | 'en';

export type PaginationMeta = {
    current_page: number;
    last_page: number;
    per_page?: number;
    total: number;
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type Paginated<T> = {
    data: T[];
    links: PaginationLink[];
    meta: PaginationMeta;
};

export type MediaAssetDto = {
    id: string;
    row_no: number;
    disk: string;
    path: string;
    url: string;
    original_name: string;
    mime_type: string;
    size_bytes: number;
    is_image: boolean;
    alt_km: string | null;
    alt_en: string | null;
    collection: string;
    created_at: string | null;
    deleted_at: string | null;
};

export type CategoryTranslationFields = {
    name: string;
    slug: string;
    description: string;
    meta_title: string;
    meta_description: string;
};

export type CategoryDto = {
    id: string;
    row_no: number;
    code: string | null;
    icon: string | null;
    is_active: boolean;
    name: string;
    slug: string;
    description: string | null;
    image?: MediaAssetDto | null;
    translations: Record<LocaleCode, CategoryTranslationFields>;
    created_at: string | null;
    deleted_at: string | null;
};

export type CropTranslationFields = {
    name: string;
    slug: string;
    summary: string;
    growth_stages_guide: string;
    meta_title: string;
    meta_description: string;
};

export type CropDto = {
    id: string;
    row_no: number;
    season_type: string | null;
    is_active: boolean;
    name: string;
    slug: string;
    summary: string | null;
    growth_stages_guide: string | null;
    image?: MediaAssetDto | null;
    translations: Record<LocaleCode, CropTranslationFields>;
    created_at: string | null;
    deleted_at: string | null;
};

export type PackagingVariant = {
    size: string;
    unit: string;
    sku_suffix?: string;
    price_note?: string;
};

export type NutrientItem = {
    symbol: string;
    name_en: string;
    name_km: string;
    percentage: string;
};

export type ApplicationScheduleItem = {
    stage_en: string;
    stage_km: string;
    dosage: string;
    method_en: string;
    method_km: string;
};

export type ProductTranslationFields = {
    name: string;
    slug: string;
    short_description: string;
    description: string;
    usage_instructions: string;
    safety_precautions: string;
    meta_title: string;
    meta_description: string;
};

export type ProductDto = {
    id: string;
    row_no: number;
    category_id: string;
    sku: string;
    npk_formula: string | null;
    formulation_type: string;
    packaging_variants: PackagingVariant[];
    nutrients: NutrientItem[];
    application_schedules: ApplicationScheduleItem[];
    gallery_image_ids: string[];
    is_featured: boolean;
    is_active: boolean;
    published_at: string | null;
    name: string;
    slug: string;
    short_description: string | null;
    description: string | null;
    usage_instructions: string | null;
    safety_precautions: string | null;
    meta_title: string | null;
    meta_description: string | null;
    category?: CategoryDto | null;
    crops?: CropDto[];
    primary_image?: MediaAssetDto | null;
    brochure_media?: MediaAssetDto | null;
    translations: Record<LocaleCode, ProductTranslationFields>;
    created_at: string | null;
    deleted_at: string | null;
};

export type PostTranslationFields = {
    title: string;
    slug: string;
    excerpt: string;
    content: string;
    meta_title: string;
    meta_description: string;
};

export type PostDto = {
    id: string;
    row_no: number;
    category_id: string | null;
    author_id: string | null;
    post_type: string;
    status: string;
    is_featured: boolean;
    published_at: string | null;
    title: string;
    slug: string;
    excerpt: string | null;
    content: string;
    category?: CategoryDto | null;
    author?: { id: string; name: string } | null;
    featured_image?: MediaAssetDto | null;
    translations: Record<LocaleCode, PostTranslationFields>;
    created_at: string | null;
    deleted_at: string | null;
};

export type CaseStudyTranslationFields = {
    title: string;
    slug: string;
    farmer_or_farm_name: string;
    summary: string;
    challenge: string;
    solution: string;
    results: string;
    meta_title: string;
    meta_description: string;
};

export type CaseStudyDto = {
    id: string;
    row_no: number;
    crop_id: string | null;
    product_id: string | null;
    province: string;
    yield_increase_percent: string | number | null;
    trial_date: string | null;
    is_featured: boolean;
    is_active: boolean;
    title: string;
    slug: string;
    farmer_or_farm_name: string | null;
    summary: string | null;
    challenge: string | null;
    solution: string | null;
    results: string | null;
    crop?: CropDto | null;
    product?: ProductDto | null;
    featured_image?: MediaAssetDto | null;
    translations: Record<LocaleCode, CaseStudyTranslationFields>;
    created_at: string | null;
    deleted_at: string | null;
};

export type DealerTranslationFields = {
    name: string;
    slug: string;
    address: string;
    working_hours: string;
    notes: string;
    meta_title: string;
    meta_description: string;
};

export type DealerDto = {
    id: string;
    row_no: number;
    province: string;
    district: string | null;
    phone: string;
    telegram: string | null;
    email: string | null;
    latitude: string | null;
    longitude: string | null;
    map_url: string | null;
    is_featured: boolean;
    is_active: boolean;
    name: string;
    slug: string;
    address: string;
    working_hours: string | null;
    notes: string | null;
    translations: Record<LocaleCode, DealerTranslationFields>;
    created_at: string | null;
    deleted_at: string | null;
};

export type InquiryDto = {
    id: string;
    row_no: number;
    product_id: string | null;
    inquiry_type: string;
    full_name: string;
    phone: string;
    email: string | null;
    company_or_farm: string | null;
    province: string | null;
    subject: string;
    message: string;
    status: string;
    admin_notes: string | null;
    locale: LocaleCode;
    product?: ProductDto | null;
    translations: Record<LocaleCode, HeroSlideTranslationFields>;
    created_at: string | null;
    deleted_at: string | null;
};

export type PermissionDto = {
    id: string;
    name: string;
    module: string;
    action: string;
};

export type RoleDto = {
    id: string;
    row_no: number;
    name: string;
    slug: string;
    description: string | null;
    is_system: boolean;
    permissions: PermissionDto[];
    created_at: string | null;
    deleted_at: string | null;
};

export type ActivityLogDto = {
    id: string;
    row_no: number;
    action: string;
    subject_type: string;
    subject_id: string | null;
    channel: string;
    ip_address: string | null;
    metadata: Record<string, unknown>;
    user: { id: string; name: string; email: string } | null;
    created_at: string | null;
    deleted_at: string | null;
};

export type SitePageSection = {
    title: string;
    body: string;
};

export type SitePageTranslationFields = {
    title: string;
    slug: string;
    subtitle: string;
    content: string;
    sections: SitePageSection[];
    meta_title: string;
    meta_description: string;
};

export type SitePageDto = {
    id: string;
    row_no: number;
    page_key: string;
    is_system: boolean;
    is_active: boolean;
    extra_data: Record<string, string | number | boolean | null>;
    title: string;
    slug: string;
    subtitle: string | null;
    content: string | null;
    sections: SitePageSection[];
    meta_title: string | null;
    meta_description: string | null;
    translations: Record<LocaleCode, SitePageTranslationFields>;
    created_at: string | null;
    deleted_at: string | null;
};

export type ThemeColorsDto = {
    primary: string;
    primary_hover: string;
    primary_soft: string;
    primary_deep: string;
    accent: string;
    accent_hover: string;
    background: string;
    surface: string;
    border: string;
    text: string;
    dark_background: string;
    dark_surface: string;
    dark_border: string;
};

export type HeroSlideTranslationFields = {
    badge: string;
    title: string;
    subtitle: string;
    cta_label: string;
    secondary_cta_label: string;
};

export type HeroSlideDto = {
    id: string;
    row_no: number;
    slide_type: 'hero' | 'product' | 'custom';
    image_id: string | null;
    product_id: string | null;
    cta_url: string | null;
    is_active: boolean;
    badge: string | null;
    title: string;
    subtitle: string | null;
    cta_label: string | null;
    secondary_cta_label: string | null;
    image?: MediaAssetDto | null;
    product?: ProductDto | null;
    translations: Record<LocaleCode, HeroSlideTranslationFields>;
    created_at: string | null;
    deleted_at: string | null;
};

export type SponsorDto = {
    id: string;
    row_no: number;
    name: string;
    name_km: string | null;
    logo_id: string | null;
    website_url: string | null;
    is_active: boolean;
    logo?: MediaAssetDto | null;
    created_at: string | null;
    deleted_at: string | null;
};

export type DisplaySettingsDto = {
    hero_max_slides: number;
    slideshow_autoplay: boolean;
    slideshow_interval_ms: number;
    slideshow_pause_on_hover: boolean;
    slideshow_show_controls: boolean;
    sponsors_enabled: boolean;
    sponsors_direction: 'ltr' | 'rtl';
    sponsors_speed_seconds: number;
    sponsors_pause_on_hover: boolean;
    sponsors_max_items: number;
    home_featured_products_limit: number;
    home_latest_posts_limit: number;
    home_case_studies_limit: number;
    home_show_categories: boolean;
    home_show_crops: boolean;
    admin_sidebar_style?: 'classic' | 'kroma';
};

export type SocialLinkDto = {
    id: string;
    row_no: number;
    platform: string;
    icon: string;
    icon_color?: string | null;
    custom_icon_id?: string | null;
    custom_icon?: MediaAssetDto | null;
    custom_icon_url?: string | null;
    label: string;
    label_km: string | null;
    url: string;
    handle: string | null;
    is_active: boolean;
    created_at: string | null;
    deleted_at: string | null;
};

export type SiteMenuItemDto = {
    key: string;
    label_en: string;
    label_km: string;
    href: string;
    visible: boolean;
};

export type SiteConfigDto = {
    site_name_en: string;
    site_name_km: string;
    site_tagline_en: string;
    site_tagline_km: string;
    logo_id: string | null;
    logo_url: string | null;
    show_theme_toggle: boolean;
    show_language_switcher: boolean;
    show_admin_button: boolean;
    menu_items: SiteMenuItemDto[];
    footer_about_en: string;
    footer_about_km: string;
    footer_copyright_en: string;
    footer_copyright_km: string;
    contact_phone: string;
    contact_email: string;
    contact_telegram: string;
    contact_address_en: string;
    contact_address_km: string;
    working_hours_en: string;
    working_hours_km: string;
    meta_title_en: string;
    meta_title_km: string;
    meta_description_en: string;
    meta_description_km: string;
    meta_keywords_en: string;
    meta_keywords_km: string;
    og_image_id: string | null;
    og_image_url: string | null;
    robots_index: boolean;
};
