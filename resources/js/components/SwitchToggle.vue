<script setup lang="ts">
import { ref } from 'vue';
import { Switch } from '@headlessui/vue';

/*interface propsInterface {
    enabled?: boolean;
}

const props = withDefaults(defineProps<propsInterface>(), {
    enabled: false,
});

const enabled = ref<boolean>(props.enabled);

const emit = defineEmits(['update:enabled']);

const toggleSwitch = () => {
    enabled.value = !enabled.value;
    emit('update:enabled', enabled.value);
}*/
const enabled = ref<boolean>(false);
</script>

<template>
    <Switch
        v-model="enabled"
        :class="[
            enabled ? 'bg-primary-100' : 'bg-primary-10',
            'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2',
        ]"
    >
        <span class="sr-only">Use setting</span>
        <span
            aria-hidden="true"
            :class="[
                enabled ? 'translate-x-5' : 'translate-x-0',
                'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out',
            ]"
        />
    </Switch>
</template>
