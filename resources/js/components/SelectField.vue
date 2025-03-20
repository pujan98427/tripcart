<script lang="ts" setup>
import { computed } from 'vue';
import {
    Listbox,
    ListboxButton,
    ListboxOption,
    ListboxOptions,
} from '@headlessui/vue';
import { CheckIcon, ChevronUpDownIcon } from '@heroicons/vue/20/solid';

interface PropsInterface {
    lists: Array<typeof T>;
    valueKey: string;
    nameKey: string;
    modelValue: string | boolean | object;
    time?:boolean;
    buttonClass?: string;
    listClass?: string;
    top?:boolean;
}
const props = defineProps<PropsInterface>();

const selectedList = computed<string>(() => {
    const selected = props.lists.find(
        (l) => l[props.valueKey] === props.modelValue,
    );
    if (!selected) {
        return '';
    }
    return selected[props.nameKey];
});
</script>

<template>
    <Listbox
        as="div"
        :modelValue="props.modelValue"
        @update:modelValue="(value) => $emit('update:modelValue', value)"
    >
        <div class="relative">
            <ListboxButton
                class="relative w-full cursor-default rounded  py-2.5 font-normal  text-left shadow-1 h-11   focus:outline-1 focus:outline focus:outline-primary-40 focus-visible:shadow-[0_0_0_4px_rgba(26,147,147,0.1)] focus:shadow-[0_0_0_4px_rgba(26,147,147,0.1)]  sm:leading-6"
                :class="time ? 'bg-primary-100 text-white rounded-l-[0] pl-2.5 pr-8 font-medium text-[15px]' : buttonClass ? buttonClass : 'bg-white  border border-dark text-base-100 sm:text-sm pl-4 pr-10'"
            >
                <span class="block truncate">{{ selectedList }}</span>
                <span
                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2"
                >
                    <ChevronUpDownIcon
                        class="h-5 w-5 "
                        :class="time ? 'text-white' : 'text-gray-400'"
                        aria-hidden="true"
                    />
                </span>
            </ListboxButton>

            <transition
                leave-active-class="transition ease-in duration-100"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <ListboxOptions
                    class="absolute z-10 mt-1 max-h-60 small-scroll w-full overflow-auto rounded-lg bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm"
                    :class="['static-class', listClass, top ? 'bottom-[50px]' : '']"
                >
                    <ListboxOption
                        as="template"
                        v-for="(list, index) in props.lists"
                        :key="index"
                        :value="list[props.valueKey]"
                        v-slot="{ active, selected }"
                    >
                        <li
                            :class="[
                                active
                                    ? 'bg-primary-100 text-white'
                                    : 'text-base-100',
                                     time ? 'pl-6' : ' pl-8 pr-4',
                                'relative cursor-default select-none py-2',
                            ]"
                        >
                            <span
                                :class="[
                                    selected ? 'font-semibold text-pr' : 'font-normal',
                                    'block truncate',
                                ]"
                                >{{ list[props.nameKey] }}</span
                            >

                            <span
                                v-if="selected"
                                :class="[
                                    active ? 'text-white' : 'text-primary-100',
                                    time ? 'w-5' : ' ',
                                    'absolute inset-y-0 left-0 flex items-center pl-1.5',
                                ]"
                            >
                                <CheckIcon class="h-5 w-5" aria-hidden="true" />
                            </span>
                        </li>
                    </ListboxOption>
                </ListboxOptions>
            </transition>
        </div>
    </Listbox>
</template>
<style>

</style>