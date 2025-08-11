import Api from "../Api";

/**
 * Webhooks Service
 * Provides methods to interact with webhook endpoints.
 */
export async function getAccessTypeLists() {
    return Api().get("/webhooks/access-type-lists");
}

// Get all webhooks
export async function getWebhooks() {
    return Api().get("/webhooks");
}

// Get a single webhook by ID
export async function getWebhook(code: string) {
    return Api().get(`/webhooks/${code}`);
}

// Create a new webhook
export async function createWebhook(formData) {
    return Api().post("/webhooks", formData);
}

// Update an existing webhook by ID
export async function updateWebhook(code, formData) {
    return Api().patch(`/webhooks/${code}`, formData);
}

// Delete a webhook by ID
export async function deleteWebhook(code) {
    return Api().delete(`/webhooks/${code}`);
}

// Change webhook status
export async function changeWebhookStatus(code, formData) {
    return Api().patch(`/webhooks/${code}/change-status`, formData);
}

// Change webhook message visible
export async function changeWebhookMessageVisible(code, formData) {
    return Api().patch(`/webhooks/${code}/change-message-visible`, formData);
}