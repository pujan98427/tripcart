import { defineStore } from "pinia";

import { createToaster } from "@/toast/index.js";
import { ref } from "vue";
import Api from "@/services/Api.ts";
import { deleteUserPageBlock } from "@/services/editor/index.ts";

const toast = createToaster();
export const useBuilderStore = defineStore("useBuilderStore", {
    state: () => ({
        togglePredefineBlock: false,
        contentBlocks: ref([]),
        userBlockLayouts: ref([]),
        openSettingTab: false,
        openGlobalSettingTab: false,
        agencyGlobalSettings: ref([]),
        openSeoSettingTab: false,
        showGlobalSettingTab: true,
        showSeoSettingTab: true,
        showPageSettingTab: true,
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
        async removeContentBlock(index, userBlockId) {
            if(userBlockId === null){
                this.userBlockLayouts = this.userBlockLayouts.filter(
                    (block, __index) => index !== __index,
                );
                toast.success("Block deleted successfully");
                return;
            }

            try{
                const response = await deleteUserPageBlock(userBlockId);
                this.userBlockLayouts = this.userBlockLayouts.filter(
                    (block, __index) => index !== __index,
                );
                if(this.activeTab.id == userBlockId){
                    this.openSettingTab = false;
                }
                toast.success("Block deleted successfully");
            }catch (error) {
                toast.error(error.response.data.message);
            }
           

        },
        setSelectedPageId(selectedPageId) {
            this.selectedPageId = selectedPageId;
        },
        setBlockType(blockType) {
            this.blockType = blockType;
        },
        fetchPages() {
            Api()
                .get("/pages")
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
            Api()
                .get("/blocks")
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
            Api()
                .get(`/user-page-blocks/${pageId}`)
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
            this.userBlockLayouts.map((userBlockLayout, index) => {
                userBlockLayout.order = index + 1;
                return userBlockLayout;
            });

            if(this.openGlobalSettingTab){
                const globalSettingsFormData = {
                    "params" : this.agencyGlobalSettings
                };
                
                Api()
                .post("/global-settings", {...globalSettingsFormData})
                .then((response) => {
                })
                .catch((error) => {
                    toast.error(error.response.data.message);
                });
            }

            const formData = {
                "user_block_layouts": this.userBlockLayouts
            };
            Api()
                .post(`/user-page-blocks/${this.selectedPageId}`, {...formData})
                .then((response) => {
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
                userBlockLayoutsSlot = this.userBlockLayouts.length - 3;
            } else if (this.userBlockLayoutIndex && this.userBlockLayoutPosition === "top") {
                userBlockLayoutsSlot = this.userBlockLayoutIndex;
            } else if (this.userBlockLayoutIndex && this.userBlockLayoutPosition === "bottom") {
                userBlockLayoutsSlot = this.userBlockLayoutIndex + 1;
            }

            let userBlockLayout = {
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

            userBlockLayout = JSON.parse(JSON.stringify(userBlockLayout));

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
