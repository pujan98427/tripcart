import Api from "@/services/Api";
import type { SocialPlatform, SocialSharingResponse } from "./types";

export async function getSocialSharing() {
    return await Api().get<SocialSharingResponse>('/social-sharing');
}

export async function updateSocialSharing(platforms: SocialPlatform[]) {
    return await Api().post('/social-sharing', { platforms });
}