<script setup lang="ts">
import { ref, onMounted, watch } from "vue";
import { getDisplayPreferences, saveDisplayPreferences } from "@/services/trip";
import RadioButtonGroup from "@/components/RadioButtonGroup.vue";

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

// Define options for radio button groups
const discountOptions = [
    { id: "roundoff_discount_true", value: 1, label: "Roundoff" },
    { id: "roundoff_discount_false", value: 0, label: "Without RoundOff" }
];

const itineraryOptions = [
    { id: "itinerary_collapsed", value: 0, label: "Collapsed" },
    { id: "itinerary_expanded", value: 1, label: "Expanded" }
];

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
    // Try to fetch data from API first
    // await fetchDisplayPreferences();
    
    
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
        const response = await getDisplayPreferences();
        
        if (response && response.data.data) {
            const data = response.data.data;
        
            
            roundOffDiscount.value = Number(data.roundOffDiscount) ?? 1;
            itineraryToggle.value = Number(data.itineraryToggle) ?? 0;
            
          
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
                <RadioButtonGroup
                    v-model="roundOffDiscount"
                    :options="discountOptions"
                    name="roundoff_discount"
                />
            </div>
        </div>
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
                <RadioButtonGroup
                    v-model="itineraryToggle"
                    :options="itineraryOptions"
                    name="itinerary-toggle"
                />
            </div>
        </div>
    </div>
</template>
