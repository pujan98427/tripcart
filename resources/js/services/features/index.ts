import Api from "../Api";

export async function getFeature()
{
    return await Api().get("/features");
}

export async function storeFeature(params)
{
    return await Api().post("/features", params);
}

export async function updateStatus(type)
{
    return await Api().post("/features/status", type);
}

export async function deleteMultiRedirection(redirects)
{
    return await Api().post("/features/redirection/multi-delete", { redirect: redirects });
}
