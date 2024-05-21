import Api from "./Api";

export default {

    getMenu: function() {
        return Api().get("/navigations");
    },

    getMenuBySlug: function(slug) {
        return Api().get(`/navigations/${slug}`);
    },

    deleteMenu: function(slug) {
        return Api().delete(`/api/v1/navigations/${slug}`);
    }
};
