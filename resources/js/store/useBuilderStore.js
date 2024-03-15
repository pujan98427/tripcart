import { defineStore } from "pinia";
import axios from "axios";
import { createToaster } from "@/toast/index.js";
import { ref } from "vue";

const toast = createToaster();
export const useBuilderStore = defineStore("useBuilderStore", {
    state: () => ({
        togglePredefineBlock: false,
        openSettingTab: false,
        activeTab : null,
        settings : null,
        settingTitle : null,
        contentBlocks: [],
        allBlocks: [],
        headerBlocks: [],
        allHeaderBlocks: [],
        footerBlocks: [],
        allFooterBlocks: [],
        pages:  ref([]),
        blocks:  ref([]),
        selectedPageId: ref(null),
        blockType: ref("header")
        color: "#2A85FF",
    }),
    actions: {
        openPredefineBlock() {
            this.togglePredefineBlock = true;
        },
        closePredefineBlock() {
            this.togglePredefineBlock = false;
        },
        travelColorPicker(newColor) {
            this.color = newColor.hex;
        },
        removeContentBlock(index) {
            this.contentBlocks = this.contentBlocks.filter(
                (block, __index) => index !== __index,
            );
        },
        changeSettingTab(tab) {
            this.activeTab = tab;
            this.settingTitle = tab.name;
            this.settings = tab.settings;
            this.openSettingTab = !this.openSettingTab;
        }
        setSelectedPageId(selectedPageId) {
            this.selectedPageId = selectedPageId;
        },
        fetchPages() {
            axios
                .get("/api/v1/pages")
                .then((response) => {
                    this.pages = response.data.data;
                })
                .catch((error) => {
                    toast.error(error.response.data.message);
                });
        },
        fetchBlocks() {
            axios
                .get("/api/v1/blocks")
                .then((response) => {
                    this.blocks = response.data.data;
                })
                .catch((error) => {
                    toast.error(error.response.data.message);
                });
        }
    },
});
