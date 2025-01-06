import Api from "@/services/Api";

export async function getCoupons(filter) {
    return await Api().get("/coupon/list", filter);
}

export async function saveCoupon(payload) {
    return await Api().post(`/coupon/save`, payload);
}

export async function checkUniqueCode(couponCode) {
    return await Api().get(`/check-coupon-unique/${couponCode}`);
}
