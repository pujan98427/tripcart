import Api from "@/services/Api";

export async function getGlobalInclude(tripSlug='') {
    return await Api().get(`/global-includes?trip-slug=${tripSlug}`);
}

export async function getGlobalExclude(tripSlug='') {
    return await Api().get(`/global-excludes?trip-slug=${tripSlug}`);
}

export async function saveGlobalInclude(payload) {
    return await Api().post(`/global-includes`, payload);
}

export async function saveGlobalExclude(payload) {
    return await Api().post(`/global-excludes`, payload);
}

export async function deleteGlobalInclude(id) {
    return await Api().delete(`/global-includes/${id}`);
}

export async function deleteGlobalExclude(id) {
    return await Api().delete(`/global-excludes/${id}`);
}