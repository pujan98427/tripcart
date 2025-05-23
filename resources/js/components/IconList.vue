<script setup lang="ts">
import solidIcons from '@/composables/solidIcons';
import '@fortawesome/fontawesome-free/css/all.css';
import { ref } from 'vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
interface IconProp {
    icon?: string;
    showText?: boolean;
}

interface IconOption {
    label: string;
    value: string;
}

const props = withDefaults(defineProps<IconProp>(), {
    icon: '',
    showText: true,
});
const selectedIcon = ref(props.icon);
defineEmits(['update:icon']);
</script>
<template>
    <v-select
        :options="solidIcons"
        v-model="selectedIcon"
        clearable
        select-on-tab
        class="iconList"
        @input="$emit('update:icon', $event.target.value)"
    >
        <template v-slot:no-options #footer>
            <span class="text-sm whitespace-nowrap py-2 px-4">No options available</span>
        </template>
        <!-- <font-awesome-icon :icon="options" /> -->
        <template #selected-option="option">
            <div class="flex gap-2 items-center">
                <i :class="`text-lg fas fa-${option.label}`"></i>
                <span v-if="props.showText">{{option.label}}</span>
            </div>
        </template>
        <template #option="option: IconOption" >
            <i :class="`fas fa-${option.label}`" :title="option.label"></i>
        </template>
    </v-select>
</template>
<style lang="scss" >
.iconList .vs__dropdown-toggle{
    --vs-border-radius:4px;
}
.iconList .vs__selected{
     --vs-selected-color:#4A5578;
}
.iconList .vs__dropdown-menu {

    li {
        @apply  border-b-0 p-1 text-center;
    }
}
</style>

