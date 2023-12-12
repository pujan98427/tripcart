import { computed, ref } from "vue";

export const useAuthStore = defineStore("useAuthStore", () => {
    const fetched = ref(false);
    const authenticated = ref(false);
    const user = ref({
        name: "",
        email: "",
        name: "",
        email: "",
        email_verified_at: null,
    });

    const isAuthenticated = computed(() => {
        return authenticated.value;
    });

    const isFetched = computed(() => {
        return fetched.value;
    });

    const isVerified = computed(() => {
        return user.value.email_verified_at !== null;
    });
    });

    const fetchUser = () => {
        fetched.value = true;
        axios
            .get("/api/user")
            .get("/api/user")
            .then((res) => {
                user.value = res.data;
                authenticated.value = true;
            })
            .catch((err) => {
                console.log(err);
                console.log(err);
            });
    };
    };

    const getUser = () => {
    const getUser = () => {
        return new Promise((resolve, reject) => {
            axios
                .get("/api/user")
                .then((data) => {
                    user.value = data.data;
                    resolve(user);
                })
                .catch((error) => {
                    reject(error);
                })
                .finally(() => {});
                .finally(() => {});
        });
    };
    };

    const deAuthenticateUser = () => {
        authenticated.value = false;
        fetched.value = false;
        user.value = {
            name: "",
            email: "",
            email_verified_at: null,
            name: "",
            email: "",
            email_verified_at: null,
        };
    };
    };

    return {
        user,
        fetchUser,
        getUser,
        isAuthenticated,
        isFetched,
        isVerified,
        deAuthenticateUser,
    };
});
