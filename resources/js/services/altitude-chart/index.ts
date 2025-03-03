import Api from "../Api";

export async function fetchAltitudeChartConfig() {
    return await Api().get(`/altitude-chart`);
}

export async function storeAltitudeChartConfig(payload) {
    return await Api().post(`/altitude-chart`, { ...payload });
}