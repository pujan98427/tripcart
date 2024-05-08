<script setup lang="ts">
import Offcanvas from "@/components/Offcanvas.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { ref, computed } from "vue";

interface AvailableMenuItems {
    label: string;
    link?: string;
    gid: string;
    links?: Array<Omit<AvailableMenuItems, "links">>;
}

interface PropsInterface {
    menuItems?: Array<AvailableMenuItems>;
    name: string;
    link: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "",
    link: "",
    gid: "",
});

const selectedLink = ref<string>(props.link);

const emits = defineEmits<{
    (e: "close"): void;
    (e: "update:name", value: string): void;
    (e: "update:link", value: string): void;
    (e: "update:gid", value: string): void;
    (e: "save"): void;
}>();

function updateFromDropDown(option: AvailableMenuItems): void {
    if (props.name.trim() === "") {
        emits("update:name", option.label);
    }
    emits("update:gid", option.gid);
    emits("update:link", option.link);
}

const processedMenus = computed(() => {
    let items = [];

    props.menuItems.forEach((i) => {
        items.push({
            label: i.label,
            link: i.link,
            selectable: !i.hasOwnProperty("links"),
            gid: !i.hasOwnProperty("links") ? i.gid : "",
        });

        if (i.hasOwnProperty("links")) {
            i.links.forEach((l) => {
                items.push({
                    label: l.hasOwnProperty('hasParent') ? l.hasParent ? '-  ' + l.label : l.label : l.label,
                    link: l.link,
                    selectable: true,
                    gid: l.gid,
                });
            });
        }
    });

    return items;
});

const disableSave = computed<boolean>(() => {
    if (props.name.trim() !== "" && props.link.trim() !== "") {
        return false;
    }

    return true;
});
</script>

<template>
    <Offcanvas title="Add menu item" @close="emits('close')">
        <div class="px-4 mt-6">
            <label class="font-medium text-sm" for="">Page</label>
            <v-select
                class="w-full text-sm"
                :options="processedMenus"
                clearable
                selectOnTab
                placeholder="Search or paste a link"
                v-model="selectedLink"
                :reduce="(option) => option.link"
                @option:selected="(opt) => updateFromDropDown(opt)"
                :selectable="(option) => option.selectable"
            >
                <template v-slot:option="option">
                    <span>{{ option.label }}</span>
                </template>
            </v-select>
        </div>
        <div class="px-4 mt-4">
            <label class="font-medium text-sm" for="">Name</label>
            <Input
                class="mt-1.5"
                type="text"
                placeholder="Enter Name"
                :value="props.name"
                @input="emits('update:name', $event.target.value)"
            />
        </div>
        <div class="fixed bottom-0 w-full">
            <div class="border-b border-base-30 mb-4"></div>
            <div class="px-4 flex items-center justify-between mb-4">
                <Button
                    class="px-6 py-2"
                    @button-clicked="emits('save')"
                    :disabled="disableSave"
                >
                    Save</Button
                >
                <ButtonOutline
                    class="px-6 py-2"
                    @button-clicked="emits('close')"
                    >Cancel
                </ButtonOutline>
            </div>
        </div>
    </Offcanvas>
</template>
