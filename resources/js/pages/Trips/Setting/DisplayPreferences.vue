<script setup lang="ts">
import { ref, onMounted, watch } from "vue";
import { getDisplayPreferences, saveDisplayPreferences } from "@/services/trip";

const submitting = ref(false);

const props = defineProps({
    roundOffDiscount: {
        type: [Number, String],
        required: false,
        default: undefined
    },
    itineraryToggle: {
        type: [Number, String],
        required: false,
        default: undefined
    }
});

const emit = defineEmits(["update:roundOffDiscount", "update:itineraryToggle"]);

// Initialize with the prop values or defaults
const roundOffDiscount = ref(props.roundOffDiscount !== undefined ? Number(props.roundOffDiscount) : 1);
const itineraryToggle = ref(props.itineraryToggle !== undefined ? Number(props.itineraryToggle) : 0);

// Update local values when props change
watch(() => props.roundOffDiscount, (newValue) => {
    if (newValue !== undefined) {
        roundOffDiscount.value = Number(newValue);
    }
});

watch(() => props.itineraryToggle, (newValue) => {
    if (newValue !== undefined) {
        itineraryToggle.value = Number(newValue);
    }
});

// Watch for local changes and emit updates
watch(roundOffDiscount, (newValue) => {
    emit("update:roundOffDiscount", Number(newValue));
});

watch(itineraryToggle, (newValue) => {
    emit("update:itineraryToggle", Number(newValue));
});

// Ensure initial values are set correctly
onMounted(async () => {
    console.log("DisplayPreferences component mounted");
    console.log("Initial props - roundOffDiscount:", props.roundOffDiscount, "itineraryToggle:", props.itineraryToggle);
    
    // Try to fetch data from API first
    await fetchDisplayPreferences();
    
    console.log("Final values - roundOffDiscount:", roundOffDiscount.value, "itineraryToggle:", itineraryToggle.value);
    
    // Emit the final values
    emit("update:roundOffDiscount", roundOffDiscount.value);
    emit("update:itineraryToggle", itineraryToggle.value);
});

// Method to get display preferences data
function getDisplayPreferencesData() {
    return {
        roundOffDiscount: roundOffDiscount.value,
        itineraryToggle: itineraryToggle.value
    };
}

// Method to set initial values
function setInitialValues(data) {
    if (data) {
        roundOffDiscount.value = Number(data.roundOffDiscount) ?? 1;
        itineraryToggle.value = Number(data.itineraryToggle) ?? 0;
    }
}

// Method to fetch display preferences from API
async function fetchDisplayPreferences() {
    try {
        console.log("Fetching display preferences...");
        const response = await getDisplayPreferences();
        console.log("Display preferences response:", response);
        
        if (response && response.data.data) {
            const data = response.data.data;
            console.log("Display preferences data:", data);
            console.log("Raw roundOffDiscount from API:", data.roundOffDiscount, "type:", typeof data.roundOffDiscount);
            console.log("Raw itineraryToggle from API:", data.itineraryToggle, "type:", typeof data.itineraryToggle);
            
            roundOffDiscount.value = Number(data.roundOffDiscount) ?? 1;
            itineraryToggle.value = Number(data.itineraryToggle) ?? 0;
            
            console.log("After Number() conversion - roundOffDiscount:", Number(data.roundOffDiscount), "itineraryToggle:", Number(data.itineraryToggle));
            console.log("Final assigned values - roundOffDiscount:", roundOffDiscount.value, "itineraryToggle:", itineraryToggle.value);
            
            // Emit updates to parent
            emit("update:roundOffDiscount", roundOffDiscount.value);
            emit("update:itineraryToggle", itineraryToggle.value);
        } else {
            console.log("No data in response, using fallback values");
            // Fallback to current values if no data
            roundOffDiscount.value = roundOffDiscount.value ?? 1;
            itineraryToggle.value = itineraryToggle.value ?? 0;
            emit("update:roundOffDiscount", roundOffDiscount.value);
            emit("update:itineraryToggle", itineraryToggle.value);
        }
    } catch (error) {
        console.error("Error fetching display preferences:", error);
        // Fallback to current values if API fails
        roundOffDiscount.value = roundOffDiscount.value ?? 1;
        itineraryToggle.value = itineraryToggle.value ?? 0;
        emit("update:roundOffDiscount", roundOffDiscount.value);
        emit("update:itineraryToggle", itineraryToggle.value);
    }
}

// Add saveDisplayPreferences method
async function saveDisplayPreferencesData() {
    try {
        submitting.value = true;
        const formData = getDisplayPreferencesData();
        const response = await saveDisplayPreferences(formData);
        
        if (response) {
            // Emit the form data to parent
            emit("update:roundOffDiscount", formData.roundOffDiscount);
            emit("update:itineraryToggle", formData.itineraryToggle);
            return true;
        }
    } catch (error) {
        console.error("Error saving display preferences:", error);
        return false;
    } finally {
        submitting.value = false;
    }
}

defineExpose({
    setInitialValues,
    getDisplayPreferencesData,
    saveDisplayPreferencesData,
    fetchDisplayPreferences
});
</script>

<template>
    <div class="space-y-6">
        <div class="flex md:items-center flex-col tablet-md:flex-row gap-4">
            <div class="basis-[248px] inline-flex items-center gap-1.5">
                <label
                    class="text-sm font-semibold text-base-100"
                    for="email_address"
                >
                    Discount % Format
                </label>
            </div>
            <div class="basis-1/2">
                <fieldset
                    class="p-1 rounded flex items-center bg-base-20 space-x-1"
                >
                    <span class="block flex-1">
                        <input
                            id="roundoff_discount_true"
                            v-model="roundOffDiscount"
                            name="roundoff_discount"
                            class="hidden peer"
                            type="radio"
                            :value="1"
                        />
                        <label
                            for="roundoff_discount_true"
                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                        >
                            Roundoff
                        </label>
                    </span>
                    <span class="block flex-1">
                        <input
                            id="roundoff_discount_false"
                            v-model="roundOffDiscount"
                            name="roundoff_discount"
                            class="hidden peer"
                            type="radio"
                            :value="0"
                        />
                        <label
                            for="roundoff_discount_false"
                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                        >
                            Without RoundOff
                        </label>
                    </span>
                </fieldset>
            </div>
        </div>
        <div class="border-t border-base-30 pb-2"></div>
        <div class="flex md:items-center flex-col tablet-md:flex-row gap-4">
            <div class="basis-[248px] inline-flex items-center gap-1.5">
                <label
                    class="text-sm font-semibold text-base-100"
                    for="email_address"
                >
                    Itinerary Display
                </label>
            </div>
            <div class="basis-1/2">
                <fieldset
                    class="p-1 rounded flex items-center bg-base-20 space-x-1"
                >
                    <span class="block flex-1">
                        <input
                            id="itinerary_collapsed"
                            v-model="itineraryToggle"
                            name="itinerary-toggle"
                            class="hidden peer"
                            type="radio"
                            :value="0"
                        />
                        <label
                            for="itinerary_collapsed"
                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                        >
                            Collapsed
                        </label>
                    </span>
                    <span class="block flex-1">
                        <input
                            id="itinerary_expanded"
                            v-model="itineraryToggle"
                            name="itinerary-toggle"
                            class="hidden peer"
                            type="radio"
                            :value="1"
                        />
                        <label
                            for="itinerary_expanded"
                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                        >
                            Expanded
                        </label>
                    </span>
                </fieldset>
            </div>
        </div>
    </div>
    <!-- <div class="border-t border-base-30"></div>
    <Button type="submit" classes="py-[11px] px-6" @click="saveDisplayPreferences">
        <spinner-svg1
            v-if="submitting"
            class="inline-block mr-2 mb-1"
        />Save
    </Button> -->
</template>
