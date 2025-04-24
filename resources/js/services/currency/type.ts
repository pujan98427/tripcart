export type AgencyCurrency = {
    id: number;
    agency_id: number;
    currency_id: number;
    currency: Currency;
    exchange_provider_id: number;
    currency_exchange_provider_api_key: string;
    exchange_rate: ExchangeRate[];
    exchange_rate_base_currency_id: number;
    base_currency: string;
    display_format: string;
    decimal_separator: string;
    thousand_separator: string;
    display_currency_switcher: boolean;
    sticky_switcher: boolean;
    decimal: number;
    decimal_round: boolean;
    geolocation: boolean;
    auto_update_rate: boolean;
    last_updated_at: string;
}

export type ExchangeRate = {
    currency_id: number | null;
    flag: string | null;
    exchange_rate: string | null;
    position: string | null;
    decimal_separator: string | null;
    thousand_separator: string | null;
}

export type Currency = {
    id: number;
    label: string;
    code: string;
    symbol: string;
    flag: string;
    country_code: string;
}
