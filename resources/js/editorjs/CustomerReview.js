export default class CustomerReview {
    static get toolbox() {
        return {
            title: "Customer Review",
            icon:"<svg width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
                "<path d=\"M9.66536 1.89128V5.3334C9.66536 5.80011 9.66536 6.03346 9.75619 6.21172C9.83609 6.36852 9.96357 6.49601 10.1204 6.5759C10.2986 6.66673 10.532 6.66673 10.9987 6.66673H14.4408M5.4987 13.3333L7.16536 15L10.9154 11.25M9.66536 1.66667H5.33203C3.9319 1.66667 3.23183 1.66667 2.69705 1.93916C2.22665 2.17884 1.8442 2.56129 1.60451 3.0317C1.33203 3.56647 1.33203 4.26654 1.33203 5.66667V14.3333C1.33203 15.7335 1.33203 16.4335 1.60451 16.9683C1.8442 17.4387 2.22665 17.8212 2.69705 18.0609C3.23183 18.3333 3.9319 18.3333 5.33203 18.3333H10.6654C12.0655 18.3333 12.7656 18.3333 13.3003 18.0609C13.7707 17.8212 14.1532 17.4387 14.3929 16.9683C14.6654 16.4335 14.6654 15.7335 14.6654 14.3333V6.66667L9.66536 1.66667Z\" stroke=\"#111322\" stroke-width=\"1.39\" stroke-linecap=\"round\" stroke-linejoin=\"round\"/>\n" +
                "</svg>"
        };
    }

    constructor({ data, api, block, config }) {
        this.api = api;
        this.block = block;
        this.readOnly = config.readOnly;
        this.addCustomerReview = config.showCustomerReviewModal;
        this.data = {
            html: data.html || "",
            customerReviewIds: data.customerReviewIds || []
        };
        this.wrapper = document.createElement("div");
    }

    render() {
        this.wrapper.classList.add("customer-review-wrapper");
        this.wrapper.id = "customer-review-wrapper";

        if (this.data && this.data.customerReviewIds && this.data.customerReviewIds.length > 0) {
            this._addCustomerReview(this.data.html, this.data.customerReviewIds);
        } else {
            if (typeof this.addCustomerReview === "function") {
                this.addCustomerReview({
                    saveCustomerReview: this._addCustomerReview.bind(this)
                });
            }
        }
        return this.wrapper;
    }

    /**
     * Notify core that read-only mode is supported
     *
     * @returns {boolean}
     */
    static get isReadOnlySupported() {
        return true;
    }

    _addCustomerReview(html, customerReviewIds) {
        this.wrapper.innerHTML = html;
        this.data.html = html;
        this.data.customerReviewIds = customerReviewIds;
    }

    save() {
        return {
            customerReviewIds: this.data.customerReviewIds,
        };
    }
}
