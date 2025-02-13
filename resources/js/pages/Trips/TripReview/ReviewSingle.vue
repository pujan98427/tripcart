<script setup lang="ts">
import TripAdvisorFullSvg from "@/svgs/TripAdvisorFullSvg.vue";
import TrustPilotFullSvg from "@/svgs/TrustPilotFullSvg.vue";
import GoogleFullSvg from "@/svgs/GoogleFullSvg.vue";
import CheckBox from "@/components/CheckBox.vue";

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
}>();

</script>
<template>
    <div class="rounded-2xl border border-base-20 p-4">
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
                                    class="inline-block rounded-full align-middle h-[16px] w-[16px] bg-base-30"
                                ></span>
                            </span>
                            <span
                                class="absolute top-0 left-0 space-x-[2px] overflow-hidden whitespace-nowrap text-[#00AA6C]"
                                style="width: calc(4 / 5 * 100%)"
                            >
                                <span
                                    v-for="i in 5"
                                    :key="i"
                                    class="inline-block rounded-full align-middle h-[16px] bg-[#00AA6C] w-[16px]"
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
                    class="w-5 h-5"
                    :checked="testimonial.selectedTours.length > 0"
                />
            </div>
        </div>

        <h3 class="text-base font-semibold mt-2">
            {{ testimonial.title }}
        </h3>
        <blockquote class="reset mt-1">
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
