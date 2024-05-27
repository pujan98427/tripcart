import Api from "../Api";

export async function getSeoData()
{
    return await Api().get("/get-seo");
}
