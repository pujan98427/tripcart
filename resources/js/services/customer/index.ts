import Api from "../Api";

export async function fetchCustomer() {
    return await Api().get(`/customers`);
}
export async function dropCustomer(code='') {
    return await Api().delete(`/customers/${code}`);
}