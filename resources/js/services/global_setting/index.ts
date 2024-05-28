import Api from "../Api";

export async function fetchGlobalSettings()
{
    return await Api().get("/global-settings");
}
export async function storeGlobalSettings(colorSettings)
{
    return await Api().post("/global-settings", { color_settings: colorSettings.value});
}