<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";
import Input from "@/components/Input.vue";
import SelectField from "@/components/SelectField.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import Accordion from "@/components/Accordion.vue";
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import Warning from "@/components/Warning.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import { weeks, months } from "@/helpers/dateProvider.ts";
import { useTripStore } from "@/store/useTripStore";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import monthToReadableLabel from "@/helpers/monthProvider";
import { DateInterface } from "@/helpers/tripDateTypes.ts";
import TheDiscountModal from "@/pages/Trips/components/TheDiscountModal.vue";
import { useRoute, useRouter } from "vue-router";
import { useAuthStore } from "@/store/useAuthStore";
import { usePackageStore } from "@/store/usePackageStore";
import { debounce } from "lodash";
import {
    checkTripExists,
    getCurrency,
    getTripDate,
    getTripPriceCategory,
    removeTripDate,
    saveTripDate,
    getBlockDates,
    storeBlockDates,
    deleteBlockDates,
} from "@/services/trip";
import { useEventBus } from "@/eventBus";
import DeleteModal from "@/components/DeleteModal.vue";
import ArticleLoader from "@/components/ArticleLoader.vue";
import AddInsideCircleSvg from "@/svgs/AddInsideCircleSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import TripDatePackage from "./TripDatePackage.vue";
import moment from "moment";
import { withDataLoading, safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";

const useAuth = useAuthStore();
const packageStore = usePackageStore();
const { emitEvent, onEvent, offEvent } = useEventBus();
const router = useRouter();
const currency = ref("");
const isDataLoading = ref(false);
const showDeleteModal = ref(false);
const currentIndex = ref(null);
const deleteId = ref(null);
const blockDates = ref([
    {
        start_date: null,
        end_date: null,
        trip_slug: null,
        identifier: null,
        repeat_every_year: false,
    },
]);
const timeSlots = ref([
    {
        hour: "",
        minute: "",
        presenter: "AM",
    },
]);
const bufferTime = ref([
    // {
    //     title: "Select a time duration",
    //     slug: "",
    // },
    {
        title: "Day(s)",
        slug: "day",
    },
    // {
    //     title: "Hour(s)",
    //     slug: "hour",
    // },
]);

const emits = defineEmits<{
    (event: "saved", menu: string);
}>();

const useTrip = useTripStore();
const toast = createToaster();
const localDate = ref<string>("");
const location = useRoute();

interface DateErrorInterface {
    id?: string[];
    startingDate?: string[];
    totalPax?: string[];
    sellingPrice?: string[];
    sellingType?: string[];
    enableRepeat?: string[];
    repeatIn?: string[];
    repeatSpecific?: string[];
    repeatUntil?: string[];
}

interface GeneralTripDestructedInterface {
    bufferTime: {
        time: string;
        duration: string;
    };
}

const {
    dates,
    generalTrip,
}: {
    dates: Array<DateInterface>;
    generalTrip: GeneralTripDestructedInterface;
} = storeToRefs(useTrip);
const datesError = ref<DateErrorInterface>({});
const { tripCheckerStack } = storeToRefs(useTrip);
/**
 * Create date from date picker
 */

function __formatLocalDate(selectedDate: string): string {
    const date = new Date(selectedDate);

    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(
        2,
        "0",
    )}-${String(date.getDate()).padStart(2, "0")}`;
}
const checkIfTripExists = async (slug = "") => {
    try {
        const response = await checkTripExists(slug);
        if (response.status === 200) {
            await router.push({
                name: "trips-edit",
                params: {
                    slug: generalTrip.value.slug,
                },
            });
        }
    } catch (error) {
        console.log(error);
    }
};
function datePricingGenerator(): Array<any> {
    const filteredPricingDate = useTrip.pricing.filter(
        (price) => price.sellingPrice,
    );
    if (!filteredPricingDate.length) {
        return useTrip.priceCategories.map(function (category) {
            return {
                for: category.slug,
                name: category.name,
                sellingPrice: null,
                sellingType: "per_person",
                crossedPrice: null,
                isSellingPriceChanged: false,
                groupDiscountType: "group_range_discount",
                discounts: [],
                groupSizeDiscounts: [],
            };
        });
    }

    return filteredPricingDate.map(function (price) {
        return {
            for: price?.for,
            name: price?.name,
            tripPackageId: price?.tripPackageId,
            sellingPrice: price?.sellingPrice ?? null,
            sellingType: price?.sellingType ?? "per_person",
            crossedPrice: price?.crossedPrice ?? null,
            isSellingPriceChanged: false,
            groupDiscountType:
                price?.groupDiscountType ?? "group_range_discount",
            discounts: [],
            groupSizeDiscounts: [],
        };
    });
}

// Add dateNavigations ref to track navigation state for each date
const dateNavigations = ref({});

// Keep the navigation options
const navigation = ref([
    { label: "General", key: "general" },
    { label: "Packages", key: "packages" },
]);

/**
 * Create date from date picker
 */
function createDate(date: string): void {
    if (useTrip.pricing.length == 0) {
        toast.warning("You need to add price before adding dates.");
        localDate.value = "";
        return;
    }
    const selectedDate = __formatLocalDate(date);

    const searchIfTheDateIsAlreadySelected = dates.value.filter(
        (date) => date.startingDate === selectedDate,
    );
    if (searchIfTheDateIsAlreadySelected.length) {
        toast.warning("The departure date is already selected");
        return;
    }

    const newDateIndex = dates.value.length;
    dateNavigations.value[newDateIndex] = {
        label: "General",
        key: "general",
    };

    dates.value.push({
        startingDate: selectedDate,
        totalPax: useTrip?.pricing[0]?.maxPax ?? null,
        pricing: datePricingGenerator(),
        enableRepeat: false,
        repeatIn: "daily",
        repeatSpecific: [],
        repeatUntil: "",
        is_hours_enabled: false,
        timeSlots: JSON.parse(JSON.stringify(timeSlots.value)),
    });

    localDate.value = "";
}

const addTimeSlot = (index) => {
    dates.value[index].timeSlots.push({
        hour: "",
        minute: "",
        presenter: "AM",
    });
};

const removeTimeSlot = (index, timeIndex) => {
    dates.value[index].timeSlots.splice(timeIndex, 1);
};

const validateTime = (index, timeIndex, flag = "") => {
    const timeSlot = dates.value[index]?.timeSlots[timeIndex];
    if (!timeSlot) return;

    const counter = timeSlot[flag];
    const normalizedFlag = flag.toLowerCase().trim();

    switch (normalizedFlag) {
        case "hour": {
            let hour, presenter;
            if (counter < 1) {
                hour = "01";
                presenter = "AM";
            } else if (counter > 12 && counter <= 24) {
                hour = (counter - 12).toString().padStart(2, "0");
                presenter = "PM";
            } else {
                hour = Math.min(counter, 12).toString().padStart(2, "0");
                presenter = counter > 12 ? "PM" : "AM";
            }
            timeSlot.hour = hour;
            timeSlot.presenter = presenter;
            break;
        }
        case "minute": {
            let minute;
            if (counter < 0) {
                minute = "00";
            } else if (counter > 59) {
                minute = "59";
            } else {
                minute = counter.toString().padStart(2, "0");
            }
            timeSlot.minute = minute;
            break;
        }
        default:
            // No action for unsupported flags
            break;
    }
};

const convertTo24HourFormat = (timeStr) => {
    // Split the input into time and period (AM/PM)
    let [time, period] = timeStr.split(" ");
    let [hours, minutes] = time.split(":").map(Number);

    // Convert to 24-hour format
    if (period === "PM" && hours !== 12) {
        hours += 12;
    } else if (period === "AM" && hours === 12) {
        hours = 0;
    }

    // Format hours and minutes as two digits
    hours = hours.toString().padStart(2, "0");
    minutes = minutes.toString().padStart(2, "0");

    // Handle specific case where 12:00AM (midnight) should return an empty string
    return `${hours}:${minutes}`;
};

const convertTo12HourFormat = (timeStr = "") => {
    if (timeStr) {
        let [hours, minutes] = timeStr.split(":").map(Number);
        let period = "AM";

        // Convert to 12-hour format
        if (hours >= 12) {
            period = "PM";
            if (hours > 12) {
                hours -= 12;
            }
        } else if (hours === 0) {
            hours = 12;
        }
        // Format hours and minutes as two digits
        return {
            hour: hours.toString().padStart(2, "0"),
            minute: minutes.toString().padStart(2, "0"),
            presenter: period,
        };
    } else {
        return {
            hour: "",
            minute: "",
            presenter: "AM",
        };
    }
};
/**
 * Store date
 */
async function saveDate(payload: any): void {
    let showToast = true;
    let is_published = tripCheckerStack.value.is_published;
    let is_updated = false;
    let isCatchError = false;
    if (typeof payload == "object") {
        const objectKeys = Object.keys(payload);
        showToast = objectKeys.includes("is_toster") ? payload.is_toster : true;
        is_published = objectKeys.includes("is_published")
            ? payload.is_published
            : is_published;
        is_updated = objectKeys.includes("is_updated")
            ? payload.is_updated
            : is_updated;
    }
    try {
        const TripDates = dates.value?.map((date) => {
            const FinalTimeSlot = date?.timeSlots.map((timeSlot) => {
                return convertTo24HourFormat(
                    `${timeSlot.hour}:${timeSlot.minute} ${timeSlot.presenter}`,
                );
            }) ?? [""];
            return {
                ...date,
                timeSlots: FinalTimeSlot,
            };
        });
        const response = await saveTripDate(useTrip.getOldSlug, {
            bufferTime: generalTrip.value.bufferTime.time,
            bufferDuration: generalTrip.value.bufferTime.duration,
            dates: TripDates,
            is_published: is_published,
            published_on: generalTrip.value.published_on?moment(generalTrip.value.published_on).format('YYYY-MM-DD'):''
        });

        if (response == undefined || response.status != 200) {
            throw new Error("Unable to save trip date");
        }
        // Updating the data if the date is updated

        if (dates.value != response.data.dates) {
            dates.value = reformTripDates(response.data?.dates);
        }
        datesError.value = {};
        if (!is_updated) {
            await checkIfTripExists(generalTrip.value.slug);
        }
    } catch (error) {
        isCatchError = true;
        if (error.response?.status === 422) {
            datesError.value = error.response.data.errors;
            toast.error(error.response.data.message);
        }else{
            toast.error("Unable to save trip date");
        }
    } finally {
        if (showToast && !isCatchError) {
            emitEvent("tripSavedEventHandler");
        }
    }
}

const reformTripDates = (dates = "") => {
    const reformedDates = dates?.map((date) => {
        const FinalResponseTimeSlot = date?.timeSlots.map((timeSlot) => {
            return convertTo12HourFormat(timeSlot);
        }) ?? [""];
        return {
            ...date,
            timeSlots: FinalResponseTimeSlot,
        };
    }) ?? [
        {
            hour: "",
            minute: "",
            presenter: "AM",
        },
    ];

    // Initialize navigation state for all reformed dates to "General"
    reformedDates.forEach((_, index) => {
        dateNavigations.value[index] = {
            label: "General",
            key: "general",
        };
    });

    return reformedDates;
};

function formatSelectedDate(
    selectedDate: Date,
    index: number | string,
    field: string = "startingDate",
) {
    dates.value[index][field] = `${selectedDate.getFullYear()}-${String(
        selectedDate.getMonth() + 1,
    ).padStart(2, "0")}-${String(selectedDate.getDate()).padStart(2, "0")}`;
}

const getCurrencies = async () => {
    currency.value = useAuth.user.currency;
};

/**
 * Show validation error
 * @param index
 * @param field
 */
function errorMessage(
    index: number | string,
    field: string,
): Array<string | null> {
    if (datesError.value[`dates.${index}.${field}`]) {
        return datesError.value[`dates.${index}.${field}`];
    }
    return [];
}

function errorPriceMessage(
    dateIndex: number | string,
    priceIndex: number | string,
    field: string,
): Array<string | null> {
    if (datesError.value[`dates.${dateIndex}.pricing.${priceIndex}.${field}`]) {
        return datesError.value[
            `dates.${dateIndex}.pricing.${priceIndex}.${field}`
        ];
    }
    return [];
}

/**
 * Maximum date to repeat the trip
 * @param startPoint
 */
function maxDateForRepeatUntil(startPoint: string): Date {
    const startDate = new Date(startPoint);

    return new Date(
        startDate.getFullYear() + 2,
        startDate.getMonth(),
        startDate.getDate(),
    );
}

function warningIfRepeatDateExceeds(
    startPoint: string,
    endPoint?: string,
): boolean {
    if (!endPoint) {
        return false;
    }
    const startDate = new Date(startPoint);
    const endDate = new Date(endPoint);
    const diffInMilliseconds = Math.abs(endDate - startDate);
    const days = Math.ceil(diffInMilliseconds / (1000 * 60 * 60 * 24));

    if (days > 731) {
        return true;
    }
    return false;
}

async function fetchDates() {
    try {
        await withDataLoading(async () => {
            const response = await getTripDate(useTrip.getOldSlug);
            dates.value = reformTripDates(response.data?.data);

            // Initialize navigation state for all dates to "General"
            dates.value.forEach((_, index) => {
                dateNavigations.value[index] = {
                    label: "General",
                    key: "general",
                };
            });
        }, useTrip);
    } catch (error) {
        toast.error("Unable to fetch the trip dates");
    }
}

let categoryToObject = {};

onMounted(async () => {
    useTrip.fetchCategories();
    useTrip.priceCategories.forEach(
        (category) => (categoryToObject[category.slug] = category.name),
    );

    await getCurrencies();
    await packageStore.initializePackageType(generalTrip.value.slug);

    if (location.name === "trips-edit") {
        await fetchDates();
        await fetchPriceCategory();
        await fetchBlockDates();
        await packageStore.getPackages(generalTrip.value.slug);
        if (packageStore.packageType == "multiple") {
            const response = await getTripPriceCategory(useTrip.getOldSlug);
            useTrip.pricing = response.data.data;
        }
    }

    onEvent("tripChangeEventHandler", async (data) => {
        if (data.component == "TripDateSetting") {
            await safeTripSave(saveDate, useTrip, "TripDateSetting", { ...data });
            saveBlockDates();
        }
    });
});
onUnmounted(async () => {
    offEvent("tripChangeEventHandler");
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(saveDate, useTrip, "TripDateSetting", { is_toster: false });
        saveBlockDates();
    }
});
async function fetchPriceCategory() {
    try {
        const response = await getTripPriceCategory(useTrip.getOldSlug);
        useTrip.pricing = response.data.data;
    } catch (error) {
        toast.error("Unable to load the prices");
    }
}

/**
 * Remove date
 */
async function removeDateFromList(index: string | number) {
    const date = dates.value[index];
    if (date.hasOwnProperty("slug") && date.slug.trim() !== "") {
        try {
            const response = await removeTripDate(
                useTrip.getOldSlug,
                date.slug,
            );
            toast.success("Date deleted successfully");
        } catch (error) {
            toast.error(error.response.data.message);
        }
    }

    delete dateNavigations.value[index];
    dates.value = dates.value.filter((date, __index) => index !== __index);

    // Reindex the navigation states after removal
    const newNavigations = {};
    Object.keys(dateNavigations.value).forEach((oldIndex) => {
        if (oldIndex > index) {
            newNavigations[oldIndex - 1] = dateNavigations.value[oldIndex];
        } else if (oldIndex < index) {
            newNavigations[oldIndex] = dateNavigations.value[oldIndex];
        }
    });
    dateNavigations.value = newNavigations;
}

/**
 * When changing the selling price allow to change other factors as well
 */

const showDiscountModel = ref<boolean>(false);
const discountModalTitle = ref<string>("Adult - Group Discount");
const selectedDateIndex = ref<string | number>(0);
const selectedPriceIndex = ref<string | number>(0);

/**
 * Opens the discount modal for a specific date and price category.
 * Initializes the discount and group size discount arrays if they are empty.
 *
 * @param {string} category - The category of the discount.
 * @param {string | number} dateIndex - The index of the date in the dates array.
 * @param {string | number} priceIndex - The index of the price in the pricing array.
 */
function groupDiscountInDate(
    category: string,
    dateIndex: string | number,
    priceIndex: string | number,
): void {
    showDiscountModel.value = true;
    selectedDateIndex.value = dateIndex;
    selectedPriceIndex.value = priceIndex;
    discountModalTitle.value = category;
    if (!dates.value[dateIndex].pricing[priceIndex].discounts.length) {
        dates.value[dateIndex].pricing[priceIndex].discounts.push({
            min: 1,
            max: dates.value[dateIndex].totalPax,
            amount:
                dates.value[dateIndex].pricing[priceIndex].sellingPrice ?? null,
        });
    }

    if (!dates.value[dateIndex].pricing[priceIndex].groupSizeDiscounts.length) {
        dates.value[dateIndex].pricing[priceIndex].groupSizeDiscounts =
            useTrip.pricing[0]?.groupSizeDiscounts ?? [];
        //     add is_active key to the groupSizeDiscounts
        dates.value[dateIndex].pricing[priceIndex].groupSizeDiscounts.forEach(
            (groupSizeDiscount) => {
                groupSizeDiscount.is_active = false;
            },
        );
    }
}

function calculatePriceDiscount(discountIndex: string | number): void {
    const currentMinValue = Number(
        dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value]
            .discounts[discountIndex].min,
    );
    const currentMaxValue = Number(
        dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value]
            .discounts[discountIndex].max,
    );
    if (currentMaxValue === 0) {
        return;
    }
    let priceMaxPax = Number(dates.value[selectedDateIndex.value].totalPax);
    priceMaxPax = Number.isNaN(priceMaxPax) ? 0 : priceMaxPax;
    const maxInput = document.querySelector(`input[data-discount-max="${selectedDateIndex.value}-${selectedPriceIndex.value}-${discountIndex}"]`) as HTMLInputElement;
    if (maxInput) {
        maxInput.min = discountIndex === 0 ? "1" : String(currentMinValue);

        if (priceMaxPax !== 0) {
            maxInput.max = String(priceMaxPax);
        } else if (Number(discountIndex) < dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts.length - 1) {
            const nextMin = Number(dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts[Number(discountIndex) + 1].min);
            maxInput.max = String(nextMin);
        } else {
            maxInput.removeAttribute('max');
        }
    }

    if (currentMaxValue && !currentMinValue) {
        dates.value[selectedDateIndex.value].pricing[
            selectedPriceIndex.value
        ].discounts[discountIndex].min = discountIndex === 0 ? 1 :
            (Number(discountIndex) > 0 ? Number(dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts[Number(discountIndex) - 1].max) +1 : 1);
    }

    if(priceMaxPax !==0 && priceMaxPax <= currentMaxValue) {
        dates.value[selectedDateIndex.value].pricing[
            selectedPriceIndex.value
        ].discounts[discountIndex].max = priceMaxPax;
        dates.value[selectedDateIndex.value].pricing[
            selectedPriceIndex.value
        ].discounts.length = Number(discountIndex) + 1;
        return;
    }
    const addNewDiscount = () => {
        dates.value[selectedDateIndex.value].pricing[
            selectedPriceIndex.value
        ].discounts.push({
            min: currentMaxValue + 1,
            max: dates.value[selectedDateIndex.value].totalPax ?? null,
            amount: dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].sellingPrice ?? null,
        });
    };
    const updateNextDiscountMin = () => {
        if(Number(discountIndex) < dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts.length - 1) {
            if (currentMaxValue !== 0) {
                dates.value[selectedDateIndex.value].pricing[
                    selectedPriceIndex.value
                ].discounts[Number(discountIndex) + 1].min = currentMaxValue + 1;
            }
        }
    };

    if (discountIndex === 0) {
        dates.value[selectedDateIndex.value].pricing[
            selectedPriceIndex.value
        ].discounts[0].min = 1;
        if (dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts.length === 1) {
            addNewDiscount();
        } else {
            updateNextDiscountMin();
        }

        if(dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts.length > 1 && (dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts[discountIndex].max == null || dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts[discountIndex].max == '')) {
            dates.value[selectedDateIndex.value].pricing[
                selectedPriceIndex.value
            ].discounts[discountIndex].max = dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts[discountIndex].min;
        }
        return;
    }

    if (currentMaxValue >= currentMinValue) {
        if (dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts.length - 1 === discountIndex) {
            addNewDiscount();
        } else {
            updateNextDiscountMin();
        }
    }
    validateGroupDiscount(discountIndex);
}
const debouncedCalculatePriceDiscount = debounce((discountIndex) => {
    calculatePriceDiscount(discountIndex);

}, 600); // 600ms delay

function validateGroupDiscount(
    discountIndex: string | number,
): void {
    const priceElement = { ...dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value] };
    const discountElement = priceElement.discounts[discountIndex];
    const sellingPrice = parseFloat(priceElement.sellingPrice);

    if (
        (discountElement.max == "" || discountElement.max == null) &&
        (discountElement.amount == "" || discountElement.amount == null)
    ) {
        dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts.splice(discountIndex, 1);
        return;
    }
    if (parseFloat(discountElement.amount) > sellingPrice) {
        dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts[discountIndex].amount =
            sellingPrice;
    }
    if (discountElement.max && discountElement.max <= discountElement.min) {
        discountElement.max = discountElement.min;
    }
    if (discountElement.max == '' || discountElement.max == null) {
        if (Number(discountIndex) < dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts.length - 1) {
            dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts[discountIndex].max = dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts[Number(discountIndex) + 1].min - 1;
            if (discountElement.max < discountElement.min) {
                dates.value[selectedDateIndex.value].pricing[selectedPriceIndex.value].discounts[discountIndex].max = discountElement.min + 1;
            }
        }
    }
}

function priceChange(
    dateIndex: string | number,
    priceIndex: string | number,
): void {
    const otherSellingPrices = [];
    dates.value.forEach((date) => {
        if (date.pricing.length > priceIndex) {
            otherSellingPrices.push(date.pricing[priceIndex].sellingPrice);
        }
    });

    const firstIndex = otherSellingPrices.findIndex(
        (amount) =>
            amount === dates.value[dateIndex].pricing[priceIndex].sellingPrice,
    );
    const lastIndex = otherSellingPrices.findLastIndex(
        (amount) =>
            amount === dates.value[dateIndex].pricing[priceIndex].sellingPrice,
    );

    if (firstIndex !== lastIndex) {
        return;
    }

    if (
        useTrip.pricing[priceIndex].sellingType !==
        dates.value[dateIndex].pricing[priceIndex].sellingType
    ) {
        dates.value[dateIndex].pricing[priceIndex].isSellingPriceChanged =
            false;
        return;
    }

    if (dates.value[dateIndex].pricing[priceIndex].sellingPrice <= 0) {
        dates.value[dateIndex].pricing[priceIndex].isSellingPriceChanged =
            false;
        return;
    }

    if (
        useTrip.pricing[priceIndex].sellingPrice ===
        dates.value[dateIndex].pricing[priceIndex].sellingPrice
    ) {
        dates.value[dateIndex].pricing[priceIndex].isSellingPriceChanged =
            false;
        return;
    }

    dates.value[dateIndex].pricing[priceIndex].isSellingPriceChanged = true;
    return;
}

/**
 * Block Date Related Methods
 */
function createBlockDate(date: string): void {
    const start = __formatLocalDate(date[0]);
    const end = __formatLocalDate(date[1] ?? date[0]);
    blockDates.value.push({
        start_date: start,
        end_date: end,
        trip_slug: generalTrip.value.slug,
        identifier: null,
        repeat_every_year: false,
    });
}

/**
 * Remove block date
 */
function removeBlockDateFromList(index: string | number) {
    showDeleteModal.value = true;
    currentIndex.value = index;
    deleteId.value = blockDates.value[index].identifier;
}

/**
 * Fetch block dates
 */
async function fetchBlockDates() {
    isDataLoading.value = true;
    try {
        const response = await getBlockDates(generalTrip.value.slug);
        if (response) {
            blockDates.value = response.data.data;
        }
    } catch (e) {
        toast.error("Error fetching block dates");
    } finally {
        isDataLoading.value = false;
    }
}

/**
 * Store block dates
 */

async function saveBlockDates() {
    try {
        const response = await storeBlockDates(
            blockDates.value.filter((date) => date.start_date && date.end_date),
        );
        if (response) {
            blockDates.value = response.data.data.blockDates;
        }
    } catch (e) {
        toast.error("Error saving block dates");
    }
}

/**
 * Confirm delete
 */
async function confirmDelete() {
    isDataLoading.value = true;
    // Delete the unsaved block date as the identifier is null
    if (!deleteId.value) {
        blockDates.value = blockDates.value.filter(
            (date, __index) => currentIndex.value !== __index,
        );
        deleteId.value = null;
        showDeleteModal.value = false;
        isDataLoading.value = false;
        toast.success("Block date deleted successfully");
        return;
    }
    try {
        const response = await deleteBlockDates(deleteId.value);
        if (response) {
            toast.success("Block date deleted successfully");
            blockDates.value = blockDates.value.filter(
                (date) => date.identifier !== deleteId.value,
            );
        }
    } catch (e) {
        toast.error("Error deleting block date");
    } finally {
        showDeleteModal.value = false;
        deleteId.value = null;
        isDataLoading.value = false;
    }
}
const dayNight = ref([
    {
        title: "AM",
        slug: "AM",
    },
    {
        title: "PM",
        slug: "PM",
    },
]);
</script>

<template>
    <!-- Trip Loader Component -->
    <TripLoader
        :data-loading="tripCheckerStack.data_loading"
        :draft-loading="tripCheckerStack.draft_loading"
        :save-loading="tripCheckerStack.save_loading"
        :show-overlay="true"
        :show-inline="true"
    />
    
    <div class="">
        <div class="">
            <div class="space-y-6">
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8">
                    <div class="tablet-md:basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-medium text-base-100"
                        >
                            Cut Off Time
                            <span
                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                            >
                                <HelpToolSvg />
                                <ToolTip
                                    class="!z-[99999]"
                                    :centerMode="true"
                                    :bottomMode="true"
                                    >Cut Off Time is the number of days before
                                    this trip that prevents it from being
                                    booked.</ToolTip
                                >
                            </span>
                        </label>
                    </div>
                    <div class="flex items-center gap-1.5 w-full tablet-md:max-w-[336px]">
                        <!-- <Input
                            type="number"
                            placeholder="2"
                            class="w-full"
                            v-model="generalTrip.bufferTime.time"
                            v-numericOnly
                        />
                        <SelectField
                            :lists="bufferTime"
                            valueKey="slug"
                            nameKey="title"
                            selected="day"
                            class="max-w-[205px] w-full"
                            disabled="true"
                            v-model="generalTrip.bufferTime.duration"
                        /> -->
                        <div
                            class="flex items-center gap-1.5 tablet-md:max-w-[152px] pr-1 rounded border border-base-30"
                        >
                            <Input
                                v-model="generalTrip.bufferTime.time"
                                v-numericOnly
                                class="tablet-md:max-w-[163px] border-transparent remove-spin-button"
                                type="number"
                            />
                            <label
                                class="text-sm h-9 rounded-sm bg-base-20 align-middle flex items-center justify-center px-4"
                                for=""
                                >Day(s)</label
                            >
                        </div>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8">
                    <div class="tablet-md:basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-medium text-base-100"
                        >
                            Starting Dates</label
                        >
                    </div>
                    <div class="flex items-center gap-1.5 flex-1">
                        <vue-date-picker
                            :min-date="new Date()"
                            placeholder="Select starting date..."
                            :enable-time-picker="false"
                            class="w-full tablet-md:max-w-[336px] text-sm"
                            v-model="localDate"
                            format="yyyy-MM-dd"
                            @update:model-value="createDate"
                        />
                    </div>
                </div>
                <!-- field -->
                <template v-if="dates.length">
                    <div
                        class="flex items-start gap-4"
                        v-for="(date, index) in dates"
                        :key="index"
                    >
                        <div
                            class="border border-base-20 rounded-2xl p-1 flex-1"
                        >
                            <Accordion
                                :class="'py-4 rounded-xl bg-base-20 px-6'"
                            >
                                <template #AccodionTitle>
                                    <p
                                        class="text-base-100 font-medium cursor-pointer"
                                    >
                                        {{
                                            monthToReadableLabel(
                                                date.startingDate,
                                            )
                                        }}
                                    </p>
                                </template>

                                <div class="mt-4 px-6 pb-5">
                                    <div
                                        v-if="
                                            packageStore.packageType ==
                                            'multiple'
                                        "
                                        class="border-b border-base-20"
                                    >
                                        <nav
                                            aria-label="Tabs"
                                            class="-mb-px flex space-x-5"
                                        >
                                            <button
                                                v-for="(
                                                    item, navIndex
                                                ) in navigation"
                                                :key="`tab-${index}-${navIndex}`"
                                                @click.prevent="
                                                    dateNavigations[index] =
                                                        item
                                                "
                                                :class="[
                                                    dateNavigations[index]
                                                        ?.key == item.key
                                                        ? 'border-primary-100 text-primary-100'
                                                        : 'border-transparent hover:border-primary-100 hover:text-primary-100 text-base-80',
                                                    'inline-flex items-center border-b px-1 pb-3 text-sm font-semibold',
                                                ]"
                                            >
                                                {{ item.label }}
                                            </button>
                                        </nav>
                                    </div>
                                    <!--help text for package-->
                                    <p
                                        v-if="
                                            dateNavigations[index]?.key ==
                                            'packages'
                                        "
                                        class="mt-4 text-sm text-base-70"
                                    >
                                        You can set a different price for this
                                        date here for all your packages.
                                    </p>

                                    <div
                                        class="space-y-6 mt-5"
                                        v-if="
                                            dateNavigations[index]?.key ===
                                                'general' ||
                                            packageStore.packageType == 'single'
                                        "
                                    >
                                        <!-- field -->
                                        <div>
                                            <div
                                                class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8"
                                            >
                                                <div
                                                    class="tablet-md:basis-[280px] inline-flex items-center gap-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-medium text-base-100"
                                                        >Starting Dates</label
                                                    >
                                                </div>
                                                <div
                                                    class="flex items-center gap-1.5 flex-1"
                                                >
                                                    <vue-date-picker
                                                        :min-date="new Date()"
                                                        :placeholder="
                                                            date.startingDate
                                                        "
                                                        :enable-time-picker="
                                                            false
                                                        "
                                                        class="w-full tablet-md:max-w-[336px]"
                                                        v-model="
                                                            date.startingDate
                                                        "
                                                        format="yyyy-MM-dd"
                                                        @update:model-value="
                                                            (date: Date) =>
                                                                formatSelectedDate(
                                                                    date,
                                                                    index,
                                                                )
                                                        "
                                                    />
                                                </div>
                                            </div>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'startingDate',
                                                    )
                                                "
                                            />
                                        </div>
                                        <!-- field -->
                                        <div>
                                            <div
                                                class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8"
                                            >
                                                <div
                                                    class="tablet-md:basis-[280px] inline-flex items-center gap-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-medium text-base-100"
                                                    >
                                                        No. of Pax</label
                                                    >
                                                </div>
                                                <div
                                                    class="flex items-center gap-1.5 flex-1"
                                                >
                                                    <Input
                                                        type="number"
                                                        class="w-full max-w-[152px]"
                                                        v-model.number="
                                                            date.totalPax
                                                        "
                                                        min="0"
                                                        placeholder="∞"
                                                        v-optimistic
                                                        v-numericOnly
                                                    />
                                                </div>
                                            </div>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'totalPax',
                                                    )
                                                "
                                            />
                                        </div>

                                        <template
                                            v-if="
                                                packageStore.packageType ==
                                                'single'
                                            "
                                            v-for="(
                                                price, __index
                                            ) in date.pricing"
                                        >
                                            <div
                                                v-if="__index !== 0"
                                                class="border-b border-base-20 my-4"
                                            ></div>
                                            <div>
                                                <div
                                                    class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8 mt-4"
                                                >
                                                    <div
                                                        class="tablet-md:basis-[280px] inline-flex items-center gap-1.5"
                                                    >
                                                        <label
                                                            for="email_address"
                                                            class="text-sm font-medium text-base-100"
                                                        >
                                                            Selling Price ({{
                                                                categoryToObject[
                                                                    price.for
                                                                ]
                                                            }})
                                                        </label>
                                                    </div>
                                                    <div
                                                        class="flex-1 max-w-[320px]"
                                                    >
                                                        <div
                                                            class="flex items-center gap-1.5 pl-1 rounded border border-base-30"
                                                        >
                                                            <label
                                                                v-if="
                                                                    currency.length >
                                                                    0
                                                                "
                                                                class="text-sm h-9 rounded-sm bg-base-20 align-middle flex items-center justify-center px-4"
                                                                for=""
                                                                >({{
                                                                    currency
                                                                }})</label
                                                            >
                                                            <Input
                                                                class="border-transparent flex-1"
                                                                type="text"
                                                                placeholder="250"
                                                                v-model.number="
                                                                    price.sellingPrice
                                                                "
                                                                @change="
                                                                    priceChange(
                                                                        index,
                                                                        __index,
                                                                    )
                                                                "
                                                                v-optimistic
                                                                v-numericOnly
                                                            />
                                                        </div>

                                                        <ValidationError
                                                            :errors="
                                                                errorPriceMessage(
                                                                    index,
                                                                    __index,
                                                                    'sellingPrice',
                                                                )
                                                            "
                                                        />
                                                    </div>
                                                </div>

                                                <ValidationError
                                                    :errors="
                                                        errorPriceMessage(
                                                            index,
                                                            __index,
                                                            'sellingType',
                                                        )
                                                    "
                                                />
                                            </div>
                                            <div
                                                v-if="
                                                    price.isSellingPriceChanged
                                                "
                                            >
                                                <div>
                                                    <div
                                                        class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8 mt-4"
                                                    >
                                                        <div
                                                            class="tablet-md:basis-[280px] inline-flex items-center gap-1.5"
                                                        >
                                                            <label
                                                                for="email_address"
                                                                class="text-sm font-medium text-base-100"
                                                            >
                                                                Crossed Price
                                                                ({{
                                                                    categoryToObject[
                                                                        price
                                                                            .for
                                                                    ]
                                                                }})
                                                            </label>
                                                        </div>

                                                        <div
                                                            class="flex-1 max-w-[320px]"
                                                        >
                                                            <div
                                                                class="flex items-center gap-1.5 pl-1 rounded border border-base-30"
                                                            >
                                                                <label
                                                                    v-if="
                                                                        currency.length >
                                                                        0
                                                                    "
                                                                    class="text-sm h-9 rounded-sm bg-base-20 align-middle flex items-center justify-center px-4"
                                                                    for=""
                                                                    >({{
                                                                        currency
                                                                    }})</label
                                                                >
                                                                <Input
                                                                    class="border-transparent flex-1"
                                                                    type="text"
                                                                    placeholder="250"
                                                                    v-model="
                                                                        price.crossedPrice
                                                                    "
                                                                    v-optimistic
                                                                    v-numericOnly
                                                                />
                                                            </div>

                                                            <ValidationError
                                                                :errors="
                                                                    errorPriceMessage(
                                                                        index,
                                                                        __index,
                                                                        'sellingPrice',
                                                                    )
                                                                "
                                                            />
                                                        </div>
                                                    </div>
                                                    <ValidationError
                                                        :errors="
                                                            errorPriceMessage(
                                                                index,
                                                                __index,
                                                                'crossedPrice',
                                                            )
                                                        "
                                                    />
                                                </div>
                                                <p
                                                    class="font-normal text-sm mt-1.5 text-base-70"
                                                >
                                                    Create group discount for
                                                    the changed price
                                                    <span
                                                        class="text-primary-100 cursor-pointer"
                                                        @click="
                                                            groupDiscountInDate(
                                                                categoryToObject[
                                                                    price.for
                                                                ],
                                                                index,
                                                                __index,
                                                            )
                                                        "
                                                        >from here.</span
                                                    >
                                                </p>
                                            </div>
                                            <!--show error message if there is any error message for groupSizeDiscounts-->
                                            <ValidationError
                                                v-if="
                                                    Object.keys(
                                                        datesError,
                                                    ).some((key) =>
                                                        key.startsWith(
                                                            `dates.${index}.pricing.${__index}.groupSizeDiscounts`,
                                                        ),
                                                    )
                                                "
                                                error="Please fix the errors on the group size discount records"
                                            />

                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'sellingPrice',
                                                    )
                                                "
                                            />
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'sellingType',
                                                    )
                                                "
                                            />
                                        </template>
                                        <div
                                            class="border-b border-base-20 my-4"
                                            v-if="
                                                generalTrip.type == 'single day'
                                            "
                                        ></div>
                                        <div
                                            class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8"
                                            v-if="
                                                generalTrip.type == 'single day'
                                            "
                                        >
                                            <div
                                                class="tablet-md:basis-[280px] inline-flex items-center gap-1.5"
                                            >
                                                <label
                                                    for="email_address"
                                                    class="text-sm font-medium text-base-100"
                                                >
                                                    Time</label
                                                >
                                            </div>
                                            <div
                                                class="flex items-center gap-1.5 flex-1"
                                            >
                                                <SwitchToggle
                                                    v-model="
                                                        date.is_hours_enabled
                                                    "
                                                />
                                            </div>
                                        </div>
                                        <div
                                            v-if="
                                                date.is_hours_enabled &&
                                                generalTrip.type == 'single day'
                                            "
                                        >
                                            <div
                                                class="flex items-center flex-wrap gap-3.5"
                                            >
                                                <span
                                                    v-for="(
                                                        timeSlot, timeIndex
                                                    ) in date.timeSlots"
                                                    :key="`time-slot-${timeIndex}`"
                                                    class="relative flex"
                                                >
                                                    <div
                                                        class="flex items-center font-medium border px-1 border-base-30 max-w-[84px] rounded-l-lg"
                                                    >
                                                        <input
                                                            class="rounded-l-lg pl-2 pr-1 w-9 openInput remove-spin-button placeholder-base-100"
                                                            type="number"
                                                            v-model="
                                                                timeSlot.hour
                                                            "
                                                            placeholder="--"
                                                            @input="
                                                                validateTime(
                                                                    index,
                                                                    timeIndex,
                                                                    'hour',
                                                                )
                                                            "
                                                        />
                                                        <span class="">:</span>
                                                        <input
                                                            class="rounded-l-lg pl-2 pr-1 w-9 openInput placeholder-base-100 remove-spin-button"
                                                            type="number"
                                                            placeholder="--"
                                                            @input="
                                                                validateTime(
                                                                    index,
                                                                    timeIndex,
                                                                    'minute',
                                                                )
                                                            "
                                                            v-model="
                                                                timeSlot.minute
                                                            "
                                                        />
                                                    </div>
                                                    <SelectField
                                                        :lists="dayNight"
                                                        v-model="
                                                            timeSlot.presenter
                                                        "
                                                        valueKey="slug"
                                                        nameKey="title"
                                                        :time="true"
                                                        class="max-w-[144px] w-full"
                                                    />
                                                    <span
                                                        class="absolute w-5 h-5 top-[-7px] right-[-7px] flex justify-center items-center cursor-pointer bg-alert-red rounded-full text-white hover:bg-[#db2222]"
                                                    >
                                                        <CrossSvg
                                                            @click="
                                                                removeTimeSlot(
                                                                    index,
                                                                    timeIndex,
                                                                )
                                                            "
                                                            class="w-3 h-3"
                                                        />
                                                    </span>
                                                </span>
                                                <span
                                                    class="text-primary-100 cursor-pointer hover:opacity-80"
                                                >
                                                    <AddInsideCircleSvg
                                                        @click="
                                                            addTimeSlot(index)
                                                        "
                                                    />
                                                </span>
                                            </div>
                                        </div>
                                        <div
                                            class="border-b border-base-20 my-4"
                                        ></div>
                                        <div
                                            class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8"
                                        >
                                            <div
                                                class="tablet-md:basis-[280px] inline-flex items-center gap-1.5"
                                            >
                                                <label
                                                    for="email_address"
                                                    class="text-sm font-medium text-base-100"
                                                >
                                                    Repeat Date</label
                                                >
                                            </div>
                                            <div
                                                class="flex items-center gap-1.5 flex-1"
                                            >
                                                <SwitchToggle
                                                    v-model="date.enableRepeat"
                                                />
                                            </div>
                                        </div>
                                        <ValidationError
                                            :errors="
                                                errorMessage(
                                                    index,
                                                    'enableRepeat',
                                                )
                                            "
                                        />
                                        <template v-if="date.enableRepeat">
                                            <!-- field -->
                                            <label
                                                :for="`dateDaily-${index}`"
                                                class="block border border-primary-20 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6 cursor-pointer"
                                                :class="{
                                                    'border-primary-60':
                                                        date.repeatIn ===
                                                        'daily',
                                                }"
                                            >
                                                <span
                                                    class="inline-flex items-center gap-3"
                                                >
                                                    <input
                                                        type="radio"
                                                        v-model="date.repeatIn"
                                                        value="daily"
                                                        :id="`dateDaily-${index}`"
                                                        class="h-5 w-5 cursor-pointer align-middle accent-[rgb(var(--primary-color-100))] radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                                                    />
                                                    <label
                                                        :for="`dateDaily-${index}`"
                                                        class="inline-block cursor-pointer text-sm font-medium text-base-100"
                                                    >
                                                        Daily
                                                    </label>
                                                </span>
                                            </label>
                                            <!-- field -->
                                            <div
                                                @click="
                                                    date.repeatIn = 'weekly'
                                                "
                                                class="block border border-primary-20 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6 cursor-pointer"
                                                :class="{
                                                    'border-primary-60':
                                                        date.repeatIn ===
                                                        'weekly',
                                                }"
                                            >
                                                <span
                                                    class="inline-flex items-center gap-3"
                                                >
                                                    <input
                                                        type="radio"
                                                        value="weekly"
                                                        v-model="date.repeatIn"
                                                        :id="`dateWeekly-${index}`"
                                                        class="h-5 w-5 cursor-pointer align-middle accent-[rgb(var(--primary-color-100))] radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                                                    />
                                                    <label
                                                        :for="`dateWeekly-${index}`"
                                                        class="inline-block cursor-pointer text-sm font-medium text-base-100"
                                                    >
                                                        Weekly
                                                    </label>
                                                </span>
                                                <template
                                                    v-if="
                                                        date.repeatIn ===
                                                        'weekly'
                                                    "
                                                >
                                                    <div
                                                        class="border border-primary-60 mt-4 mb-6"
                                                    ></div>
                                                    <span
                                                        class="text-primary-100 text-sm font-medium"
                                                        >Select Weekdays:</span
                                                    >
                                                    <div
                                                        class="flex items-center gap-8 mt-4"
                                                    >
                                                        <div
                                                            class="inline-flex items-center"
                                                            v-for="week in weeks"
                                                            :key="week.value"
                                                        >
                                                            <span
                                                                class="inline-flex items-center"
                                                            >
                                                                <input
                                                                    class="hidden simple-checkbox"
                                                                    type="checkbox"
                                                                    :id="
                                                                        week.value
                                                                    "
                                                                    :value="
                                                                        week.value
                                                                    "
                                                                    v-model="
                                                                        date.repeatSpecific
                                                                    "
                                                                    @click.stop
                                                                />
                                                                <label
                                                                    :for="
                                                                        week.value
                                                                    "
                                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                                ></label>
                                                            </span>
                                                            <label
                                                                :for="
                                                                    week.value
                                                                "
                                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                            >
                                                                {{ week.name }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                            <!-- field -->

                                            <div
                                                @click="
                                                    date.repeatIn = 'monthly'
                                                "
                                                class="block border border-primary-20 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6 cursor-pointer"
                                                :class="{
                                                    'border-primary-60':
                                                        date.repeatIn ===
                                                        'monthly',
                                                }"
                                            >
                                                <span
                                                    class="inline-flex items-center gap-3"
                                                >
                                                    <input
                                                        type="radio"
                                                        v-model="date.repeatIn"
                                                        value="monthly"
                                                        :id="`dateMonthly-${index}`"
                                                        class="h-5 w-5 cursor-pointer align-middle accent-[rgb(var(--primary-color-100))] radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                                                    />
                                                    <label
                                                        :for="`dateMonthly-${index}`"
                                                        class="inline-block cursor-pointer text-sm font-medium text-base-100"
                                                    >
                                                        Monthly
                                                    </label>
                                                </span>
                                                <template
                                                    v-if="
                                                        date.repeatIn ===
                                                        'monthly'
                                                    "
                                                >
                                                    <div
                                                        class="border border-primary-60 mt-4 mb-6"
                                                    ></div>
                                                    <span
                                                        class="text-primary-100 text-sm font-medium"
                                                        >Select Months:</span
                                                    >
                                                    <div
                                                        class="flex flex-wrap items-center gap-8 mt-4"
                                                    >
                                                        <div
                                                            class="inline-flex items-center"
                                                            v-for="month in months"
                                                            :key="month.value"
                                                        >
                                                            <span
                                                                class="inline-flex items-center"
                                                            >
                                                                <input
                                                                    class="hidden simple-checkbox"
                                                                    type="checkbox"
                                                                    :id="
                                                                        month.value
                                                                    "
                                                                    :value="
                                                                        month.value
                                                                    "
                                                                    v-model="
                                                                        date.repeatSpecific
                                                                    "
                                                                    @click.stop
                                                                />
                                                                <label
                                                                    :for="
                                                                        month.value
                                                                    "
                                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                                ></label>
                                                            </span>
                                                            <label
                                                                :for="
                                                                    month.value
                                                                "
                                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                            >
                                                                {{ month.name }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>

                                            <!-- field -->
                                            <label
                                                :for="`dateYearly-${index}`"
                                                class="block border border-primary-20 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6 cursor-pointer"
                                                :class="{
                                                    'border-primary-60':
                                                        date.repeatIn ===
                                                        'yearly',
                                                }"
                                            >
                                                <span
                                                    class="inline-flex items-center gap-3"
                                                >
                                                    <input
                                                        type="radio"
                                                        v-model="date.repeatIn"
                                                        value="yearly"
                                                        :id="`dateYearly-${index}`"
                                                        class="h-5 w-5 cursor-pointer align-middle accent-[rgb(var(--primary-color-100))] radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                                                    />
                                                    <label
                                                        :for="`dateYearly-${index}`"
                                                        class="inline-block cursor-pointer text-sm font-medium text-base-100"
                                                    >
                                                        Yearly
                                                    </label>
                                                </span>
                                            </label>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'repeatIn',
                                                    )
                                                "
                                            />
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'repeatSpecific',
                                                    )
                                                "
                                            />

                                            <!-- field -->
                                            <div>
                                                <div
                                                    class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8"
                                                >
                                                    <div
                                                        class="tablet-md:basis-[280px] inline-flex items-center gap-1.5"
                                                    >
                                                        <label
                                                            for="email_address"
                                                            class="text-sm font-medium text-base-100"
                                                            >Repeat Until</label
                                                        >
                                                    </div>
                                                    <div
                                                        class="flex items-center gap-1.5 flex-1"
                                                    >
                                                        <vue-date-picker
                                                            :min-date="
                                                                new Date()
                                                            "
                                                            :max-date="
                                                                maxDateForRepeatUntil(
                                                                    date.startingDate,
                                                                )
                                                            "
                                                            :placeholder="
                                                                date.startingDate
                                                            "
                                                            :enable-time-picker="
                                                                false
                                                            "
                                                            class="w-full tablet-md:max-w-[336px]"
                                                            v-model="
                                                                date.repeatUntil
                                                            "
                                                            format="yyyy-MM-dd"
                                                            @update:model-value="
                                                                (date: Date) =>
                                                                    formatSelectedDate(
                                                                        date,
                                                                        index,
                                                                        'repeatUntil',
                                                                    )
                                                            "
                                                        />
                                                    </div>
                                                </div>
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'repeatUntil',
                                                        )
                                                    "
                                                />
                                            </div>
                                            <Warning
                                                v-if="
                                                    warningIfRepeatDateExceeds(
                                                        date.startingDate,
                                                        date.repeatUntil,
                                                    )
                                                "
                                                title="You cannot set the repeat until date for more than 2 years."
                                            />
                                        </template>
                                    </div>
                                    <template
                                        v-if="
                                            dateNavigations[index]?.key ===
                                            'packages'
                                        "
                                    >
                                        <div class="space-y-6 mt-5">
                                            <TripDatePackage
                                                :currency="currency"
                                                :datePricing="date.pricing"
                                            />
                                        </div>
                                    </template>
                                </div>
                            </Accordion>
                        </div>
                        <button
                            class="text-base-50 hover:text-alert-red/90 mt-6"
                            @click="removeDateFromList(index)"
                        >
                            <DeleteSvg />
                        </button>
                    </div>
                </template>
            </div>

            <div class="border-t border-base-30 mt-6"></div>
            <!-- Block Dates -->
            <div class="space-y-4 mt-6 border border-base-20 rounded-2xl p-1">
                <h2 class="py-4 text-xl rounded-2xl bg-base-20 px-6">
                    Block Dates
                </h2>

                <form @submit.prevent="saveBlockDates" class="px-6 pb-5">
                    <div
                        class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8"
                    >
                        <div
                            class="tablet-md:basis-[280px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-medium text-base-100"
                            >
                                Choose Dates
                                <span
                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                >
                                    <HelpToolSvg />
                                    <ToolTip
                                        class="!z-[99999]"
                                        :centerMode="true"
                                        :bottomMode="true"
                                        >You can set multiple dates to specify
                                        when this tour is unavailable for
                                        booking.</ToolTip
                                    >
                                </span>
                            </label>
                        </div>
                        <div class="flex items-center gap-1.5 flex-1">
                            <vue-date-picker
                                :min-date="new Date()"
                                placeholder="Select starting date..."
                                :enable-time-picker="false"
                                class="w-full tablet-md:max-w-[336px] text-sm"
                                format="yyyy-MM-dd"
                                range
                                utc
                                @update:model-value="createBlockDate"
                            />
                        </div>
                    </div>
                    <template v-if="isDataLoading">
                        <div class="mt-5">
                            <ArticleLoader :editor="true" />
                        </div>
                    </template>
                    <template v-else>
                        <div class="space-y-6 mt-5">
                            <div
                                class="flex items-start gap-4"
                                v-for="(date, blockIndex) in blockDates"
                                :key="blockIndex"
                            >
                                <template
                                    v-if="date.start_date && date.end_date"
                                >
                                    <div
                                        class="border border-base-30 flex flex-1 justify-between shadow-1 rounded-xl p-5"
                                    >
                                        <p
                                            class="text-base-100 ml-3 inline font-medium cursor-pointer"
                                            v-if="
                                                date.start_date !==
                                                    date.end_date &&
                                                date.repeat_every_year
                                            "
                                        >
                                            {{
                                                monthToReadableLabel(
                                                    date.start_date,
                                                ).split(",")[0]
                                            }}
                                            -
                                            {{
                                                monthToReadableLabel(
                                                    date.end_date,
                                                ).split(",")[0]
                                            }}
                                        </p>
                                        <p
                                            class="text-base-100 ml-3 inline font-medium cursor-pointer"
                                            v-else-if="
                                                date.start_date !==
                                                date.end_date
                                            "
                                        >
                                            {{
                                                monthToReadableLabel(
                                                    date.start_date,
                                                )
                                            }}
                                            -
                                            {{
                                                monthToReadableLabel(
                                                    date.end_date,
                                                )
                                            }}
                                        </p>
                                        <p
                                            class="text-base-100 ml-3 inline font-medium cursor-pointer"
                                            v-else-if="
                                                date.start_date ===
                                                    date.end_date &&
                                                date.repeat_every_year
                                            "
                                        >
                                            {{
                                                monthToReadableLabel(
                                                    date.start_date,
                                                ).split(", ")[0]
                                            }}
                                        </p>
                                        <p
                                            class="text-base-100 ml-3 inline font-medium cursor-pointer"
                                            v-else
                                        >
                                            {{
                                                monthToReadableLabel(
                                                    date.start_date,
                                                )
                                            }}
                                        </p>
                                        <div class="flex items-center gap-3">
                                            <p
                                                class="text-base-70 text-sm inline cursor-pointer"
                                            >
                                                Repeat every year:
                                            </p>
                                            <SwitchToggle
                                                v-model="date.repeat_every_year"
                                            />
                                        </div>
                                    </div>
                                    <button
                                        class="text-base-50 hover:text-alert-red mt-6"
                                        @click.prevent="
                                            removeBlockDateFromList(blockIndex)
                                        "
                                    >
                                        <DeleteSvg />
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </form>
            </div>
        </div>
        <the-discount-modal
            :price-category-title="discountModalTitle"
            :toggle="showDiscountModel"
            @close-modal="showDiscountModel = !showDiscountModel"
        >
            <div>
                <div
                    v-if="
                        dates[selectedDateIndex].pricing[selectedPriceIndex]
                            .groupDiscountType == 'group_range_discount'
                    "
                    class="flex gap-5"
                >
                    <div class="">
                        <div class="inline-flex items-center gap-1.5 mb-1.5">
                            <label
                                for="email_address"
                                class="text-sm font-medium text-base-100"
                                >Number of {{ discountModalTitle }}</label
                            >
                        </div>
                        <div class="space-y-4">
                            <div
                                class="flex items-center"
                                v-for="(discount, discountIndex) in dates[
                                    selectedDateIndex
                                ].pricing[selectedPriceIndex].discounts"
                                :key="discountIndex"
                            >
                                <Input
                                    v-model="discount.min"
                                    type="number"
                                    min="0"
                                    readonly
                                    tabindex="-1"
                                />
                                <span class="text-black inline-block mx-3">
                                    -
                                </span>
                                <Input
                                    v-model="discount.max"
                                    type="number"
                                    min="0"
                                    placeholder="∞"
                                    :data-discount-max="`${selectedDateIndex}-${selectedPriceIndex}-${discountIndex}`"
                                    @update:model-value="
                                        debouncedCalculatePriceDiscount(discountIndex)
                                    "
                                    v-numericOnly
                                />
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="inline-flex items-center gap-1.5 mb-1.5">
                            <label
                                for="email_address"
                                class="text-sm font-medium text-base-100"
                                >Price/Person</label
                            >
                        </div>
                        <div class="space-y-4">
                            <div
                                class="flex items-center"
                                v-for="(discount, discountIndex) in dates[
                                    selectedDateIndex
                                ].pricing[selectedPriceIndex].discounts"
                                :key="discountIndex"
                            >
                                <Input
                                    v-model="discount.amount"
                                    type="number"
                                    min="0"
                                    @update:model-value="
                                        validateGroupDiscount(
                                            discountIndex
                                        )
                                    "
                                    v-numericOnly
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    v-if="
                        dates[selectedDateIndex].pricing[selectedPriceIndex]
                            .groupDiscountType == 'group_size_discount'
                    "
                    class="text-left bg-white border border-base-20 rounded-lg mt-6"
                >
                    <table class="w-full rounded-lg">
                        <thead>
                            <tr class="rounded-t-2xl bg-base-10">
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                >
                                    Group Name
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                >
                                    Group Size
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                >
                                    Price/Person
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                >
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(discount, discountIndex) in dates[
                                    selectedDateIndex
                                ].pricing[selectedPriceIndex]
                                    .groupSizeDiscounts"
                                :key="discountIndex"
                                class="rounded-2xl border-b border-base-20 last:border-b-0"
                            >
                                <td class="px-6 py-4 w-[287px]">
                                    <Input
                                        v-model="discount.group_name"
                                        type="text"
                                        tabindex="-1"
                                        placeholder="Solo Traveler"
                                        readonly
                                    />
                                    <ValidationError
                                        :errors="
                                            datesError[
                                                `dates.${selectedDateIndex}.pricing.${selectedPriceIndex}.groupSizeDiscounts.${discountIndex}.group_name`
                                            ]
                                        "
                                    />
                                </td>
                                <td class="px-6 py-4">
                                    <Input
                                        v-model="discount.group_size"
                                        type="number"
                                        min="0"
                                        placeholder="3"
                                        v-numericOnly
                                        readonly
                                    />
                                    <ValidationError
                                        :errors="
                                            datesError[
                                                `dates.${selectedDateIndex}.pricing.${selectedPriceIndex}.groupSizeDiscounts.${discountIndex}.group_size`
                                            ]
                                        "
                                    />
                                </td>
                                <td class="px-6 py-4">
                                    <Input
                                        v-model="discount.amount"
                                        type="number"
                                        min="0"
                                        v-numericOnly
                                    />
                                    <ValidationError
                                        :errors="
                                            datesError[
                                                `dates.${selectedDateIndex}.pricing.${selectedPriceIndex}.groupSizeDiscounts.${discountIndex}.amount`
                                            ]
                                        "
                                    />
                                </td>
                                <td
                                    class="px-6 space-x-4 whitespace-nowrap py-4 text-center"
                                >
                                    <SwitchToggle
                                        v-model="discount.is_active"
                                    />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-base-20 pt-6 mt-6"></div>
            </div>
        </the-discount-modal>
        <DeleteModal
            v-if="showDeleteModal"
            @confirm-delete="confirmDelete"
            @cancel-delete="
                showDeleteModal = false;
                deleteId = null;
            "
        />
    </div>
</template>
<style scoped>
/* input[type=time].input-time::-webkit-datetime-edit-hour-field {
  padding: 19px 4px;
}


input[type=time].input-time::-webkit-datetime-edit-minute-field {
  padding: 19px 4px;
}
input[type="time"].input-time::-webkit-calendar-picker-indicator {
   display: none;
}
input[type="time"].input-time::-webkit-datetime-edit-ampm-field {
   display: none;
} */

.remove-spin-button::-webkit-outer-spin-button,
.remove-spin-button::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.remove-spin-button[type="number"] {
    -moz-appearance: textfield;
}
</style>
