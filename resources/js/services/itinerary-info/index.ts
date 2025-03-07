import Api from "../Api";

export async function fetchItineraryInfo() {
    return await Api().get(`/itinerary-info`);
}

export async function storeItineraryInfo(payload) {
    return await Api().post(`/itinerary-info`, { ...payload });
}

export async function destroyItineraryInfo(id) {
    return await Api().delete(`/itinerary-info/${id}`);
}