<script setup>
import CrossSvg from "@/svgs/CrossSvg.vue";
import Input from "@/components/Input.vue";
const emits = defineEmits(["cancelDelete", "confirmDelete"]);
</script>
<template>
    <div class="fixed z-[9999] top-0 left-0 bottom-0 right-0">
        <div
            class="overlay absolute z-0 top-0 left-0 right-0 bottom-0 bg-base-100 opacity-30"
        ></div>
        <div
            class="flex justify-center items-center relative h-full w-full p-4"
        >
            <div class="p-6 bg-white rounded-xl z-1 w-full max-w-[631px]">
                <div class="flex items-center justify-between gap-6">
                    <h2 class="text-xl">Are you sure you want to delete?</h2>
                    <button
                        class="text-alert-red hover:text-[#cf2323]"
                        @click="emits('cancelDelete')"
                    >
                        <CrossSvg />
                    </button>
                </div>
                <div
                    class="text-[#C53C32] mt-6 border-y border-[#F17168] py-4 px-6 -ml-6 w-[calc(100%_+_48px)] bg-[#FEE8E7]"
                >
                    This action CANNOT be undone!
                </div>
                <div class="my-6">
                    <h3 class="text-xl">Are you sure?</h3>
                    <p class="text-base-80 mt-2">
                        This will permanently delete your website. Please type
                        DELETE in the box to confirm.
                    </p>
                </div>
                <div class="">
                    <Input type="text" placeholder="Type here..." />
                    <button
                        class="bg-alert-red mt-6 text-white text-sm font-medium border-alert-red rounded-lg border px-6 py-2.5 hover:border-[#cf2323] hover:bg-[#cf2323] w-full"
                        @click="emits('confirmDelete')"
                    >
                        I Understand, Delete My Account
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
