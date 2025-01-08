import Api from "@/services/Api";

export async function getCoupons(payload) {
    return await Api().get(`/coupon/list?status=${payload.status?.value}&page=${payload.page}&search_coupon=${payload.search}`);
}

export async function saveCoupon(payload) {
    return await Api().post(`/coupon/save`, payload);
}

export async function checkUniqueCode(couponCode) {
    return await Api().get(`/check-coupon-unique/${couponCode}`);
}

export async function getCreateMeta() {
    return await Api().get(`/coupon/get-create-meta`);
}
