import axios from "axios";
import { useRouter } from "vue-router";


export default () => {
    axios.defaults.baseURL = "/api/v1";
    let instance = axios.create();
    // instance.interceptors.response.use(
    //     response => response,
    //     (error) => {
    //         if (error.response.status === 403) {
    //             alert(403);
    //             const router = useRouter();
    //             router.push({ name: "dashboard" });
    //             return Promise.reject(error);
    //         }
    //         else {
    //             return Promise.reject(error);
    //         }
    //     },
    // );

    return instance;
};
