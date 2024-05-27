export type MenuItem = {
    name: string;
    link?: string|null;
    custom_link?: string;
    gid: string;
    links?: Array<MenuItem>;
}

export type Navigation =  {
    slug: string;
    name: string;
    links: string;
}
