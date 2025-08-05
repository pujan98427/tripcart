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
export async function getWebhook(id) {
    return Api().get(`/webhooks/${id}`);
}

// Create a new webhook
export async function createWebhook(formData) {
    return Api().post("/webhooks", formData);
}

// Update an existing webhook by ID
export async function updateWebhook(id, formData) {
    return Api().patch(`/webhooks/${id}`, formData);
}

// Delete a webhook by ID
export async function deleteWebhook(id) {
    return Api().delete(`/webhooks/${id}`);
}

