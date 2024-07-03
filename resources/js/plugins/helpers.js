export default {
    install(app) {
        app.config.globalProperties.$capitalize = function (str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        };

        app.config.globalProperties.$slug = function (name) {
            return name
                .trim()                     // Trim whitespace from start and end
                .toLowerCase()              // Convert to lowercase
                .replace(/\s+/g, '-')       // Replace spaces with hyphens
                .replace(/[^a-z0-9-]/g, '') // Remove any characters that are not alphanumeric or hyphens
                .replace(/-{2,}/g, '-');    // Replace multiple consecutive hyphens with a single hyphen
        };
    }
};