interface GroupDiscountInterface {
  min: string | number;
  max?: string | number;
  amount?: string;
}

interface AdditionalAmountInterface {
  for: string;
  crossedPrice: string | number;
  sellingPrice: string | number;
  sellingType: string | number;
  isGroupDiscountEnabled: boolean;
  discounts: Array<GroupDiscountInterface>;
}

interface DateInterface {
  id?: number;
  startingDate: string;
  totalPax: number;
  sellingPrice?: string;
  sellingType?: 'per_person' | 'per_group';
  crossedPrice: string;
  enableRepeat: boolean;
  repeatIn?: 'daily' | 'weekly' | 'monthly' | 'yearly';
  repeatSpecific: string[];
  repeatUntil: string;
  isSellingPriceDifferent: boolean;
  additionalPrice: Array<AdditionalAmountInterface>;
}

export type { DateInterface };