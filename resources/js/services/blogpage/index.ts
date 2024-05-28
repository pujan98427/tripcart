import Api from "@/services/Api";


export async function getBlogPages(filter)
{
    return await Api().get("/blog-pages",{params:filter});
}
export async function deleteBlogPage(slug) {
    return await Api().delete(`/blog-pages/${slug}`);
}

export async function getSeo(){
    return await Api().get("/get-seo");
}

export async function deleteSelectedBlogPage(blogslug) {
    return await Api().post("/delete-selected-blog-pages", {
        blog_page_slugs: blogslug,
    });
}

export async function cloneBlogPage(slug) {
    return await Api().post("/blog-page/clone", { slug });
}

