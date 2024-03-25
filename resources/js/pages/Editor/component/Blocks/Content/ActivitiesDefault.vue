<script lang="ts" setup>
import axios from 'axios';
import EditorSelection from '../../Selection/EditorSelection.vue';
import { onMounted, ref } from 'vue';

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
</script>
<template>
    <section class="relative group ">
        <editor-selection :index="props.index">{{
                props.name
            }}
        </editor-selection>
        <div class="mt-10 md:mt-24">
            <div class="container-1320 mx-auto">
                <h2 class="text-center text-6xl">Most Popular Activities</h2>
                <p
                    class="mt-2 md:mt-4 text-center lg:text-xl font-medium text-base-60"
                >
                    Find and book a great experience.
                </p>
            </div>
            <div
                class="container-1320 mx-auto grid grid-cols-2 lg:grid-cols-6 gap-5 md:gap-[22px] mt-8 md:mt-14"
            >
                <div
                    v-for="(activity, index) in ActivitiesDefault.data"
                    :key="index"
                    class="text-center"
                >
                    <figure>
                        <img
                            :src="
                                activity.image ??
                                'https://picsum.photos/250/250'
                            "
                            alt=""
                            class="rounded-full max-w-[202px] max-h-[280px] mx-auto w-full h-full"
                            srcset=""
                        />
                    </figure>
                    <div class="pt-6">
                        <h2 class="text-2xl">
                            <a
                                class="hover:text-primary-100"
                                href="javascript:void()"
                            >{{ activity.name }}
                            </a>
                        </h2>
                        <p class="text-base-40 text-lg mt-1">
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
    </section>
</template>
