import { defineStore } from "pinia";
import { ref, computed } from "vue";

export const useOnBoardingStore = defineStore("useOnBoarding", () => {
    const totalSteps = ref(0); 
    const wizardIndex = ref(0); 

    const onboardingSteps = ref([]); 

    const activeWizardIndex = computed(() => wizardIndex.value);

    function clickPrevious() {
        do {
            if (wizardIndex.value > 0) {
                wizardIndex.value -= 1;
            }
        } while (wizardIndex.value > 0 && !onboardingSteps.value[wizardIndex.value].onboarding);
    }

    function clickNext() {
        do {
            if (wizardIndex.value < totalSteps.value - 1) {
                wizardIndex.value += 1;
            }
        } while (wizardIndex.value < totalSteps.value - 1 && !onboardingSteps.value[wizardIndex.value].onboarding);
    }

    const showPrevious = computed(() => wizardIndex.value > 0);

    const showNext = computed(() => {
        return wizardIndex.value < totalSteps.value - 1 && onboardingSteps.value.some((step, index) => index > wizardIndex.value && step.onboarding);
    });

    
    function emptyWizardIndex() {
        wizardIndex.value = totalSteps.value ; 
    }

    function setOnboardingSteps(steps) {
        onboardingSteps.value = steps;
        totalSteps.value = steps.length;
    }

    return {
        activeWizardIndex,
        clickNext,
        clickPrevious,
        showNext,
        showPrevious,
        emptyWizardIndex,
        setOnboardingSteps, 
    };
});