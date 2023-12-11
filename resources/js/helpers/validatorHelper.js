/*
import {helpers, required} from "@vuelidate/validators";

export const required$ = helpers.withMessage('This field is required', required);
*/

import { helpers, required } from "@vuelidate/validators";

export const requiredWithCustomMessage = (fieldName) => {
    const customMessage = `This ${fieldName} field is required`;

    return helpers.withMessage(customMessage, required);
};

