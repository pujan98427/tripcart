import Api from "../Api";

export async function fetchGlobalSettings()
{
    return await Api().get("/global-settings");
}
export async function storeGlobalSettings(params)
{
    return await Api().post("/global-settings", {params});
}

export async function isWebsiteBuilderSaved()
{
    return await Api().get("/global-settings/is-saved");
}