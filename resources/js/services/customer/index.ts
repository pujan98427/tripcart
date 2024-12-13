import Api from "../Api";

export async function fetchCustomer() {
    return await Api().get(`/customers`);
}