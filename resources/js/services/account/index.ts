import Api from "../Api";


export async function fetchUserData()
{
    return await Api().get("/user");
}
export async function updateProfile(formData)
{
    return await Api().post("/auth/update-profile", formData);
}

export async function updateAgencyProfile(formData)
{
    return await Api().post("/auth/update-agency-profile", formData);
}

export async function getAgencyProfile()
{
    return await Api().get("/auth/get-agency-profile", );
}

export async function checkUsername(formData)
{
    return await Api().post("/auth/check-username", formData);
}

export async function updatePassword(formData)
{
    return await Api().post("/auth/password-change", formData);
}

export async function deleteAgencyProfile(formData)
{
    return await Api().post("/auth/delete-agency-account", formData);
}
