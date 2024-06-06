import Api from "../Api";

export async function fetchRecords()
{
    return await Api().get("/get-dashboard-records");
}
