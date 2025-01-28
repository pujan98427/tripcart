export type CouponList = {
    data: Coupon[],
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

export type Coupon = {
    id: number;
    title: string;
    code: string;
    value: number;
    value_type: string;
    required_trips?: string | null;
    excluded_trips?: string | null;
    start_date: string;
    end_date: string;
    start_date_human: string;
    end_date_human: string;
    is_expired: boolean;
    usage_count: number;
    usage_limit: number;
    usage_limit_per_user: number;
    min_amount?: number | null;
    one_time_use: boolean;
    status: string;
    created_at: string;
    updated_at: string;
    currency: string;
    agency_id: number;
    agency?: any;
};

