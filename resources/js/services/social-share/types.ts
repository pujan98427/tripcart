export interface SocialPlatform {
    id: number;
    name: string;
    enabled: boolean;
    order: number;
}

export interface SocialSharingResponse {
    platforms: SocialPlatform[];
}
