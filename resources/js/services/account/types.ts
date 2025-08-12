export type Profile = {
    id: number | null;
    slug: string | null;
    name: string | null;
    username: string | null;
    first_name: string | null;
    last_name: string | null;
    email: string | null;
    email_verified: boolean | null;
    new_user_email: string | null;
    new_user_email_verified: boolean | null;
    avatar: string | null;
    agency_configured: boolean | null;
    signature: string | null;
    domain: string | null;
    has_custom_domain: boolean | null;
    custom_domain: string | null;
    currency: string | null;
    agency_domain: string | null;
    subdomain_url: string | null;
    bio: string | null;
    facebook_link: string | null;
    instagram_link: string | null;
    twitter_link: string | null;
    linkedin_link: string | null;
    youtube_link: string | null;
    timezone_id: number | null;
    designation: string | null;
    created_at: string | null;
    updated_at: string | null;
    user_type: string | null;
    is_subscribed: boolean | null;
    has_subscription: boolean | null;
    is_active: boolean | null;
    agency: Agency | null;
    timezone: Timezone | null;
    permissions?: object | null;
    is_default_password: boolean | null;
    session_id: string | null;
    plansAndUsages: PlansAndUsages;
    agencies: Agency[];
};

export type PlansAndUsages = {
    accommodation: boolean;
    booking_fee: boolean;
    deposit_payment: boolean;
    email_size: number;
    email_used: number;
    email_used_percentage: number;
    storage_space: number;
    storage_used: number;
    storage_used_percentage: number;
    storage_used_unit: string;
    team_size: number;
    team_used: number;
    team_used_percentage: number;
    coupon_discount: boolean;
    custom_payment: boolean;
    access_credentials: boolean;
    webhooks: boolean;
    travel_insurance: boolean;
};

export type PublicProfile = {
    id: number | null;
    username: string | null;
    name: string | null;
    first_name: string | null;
    last_name: string | null;
    avatar: string | null;
    email: string | null;
    phone: string | null;
    bio: string | null;
    designation: string | null;
    facebook_link: string | null;
    instagram_link: string | null;
    twitter_link: string | null;
    linkedin_link: string | null;
    youtube_link: string | null;
    created_at: string | null;
};

export type Timezone = {
    id: number | null;
    text: string | null;
    value: string | null;
    abbr: string | null;
    offset: string | null;
    isdst: string | null;
};

export type Agency = {
    id?: number | null;
    user_id?: number | null;
    title?: string | null;
    description?: string | null;
    travel_category_id?: number | null;
    domain?: string | null;
    has_custom_domain?: boolean | null;
    custom_domain?: string | null;
    full_domain?: string | null;
    country_id?: number | null;
    currency?: string | null;
    address1?: string | null;
    address2?: string | null;
    city?: string | null;
    state?: string | null;
    zipcode?: string | null;
    phone_code?: {
        id: number | null;
        code: string | null;
        flag: string | null;
    } | null;
    phone_code_id?: number | null;
    phone_number?: string | null;
    country?: Country | null;
    language?: Language | null;
    website_info?: WebsiteInfo | null;
    site_password?: string | null;
    has_site_password?: boolean | null;
    accept_deposit_payment?: boolean | null;
    deposit_type?: string | null;
    deposit_value?: string | null;
    discount_on_full_payment?: boolean | null;
    discount_on_full_payment_value?: number | null;
    discount_on_full_payment_description?: string | null;
};

export type WebsiteInfo = {
    stage: string | null;
    tourType: string | null;
    categories: Array<any>;
    bookingNumber: string | null;
    customDomain: string | null;
    otherCategory: string | null;
};

export type Country = {
    id: number | null;
    name: string | null;
    iso2: string | null;
    iso3: string | null;
    phone_code: string | null;
    currency: string | null;
    currency_symbol: string | null;
    tld: string | null;
    native: string | null;
    flag_emoji: string | null;
};

export type Language = {
    id: number | null;
    name: string | null;
    flag_emoji: string | null;
};

export type UpdateAgencyValidation = {
    title: [];
    country_id: [];
    phone_code: [];
    phone_number: [];
    address1: [];
    address2: [];
    city: [];
    state: [];
    zipcode: [];
};

export type AgencyUserValidation = {
    first_name: [];
    last_name: [];
    email: [];
    designation: [];
};

export type PasswordUpdate = {
    old_password: string;
    new_password: string;
    new_password_confirmation: string;
};

export type UserAccess = {
    manage_posts: boolean;
    manage_pages: boolean;
    manage_tours: boolean;
    admin_access: boolean;
};

export type ListRequestPayload = {
    page: Number;
    filter: String;
    perPage: Number;
};

export type UpdateProfileValidation = {
    username?: Array<string>;
    first_name?: Array<string>;
    last_name?: Array<string>;
    email?: Array<string>;
    avatar?: Array<string>;
    bio?: Array<string>;
    facebook_link?: Array<string>;
    instagram_link?: Array<string>;
    twitter_link?: Array<string>;
    linkedin_link?: Array<string>;
    youtube_link?: Array<string>;
    timezone?: Array<string>;
};
