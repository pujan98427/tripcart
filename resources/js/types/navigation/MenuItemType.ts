type MenuItemType = {
    name: string;
    link?: string|null;
    custom_link?: string;
    gid: string;
    links?: Array<MenuItemType>;
}
