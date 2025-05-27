import Api from "@/services/Api";

export async function getGlobalFaqs() {
    return await Api().get(`/global-faqs`);
}

export async function saveGlobalFaq(payload) {
    return await Api().post(`/global-faqs`, payload);
}

export async function deleteGlobalFaq(id) {
    return await Api().delete(`/global-faqs/${id}`);
}