export interface SocialPlatform {
    id: number;
    name: string;
    enabled: boolean;
    order: number;
    agency_id: number;
    created_at: string;
    updated_at: string;
}

export type SocialSharingResponse = SocialPlatform[];