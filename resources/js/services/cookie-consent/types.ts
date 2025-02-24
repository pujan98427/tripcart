// Response interfaces
export interface CookieConsentResponse {
    id: number;
    consent_message: string;
    page_id: number;
    button_label: string;
    agency_id: number;
    page?: Page;
    created_at: string;
    updated_at: string;
}

export interface Page {
    id: number;
    title: string;
}

// Request payload interfaces
export interface CookieConsentData {
    consent_message: string;
    page_id: number;
    button_label: string;
}

// Meta data interface
export interface CreateMetaResponse {
    pages: Page[];
}

// Form state interface
export interface CookieConsentForm {
    id: number | null;
    consent_message: string;
    page_id: number | null;
    button_label: string;
}