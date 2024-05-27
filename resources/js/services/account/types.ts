export type Profile = {
    id: number|null;
    username: string;
    name: string;
    first_name: string;
    last_name: string;
    email: string;
    email_verified: string;
    avatar: string;
    agency_configured: string;
    signature: string;
    domain: string;
    has_custom_domain: string;
    custom_domain: string;
    currency: string;
    agency_domain: string;
    bio: string;
    facebook_link: string;
    instagram_link: string;
    twitter_link: string;
    linkedin_link: string;
    youtube_link: string;
    timezone_id: number;
    designation: string;
    created_at: string;
    updated_at: string;
}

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
}

export type Agency = {
    id: number|null;
    user_id: number|null;
    title: string|null;
    description: string|null;
    travel_category_id: number|null;
    custom_domain: string|null;
    currency: string|null;
    domain: string|null;
    has_custom_domain: boolean|null;
    country_id: number|null;
    phone_code: number|null;
    phone_number: number|null;
    address1: string|null;
    address2: string|null;
    city: string|null;
    state: string|null;
    zipcode: string|null;
    created_at: string|null;
    updated_at: string|null;
}

export type UpdateAgencyValidation = {
    title: string|null;
    country_id: number|null;
    phone_code: number|null;
    phone_number: number|null;
    address1: string|null;
    address2: string|null;
    city: string|null;
    state: string|null;
    zipcode: string|null;
}

export type PasswordUpdate = {
    old_password: string;
    new_password: string;
    new_password_confirmation: string;
}
