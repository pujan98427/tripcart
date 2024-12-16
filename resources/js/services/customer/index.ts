import Api from "../Api";

export async function fetchCustomer(payload={}) {
    return await Api().post(`/customers`,payload);
}
export async function dropCustomer(code='') {
    return await Api().delete(`/customers/${code}`);
}