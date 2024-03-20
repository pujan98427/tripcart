import { defineStore } from "pinia";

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
    }),
    actions: {
        openPredefineBlock() {
            this.togglePredefineBlock = true;
        },
        closePredefineBlock() {
            this.togglePredefineBlock = false;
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
    },
});
