// @ts-check

export default {
    /**
     *
     * @param {HTMLInputElement | HTMLTextAreaElement} el
     */
    mounted(el) {
        el.addEventListener("input", () => {
            el.style.height = `${el.scrollHeight}px`;
        });
    },
};
