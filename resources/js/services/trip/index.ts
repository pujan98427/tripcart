import Api from "../Api";

export async function createTripActivity(formData)
{
    return await Api().post("/trip/activities", formData);
}

export async function updateTripActivity(slug, formData)
{
    return await Api().put(`/trip/activities/${slug}`, formData);
}
export async function getTripActivity(slug)
{
    return await Api().get(`/trip/activities/${slug}`);
}

export async function deleteTripActivityImage(formData)
{
    return await Api().post("/trip/delete-activity-image", formData);
}
