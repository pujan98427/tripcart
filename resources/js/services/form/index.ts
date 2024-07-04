import Api from "../Api";

export async function customFormDetail(slug) {
    return await Api().post(`custom-form/${slug}`);
}
export async function saveCustomForm(formData) {
    console.log(formData);
    
    // return await Api().post("save-custom-form", formData);
}

