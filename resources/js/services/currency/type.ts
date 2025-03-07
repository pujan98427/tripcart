export type AgencyCurrency = {
    id: number;
    agency_id: number;
    currency_id: number;
    exchange_provider_id: number;
    currency_exchange_provider_api_key: string;
    exchange_rate: string;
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