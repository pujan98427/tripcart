import Api from "../Api";

/*
Post
 */
export async function getLeads(payload)
{
    return await Api().get("/leads", payload);
}
export async function getCustomForms()
{
    return await Api().get("/leads/custom-forms");
}
export async function getLead(slug)
{
    return await Api().get(`/leads/${slug}`);
}
export async function deleteSingleLead(slug)
{
    return await Api().delete(`/leads/${slug}`);
}
