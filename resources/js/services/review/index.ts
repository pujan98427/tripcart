import Api from "../Api";

export async function fetchReview()
{
    return await Api().get("/reviews");
}

export async function storeReview(formData)
{
    return await Api().post("/reviews", formData);
}

export async function fetchPlatformReviews(payload)
{
    return await Api().get("/rating-reviews", {params:payload});
}

export async function storeTripsByReviewId(payload)
{
    return await Api().post("/rating-reviews/assign-trips-to-review", payload);
}

export async function disableReview(reviewSlug)
{
    return await Api().post(`/rating-reviews/${reviewSlug}/disable-review`);
}

export async function syncPlatformReviews()
{
    return await Api().post("/rating-reviews/sync-platform-reviews");
}