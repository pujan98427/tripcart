<script setup lang="ts">
import RadioButton from './RadioButton.vue';

const steps = [
    { href: '#', status: 'complete' },
    { href: '#', status: 'current' },
    { href: '#', status: 'upcoming' },
];
</script>

<template>
    <div class="">
        <!-- Stepper Nav -->
        <nav aria-label="Progress">
            <ol role="list" class="space-y-4 md:flex md:space-x-8 md:space-y-0">
                <li
                    v-for="(step, index) in steps"
                    :key="index"
                    class="md:flex-1"
                >
                    <a
                        v-if="step.status === 'complete'"
                        :href="step.href"
                        class="group flex flex-col rounded-[20px] bg-[#E9ECEF] hover:bg-primary-900 md:pt-2"
                    >
                    </a>
                    <a
                        v-else-if="step.status === 'current'"
                        :href="step.href"
                        class="group flex flex-col rounded-[20px] bg-[#E9ECEF] hover:bg-primary-900 md:pt-2"
                        aria-current="step"
                    >
                    </a>
                    <a
                        v-else
                        :href="step.href"
                        class="group flex flex-col rounded-[20px] bg-[#E9ECEF] hover:bg-primary-900 md:pt-2"
                    >
                    </a>
                </li>
            </ol>
        </nav>
        <!-- End Stepper Nav -->

        <!-- Stepper Content -->
        <div class="mt-5 sm:mt-8">
            <!-- First Content -->
            <div
                data-hs-stepper-content-item='{
        "isFinal": true
    }'
            >
                <div class=" ">
                    <label class="text-base-100 font-medium text-base">
                        Let's get to know you before we get started.
                    </label>
                    <p class="text-base-100 font-medium">
                        It will be easier for us to setup your site
                    </p>
                    <RadioButton />
                </div>
            </div>
            <!-- End First Content -->

            <!-- Second Content -->
            <div
                data-hs-stepper-content-item='{
      "index": 2
    }'
                style="display: none"
            >
                <div
                    class="p-4 h-48 bg-gray-50 flex justify-center items-center border border-dashed border-gray-200 rounded-xl dark:bg-gray-800 dark:border-gray-700"
                >
                    <h3 class="text-gray-500">Second content</h3>
                </div>
            </div>
            <!-- End Second Content -->

            <!-- Third Content -->
            <div
                data-hs-stepper-content-item='{
      "index": 3
    }'
                style="display: none"
            >
                <div
                    class="p-4 h-48 bg-gray-50 flex justify-center items-center border border-dashed border-gray-200 rounded-xl dark:bg-gray-800 dark:border-gray-700"
                >
                    <h3 class="text-gray-500">Third content</h3>
                </div>
            </div>
            <!-- End Third Content -->

            <div class="mt-5 flex justify-between items-center gap-x-2">
                <button
                    type="button"
                    class="inline-flex items-center gap-x-1 text-sm font-medium rounded-lg bg-white text-base-100 hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none"
                >
                    <svg
                        class="flex-shrink-0 w-4 h-4"
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    Back
                </button>
                <button
                    type="button"
                    class="py-2 px-3 inline-flex items-center gap-x-1 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none"
                    data-hs-stepper-next-btn
                >
                    Next
                    <svg
                        class="flex-shrink-0 w-4 h-4"
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>
        </div>
        <!--End Stepper Content -->
    </div>
    <!-- End Stepper -->
</template>
