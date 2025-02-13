<script setup lang="ts">
import TripAdvisorFullSvg from "@/svgs/TripAdvisorFullSvg.vue";
import TrustPilotFullSvg from "@/svgs/TrustPilotFullSvg.vue";
import GoogleFullSvg from "@/svgs/GoogleFullSvg.vue";
import CheckBox from "@/components/CheckBox.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

interface Testimonial {
    title: string;
    description: string[];
    image: string;
    name: string;
    date: string;
    platform: "tripadvisor" | "google" | "trustpilot";
    selectedTours: string[];
}
const props = defineProps<{
    testimonial: Testimonial;
    selectable?: boolean;
    deletable?: boolean;
}>();
</script>
<template>
    <div
        class="rounded-2xl border border-base-20"
        :class="props.selectable ? 'p-4' : 'p-6'"
    >
        <div class="flex items-center justify-between">
            <figure class="flex items-center gap-x-4 max-w-[480px]">
                <img
                    class="size-12 rounded-full"
                    :src="testimonial.image"
                    :alt="testimonial.name"
                />
                <figcaption>
                    <span class="font-semibold text-base-100 text-lg leading-7">
                        {{ testimonial.name }}
                    </span>
                    <div
                        class="flex items-center mt-0.5 space-x-2 divide-x-[1px] divide-solid divide-base-30"
                    >
                        <span class="relative">
                            <span class="whitespace-nowrap space-x-[2px]">
                                <span
                                    v-for="i in 5"
                                    :key="i"
                                    class="inline-block rounded-full align-middle h-3.5 w-3.5 bg-base-30"
                                ></span>
                            </span>
                            <span
                                class="absolute top-0 left-0 space-x-[2px] overflow-hidden whitespace-nowrap text-[#00AA6C]"
                                style="width: calc(4 / 5 * 100%)"
                            >
                                <span
                                    v-for="i in 5"
                                    :key="i"
                                    class="inline-block rounded-full align-middle h-3.5 bg-[#00AA6C] w-3.5"
                                ></span>
                            </span>
                        </span>
                        <div class="text-sm inline-flex text-base-70 pl-2">
                            {{ testimonial.date }}
                        </div>
                    </div>
                </figcaption>
            </figure>
            <div class="flex items-center gap-4 justify-end flex-1">
                <figure
                    class="inline-block max-w-[110px]"
                    :class="
                        testimonial.platform === 'google'
                            ? 'max-w-[80px]'
                            : 'max-w-[110px]'
                    "
                >
                    <TripAdvisorFullSvg
                        class="w-full"
                        v-if="testimonial.platform === 'tripadvisor'"
                    />
                    <GoogleFullSvg
                        class="w-full"
                        v-if="testimonial.platform === 'google'"
                    />
                    <TrustPilotFullSvg
                        class="w-full"
                        v-if="testimonial.platform === 'trustpilot'"
                    />
                </figure>
                <CheckBox
                    v-if="props.selectable"
                    class="w-5 h-5"
                    :checked="testimonial.selectedTours.length > 0"
                />
                <button
                    v-if="props.deletable"
                    class="inline-block relative group text-[#E84B4B] hover:text-alert-red cursor-pointer"
                >
                    <DeleteSvg />
                    <span
                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                    >
                        <span
                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                        ></span>
                        Delete
                    </span>
                </button>
            </div>
        </div>

        <h3
            class="text-base font-semibold"
            :class="props.selectable ? 'mt-2' : 'mt-4'"
        >
            {{ testimonial.title }}
        </h3>
        <blockquote
            class="reset mt-1"
            :class="props.selectable ? 'mt-1' : 'mt-2'"
        >
            <p
                v-for="paragraph in testimonial.description"
                :key="paragraph"
                class="text-sm leading-6 text-base-80"
            >
                {{ paragraph }}
            </p>
        </blockquote>
    </div>
</template>
