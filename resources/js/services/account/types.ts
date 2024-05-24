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
