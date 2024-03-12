import { defineStore } from "pinia";

export const useBuilderStore = defineStore("useBuilderStore", {
    state: () => ({
        togglePredefineBlock: false,
        contentBlocks: [],
    }),
    actions: {
        openPredefineBlock() {
            this.togglePredefineBlock = true;
        },
        closePredefineBlock() {
            this.togglePredefineBlock = false;
        },
    },
});
