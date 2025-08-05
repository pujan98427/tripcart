import Api from "../Api";

export async function getTripInsurance(tripSlug: string) {
    return await Api().get(`/trip/${tripSlug}/insurance`);
}

export async function saveTripInsurance(tripSlug: string, formData: any) {
    return await Api().post(`/trip/${tripSlug}/insurance`, formData);
}

export async function deleteTripInsurance(tripSlug: string) {
    return await Api().delete(`/trip/${tripSlug}/insurance`);
} 