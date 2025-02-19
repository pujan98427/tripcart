const smartTagConfig = {
  default: [
    "{tour_name}",
    "{customer_first_name}",
    "{customer_full_name}",
    "{customer_last_name}",
    "{booking_details}",
    "{tour_booked_date}",
    "{tour_start_date}",
    "{tour_end_date}",
    "{site_name}",
  ],
  account: [
    "{customer_first_name}",
    "{customer_full_name}",
    "{customer_last_name}",
    "{company_name}",
  ],
  due_payment_reminder: [
    "{customer_first_name}",
    "{customer_full_name}",
    "{customer_last_name}",
    "{tour_name}",
    "{payment_due_date}",
    "{account_login}",
    "{site_name}"
  ],
};

export const getSmartTags = (type = "default") => {
  return smartTagConfig[type] || smartTagConfig.default;
};

export default getSmartTags;
