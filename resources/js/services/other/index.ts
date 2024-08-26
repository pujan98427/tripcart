import Api from "../Api";

export async function getCountries()
{
    return await Api().get("/countries");
}

export async function getTimezones()
{
    return await Api().get("/timezones");
}
