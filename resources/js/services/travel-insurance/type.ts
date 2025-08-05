export type TravelInsuranceSettings = {
    id: number | null;
    sectionTitle: string;
    description: object | string; // Allow both object and string for editor data
    travelInsuranceQuestion: string;
    yesLabel: string;
    noLabel: string;
    insurancePlansTitle: string;
    viewDetailsButtonLabel: string;
    displayPerDayPriceBreakdown: boolean;
}

export type TravelInsurancePlan = {
    id: number | null;
    tempId: string | null; // For distinguishing fresh data
    title: string;
    price: number;
    shortDescription: string;
    pricingType: string;
    fixedPrice: number;
    percentage: number;
    coverageDetails: object | string; // Allow both object and string for editor data
    label: string;
}

export type PricingOptions = {
    label: string;
    value: string;
}

export type TripTravelInsurance = {
    id: number;
    insuranceMandatory: boolean;
    insuranceType: string;
    selectedInsurances: number[];
    insuranceOrder: InsuranceOrder[];
    defaultInsurance: string;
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
