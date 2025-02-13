import Api from "../Api";

export async function getFeature()
{
    return await Api().get("/features");
}

export async function getFeatureWithRedirection(filter = null)
{
    return await Api().get("/features/feature-with-redirection", filter);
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

export async function bulkImportRedirections(params, config)
{
    return await Api().post("/features/redirection/bulk-import", params, config);
}

export async function saveBulkImportedRedirections(params)
{
    return await Api().post("/features/redirection/save-imported-redirections", params);
}
