<template>
    <!-- Full screen overlay loader for critical operations -->
    <div v-if="showOverlay && (dataLoading || draftLoading || saveLoading)"
         class="fixed inset-0 bg-white pl-[282px] pt-80 flex items-center justify-center z-50">
        <div class="min-h-screen bg-background  w-full max-w-[1139px] p-8 pr-16 laptop-md:pr-20 mx-auto">
            <!-- Header -->
          

            <form class="space-y-8">
                <!-- Featured Image Section -->
                <div class="space-y-4">
                    <div class="h-48 w-full rounded-lg bg-gray-200 animate-pulse"></div>
                </div>

                <!-- Tour Name Field -->
                <div class="flex flex-col md:flex-row gap-4 items-start">
                    <div class="md:basis-[200px]">
                        <div class="h-4 w-20 bg-gray-200 rounded animate-pulse"></div>
                    </div>
                    <div class="flex-1">
                        <div class="h-11 w-full bg-gray-200 rounded animate-pulse"></div>
                    </div>
                </div>

                <!-- Link Field -->
                <div class="flex flex-col md:flex-row gap-4 items-start">
                    <div class="md:basis-[200px]">
                        <div class="h-4 w-8 bg-gray-200 rounded animate-pulse"></div>
                    </div>
                    <div class="flex-1 space-y-2">
                        <div class="h-11 w-full bg-gray-200 rounded animate-pulse"></div>
                        <div class="h-4 w-80 bg-gray-200 rounded animate-pulse"></div>
                    </div>
                </div>

                <!-- Two Column Layout -->
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Left Column - Form Fields -->
                    <div class="flex-1 space-y-6">
                        <!-- Tour Type -->
                        <div class="flex flex-col md:flex-row gap-4 items-start">
                            <div class="md:basis-[200px]">
                                <div class="h-4 w-16 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                            <div class="flex-1">
                                <div class="flex gap-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-4 w-4 rounded-full bg-gray-200 animate-pulse"></div>
                                        <div class="h-4 w-20 bg-gray-200 rounded animate-pulse"></div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="h-4 w-4 rounded-full bg-gray-200 animate-pulse"></div>
                                        <div class="h-4 w-24 bg-gray-200 rounded animate-pulse"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Duration -->
                        <div class="flex flex-col md:flex-row gap-4 items-start">
                            <div class="md:basis-[200px]">
                                <div class="h-4 w-12 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                            <div class="flex-1">
                                <div class="flex gap-4">
                                    <div class="flex">
                                        <div class="h-11 w-20 bg-gray-200 rounded-l animate-pulse"></div>
                                        <div class="h-11 w-16 bg-gray-300 rounded-r border-l-0 animate-pulse"></div>
                                    </div>
                                    <div class="flex">
                                        <div class="h-11 w-20 bg-gray-200 rounded-l animate-pulse"></div>
                                        <div class="h-11 w-16 bg-gray-300 rounded-r border-l-0 animate-pulse"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Age Range -->
                        <div class="flex flex-col md:flex-row gap-4 items-start">
                            <div class="md:basis-[200px]">
                                <div class="h-4 w-16 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                            <div class="flex-1">
                                <div class="flex gap-2 items-center">
                                    <div class="h-8 w-10 bg-gray-200 rounded animate-pulse"></div>
                                    <div class="h-2 flex-1 bg-gray-200 rounded-full animate-pulse"></div>
                                    <div class="h-8 w-10 bg-gray-200 rounded animate-pulse"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Destination -->
                        <div class="flex flex-col md:flex-row gap-4 items-start">
                            <div class="md:basis-[200px]">
                                <div class="h-4 w-20 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                            <div class="flex-1">
                                <div class="h-11 w-full bg-gray-200 rounded animate-pulse"></div>
                            </div>
                        </div>

                        <!-- Activities -->
                        <div class="flex flex-col md:flex-row gap-4 items-start">
                            <div class="md:basis-[200px]">
                                <div class="h-4 w-16 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                            <div class="flex-1">
                                <div class="h-11 w-full bg-gray-200 rounded animate-pulse"></div>
                            </div>
                        </div>

                        <!-- Difficulty Level -->
                        <div class="flex flex-col md:flex-row gap-4 items-start">
                            <div class="md:basis-[200px]">
                                <div class="h-4 w-24 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                            <div class="flex-1">
                                <div class="h-11 w-60 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                        </div>

                        <!-- Video URL -->
                        <div class="flex flex-col md:flex-row gap-4 items-start">
                            <div class="md:basis-[200px]">
                                <div class="h-4 w-16 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                            <div class="flex-1">
                                <div class="h-11 w-full bg-gray-200 rounded animate-pulse"></div>
                            </div>
                        </div>

                        <!-- Tour Label -->
                        <div class="flex flex-col md:flex-row gap-4 items-start">
                            <div class="md:basis-[200px] flex items-center gap-1">
                                <div class="h-4 w-16 bg-gray-200 rounded animate-pulse"></div>
                                <div class="h-4 w-4 rounded-full bg-gray-200 animate-pulse"></div>
                            </div>
                            <div class="flex-1">
                                <div class="h-11 w-full bg-gray-200 rounded animate-pulse"></div>
                            </div>
                        </div>

                        <!-- Custom Categories -->
                        <div v-for="index in 2" :key="index" class="flex flex-col md:flex-row gap-4 items-start">
                            <div class="md:basis-[200px]">
                                <div class="h-4 w-20 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                            <div class="flex-1">
                                <div class="h-11 w-full bg-gray-200 rounded animate-pulse"></div>
                            </div>
                        </div>

                        <!-- Excerpt -->
                        <div class="flex flex-col md:flex-row gap-4 items-start">
                            <div class="md:basis-[200px]">
                                <div class="h-4 w-12 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                            <div class="flex-1">
                                <div class="h-24 w-full bg-gray-200 rounded animate-pulse"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Gallery -->
                    <div class="lg:max-w-[250px] xl:max-w-[352px] w-full">
                        <div class="space-y-4">
                            <div class="h-4 w-20 bg-gray-200 rounded animate-pulse"></div>
                            <div class="h-32 w-full rounded-lg border border-dashed bg-gray-200 animate-pulse"></div>
                            
                            <!-- Gallery Grid -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div v-for="index in 6" :key="index" class="h-[70px] w-full rounded-lg bg-gray-200 animate-pulse"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description Editor Section -->
                <div class="space-y-4">
                    <div class="h-4 w-20 bg-gray-200 rounded animate-pulse"></div>
                    <div class="border-t border-gray-200 pt-6">
                        <div class="space-y-4">
                            <!-- Editor Toolbar -->
                            <div class="flex gap-2">
                                <div v-for="index in 8" :key="index" class="h-8 w-8 rounded bg-gray-200 animate-pulse"></div>
                            </div>
                            <!-- Editor Content Area -->
                            <div class="h-40 w-full bg-gray-200 rounded animate-pulse"></div>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="pt-4">
                    <div class="h-12 w-40 bg-gray-200 rounded animate-pulse"></div>
                </div>
            </form>
        </div>
    </div>

    <!-- Inline data loading indicator -->
    <div v-if="showInline && dataLoading" class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <div class="flex items-center">
            <SpinnerSvg1 class="w-5 h-5 text-blue-600 mr-3" />
            <span class="text-blue-800 font-medium">Loading trip data...</span>
        </div>
    </div>

    <!-- Inline save indicator -->
    <div v-if="showInline && (draftLoading || saveLoading)"
         class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
        <div class="flex items-center">
            <SpinnerSvg1 class="w-5 h-5 text-green-600 mr-3" />
            <span class="text-green-800 font-medium">
                {{ draftLoading ? 'Saving as draft...' : 'Saving changes...' }}
            </span>
        </div>
    </div>

    <!-- Compact loading indicator for small areas -->
    <div v-if="showCompact && (dataLoading || draftLoading || saveLoading)"
         class="inline-flex items-center text-sm text-base-70">
        <SpinnerSvg1 class="w-4 h-4 mr-2" />
        <span>{{ getCompactMessage() }}</span>
    </div>
</template>

<script setup lang="ts">
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";

interface Props {
    dataLoading?: boolean;
    draftLoading?: boolean;
    saveLoading?: boolean;
    showOverlay?: boolean;
    showInline?: boolean;
    showCompact?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    dataLoading: false,
    draftLoading: false,
    saveLoading: false,
    showOverlay: false,
    showInline: false,
    showCompact: false
});

const getLoadingMessage = () => {
    if (props.dataLoading) return 'Loading trip data...';
    if (props.draftLoading) return 'Saving as draft...';
    if (props.saveLoading) return 'Saving...';
    return 'Processing...';
};

const getCompactMessage = () => {
    if (props.dataLoading) return 'Loading...';
    if (props.draftLoading) return 'Saving draft...';
    if (props.saveLoading) return 'Saving...';
    return 'Processing...';
};
</script> 