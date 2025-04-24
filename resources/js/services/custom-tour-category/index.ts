import Api from "@/services/Api";

export async function getCustomCategory(slug: string) {
    return await Api().get(`/custom-tour-categories/${slug}`);
}

export async function createCustomCategory(payload) {
    return await Api().post(`/custom-tour-categories`, payload);
}

export async function arrangeCustomCategory(payload) {
    return await Api().post(`/custom-tour-categories/arrange`, payload);
}

export async function updateCustomCategory(id: number, payload) {
    return await Api().patch(`/custom-tour-categories/${id}`, payload);
}

export async function deleteCustomCategory(id: number) {
    return await Api().delete(`/custom-tour-categories/${id}`);
}

export async function getCustomCategories() {
    return await Api().get(`/custom-tour-categories`);
}

export async function dropSubCategory(id: number) {
    return await Api().delete(`/custom-tour-categories/sub-categories/${id}`);
}