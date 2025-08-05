export type TravelInsuranceSettings = {
    slug: string | null;
    sectionTitle: string;
    description: string | object; // Editor handles both object and string internally
    desc: string | object; // For backward compatibility
    travelInsuranceQuestion: string;
    yesLabel: string;
    noLabel: string;
    insurancePlansTitle: string;
    viewDetailsButtonLabel: string;
    displayPerDayPriceBreakdown: boolean;
}

export type TravelInsurancePlan = {
    slug: string | null; // For slug-based operations, null for fresh data
    title: string;
    price: number;
    shortDescription: string;
    pricingType: string;
    fixedPrice: number;
    percentage: number;
    coverageDetails: any; // Editor handles both object and string internally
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
