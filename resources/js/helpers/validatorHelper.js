/*
import {helpers, required} from "@vuelidate/validators";

export const required$ = helpers.withMessage('This field is required', required);
*/

import { helpers, required } from "@vuelidate/validators";

export const requiredWithCustomMessage = (fieldName) => {
    const customMessage = `The ${fieldName} field is required`;

    return helpers.withMessage(customMessage, required);
};

export const isValidImageType = (options = {}) => {
    return helpers.withParams(options, value => {
        if (!value) {
            return true;
        }

        const allowedTypes = options.allowedTypes || ['image/jpg', 'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg'];

        return allowedTypes.includes(value.type);
    });
};

export const isValidFileSize = (options = {}) => {
    return helpers.withParams(options, value => {
        if (!value) {
            return true;
        }

        const fileSizeInKb = value.size / 1024;
        const size = Math.round(fileSizeInKb * 100) / 100; // Convert up to 2 decimal places

        return size <= options.maxFileSizeInKB;
    });
};
