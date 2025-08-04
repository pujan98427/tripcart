<script setup lang="ts">
import { TravelInsurancePlan } from "@/services/travelInsurance/type";
import { ref, watch } from "vue";
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";
import { InsuranceOrder } from "@/services/travelInsurance/type";

const props = defineProps<{
    selectedInsurance: TravelInsurancePlan[];
    insuranceOrder: InsuranceOrder[];
}>();
const localInsuranceOrder = ref<InsuranceOrder[]>(props.insuranceOrder || []);
console.log(localInsuranceOrder.value);
const emit = defineEmits<{
    (e: "arrangeInsurance", newInsuranceOrder: InsuranceOrder[]): void;
}>();
const drag = ref(false);

watch(
    () => props.insuranceOrder,
    (newVal) => {
        localInsuranceOrder.value = [...newVal];
    },
    { deep: true },
);

const arrangeInsuranceOrder = () => {
    emit("arrangeInsurance", localInsuranceOrder.value);
}
</script>

<template>
    <draggable
        v-model="localInsuranceOrder"
        tag="div"
        item-key="id"
        handle=".handle"
        @update="insuranceOrder"
        @end="drag = false"
        @start="drag = true"
    >
        <template #item="{ element: column, index }">
            <transition-group
                class="border-2xl border-b border-base-30 last:border-b-0"
                tag="div"
                name="slide-up"
                :animation="200"
                appear
                :key="column.id"
            >
                <div class="px-3 py-3.5">
                    <span class="handle text-base-50 hover:text-primary-100 cursor-move">
                        <DragSvg />
                    </span>
                </div>
                <div class="pr-6 py-3.5 w-[368px]">
                    {{ column.id }}
                </div>
            </transition-group>
        </template>
    </draggable>
</template>
