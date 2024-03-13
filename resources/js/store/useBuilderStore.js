import { defineStore } from "pinia";

export const useBuilderStore = defineStore("useBuilderStore", {
    state: () => ({
        togglePredefineBlock: false,
        contentBlocks: [],
        allBlocks: [],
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
