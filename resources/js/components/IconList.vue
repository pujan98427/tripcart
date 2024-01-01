<script setup lang="ts">
import solidIcons from '@/composables/solidIcons';
import '@fortawesome/fontawesome-free/css/all.css';
import { ref } from 'vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
interface IconProp {
    icon?: string;
}

const props = withDefaults(defineProps<IconProp>(), {
    icon: '',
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
        taggable
        class="iconList"
        @input="$emit('update:icon', $event.target.value)"
    >
        <!-- <font-awesome-icon :icon="options" /> -->
        <template #selected-option="option">
            <div class="flex gap-1.5 items-center">
                <i :class="`fas fa-${option.label}`"></i>
                <span>{{option.label}}</span>
            </div>
        </template>
        <template #option="option" >
            <i :class="`fas fa-${option.label}`"></i>
        </template>
    </v-select>
</template>

