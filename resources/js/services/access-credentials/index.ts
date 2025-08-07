import Api from "../Api";

/**
 * API Access Credentials Service
 * Provides methods to interact with API access credentials endpoints.
 */

// Generate a new API secret
export async function generateApiSecret() {
    return Api().get("/api-access-credentials/generate-secret");
}

// Generate a new API key and secret
export async function generateApiKeyAndSecret() {
    return Api().get("/api-access-credentials/generate-api-key-and-secret");
}

// Create a new API key
export async function createApiKey(formData) {
    return Api().post("/api-access-credentials", formData);
}

// Update an existing API key by UUID
export async function updateApiKey(uuid, formData) {
    return Api().patch(`/api-access-credentials/${uuid}`, formData);
}

// Delete an API key by ID
export async function deleteApiKey(uuid) {
    return Api().delete(`/api-access-credentials/${uuid}`);
}

// Get all API keys
export async function getApiKeys() {
    return Api().get("/api-access-credentials");
}

// Get all access type lists
export async function getAccessTypeLists() {
    return Api().get("/api-access-credentials/access-type-lists");
}

// Alias for getApiKeys (for compatibility)
export async function fetchApiKeys() {
    return getApiKeys();
}

// Alias for getAccessTypeLists (for compatibility)
export async function fetchAccessTypeLists() {
    return getAccessTypeLists();
}

// Get a single API key by UUID
export async function getApiKey(uuid) {
    return Api().get(`/api-access-credentials/${uuid}`);
}

export async function changeApiKeyStatus(uuid, formData) {
    return Api().patch(`/api-access-credentials/${uuid}/change-status`, formData);
}