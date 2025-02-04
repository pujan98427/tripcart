import Api from "@/services/Api";

export async function importWordpressPosts(payload) {
    return await Api().post("/import/posts", payload);
}