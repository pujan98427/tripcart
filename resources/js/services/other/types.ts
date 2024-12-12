export type Country = {
    id: number;
    name: string;
    iso3: string;
    phone_code: string;
    currency_name: string;
    timezones: string;
    flag_emoji: string;
}

export type Language = {
    id: number;
    name: string;
    flag_emoji: string;
}

export type Timezone = {
    id: number;
    text: string;
    value: string;
}
