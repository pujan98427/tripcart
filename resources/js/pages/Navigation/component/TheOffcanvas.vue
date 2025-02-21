<script setup lang="ts">
import Offcanvas from "@/components/Offcanvas.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { ref, computed, onMounted } from "vue";
import ValidationError from '@/components/ValidationError.vue';

interface PropsInterface {
    menuItems?: Array<MenuItemType>;
    name: string;
    link: string|null;
    custom_link: string|null;
    validation_error: string|null
}

const isCustomLink = ref<boolean>(false);

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "",
    link: "",
    custom_link: "",
    gid: "",
    validation_error:""
});

const selectedLink = ref<string>(props.link);

const emits = defineEmits<{
    (e: "close"): void;
    (e: "update:name", value: string): void;
    (e: "update:link", value: string): void;
    (e: "update:custom_link", value: string): void;
    (e: "update:gid", value: string): void;
    (e: "save"): void;
}>();
onMounted(() => {
    if(props.custom_link){
        isCustomLink.value = true;
    }
});
function updateFromDropDown(option: MenuItemType): void {
    if (props.name.trim() === "") {
        const cleanedLabel = option.label.replace('-  ', '').replace(/\s*\(.*?(day|days)\)/i, '');
        emits("update:name", cleanedLabel);
    }
    emits("update:gid", option.gid);
    emits("update:link", option.link);
    emits("update:custom_link", option.custom_link);
}

const processedMenus = computed(() => {
    let items = [];

    props.menuItems.forEach((i) => {
        items.push({
            label: i.label,
            link: i.link ?? null,
            selectable: !i.hasOwnProperty("links"),
            gid: !i.hasOwnProperty("links") ? i.gid : "",
        });

        if (i.hasOwnProperty("links")) {
            i.links.forEach((l) => {
                items.push({
                    label: l.hasOwnProperty('hasParent') ? l.hasParent ? '-  ' + l.label : l.label : l.label,
                    link: l.link ?? null,
                    selectable: true,
                    gid: l.gid,
                });
            });
        }
    });
    return items;
});

const disableSave = computed<boolean>(() => {
    return !(props.name.trim() !== "" && (props.link !== "" || props.custom_link !== ""));
});

</script>

<template>
    <Offcanvas title="Add menu item" @close="emits('close')">
        <div class="px-4 mt-4">
            <label class="font-medium text-sm" for="">Menu Title</label>
            <Input
                class="mt-1.5"
                type="text"
                placeholder="Enter menu title"
                :value="props.name"
                @input="emits('update:name', $event.target.value)"
            />
        </div>

        <div class="px-6">
            <div class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1">
                <span class="block flex-1">
                    <input id="container-width"
                           :value="false"
                           v-model="isCustomLink"
                           checked class="hidden peer"
                           type="radio"/>
                    <label class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                           for="container-width">
                        Page Link
                    </label>
                </span>
                <span class="block flex-1">
                    <input id="container-full"
                           :value="true"
                           v-model="isCustomLink"
                           class="hidden peer"
                           type="radio"
                    />
                    <label class="inline-block gap-2 py-2 rounded-lg cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 ease-in-out px-4 w-full text-center"
                           for="container-full"
                    >
                        Custom Link
                    </label>
                </span>
            </div>
        </div>
        <div class="px-4 mt-4" v-if="!isCustomLink">
            <label class="font-medium text-sm" for="">Page Link</label>
            <v-select
                class="w-full text-sm mt-1"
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
                <template #search="{ attributes, events }">
                    <input
                        v-bind="attributes"
                        v-on="events"
                        placeholder="search"
                        class="vs__search !bg-white"

                    />
                </template>
            </v-select>
        </div>
        <div class="px-4 mt-4" v-else>
            <label class="font-medium text-sm" for="">Custom Link</label>
            <Input
                class="mt-1.5"
                type="text"
                placeholder="https://example.com/link"
                :value="props.custom_link"
                @keydown="disableSave = false;"
                @input="emits('update:custom_link', $event.target.value);"
            />
            <ValidationError v-if="props.validation_error" :error="props.validation_error" />
        </div>

        <div class="fixed bottom-0 w-full">
            <div class="border-b border-base-30 mb-4"></div>
            <div class="px-4 flex items-center justify-between mb-4">
                <Button class="px-6 py-2" @button-clicked="emits('save')" :disabled="disableSave">Save</Button>
                <ButtonOutline class="px-6 py-2" @button-clicked="emits('close')">Cancel</ButtonOutline>
            </div>
        </div>
    </Offcanvas>
</template>
