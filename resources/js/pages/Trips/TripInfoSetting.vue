<script setup>
import Button from '@/components/Button.vue';
import Input from '@/components/Input.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import DragSvg from '@/svgs/DragSvg.vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import axios from 'axios';
import { onMounted, ref } from 'vue';
const infos = ref([]);
const trip_slug = ref('dasia-senger');
onMounted(() => {
    axios
        .get('/api/v1/trip/get-trip-info')
        .then((response) => {
            infos.value = response.data.data;
        })
        .catch((error) => {
            console.log(error.getMessage());
        });
});
function save() {
    axios
        .post(`/api/v1/trip/${trip_slug.value}/save-trip-info`, {
            infos: infos.value,
        })
        .then((response) => {
            console.log(response);
        })
        .catch((error) => {
            console.log(error.getMessage());
        });
}
</script>
<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl rounded-bl-2xl mt-2 p-8">
            <div class=" ">
                <h2 class="text-xl text-base-90 mb-4">Trip Info</h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div
                v-if="infos.length"
                class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6"
            >
                <!-- field -->
                <div
                    v-for="(info, index) in infos"
                    :key="index"
                    class="flex flex-col md:flex-row gap-4 w-full"
                >
                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            {{ info.name }}</label
                        >
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <span class="text-base-50">
                            <DragSvg />
                        </span>
                        <Input
                            v-model="info.value"
                            type="text"
                            placeholder="Write you text..."
                            class="w-full"
                        />
                        <span
                            class="text-base-50 cursor-pointer hover:text-primary-100"
                        >
                            <DeleteSvg />
                        </span>
                    </div>
                </div>
            </div>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[7px] px-6 px-6 mt-8" @click="save">
                Save & Continue
            </Button>
        </div>
    </div>
</template>
