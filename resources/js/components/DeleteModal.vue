<script setup>
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";

const props = defineProps({
    title: {
        type: String,
        required: false,
    },
});
const emits = defineEmits(["cancelDelete", "confirmDelete"]);

</script>

<template>
    <div class="fixed z-[9999] top-0 left-0 bottom-0 right-0">
        <div
            class="overlay absolute z-0 top-0 left-0 right-0 bottom-0 bg-base-100 opacity-30"
        ></div>
        <div class="flex justify-center items-center h-full w-full p-4">
            <div
                class="z-1 w-full max-w-[504px]">
                <!-- 504 -->
                <div class="bg-white relative rounded-2xl p-8">
                  <span class="inline-block p-2.5  rounded-full text-red-500 bg-red-200  pulse-alert shadow-[0_0_8px_8px_#fee2e2]">
                    <DeleteAlertSvg />
                  </span>
                    <h2 class="text-2xl text-base-100 mt-6">
                        Delete this item
                    </h2>
                    <p class="mt-2 text-sm">
                        Are you sure you want to delete this item? This action
                        cannot be undone.
                    </p>

                    <div class="mt-6 space-x-4">
                        <button
                            class="rounded-lg py-3.5 px-10 text-center border shadow-1 border-base-30 bg-white cursor-pointer text-base-200 font-semibold hover:bg-primary-100 hover:border-primary-100 hover:text-white"
                            @click="emits('cancelDelete')"
                        >
                            No, Cancel
                        </button>
                        <button
                            class="rounded-lg py-3.5 px-10 border shadow-1 bg-transparent text-alert-red border-alert-red cursor-pointer font-semibold text-alert-red hover:bg-alert-red text-center hover:text-white"
                            @click="emits('confirmDelete')"
                        >
                            Yes, Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>
.pulse-primary{
    -webkit-animation: pulse-shadow-primary 1.5s infinite;
}
@keyframes pulse-shadow-primary {
    0% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
    }
    70% {
        -moz-transform: scale(1);
        -ms-transform: scale(1);
        -webkit-transform: scale(1);
        transform: scale(1);
        box-shadow: 0 0 0 20px #F3FAFA;
    }
    100% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
        box-shadow: 0 0 0 0 #E9F5F5;
    }
}
.pulse-alert{
    -webkit-animation: pulse-shadow-alert 1.5s infinite;
}


@keyframes pulse-shadow-alert {
    0% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
    }
    70% {
        -moz-transform: scale(1);
        -ms-transform: scale(1);
        -webkit-transform: scale(1);
        transform: scale(1);
        box-shadow: 0 0 0 20px #fef2f2;
    }
    100% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
        box-shadow: 0 0 0 0 #fee2e2;
    }
}
</style>
