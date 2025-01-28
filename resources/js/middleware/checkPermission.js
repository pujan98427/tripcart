import { useAuthStore } from "@/store/useAuthStore";

const checkPermission = async (to, from, next) => {
    try {
        // Retrieve the user's permissions from the store
        const authStore = useAuthStore();
        if (Object.keys(authStore.user).length === 0) {
            await authStore.fetchUser();
        }
        const userPermissions = await authStore.user.permissions.permissions || [];
        const requiredPermissions = to.meta.permissions || [];

        // If no specific permissions are required, allow access
        if (requiredPermissions.length === 0) {
            return next();
        }

        // Check if the user has all required permissions
        const hasPermission = requiredPermissions.every((permission) => {
            return userPermissions.includes(permission) || userPermissions.includes("travel_admin");
        });

        if (hasPermission) {
            next(); // Proceed to the route
        } else {
            // Redirect to an unauthorized or error page
            next({ name: "forbidden" }); // Ensure "unauthorized" is defined in your routes
        }
    } catch (error) {
        console.error("Error in checkPermission middleware:", error);
        next({ name: "error" }); // Redirect to a general error page
    }
};

export default checkPermission;