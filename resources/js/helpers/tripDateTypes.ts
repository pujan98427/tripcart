interface GroupDiscountInterface {
    min: string | number;
    max?: string | number;
    amount?: string;
}

interface GroupSizeDiscountInterface {
    min: string | number;
    max?: string | number;
    amount?: string;
}

interface PricingInterface {
    for: string;
    crossedPrice: string | number;
    sellingPrice: string | number;
    sellingType: string | number;
    isSellingPriceChanged: boolean;
    discounts: Array<GroupDiscountInterface>;
    groupSizeDiscounts: Array<GroupSizeDiscountInterface>;
}

interface TimeSlotInterface {
    hour: string | number;
    minute: string | number;
    presenter: string;
}

interface DateInterface {
    slug?: string;
    startingDate: string;
    totalPax: number;
    enableRepeat: boolean;
    repeatIn?: 'daily' | 'weekly' | 'monthly' | 'yearly';
    repeatSpecific: string[];
    repeatUntil: string;
    pricing: Array<PricingInterface>;
    is_hours_enabled: boolean;
    timeSlots: Array<TimeSlotInterface>;
}

export type { DateInterface };
