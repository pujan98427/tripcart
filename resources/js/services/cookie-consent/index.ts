import Api from "@/services/Api";
import { CookieConsentData } from "./types";


export async function getCookieConsent() {
    return await Api().get('/cookie-consent');
}

export async function saveCookieConsent(payload: CookieConsentData) {
    return await Api().post('/cookie-consent', payload);
}

export async function updateCookieConsent(id: number, payload: CookieConsentData) {
    return await Api().put(`/cookie-consent/${id}`, payload);
}

export async function getCreateMeta() {
    return await Api().get('/cookie-consent/get-create-meta');
}