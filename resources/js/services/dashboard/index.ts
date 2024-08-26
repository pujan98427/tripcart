import Api from "../Api";

export async function fetchRecords()
{
    return await Api().get("/get-dashboard-records");
}

export async function getBookingsAndRevenues(date, type = null, dates = [])
{
    return await Api().get("/get-dashboard-bookings/" + date, {params: {type: type, dates: dates}});
}