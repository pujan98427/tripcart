import Api from "../Api";

export async function updateProfile(formData)
{
    return await Api().post("/auth/update-profile", formData);
}
export async function uploadAvatar(formData)
{
    return await Api().post("/auth/upload-avatar", formData);
}
