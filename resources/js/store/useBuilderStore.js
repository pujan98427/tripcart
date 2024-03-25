import { defineStore } from "pinia";
import axios from "axios";
import { createToaster } from "@/toast/index.js";
import { ref } from "vue";

const toast = createToaster();
export const useBuilderStore = defineStore("useBuilderStore", {
    state: () => ({
        togglePredefineBlock: false,
        contentBlocks: ref([]),
        userBlockLayouts: ref([]),
        openSettingTab: false,
        activeTab : null,
        settings : null,
        settingTitle : null,
        allBlocks: [],
        allHeaderBlocks: [],
        allFooterBlocks: [],
        headerBlocks: [],
        footerBlocks: [],
        pages:  ref([]),
        blocks:  ref([]),
        selectedPageId: ref(null),
        blockType: ref("header"),
        color: "#2A85FF",
    }),
    getters: {
        pageBlocks:  (state) => state.userBlockLayouts
    },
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
        changeSettingTab(tab) {
            this.activeTab = tab;
            this.settingTitle = tab.name;
            this.settings = tab.settings;
            this.openSettingTab = !this.openSettingTab;
        },
        removeContentBlock(index, userBlockId) {
            axios
                .delete(`/api/v1/user-page-blocks/${userBlockId}`)
                .then(() => {
                    this.userBlockLayouts = this.userBlockLayouts.filter(
                        (block, __index) => index !== __index,
                    );
                    toast.success("Block deleted successfully");
                })
                .catch((error) => {
                    toast.error(error.response.data.message);
                });

        },
        setSelectedPageId(selectedPageId) {
            this.selectedPageId = selectedPageId;
        },
        fetchPages() {
            axios
                .get("/api/v1/pages")
                .then((response) => {
                    this.pages = response.data.data;

                    if( this.pages.length > 0){
                        this.setSelectedPageId(this.pages[0].id);
                        this.fetchUserPageBlocks(this.pages[0].id);
                    }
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
        },
        fetchUserPageBlocks(pageId) {
            axios
                .get(`/api/v1/user-page-blocks/${pageId}`)
                .then((response) => {
                    this.userBlockLayouts = response.data.data;
                })
                .catch((error) => {
                    toast.error(error.response.data.message);
                });
        },
        addUserPageBlockLayout(blockLayoutId) {
            console.log("blockLayoutId", blockLayoutId);
            // const data = {
            //     "page_id":   this.selectedPageId,
            //     "block_layout_id": blockLayoutId
            // };
            //
            // axios
            //     .post("/api/v1/user-page-blocks", data)
            //     .then((response) => {
            //         this.userBlockLayouts = response.data.data;
            //     })
            //     .catch((error) => {
            //         toast.error(error.response.data.message);
            //     });
        }
    },
});
