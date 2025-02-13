import Api from "../Api";
import { CustomBookingLink } from "./types";

/**
 * Get custom booking link for a trip
 */
export const getCustomBookingLink = async (tripSlug: string) => {
    return await Api.get(`/trips/${tripSlug}/custom-booking-link`);
};

/**
 * Update or create custom booking link for a trip
 */
export const updateCustomBookingLink = async (tripSlug: string, data: CustomBookingLink) => {
    return await Api.post(`/trips/${tripSlug}/custom-booking-link`, data);
};