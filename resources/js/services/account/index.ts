import Api from "../Api";


export async function fetchUserData()
{
    return await Api().get("/user");
}
export async function updateProfile(formData)
{
    return await Api().post("/auth/update-profile", formData);
}
export async function checkUsername(formData)
{
    return await Api().post("/auth/check-username", formData);
}
