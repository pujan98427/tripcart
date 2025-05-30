import Api from "../Api";

export async function getCheckoutFormTravelers()
{
    return await Api().get("/checkout-form/travelers");
}
export async function saveCheckoutFormTraveler(payload)
{
    return await Api().post("/checkout-form/travelers", payload);
}
export async function saveFormSettings(payload)
{
    return await Api().post("/checkout-form/travelers/settings", payload);
}