import Api from "../Api";

export async function getAllActivities(payload)
{
    return await Api().get("/trip/activities", payload);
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
