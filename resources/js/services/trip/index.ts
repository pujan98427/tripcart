import Api from "../Api";

export async function fetchBasicTours() {
    return await Api().get("/trip/basic-list");
}

export async function createTripActivity(formData, config = null) {
    return await Api().post("/trip/activities", formData, config);
}

export async function updateTripActivity(slug, formData) {
    return await Api().put(`/trip/activities/${slug}`, formData);
}
export async function getTripActivity(slug) {
    return await Api().get(`/trip/activities/${slug}`);
}

export async function deleteTripActivityImage(formData) {
    return await Api().post("/trip/delete-activity-image", formData);
}

// TRIP
export async function getTrips(payload) {
    return await Api().get("/trips", payload);
}

export async function deleteTripData(tripSlug) {
    return await Api().post(`/trips/${tripSlug}/force-delete`);
}

export async function deleteMultipleTripData(formData) {
    return await Api().post("/trips/delete-selected-trips", formData);
}

export async function cloneTripData(tripId) {
    return await Api().post(`/trips/${tripId}/clone`);
}

export async function saveDefaultTrip() {
    return await Api().get("/trip/default");
}

export async function getTripInfo() {
    return await Api().get("/trip/trip-infos");
}

export async function checkTripExists(slug) {
    return await Api().get(`/trip/check-if-trip-exists/${slug}`);
}

export async function getTripBySlug(slug) {
    return await Api().get(`/trips/${slug}`);
}

export async function getDuration() {
    return await Api().get("/get-durations");
}

export async function getTripActivities() {
    return await Api().get("/get-trip-activities");
}
export async function fetchCustomCategories() {
    return await Api().get("/custom-tour-categories/lists");
}

export async function getTripDifficulties() {
    return await Api().get("/get-difficulty-level");
}

export async function getParentChildDestination() {
    return await Api().get("/trip/get-parent-and-child-destinations");
}

export async function saveTripInfo(formData) {
    return await Api().post("/trip/trip-infos", formData);
}

export async function deleteTripInformation(slug) {
    return await Api().delete(`/trip/trip-infos/${slug}`);
}

export async function deleteTrip(slug) {
    return await Api().delete(`/trips/${slug}`);
}

export async function savePublishTrip(slug) {
    return await Api().post(`/trip/${slug}/publish`);
}

export async function saveDraftTrip(slug) {
    return await Api().post(`/trip/${slug}/draft`);
}

export async function getTripDate(slug) {
    return await Api().get(`/trip/${slug}/dates`);
}

export async function saveTripDate(slug, formData) {
    return await Api().post(`/trip/${slug}/dates`, formData);
}

export async function getTripPriceCategory(slug) {
    return await Api().get(`/trip/${slug}/prices`);
}

export async function removeTripDate(tripSlug, dateSlug) {
    return await Api().delete(`/trip/${tripSlug}/dates/${dateSlug}`);
}

export async function getTripItinerary(tripSlug) {
    return await Api().get(`/trip/${tripSlug}/get-trip-itineraries`);
}

export async function getMeals() {
    return await Api().get("/trip/get-meal-list");
}

export async function updateItineraryTitle(tripSlug, formData) {
    return await Api().post(`/trip/${tripSlug}/update-itinerary-title`, formData);
}

export async function updateItinerary(tripSlug, formData) {
    return await Api().post(`/trip/${tripSlug}/itineraries`, formData);
}

export async function createTripInfo(tripSlug, formData) {
    return await Api().post(`/trip/create-trip-infos/${tripSlug}`, formData);
}

export async function createTripIncludesExcludes(tripSlug, formData) {
    return await Api().post(`/trip/${tripSlug}/includes-excludes`, formData);
}

export async function getTripIncludesExcludes(tripSlug) {
    return await Api().get(`/trip/${tripSlug}/get-trip-include-exclude`);
}

export async function updateTripData(tripSlug, formData) {
    return await Api().post(`/trips/${tripSlug}`, formData);
}

export async function getTripFaqs(tripSlug) {
    return await Api().get(`/trip/${tripSlug}/faqs`);
}

export async function deleteFaqItem(tripSlug, faqId) {
    return await Api().delete(`/trip/${tripSlug}/faqs/${faqId}`);
}

export async function syncFaqToGlobal(tripSlug, faqId) {
    return await Api().post(`/trip/${tripSlug}/sync-global-faq/${faqId}`);
}

export async function createGlobalFaq(tripSlug, formData) {
    return await Api().post(`/trip/${tripSlug}/create-global-faq`, formData);
}

export async function getTripMap(tripSlug) {
    return await Api().get(`/trip/${tripSlug}/get-trip-map`);
}

export async function updateTripMap(tripSlug, formData, config = null) {
    return await Api().post(`/trip/${tripSlug}/update-trip-map`, formData, config);
}

export async function deleteTripMap(tripSlug, formData) {
    return await Api().post(`/trip/${tripSlug}/delete-map-image`, formData);
}

export async function updateTripOtherInfo(tripSlug, formData) {
    return await Api().post(`/trips/${tripSlug}/store_other_info`, formData);
}

export async function updateAltitudeChartDescription(tripSlug, formData) {
    return await Api().post(`/trip/${tripSlug}/update-altitude-chart-description`, formData);
}

// DESTINATION
export async function getParentDestination() {
    return await Api().get("/trip/get-parent-destinations");
}

export async function getDestination(params = {}) {
    return await Api().get("/trip/destinations", { params: params });
}

export async function getDestinationBySlug(slug) {
    return await Api().get(`/trip/destinations/${slug}`);
}

export async function saveDestination(formData) {
    return await Api().post("/trip/destinations", formData, { headers: { "Content-Type": "multipart/form-data" } });
}

export async function patchDestination(slug, formData) {
    return await Api().post(`/trip/destinations/${slug}`, formData);
}

export async function deleteMultipleDestination(formData) {
    return await Api().post("/trip/delete-selected-destinations", formData);
}

export async function removeDestinationImage(formData) {
    return await Api().post("/trip/delete-destination-image", formData);
}

// GLOBAL EMAIL
export async function getGlobalEmail() {
    return await Api().get("/email/global");
}

export async function saveGlobalEmail(formData) {
    return await Api().post("/email/global", formData);
}

export async function removeGlobalEmailImage(formData) {
    return await Api().post("/email/global/delete-header-image", formData);
}

export async function getEmailNotifications() {
    return await Api().get("/email/notifications");
}

export async function saveEmailNotifications(formData) {
    return await Api().post("/email/notifications", formData);
}

export async function testEmailSend(notificationId) {
    return await Api().post(`/email/notifications/${notificationId}/send-test-email`);
}

export async function deleteEmailData(notificationId) {
    return await Api().delete(`/email/notifications/${notificationId}`);
}

export async function getEmailLogs(searchData) {
    return await Api().get("/email/logs", searchData);
}

export async function resendEmail(identifier: string) {
    return await Api().get(`/email/logs/${identifier}/resend`);
}

export async function getIntegration() {
    return await Api().get("/email-settings/brevo");
}

export async function getBrevoList(payload) {
    return await Api().get("/email-settings/brevo/brevo-list-ids", payload);
}

export async function getEmailSetting() {
    return await Api().get("/email-settings",);
}
export async function saveEmailSetting(formData) {
    return await Api().post("/email-settings", formData);
}

export async function testEmailConfig(payload) {
    return await Api().post("/email-settings/test-email-config", payload);
}

export async function getSmtpSetting() {
    return await Api().get("/email-settings/smtp");
}

export async function checkSmtpConfig() {
    return await Api().get("/email-settings/check-smtp-config");
}

export async function getSendGridSetting() {
    return await Api().get("/email-settings/sendgrid");
}

// CURRENCY
//DELETE
export async function getCurrency() {
    return await Api().get("/currencies");
}

// DELETE
export async function getSavedCurrencyData() {
    return await Api().get("/saved-currency");
}

//DELETE
export async function storeCurrency(formData) {
    return await Api().post("/currency", formData);
}

// EXTRA SERVICE
export async function getExtraService() {
    return await Api().get("/extra-services");
}

export async function getTripExtraService(slug) {
    return await Api().get(`/trip-extra-service/${slug}`);
}

export async function arrangeTripExtraService(payload) {
    return await Api().put(`/arrange/trip-extra-service`, { ...payload });
}

export async function getExtraServiceBySlug(slug) {
    return await Api().get(`/single-extra-service/${slug}`);
}

export async function getExtraServiceByParent() {
    return await Api().get("/extra-services-parent");
}

export async function getExtraServiceWithItem(trip, services) {
    return await Api().post(`/extra-services-with-items/${trip}`, { services: services });
}

export async function saveExtraService(formData) {
    return await Api().post("/extra-services", formData);
}
export async function updateExtraService(slug, formData) {
    return await Api().put(`/extra-services/${slug}`, formData);
}

export async function getGlobalRoomSettings() {
    return await Api().get("/global-room-settings/");
}

export async function saveGlobalRoomSettings(formData) {
    return await Api().post("/global-room-settings/", formData);
}

export async function removeGlobalRoomSetting(slug) {
    return await Api().delete(`/global-room-settings/${slug}`);
}

export async function getSelectedGlobalRoomSettings() {
    return await Api().get("/selected-global-room-settings/");
}

export async function fetchTripRoomSetting(tripSlug) {
    return await Api().get("/trip-room-settings/" + tripSlug);
}
export async function updateGlobalRoomSettingStatus(slug) {
    return await Api().put(`/global-room-settings/update-status/${slug}`);
}

export async function updateTripRoomSetting(slug, data) {
    return await Api().put(`/trip-room-settings/${slug}`, data);
}
export async function arrangeExtraService(payload) {
    return await Api().post(`/arrange/extra-services`, { services: payload });
}
export async function updateExtraServiceStatus(slug) {
    return await Api().post(`/extra-services/${slug}/update-status`);
}
export async function deleteExtraServiceData(slugs) {
    return await Api().post("/extra-services/multiple", slugs);
}

export async function deleteExtraServiceItem(slug) {
    return await Api().delete(`/extra-services-item/${slug}`);
}
export async function deleteExtraServiceItemImage(image_id) {
    return await Api().delete(`/gallery/delete-galleryable/${image_id}`);
}

// DIFFICULTY LEVEL
export async function getDifficultyLevel() {
    return await Api().get("/difficulty-levels");
}

export async function removeDifficultyLevel(slug) {
    return await Api().delete(`/difficulty-levels/${slug}`);
}

export async function saveDifficultyLevel(formData) {
    return await Api().post("/difficulty-levels", formData);
}

// PRICE CATEGORY
export async function getPriceCategory() {
    return await Api().get("/travel/price-categories");
}

export async function savePriceCategory(formData) {
    return await Api().post("/travel/price-categories", { ...formData });
}

export async function updatePriceCategory(category, condition = '') {
    return await Api().put(`/travel/price-categories/${category.slug}?change=${condition}`, { ...category });
}

export async function batchUpdatePriceCategories(payload) {
    return Api().post("/travel/price-categories/batch-update", payload);
}

export async function deletePriceCategory(slug) {
    return await Api().delete(`/travel/price-categories/${slug}`);
}

export async function getTourHighlight() {
    return await Api().get("get-trip-highlight");
}
export async function getFormData() {
    return await Api().get("get-form-data");
}
export async function getCustomizationData() {
    return await Api().get("get-customization-data");
}

export async function saveMiscellaneous(formData) {
    return await Api().post("save-miscellaneous", formData);
}

// New separate API functions for WhatsApp, FormSettings, and TravelerLogin
export async function getWhatsAppSettings() {
    return await Api().get("whatsapp-settings");
}

export async function saveWhatsAppSettings(formData) {
    return await Api().post("whatsapp-settings", formData);
}

export async function getFormSettingsData() {
    return await Api().get("form-settings");
}

export async function saveFormSettings(formData) {
    return await Api().post("form-settings", formData);
}

export async function getTravelerLoginSettings() {
    return await Api().get("traveler-login-settings");
}

export async function saveTravelerLoginSettings(formData) {
    return await Api().post("traveler-login-settings", formData);
}

export async function saveGalleryLayout(formData) {
    return await Api().post("save-gallery-layout", formData);
}

export async function generateTripSlug(title) {
    return await Api().post("trips/generate-slug", { title: title });
}

export async function saveDepositPayment(formData) {
    return await Api().post("trips/deposit-payment", formData);
}

export async function getDepositAmount(slug) {
    return await Api().get(`trip/${slug}/deposit-payment`);
}

// BLOCK DATES
export async function getBlockDates(tripSlug) {
    if (tripSlug) {
        return await Api().get(`block-dates/${tripSlug}`);
    } else {
        return await Api().get("block-dates");
    }
}

export async function storeBlockDates(formData) {
    return await Api().post("block-dates", { date: formData });
}

export async function deleteBlockDates(identifier) {
    return await Api().delete(`block-dates/${identifier}`);
}


export async function saveMultiPackages($slug, formData) {
    return await Api().post(`trip/${$slug}/packages`, formData);
}

export async function getCustomBookingLink(tripSlug) {
    return await Api().get(`/trips/${tripSlug}/custom-booking-link`);
}

export async function updateCustomBookingLink(tripSlug, data) {
    return await Api().post(`/trips/${tripSlug}/custom-booking-link`, data);
}

export async function fetchMultiPackages($slug) {
    return await Api().get(`trip/${$slug}/packages`);
}

export async function fetchTripPriceOtherInfo($slug) {
    return await Api().get(`trip/${$slug}/get-trip-price-other-info`);
}

export async function fetchPackages($slug) {
    return await Api().get(`trip/${$slug}/get-packages`);
}

export async function getTripReviews(tripSlug) {
    return await Api().get(`/rating-reviews/${tripSlug}`);
}

export async function storeTripReviews(tripSlug, formData) {
    return await Api().post(`/rating-reviews/${tripSlug}/store`, formData);
}

export async function deleteTripReview(tripSlug, id) {
    return await Api().delete(`/rating-reviews/${tripSlug}/${id}`);
}

export async function getTripFilterDestinations() {
    return await Api().get("/trips/get-trip-filter-destinations");
}

export async function getTripFilterActivities() {
    return await Api().get("/trips/get-trip-filter-activities");
}

export async function getTourTabs() {
    return await Api().get("/trip/tour-tabs");
}

export async function saveTourTabs(formData) {
    return await Api().post("/trip/tour-tabs", formData);
}

export async function deleteTourTab(slug) {
    return await Api().delete(`/trip/tour-tabs/${slug}`);
}

export async function getTourExtraTabs() {
    return await Api().get("/trip/tour-tabs/extra");
}

export async function fetchCustomTourSetting(tripId, tourTabId) {
    return await Api().get(`/trips/${tripId}/custom-tour-setting/${tourTabId}`);
}

export async function updateTripCustomTourSetting(tourTabId, tripId, formData) {
    return await Api().post(`/trips/${tourTabId}/custom-tour-setting/${tripId}`, formData);
}

export async function getDisplayPreferences() {
    return await Api().get("display-preferences");
}

export async function saveDisplayPreferences(formData) {
    return await Api().post("display-preferences", formData);
}

export async function getTourHighlights() {
    return await Api().get("tour-highlights");
}

export async function saveTourHighlights(formData) {
    return await Api().post("tour-highlights", formData);
}
