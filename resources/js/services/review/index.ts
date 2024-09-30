import Api from "../Api";

export async function fetchReview()
{
    return await Api().get("/reviews");
}

export async function storeReview(formData)
{
    return await Api().post("/reviews", formData);
}
