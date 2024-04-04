<script lang="ts" setup>
import axios from 'axios';
import { onMounted, ref, reactive } from 'vue';

const ActivitiesDefault = ref([]);

interface PropsInterface {
    name: string;
    index: string | number;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: 'Default Section',
    index: 0
});

const Activities = ref([]);
onMounted(() => {
    fetchActivities();
});

const fetchActivities = () => {
    axios.get('/api/v1/trip/activities').then((response) => {
        ActivitiesDefault.value = response.data;
    });
};
interface Style{
    "buttonType": string;
}
const styles = reactive<Style>({
    "buttonType": 'filled',
})
</script>
<template>
    <div class="m-[var(--section-spacing)] relative">
        <div class="container-1320 mx-auto">
            <h2 class="text-center text-6xl">Most Popular Activities</h2>
            <p
                class="mt-2 md:mt-4 text-center lg:text-xl font-medium text-base-60"
            >
                Find and book a great experience.
            </p>
        </div>
        <div
            class="container-1320 mx-auto grid grid-cols-2 lg:grid-cols-4 gap-5 md:gap-[22px] mt-8 md:mt-14"
        >
            <div
                v-for="(activity, index) in ActivitiesDefault.data"
                :key="index"
                class="border border-base-30 rounded-[32px] p-6 shadow-[0_0_0_0px_#00000000] hover:shadow-[16px_32px_40px_0px_#00000014] transition-all duration-300 ease-in-out"
            >
                <figure>
                    <img
                        :src="
                            activity.image ??
                            'https://picsum.photos/250/250'
                        "
                        alt=""
                        class="rounded-2xl max-w-[72px] max-h-[72px]  w-full h-full"
                        srcset=""
                    />
                </figure>
                <div class="pt-6">
                    <h2 class="text-xl">
                        <a
                            class="hover:text-primary-100"
                            href="javascript:void()"
                        >{{ activity.name }}
                        </a>
                    </h2>
                    <p class="text-base-70  mt-1">
                        {{ activity.trips_count }} tours
                    </p>
                </div>
            </div>
        </div>
        <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
            <a
                class="inline-block group relative w-full overflow-hidden rounded-lg border-2 text-primary-100 border-primary-100 font-medium transition-all hover:bg-primary-100 hover:text-white hover:border-primary-100 py-3.5 px-6"
                href="javascript:void()"
            >View All Activities</a
            >
        </div>
    </div>

</template>
