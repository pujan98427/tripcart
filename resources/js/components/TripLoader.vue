<template>
    <div>
        <!-- Full screen overlay loader for critical operations -->
        <div v-if="showOverlay && (dataLoading || draftLoading || saveLoading)" 
             class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 flex flex-col items-center">
                <SpinnerSvg1 class="w-8 h-8 text-primary-100 mb-4" />
                <p class="text-base-100 font-medium">
                    {{ getLoadingMessage() }}
                </p>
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