import Api from "@/services/Api";

export async function getAllTrips()
{
    return await Api().get("/trips/all-trips");
}

export async function getTrip(formData)
{
    return await Api().post("/trips/trips-page-builder", formData);
}

export async function getAllDestinations()
{
    return await Api().get("/trip/destinations/all-destinations");
}

export async function getAllReviewPlatforms()
{
    return await Api().get("/reviews/all-review-platforms");
}

export async function getAllPosts()
{
    return await Api().get("/posts/all-posts-list");
}

export async function getPost(formData)
{
    return await Api().post("/posts/post-page-builder", formData);
}

export async function getDestination(formData)
{
    return await Api().post("/trip/destinations-page-builder", formData);
}

export async function getAllActivities()
{
    return await Api().get("/get-trip-activities");
}

export async function getActivity(formData)
{
    return await Api().post("/trip/activities-page-builder", formData);
}

export async function getAllNavigations()
{
    return await Api().get("/navigations/get-navigation-lists");
}

export async function getNavigationList()
{
    return await Api().get("/navigations/lists");
}

export async function getNavigation()
{
    return await Api().get("/navigations");
}

export async function getSpecificNavigation(navigation_slug)
{
    return await Api().get(`/navigations-details/${navigation_slug}`);
}

export async function deleteUserPageBlock(userBlockId)
{
    return await Api().delete(`/user-page-blocks/${userBlockId}`);
}

export async function getAgencyPaymentGateways()
{
    return await Api().get("/payment-gateways/agency-payment-gateways");
}
