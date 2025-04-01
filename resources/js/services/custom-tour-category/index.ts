import Api from "@/services/Api";

export interface CustomCategory {
    id?: number;
    title: string;
    order?: number;
}

export interface CategoryResponse {
    data: CustomCategory[];
    message: string;
}

export async function getCustomCategories() {
    return await Api().get<CategoryResponse>('/custom-tour-categories');
}

export async function updateCustomCategories(categories: CustomCategory[]) {
    return await Api().post<CategoryResponse>('/custom-tour-categories', { categories });
}