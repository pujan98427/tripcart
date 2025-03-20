import Api from "../Api";

/*
Post Category
 */
export async function getPostCategory(payload)
{
    return await Api().get("post-categories", payload);
}

export async function getPostCategoryList()
{
    return await Api().get("post-category/get-post-category-list");
}

export async function getSinglePostCategory(slug)
{
    return await Api().get(`/post-categories/${slug}`);
}

export async function savePostCategory(formData)
{
    return await Api().post("post-categories", formData);
}

export async function updatePostCategoryData(slug, formData)
{
    return await Api().post(`/post-categories/${slug}`, formData);
}

export async function getParent()
{
    return await Api().post("/post/get-parent-data");
}

export async function getParentPostCategory()
{
    return await Api().get("/post-category/get-parent-post-categories");
}

export async function deletePostCategoryImage(formData)
{
    return await Api().post("/delete-post-category-image", formData);
}

export async function deletePostCategory(slug)
{
    return await Api().delete(`/post-categories/${slug}`);
}

export async function deleteMultiplePostCategory(formData)
{
    return await Api().post("/delete-selected-post-categories", formData);
}

/*
Post
 */
export async function getAllPosts(payload)
{
    return await Api().get("/posts", payload);
}
export async function getPost(slug)
{
    return await Api().get(`/posts/${slug}`);
}

export async function savePost(formData)
{
    return await Api().post("/posts", formData);
}

export async function modifyPost(slug, formData)
{
    return await Api().put(`/posts/${slug}`, formData);
}

export async function copyPost(formData)
{
    return await Api().post("/post/clone", formData);
}

export async function deletePostImage(formData)
{
    return await Api().post("/delete-post-image", formData);
}

export async function deleteMultiplePost(formData)
{
    return await Api().post("/delete-selected-posts", formData);
}
export async function deleteSinglePost(slug)
{
    return await Api().delete(`/posts/${slug}`);
}
