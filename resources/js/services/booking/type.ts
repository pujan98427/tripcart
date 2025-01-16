export type UpcomingTourList = {
    data: UpcomingTour[],
    links: {
        first: string,
        last: string,
        prev: string,
        next: string,
    },
    meta: {
        current_page: number,
        from: number,
        last_page: number,
        links: Array<{ url: string, label: string, active: boolean }>,
        path: string,
        per_page: number,
        to: number,
        total: number,
    },
};

export type UpcomingTour = {
    id: string;
    tour_title: string;
    total_travellers: number;
    travellers: [];
    date: { date: string, month: string };
    booking_id: number;
    image_path: string;
    duration: number;
    duration_type: string;
    hours: number;
    minutes: number;
    starts_at: string;
    ends_at: string;
    currency: string;
    total_amount: number;
};

