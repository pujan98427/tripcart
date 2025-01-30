export type Traveler = {
    id?: number | null;
    honorific?: string;
    first_name?: string;
    last_name?: string;
    email?: string;
    phone_number?: string;
    nationality?: string;
    is_lead_traveler?: boolean;
    dob?: {
        year?: string;
        month?: string;
        day?: string;
    };
    notes?: string;
}

export type CustomTrip = {
    duration_type: string;
    duration_value_day: number;
    hours: string;
    minutes: string;
    name: string;
    slug: string;
    type: string;
}

export type CustomPayment = {
    amount: number;
    booked_at: string;
    currency: string;
    status: string;
    payment_gateway?: {
        id: number;
        name: string;
    };
}

export type CustomBooking = {
    source?: {
        booking_code: string;
        booking_id: string;
        title: string;
        isCompleted: boolean;
        start_at?: string;
        end_at: string;
        duration: number;
        max_travelers: string;
        payment_type: string;
        price: number;
        description: string;
        lead_traveler?: Traveler;
        general_traveler?: Traveler[];
        trip?: CustomTrip;
        admin_notes?: string;
        currency?: string;
    };
    payment?: CustomPayment;
    type?: string;
}
