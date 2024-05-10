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
        layout_settings : null,
        style_settings : null,
        settingTitle : null,
        allBlocks: [],
        allHeaderBlocks: [],
        allFooterBlocks: [],
        headerBlocks: [],
        footerBlocks: [],
        pages:  ref([]),
        blocks:  ref([]),
        deleteBlockReference: [],
        deleteBlock:ref(false),
        selectedPageId: ref(null),
        selectedPageName: ref(null),
        userBlockType: ref("content"),
        color: "#FFFFFF",
        userBlockLayoutPosition: ref("top"),
        userBlockLayoutIndex: ref(null),
        loader:ref(true)
    }),
    getters: {
        pageBlocks:  (state) => state.userBlockLayouts,
        getPages: (state) => state.pages,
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
            this.settingTitle = tab.block_name;
            this.settings = tab.settings;
            this.layout_settings = tab.layout_settings;
            this.style_settings = tab.style_settings;
            this.openSettingTab = !this.openSettingTab;
        },
        removeContentBlock(index, userBlockId) {
            if(userBlockId === null){
                this.userBlockLayouts = this.userBlockLayouts.filter(
                    (block, __index) => index !== __index,
                );
                toast.success("Block deleted successfully");
                return;
            }

            axios
                .delete(`/api/v1/user-page-blocks/${userBlockId}`)
                .then(() => {
                    this.userBlockLayouts = this.userBlockLayouts.filter(
                        (block, __index) => index !== __index,
                    );
                    if(this.activeTab.id == userBlockId){
                        this.openSettingTab = false;
                    }
                    toast.success("Block deleted successfully");
                })
                .catch((error) => {
                    toast.error(error.response.data.message);
                });

        },
        setSelectedPageId(selectedPageId) {
            this.selectedPageId = selectedPageId;
        },
        setBlockType(blockType) {
            this.blockType = blockType;
        },
        fetchPages() {
            axios
                .get("/api/v1/pages")
                .then((response) => {
                    this.pages = response.data.data;

                    if( this.pages.length > 0){
                        this.setSelectedPageId(this.pages[0].id);
                        this.fetchUserPageBlocks(this.pages[0].id);
                        this.selectedPageName = this.pages[0].name;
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
                    this.loader= true;
                    this.blocks = response.data.data;
                })
                .catch((error) => {
                    toast.error(error.response.data.message);
                })
                .finally(() => {
                    this.loader= false;
                });
        },
        fetchUserPageBlocks(pageId) {
            axios
                .get(`/api/v1/user-page-blocks/${pageId}`)
                .then((response) => {
                    this.loader= true;
                    this.userBlockLayouts = response.data.data;
                })
                .catch((error) => {
                    toast.error(error.response.data.message);
                }).finally(() => {
                    this.loader= false;
                });
        },
        saveUserBlockLayouts() {
            console.log(this.userBlockLayouts);
            this.userBlockLayouts.map((userBlockLayout, index) => {
                userBlockLayout.order = index + 1;
                return userBlockLayout;
            });

            const formData = {
                "user_block_layouts": this.userBlockLayouts
            };
            console.log(formData);
            axios
                .post(`/api/v1/user-page-blocks/${this.selectedPageId}`, {...formData})
                .then((response) => {
                    this.userBlockLayouts = response.data.data;
                    console.log(this.userBlockLayouts);
                    toast.success("Page saved successfully");
                })
                .catch((error) => {
                    toast.error(error.response.data.message);
                });
        },
        addUserPageBlockLayout(blockLayout) {
            const blockLayoutBlock = this.blocks.find((block) => {
                if (block.id === blockLayout.block_id) {
                    document.body.style.overflow = "auto";
                    this.closePredefineBlock();
                    return block;
                }
            });

            let userBlockLayoutsSlot;
            if (this.userBlockLayoutIndex === null) {
                userBlockLayoutsSlot = this.userBlockLayouts.length - 1;
            } else if (this.userBlockLayoutIndex && this.userBlockLayoutPosition === "top") {
                userBlockLayoutsSlot = this.userBlockLayoutIndex;
            } else if (this.userBlockLayoutIndex && this.userBlockLayoutPosition === "bottom") {
                userBlockLayoutsSlot = this.userBlockLayoutIndex + 1;
            }

            const userBlockLayout = {
                block_layout_id: blockLayout.id,
                block_layout_count: blockLayoutBlock.layouts.length,
                block_id: blockLayoutBlock.id,
                block_name: blockLayoutBlock.name,
                block_type: blockLayoutBlock.type,
                id: null,
                identifier: blockLayout.identifier,
                name: blockLayout.name,
                order: null,
                page_id: this.selectedPageId,
                settings: null,
                layout_settings:blockLayoutBlock.layout_settings,
                style_settings:blockLayoutBlock.style_settings
            };

            this.userBlockLayouts.splice(userBlockLayoutsSlot, 0, userBlockLayout);
            this.userBlockLayoutIndex = null;
            this.userBlockLayoutPosition = "top";
            toast.success(blockLayoutBlock.name + " block added successfully");

            document.getElementById("userBlockLayout-" + userBlockLayoutsSlot).scrollIntoView({ behavior: "smooth" });
        },
        copyUserBlockLayout(index) {
            const originalUserBlockLayout = this.userBlockLayouts[index];
            if (!originalUserBlockLayout) {
                return;
            }

            const userBlockLayoutsSlot = index +1;
            const duplicateUserBlockLayout = JSON.parse(JSON.stringify(originalUserBlockLayout));
            this.userBlockLayouts.splice(userBlockLayoutsSlot, 0, duplicateUserBlockLayout);

            toast.success(duplicateUserBlockLayout.block_name + " block cloned successfully");
        },
        setSelectedPageName() {
            const selectedPage = this.pages.find(page => {
                if(page.id === this.selectedPageId){
                    return page;
                }
            });

            this.selectedPageName =  selectedPage.name;
        },
        resetDeleteBlock(){
            this.deleteBlockReference = [];
        }
    }
});
