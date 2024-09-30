<script setup lang="ts">
import { ref } from "vue";
import { useOnBoardingStore } from "@/store/useOnBoarding";

interface PropsInterface {
    title: string;
    description: string;
    next: boolean;
    previous: boolean;
    dropdown?: boolean;
}
localStorage.setItem("hide-onboarding-aside", String(false));
const onboardingAside = ref(
    localStorage.getItem("hide-onboarding-aside") == "true" ? false : true
);

const useOnBoarding = useOnBoardingStore();

function closeOnboardingAside() {
    useOnBoarding.emptyWizardIndex();
    onboardingAside.value = false;
    localStorage.setItem("hide-onboarding-aside", String(true));
    // axios
    //     .post("/api/v1/users/hide-onboarding")
    //     .then((response) => {    
    //       
    //     })
    //     .catch((error) => {
    //         console.log(error.response.data);
    //     });
}

const props = defineProps<PropsInterface>();

const emits = defineEmits<{
    (e: "nextClick"): void;
    (e: "prevClick"): void;
    (e: "onboardingAsideChange", value: boolean): void;
}>();

emits("onboardingAsideChange", onboardingAside.value);

</script>

<template>
    <div
        class="z-50 isolate onboardingTooltip block absolute min-w-[390px] max-w-[390px] shadow-9 p-6 bg-primary-100 text-primary-100 text-sm font-normal rounded-lg transition-all duration-300"
        v-if="onboardingAside"
        :class="
            dropdown
                ? 'right-[calc(100%_+_30px)] top-2/4 -translate-y-2/4'
                : 'left-[calc(100%_+_30px)] top-2/4 -translate-y-2/4'
        "
    >
        <span
            class="border-y-[8px] border-x-[10px] inline-block drop-shadow-1 absolute border-transparent"
            :class="
                dropdown
                    ? ' border-l-primary-100 -right-[19px] -translate-y-2/4 top-2/4'
                    : 'border-r-primary-100 -left-[19px] -translate-y-2/4 top-2/4'
            "
        ></span>

        <div class="">
            <h3 class="text-[24px] text-white">
                {{ props.title }}
            </h3>
            <p class="mt-2 text-[14px] text-white">
                {{ props.description }}
            </p>
        </div>
        <div
            class="mt-4"
            :class="useOnBoarding.showPrevious ? 'flex items-center justify-between gap-4' : ''"
        >
            <button
                class="rounded-lg nextClickableButton border inline-block align-middle cursor-pointer  text-primary-100 text-[14px] hover:bg-transparent py-2.5 px-8 whitespace-nowrap text-center border-transparent bg-white hover:text-white hover:border-white"
                type="button"
                v-if="useOnBoarding.showPrevious"
                @click.prevent="$emit('prevClick')"
            >
                Previous
            </button>
            <div class="flex items-center justify-end gap-4">
                <button
                    class="text-white underline underline-offset-4 hover:underline-offset-[6px] hover:underline"
                    @click="closeOnboardingAside"
                >
                    <!-- Skip -->
                    {{ useOnBoarding.showNext ? "Skip" : "Okay" }}
                </button>
                <button
                    class="rounded-lg nextClickableButton border inline-block align-middle cursor-pointer  text-primary-100 text-[14px] hover:bg-transparent py-2.5 px-8 whitespace-nowrap text-center border-transparent bg-white hover:text-white hover:border-white"
                    type="button"
                    v-if="useOnBoarding.showNext"
                    @click.prevent="$emit('nextClick')"
                >
                    Next
                </button>
            </div>
        </div>
    </div>
</template>
