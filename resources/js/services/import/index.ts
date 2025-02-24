import Api from "@/services/Api";

export async function importWordpressPosts(payload) {
    return await Api().post("/import/posts", payload);
}
export async function importWordpressPages(payload) {
    return await Api().post("/import/pages", payload);
}
export async function importWordpressTrips(payload) {
    return await Api().post("/import/trips", payload);
}

export async function fetchData(payload) {
    return await Api().post("/fetch-data", payload);
}

export async function fetchTourData(payload) {
    return await Api().post("/fetch-tour-data", payload);
}