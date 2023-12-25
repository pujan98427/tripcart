<script setup>
import { ref} from 'vue';
import solidIcons from '@/composables/solidIcons';
import vSelect from 'vue-select';
import '@fortawesome/fontawesome-free/css/all.css';
import "vue-select/dist/vue-select.css";
const selectedIcon = ref([]);
</script>
<template>
   
    <v-select v-model="selectedIcon" :options="solidIcons" clearable select-on-tab taggable >
        <!-- <font-awesome-icon :icon="options" /> -->
        <template #selected-option="option">
      <div >
        <i :class="`fas fa-${option.label}`"></i>
      </div>
    </template>
        <template #option="option">
            <i :class="`fas fa-${option.label}`"></i>
        </template>
    </v-select>
</template>