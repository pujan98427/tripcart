import Api from "../Api";

export async function getMenu()
{
    return await Api().get("/navigations");
}

export async function saveMenu(formData)
{
    return await Api().post("/navigations", formData);
}

export async function getNavigationList() {
    return await Api().get("/navigations/lists");
}
export async function getMenuBySlug(slug: string) {
    return await Api().get(`/navigations/${slug}`);
}

export async function updateMenuItem(slug: string, formData) {
    return await Api().put(`/navigations/${slug}`, formData);
}

export async function deleteMenu(slug: string) {
    return await Api().delete(`/navigations/${slug}`);
}
