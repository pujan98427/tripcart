import Api from "../Api";

export async function deleteBlogPage(slug)
{
    return await Api().delete(`/blog-pages/${slug}`);
}

export async function fetchPages(payload)
{
    return await Api().get("/blog-pages", payload);
}

export async function fetchPage(slug)
{
    return await Api().get(`/blog-pages/${slug}`);
}

export async function storePage(payload)
{
    return await Api().post("/blog-pages", payload);
}

export async function updatePage(slug, payload)
{
    return await Api().put(`/blog-pages/${slug}`, payload);
}

export async function getParentData(slug)
{
    return await Api().post("/blog-page/get-parent-data", { slug: slug });
}
