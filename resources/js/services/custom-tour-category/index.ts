import Api from "@/services/Api";

export interface CustomCategory {
    id: number;
    title: string;
    order: number;
}

export async function getCustomCategories() {
    return await Api().get<CustomCategory[]>('/custom-tour-categories');
}

export async function updateCustomCategories(categories: CustomCategory[]) {
    return await Api().post<{
        message: string;
        data: CustomCategory[];
    }>('/custom-tour-categories', { categories });
}