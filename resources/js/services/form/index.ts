import Api from "../Api";

export async function fetchForms(searchKey='') {
    return await Api().get(`custom-forms`, {params: {searchKey: searchKey}});
}
export async function fetchFormDetails(slug) {
    return await Api().get(`custom-forms/${slug}`);
}
export async function cloneForm(slug) {
    return await Api().patch(`custom-forms/${slug}/clone`);
}
export async function saveCustomForm(formData) {
    return await Api().post("custom-forms", formData);
}
export async function updateForm(slug, formData) {
    return await Api().patch(`custom-forms/${slug}`,{...formData});
}
export async function deleteFormField(form_slug, field_slug) {
    return await Api().delete(`custom-forms/${form_slug}/fields/${field_slug}`);
}
export async function deleteSelectedForms(slugs) {
    return await Api().delete(`custom-forms/selected`, {data: {slugs: slugs}});
}
export async function deleteForm(slug) {
    return await Api().delete(`custom-forms/${slug}`);
}

export async function fetchFromAddress(agency_id) {
    return await Api().get(`custom-forms/email-detail/${agency_id}`);
}