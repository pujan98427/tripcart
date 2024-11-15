import { defineStore } from "pinia";
import { ref, computed } from "vue";

export const useOnBoardingStore = defineStore("useOnBoarding", () => {
    const totalSteps = ref(0); 
    const wizardIndex = ref(0); 

    const onboardingSteps = ref([]); 
    const isAuthorWebsiteOnboarding = ref(true); // Flag for whether onboarding is completed
    const isAsideMenuOnboarding = ref(false);  
    // Computed property for the active onboarding step index
    const activeWizardIndex = computed(() => wizardIndex.value);

  
    // Function to navigate to the previous step
    function clickPrevious() {        
        do {
            if(wizardIndex.value==0 && !isAuthorWebsiteOnboarding.value){
                isAuthorWebsiteOnboarding.value = true;
                isAsideMenuOnboarding.value = false;
            } else if (wizardIndex.value > 0) {
                wizardIndex.value -= 1;
            }
        } while (wizardIndex.value > 0 && !onboardingSteps.value[wizardIndex.value].onboarding);
    }
    function clickLastPreview() {
        isAuthorWebsiteOnboarding.value = false; 
        wizardIndex.value -= 1; 
        
    }
    // Function to navigate to the next step
    function clickNext() {
        do {
            if (wizardIndex.value < totalSteps.value + 1) {
                wizardIndex.value += 1; // Move to the next step
                if (wizardIndex.value === totalSteps.value) {
                    completeOnboarding(); // Close the onboarding
                }
            } 
        } while (wizardIndex.value < totalSteps.value - 1 && !onboardingSteps.value[wizardIndex.value].onboarding);
    }

    
    function completeOnboarding() {
        if (isAuthorWebsiteOnboarding.value) {
            isAuthorWebsiteOnboarding.value = false;  // End authorwebsite onboarding
            isAsideMenuOnboarding.value = true;       // Start aside menu onboarding
        } else {
            isAsideMenuOnboarding.value = false;      // End aside menu onboarding
        }
    }
 

  

    const showPrevious = computed(() => {
        return wizardIndex.value > 0 || !isAuthorWebsiteOnboarding.value;
    });
 

    const showNext = computed(() => wizardIndex.value < totalSteps.value - 1 );

    function emptyWizardIndex() {
        wizardIndex.value = null; 
    }

    // Function to initialize onboarding steps
    function setOnboardingSteps(steps) {
        onboardingSteps.value = steps;
        totalSteps.value = steps.length;
    }

    return {
        activeWizardIndex,
        clickNext,
        clickPrevious,
        showNext,
        clickLastPreview,
        showPrevious,
        emptyWizardIndex,
        setOnboardingSteps, 
        completeOnboarding,
        isAsideMenuOnboarding,
        isAuthorWebsiteOnboarding
    };
});
