import { defineStore } from "pinia";
import { ref, computed } from "vue";

export const useOnBoardingStore = defineStore("useOnBoarding", () => {
    const totalSteps = ref(0); // Total number of onboarding steps
    const wizardIndex = ref(0); // Start at the first wizard step

    const onboardingSteps = ref([]); // Array to hold steps with onboarding=true

    // Get the active wizard index
    const activeWizardIndex = computed(() => wizardIndex.value);

    // Move to the previous step that has onboarding=true
    function clickPrevious() {
        do {
            if (wizardIndex.value > 0) {
                wizardIndex.value -= 1;
            }
        } while (wizardIndex.value > 0 && !onboardingSteps.value[wizardIndex.value].onboarding);
    }

    // Move to the next step that has onboarding=true
    function clickNext() {
        do {
            if (wizardIndex.value < totalSteps.value - 1) {
                wizardIndex.value += 1;
            }
        } while (wizardIndex.value < totalSteps.value - 1 && !onboardingSteps.value[wizardIndex.value].onboarding);
    }

    // Show "Previous" button only if not at the first step
    const showPrevious = computed(() => wizardIndex.value > 0);

    // Show "Next" button only if not at the last step
    const showNext = computed(() => {
        // Ensure there are steps and the current step is not the last one
        return wizardIndex.value < totalSteps.value - 1 && onboardingSteps.value.some((step, index) => index > wizardIndex.value && step.onboarding);
    });

    // Reset to the last index (used to jump to the last onboarding step)
    function emptyWizardIndex() {
        wizardIndex.value = totalSteps.value - 1; // Set to the last step dynamically
    }

    // Set the onboarding steps to control the wizard navigation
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
        setOnboardingSteps, // New function to set the onboarding steps array
    };
});