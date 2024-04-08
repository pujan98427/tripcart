// @ts-check

export default {
    /**
     *
     * @param {HTMLInputElement | HTMLTextAreaElement} el
     */
    mounted(el) {
        el.addEventListener("keydown", (el) => {
            if (el.key.length === 1 && isNaN(Number(el.key))) {
                el.preventDefault();
            }
        });
    }
};
