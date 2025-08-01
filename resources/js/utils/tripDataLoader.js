/**
 * Utility function to wrap data fetching operations with loading state management
 * This prevents auto-save from triggering while data is being loaded
 */
export const withDataLoading = async (fetchFunction, tripStore) => {
    tripStore.tripCheckerStack.data_loading = true;
    document.body.style.overflow = 'hidden';
    try {
        const result = await fetchFunction();
        return result;
    } finally {
        tripStore.tripCheckerStack.data_loading = false;
        document.body.style.overflow = 'auto';
    }
};

/**
 * Check if trip data is ready for saving
 * This should be used in tripChangeEventHandler to prevent saving blank data
 */
export const isTripDataReady = (tripStore) => {
    return !tripStore.tripCheckerStack.data_loading && 
           !tripStore.tripCheckerStack.draft_loading && 
           !tripStore.tripCheckerStack.save_loading;
};

/**
 * Safe save function that checks if data is ready before saving
 */
export const safeTripSave = async (saveFunction, tripStore, componentName, data = {}) => {
    if (isTripDataReady(tripStore)) {
        // Set save loading state
        tripStore.tripCheckerStack.save_loading = true;
        document.body.style.overflow = 'hidden';
        try {
            const result = await saveFunction({ ...data, is_toster: true });
            return result;
        } finally {
            // Reset loading state
            tripStore.tripCheckerStack.save_loading = false;
            document.body.style.overflow = 'auto';
        }
    } else {
        console.warn(`Skipping save for ${componentName} - data not ready`);
        return Promise.resolve();
    }
}; 