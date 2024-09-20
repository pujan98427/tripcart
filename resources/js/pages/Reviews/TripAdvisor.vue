<script lang="ts" setup>
import { storeToRefs } from "pinia";
import { onMounted, ref } from "vue";
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import TableLoader from "@/components/TableLoader.vue";
import ValidationError from "@/components/ValidationError.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";


const toast = createToaster();
const loading = ref(true);

onMounted(() => {
    loading.value = false;
});
</script>

<template>
    <div v-if="loading" class="" >
        <TableLoader />
    </div>
    <div v-else class="mt-8 space-y-6">
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[248px] gap-1.5">
                <label class="text-sm font-semibold text-base-100">
                    Show Trip Advisor Reviews</label
                >
            </div>
            <div class="flex-1">
                <SwitchToggle />
            </div>
        </div>
        <!-- <template v-if="bookingFee.show_booking_fee">
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[248px] inline-flex items-center gap-1.5">
                    <label class="text-sm font-semibold text-base-100">
                        Booking Fee Label</label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        v-model="bookingFee.booking_fee_label"
                        class="w-full"
                        placeholder="Booking Fee Label"
                        type="text"
                    />
                    <ValidationError :errors="validationErrors.booking_fee_label" />
                </div>
            </div>
        </template> -->
        <div class="border-t border-base-20 pt-2"></div>
        <Button class="pt-2" @click.prevent="">Save</Button>
    </div>
</template>
