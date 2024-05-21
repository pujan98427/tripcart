import axios from "axios";

export default () => {
    axios.defaults.baseURL = "/api/v1";
    return axios.create();
};
