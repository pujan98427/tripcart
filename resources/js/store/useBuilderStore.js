import { defineStore } from "pinia";
import {  ref} from 'vue';
export const useBuilderStore = defineStore("useBuilderStore", {
    state: () => ({
        togglePredefineBlock:false
    }),
    actions: {
        openPredefineBlock(){
            this.togglePredefineBlock = true;
        },
        closePredefineBlock(){
            this.togglePredefineBlock = false;
        }
    },
})