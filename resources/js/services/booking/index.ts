import Api from "@/services/Api";

export async function getBookings(filter) {
    return await Api().get("/bookings", filter);
}

export async function getBookingBySlug(slug) {
    return await Api().get(`/bookings/${slug}`);
}

export async function fetchUpcomingTours(payload) {
    return await Api().get(`/bookings/upcoming-tours?filter=${payload.filter}&custom_from=${payload.customDate?.[0] ?? ''}&custom_to=${payload.customDate?.[1] ?? ''}`);
}

export async function deleteBooking(slug) {
    return await Api().delete(`/bookings/${slug}`);
}

export async function multiDeleteBooking(payload) {
    return await Api().post("/bookings/multi-delete", payload);
}

export async function saveManualBooking(booking, add_ons, rooms) {
    return await Api().post("/bookings/manual", { booking, add_ons, rooms });
}

export async function getNationalities() {
    return await Api().get("get-nationalities");
}