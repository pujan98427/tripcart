export type Image = {
    id: number|null;
    title: string;
    caption: string;
    alt_text: string;
    width: string;
    height: string;
    size: string;
    path: string;
    blur_hash: string;
    created_at: string;
    thumbnail: string;
}

export type ImageValidation = {
    id: [];
    title: [];
    caption: [];
    alt_text: [];
    width: [];
    height: [];
    size: [];
    path: [];
}

export type MediaLayout = {
    grid: boolean;
    list: boolean;
    bulkSelect: boolean;
}

export type ValidationErrorType = {
    title: [];
    caption: [];
    path: [];
    alt_text: [];
}

