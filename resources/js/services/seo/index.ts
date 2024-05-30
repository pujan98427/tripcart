import Api from "../Api";

export async function getSeoData()
{
    return await Api().get("/get-seo");
}

export async function updateSeoData(formData)
{
    return await Api().put("/seo", formData);
}

export async function getSeoSetting(pageId, pageType)
{
    return await Api().get(`/page-seo-settings/${pageId}/${pageType}`);
}

export async function getSocialSeoSetting(pageId, pageType, socialType)
{
    return await Api().get(`/page-social-seo-settings/${pageId}/${pageType}/${socialType}`);
}

export async function saveGeneralSeo(formData)
{
    return await Api().post("/page-seo-settings", formData);
}

export async function saveSocialSeo(formData)
{
    return await Api().post("/page-social-seo-settings", formData);
}

export async function deleteSocialSeo(socialId)
{
    return await Api().delete(`/page-social-seo-settings/${socialId}`);
}
