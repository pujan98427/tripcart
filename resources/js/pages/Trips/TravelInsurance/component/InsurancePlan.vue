<script setup lang="ts">
import { InsuranceOrder, TravelInsurancePlan } from "@/services/travelInsurance/type";
import { ref, watch } from "vue";
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";
import Editor from "@/components/Editor.vue";

const props = defineProps<{
    selectedInsurance: TravelInsurancePlan[];
    insuranceOrder: InsuranceOrder[];
    defaultInsurance: number;
}>();
const localInsuranceOrder = ref<InsuranceOrder[]>(props.insuranceOrder || []);
const drag = ref(false);

const emit = defineEmits<{
    (e: "arrangeInsurance", newInsuranceOrder: InsuranceOrder[]): void;
}>();

watch(
    () => props.insuranceOrder,
    (newVal) => {
        localInsuranceOrder.value = [...newVal];
    },
    { deep: true },
);

const arrangeInsuranceOrder = () => {
    drag.value = false;
    emit("arrangeInsurance", localInsuranceOrder.value);
}

const getInsurance = (id: number) => {
    return props.selectedInsurance.find((insurance) => insurance.id === id);
}
</script>

<template>
    <draggable
        v-model="localInsuranceOrder"
        tag="div"
        item-key="id"
        handle=".handle"
        @update="arrangeInsuranceOrder"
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
                    {{ getInsurance(column.id)?.title }}
                </div>
            </transition-group>
        </template>
    </draggable>
</template>
