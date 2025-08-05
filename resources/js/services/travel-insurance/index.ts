import Api from "../Api";

export async function getTravelInsurance() {
    return await Api().get("/travel-insurance");
}

export async function saveTravelInsurance(formData) {
    return await Api().post("/travel-insurance", formData);
}

export async function deleteTravelInsurancePlan(planSlug) {
    return await Api().delete(`/travel-insurance/plan/${planSlug}`);
}

export async function duplicateTravelInsurancePlan(formData) {
    return await Api().post("/travel-insurance/plan/duplicate", formData);
}
