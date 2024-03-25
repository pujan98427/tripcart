import { defineStore } from "pinia";

export const useBuilderStore = defineStore("useBuilderStore", {
    state: () => ({
        togglePredefineBlock: false,
        openSettingTab: false,
        activeTab : null,
        settings : null,
        layout_settings : null,
        style_settings : null,
        settingTitle : null,
        contentBlocks: [],
        allBlocks: [],
        headerBlocks: [],
        allHeaderBlocks: [],
        footerBlocks: [],
        allFooterBlocks: [],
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
            this.layout_settings = tab.layout_settings;
            this.style_settings = tab.style_settings;
            this.openSettingTab = !this.openSettingTab;
        }
    },
});
