// Define an array containing placeholders for different name fields.
const nameFields = [
    "{first_name}", // Placeholder for the user's first name.
    "{full_name}",  // Placeholder for the user's full name.
    "{last_name}",  // Placeholder for the user's last name.
];

// Create an object to hold email-related fields and export it as the default export.
export default {
    // Assign the nameFields array to the subject property.
    subject: nameFields,

    // Create a content property that includes all elements of nameFields
    // and an additional placeholder for inquiry content.
    content: [
        ...nameFields, // Spread operator to include all elements from nameFields.
        "{inquiry_content}" // Placeholder for the content of the inquiry.
    ]
};
