import Api from "@/services/Api";

export async function getBookings(filter) {
    return await Api().get("/bookings", filter);
}

export async function getBookingBySlug(slug) {
    return await Api().get(`/bookings/${slug}`);
}

export async function fetchUpcomingTours(payload) {
    return await Api().get(`/bookings/upcoming-tours?filter=${payload.filter}`);
}
