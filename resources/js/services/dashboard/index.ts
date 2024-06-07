import Api from "../Api";

export async function fetchRecords()
{
    return await Api().get("/get-dashboard-records");
}

export async function getBookingsAndRevenues(date)
{
    return await Api().get("/get-dashboard-bookings/" + date);
}