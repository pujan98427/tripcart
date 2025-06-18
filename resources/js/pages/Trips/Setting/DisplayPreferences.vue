<script setup lang="ts">
import { ref, onMounted, watch } from "vue";
import Button from "@/components/Button.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";

const submitting = ref(false);

const props = defineProps({
    roundOffDiscount: {
        type: [Number, String],
        required: true
    },
    itineraryToggle: {
        type: [Number, String],
        required: true
    }
});

const emit = defineEmits(["update:roundOffDiscount", "update:itineraryToggle"]);

// Initialize with the prop values
const roundOffDiscount = ref(Number(props.roundOffDiscount));
const itineraryToggle = ref(Number(props.itineraryToggle));

// Update local values when props change
watch(() => props.roundOffDiscount, (newValue) => {
    roundOffDiscount.value = Number(newValue);
});

watch(() => props.itineraryToggle, (newValue) => {
    itineraryToggle.value = Number(newValue);
});

// Watch for local changes and emit updates
watch(roundOffDiscount, (newValue) => {
    emit("update:roundOffDiscount", Number(newValue));
});

watch(itineraryToggle, (newValue) => {
    emit("update:itineraryToggle", Number(newValue));
});

// Ensure initial values are set correctly
onMounted(() => {
    roundOffDiscount.value = Number(props.roundOffDiscount);
    itineraryToggle.value = Number(props.itineraryToggle);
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
        roundOffDiscount.value = Number(data.roundOffDiscount) || 1;
        itineraryToggle.value = Number(data.itineraryToggle) || 0;
    }
}

// Add saveDisplayPreferences method
async function saveDisplayPreferences() {
    try {
        const formData = getDisplayPreferencesData();
        // Emit the form data to parent
        emit("update:roundOffDiscount", formData.roundOffDiscount);
        emit("update:itineraryToggle", formData.itineraryToggle);
        return true;
    } catch (error) {
        console.error("Error saving display preferences:", error);
        return false;
    }
}

defineExpose({
    setInitialValues,
    getDisplayPreferencesData,
    saveDisplayPreferences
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
