<script setup>
import { ref } from "vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import Input from '@/components/Input.vue';
import Button from "@/components/Button.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import SelectField from '@/components/SelectField.vue';
import SwitchToggle from "@/components/SwitchToggle.vue";
import Editor from "@/components/Editor.vue";
const duration = ref([]);
duration.value = [

    {
        title: 'Days',
        slug: '2 Days',
    },
    {
        title: 'Hours',
        slug: '2 Days',
    },
    {
        title: 'Month',
        slug: '2 Days',
    },
    {
        title: '5 Days',
        slug: '2 Days',
    }
];
</script>
<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl rounded-bl-2xl mt-2  p-8">

            <div class=" ">
                <h2 class="text-xl text-base-90   mb-4">Price & Discount

                </h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div class="border border-base-30 rounded-lg p-6 min-h-[230px] ">
                <Editor class="" />
                
            </div>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[7px] px-6 px-6 mt-8">
                Save & Continue
            </Button>
        </div>

    </div>
</template>