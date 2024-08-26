import Api from "@/services/Api";

export async function getDomainData()
{
    return await Api().get("/domain");
}
export async function updateDomainData(formData)
{
    return await Api().put("/domain", formData);
}

export async function checkDomainConnection(formData)
{
    return await Api().post("/check-connection", formData);
}

