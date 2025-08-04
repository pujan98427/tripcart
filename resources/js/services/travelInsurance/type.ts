export type TravelInsuranceSettings = {
    id: number;
    agencyId: number;
    sectionTitle: string;
    description: object;
    travelInsuranceQuestion: string;
    yesLabel: string;
    noLabel: string;
    insurancePlansTitle: string;
    viewDetailsButtonLabel: string;
    displayPerDayPriceBreakdown: boolean;
}

export type TravelInsurancePlan = {
    id: number;
    agencyId: number;
    title: string;
    price: number;
    shortDescription: string;
    pricingType: string;
    fixedPrice: number;
    percentage: number;
    coverageDetails: object;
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