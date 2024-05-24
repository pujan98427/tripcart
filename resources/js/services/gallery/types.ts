export type Image = {
    id: number|null;
    title: string;
    caption: string;
    alt_text: string;
    width: string;
    height: string;
    size: string;
    path: string;
    created_at: string;
}

export type MediaLayout = {
    grid: boolean;
    list: boolean;
    bulkSelect: boolean;
}

export type ValidationErrorType = {
    title: Array<string>;
    caption: Array<string>;
    path: Array<string>;
    alt_text: Array<string>;
}

