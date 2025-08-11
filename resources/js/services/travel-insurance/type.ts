export type TravelInsuranceSettings = {
    slug: string | null;
    sectionTitle: string;
    description: string | object;
    travelInsuranceQuestion: string;
    yesLabel: string;
    noLabel: string;
    insurancePlansTitle: string;
    viewDetailsButtonLabel: string;
    displayPerDayPriceBreakdown: boolean;
}

export type TravelInsurancePlan = {
    id?: number;
    slug: string | null; // For slug-based operations, null for fresh data
    title: string;
    price: number;
    shortDescription: string;
    pricingType: string;
    fixedPrice: number;
    percentage: number;
    coverageDetails: string | object;
    label: string;
}

export type AvailableInsurancePlan = {
    id: number;
    title: string;
    shortDescription: string;
    pricingType: string;
    price: number;
    coverageDetails: object;
    label: string;
}

export type TripInsurancePlan = {
    id: number;
    travelInsuranceId: number;
    title: string;
    slug: string;
    shortDescription: string;
    pricingType: string;
    price: number;
    coverageDetails: object;
    label: string;
    isDefault: boolean;
    order: number;
}

export type PricingOptions = {
    label: string;
    value: string;
}

export type TripTravelInsurance = {
    id?: number;
    insuranceMandatory: boolean;
    insuranceType: string;
    selectedInsurances: TripInsurancePlan[];
    insuranceOrder: number[];
    defaultInsurance: string | null;
    affiliateLink: string;
    affiliateDescription: string;
    affiliateLabel: string;
}

export type InsuranceOrder = {
    id: number;
}
export type TravelInsuranceType = {
    id: string;
    value: string;
    label: string;
}
