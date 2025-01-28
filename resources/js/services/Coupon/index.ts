import Api from "@/services/Api";

export async function getCoupons(payload) {
    return await Api().get(`/coupon/list?status=${payload.status}&page=${payload.page}&search_coupon=${payload.search}`);
}

export async function saveCoupon(payload) {
    return await Api().post(`/coupon/save`, payload);
}

export async function getCoupon(couponId) {
    return await Api().get(`/coupon/get/${couponId}`);
}

export async function checkUniqueCode(couponCode) {
    return await Api().get(`/check-coupon-unique/${couponCode}`);
}

export async function getCreateMeta() {
    return await Api().get(`/coupon/get-create-meta`);
}

export async function deleteMultipleCoupons(payload) {
    return await Api().post(`/coupon/delete-coupon`, payload);
}
