export interface CustomBookingLink {
    enabled: boolean;
    type: 'external_link' | 'custom_html';
    link?: string;
    open_in_new_tab?: boolean;
    html_code?: string;
}

export interface CustomBookingLinkResponse {
    status: string;
    message?: string;
    data: CustomBookingLink;
}

// Example response when getting booking link
export interface GetCustomBookingLinkResponse {
    status: string;
    data: CustomBookingLink;
}

// Example response when updating booking link
export interface UpdateCustomBookingLinkResponse {
    status: string;
    message: string;
    data: CustomBookingLink;
}