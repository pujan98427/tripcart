import Api from "@/services/Api";

export async function socialLogin(provider) {
    return await Api().get(`/oauth/${provider}`);
}

export async function getCategories() {
    return await Api().get("/travel/categories");
}

export async function storeUserAgency(agency) {
    return await Api().post("/travel/agency", {
        title: agency.name,
        category: agency.category,
    }).then(response => {
        let isAgencyConfigured = true;
        localStorage.setItem("isAgencyConfigured", isAgencyConfigured.toString());
    });
}

export async function login(credentials) {
    return await Api().post("/login", credentials);
}

