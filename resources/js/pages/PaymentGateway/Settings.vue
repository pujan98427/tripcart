<script lang="ts" setup>
import { storeToRefs } from "pinia";
import Button from "@/components/Button.vue";
import CheckBox from "@/components/CheckBox.vue";
import Input from "@/components/Input.vue";
import DragSvg from "@/svgs/DragSvg.vue";
import { onMounted, ref, watch } from "vue";
import {
    paymentGatewayMethods,
    gatewayMethodConsentSave,
    arrangePaymentGatewayMethods,
} from "@/services/payment";
import { createToaster } from "@/toast";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import draggable from "vuedraggable";
import { useGatewayStore } from "@/store/paymentGateway";

const useGateway = useGatewayStore();
const { gatewayMethodConsent } = storeToRefs(useGateway);

const loading = ref(true);
const toast = createToaster();

const paymentGateways = ref<Array<any>>([]);
const paymentGatewayOptions = ref<Array<any>>([]);
const gatewayMethods = ref<Array<any>>([]);
const pages = ref<Array<any>>([]);

onMounted(() => {
    fetchGatewayMethods();
});
const fetchGatewayMethods = async (): void => {
    loading.value = true;
    try {
        const gatewayMethodResponse = await paymentGatewayMethods();
        paymentGateways.value =
            gatewayMethodResponse?.data?.data?.payment_gateways;
        pages.value = gatewayMethodResponse?.data?.data?.pages;
        useGateway.$resetGatewayMethodConsent;
        if (paymentGateways) {
            paymentGatewayOptions.value = paymentGateways.value.map(
                (gateway: any) => {
                    return {
                        name: gateway.default_gateway.name,
                        type: gateway.default_gateway.type,
                    };
                },
            );
            const defaultGateway = paymentGateways.value.find(
                (item) => item.is_default == true,
            );
            if (defaultGateway) {
                gatewayMethodConsent.value = { ...defaultGateway };
            } else {
                // const defaultGatewaySelection =
                //     paymentGatewayOptions.value.find(
                //         (gateway) => gateway.type == "book_now_and_pay_later",
                //     );
                const defaultGatewaySelection =
                    paymentGatewayOptions.value[0];

                if (defaultGatewaySelection) {
                    gatewayMethodConsent.value.default_gateway = {
                        ...defaultGatewaySelection,
                    };
                } else {
                    gatewayMethodConsent.value.default_gateway = {};
                }
            }
        }
        gatewayMethods.value =
            gatewayMethodResponse?.data?.data?.payment_gateway_methods;
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
    }
};

const saveSetting = async (): void => {
    loading.value = true;
    try {
        const response = await gatewayMethodConsentSave(
            gatewayMethodConsent.value,
        );
        fetchGatewayMethods();
        toast.success(response?.data?.message);
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
    }
};

const arrangePaymentMethods = async (event: any): void => {
    const slugToIndex = gatewayMethods.value.reduce((acc, method, index) => {
        acc[method.slug] = index;
        return acc;
    }, {});

    loading.value = true;
    try {
        const response = await arrangePaymentGatewayMethods(slugToIndex);
        toast.success(response?.data?.message);
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
    }
};

watch(
    () => gatewayMethodConsent.value.default_gateway,
    (default_gateway) => {
        const defaultGateway = paymentGateways.value.find(
            (item) =>
                item.default_gateway.name === default_gateway.name &&
                item.default_gateway.type === default_gateway.type,
        );
        if (defaultGateway) {
            gatewayMethodConsent.value = { ...defaultGateway };
        }
        if (!gatewayMethodConsent.value.terms_condition_page?.slug) {
            const defaultTermConditionPage = pages.value.find(
                (page) => page.slug == "terms-conditions",
            );
            if (defaultTermConditionPage) {
                gatewayMethodConsent.value.terms_condition_page = {
                    ...defaultTermConditionPage,
                };
            }
        }
        if (!gatewayMethodConsent.value.privacy_policy_page?.slug) {
            const defaultPrivacyPolicyPage = pages.value.find(
                (page) => page.slug == "privacy-policy",
            );
            if (defaultPrivacyPolicyPage) {
                gatewayMethodConsent.value.privacy_policy_page = {
                    ...defaultPrivacyPolicyPage,
                };
            }
        }
        if (!gatewayMethodConsent.value.privacy_consent) {
            gatewayMethodConsent.value.privacy_consent = "I agree to ";
        }
    },
);
</script>

<template>
    <div class="mt-8 space-y-6">
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[248px] gap-1.5">
                <label class="text-sm font-semibold text-base-100">
                    Default Gateway</label
                >
            </div>
            <div class="flex-1">
                <v-select
                    v-model="gatewayMethodConsent.default_gateway"
                    :options="paymentGatewayOptions"
                    label="name"
                    class="max-w-[355px] text-sm font-medium"
                    track-by="type"
                    :clearable="false"
                    :searchable="false"
                />
                <p class="mt-4 text-base-70 text-sm">
                    Choose the gateway your checkout will use by default. <br />
                    If you choose Automatic, the first enabled gateway from the
                    Active Gateways will be used.
                </p>
            </div>
        </div>
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[248px] = gap-1.5">
                <label class="text-sm font-semibold text-base-100">
                    Payment Method Icons
                </label>
            </div>
            <div class="flex-1">
                <div class="max-w-[356px] w-full">
                    <!-- <transition-group
                        tag="ul"
                                name="slide-up"
                                appear
                            > -->
                    <ul class="space-y-4 list-none">
                        <draggable
                            v-model="gatewayMethods"
                            item-key="id"
                            @update="arrangePaymentMethods"
                            handle=".handle"
                            name="flip-list"
                            :animation="200"
                            tag="transition-group"
                            v-bind="dragOptions"
                            @start="drag = true"
                            @end="drag = false"
                        >
                            <template
                                #item="{
                                    element: gatewayMethod,
                                    index: methodIndex,
                                }"
                            >
                                <transition-group
                                    tag="li"
                                    class="flex items-center justify-between"
                                    name="slide-up"
                                    :animation="200"
                                    appear
                                >
                                    <div class="inline-flex items-center gap-3">
                                        <CheckBox
                                            @click.prevent="
                                                useGateway.paymentConsentMethods(
                                                    gatewayMethod.slug,
                                                )
                                            "
                                            :checked="
                                                gatewayMethodConsent.gateway_methods.includes(
                                                    gatewayMethod.slug,
                                                )
                                            "
                                        />
                                        <img
                                            :src="`/${gatewayMethod.icon}`"
                                            :alt="gatewayMethod.name"
                                        />
                                        <span class="font-medium">{{
                                            gatewayMethod.name
                                        }}</span>
                                    </div>
                                    <span
                                        class="handle hover:text-primary-100 cursor-move"
                                    >
                                        <DragSvg />
                                    </span>
                                </transition-group>
                            </template>
                        </draggable>
                    </ul>
                    <!-- </transition-group> -->
                </div>
            </div>
        </div>
        <div class="flex flex-col md:items-center tablet-md:flex-row gap-4">
            <div class="basis-[248px] gap-1.5">
                <label class="text-sm font-semibold text-base-100">
                    Terms & Conditions Label
                </label>
            </div>
            <div class="flex-1">
                <Input
                    type="text"
                    class="flex-1 !text-base"
                    v-model="gatewayMethodConsent.privacy_consent"
                    placeholder="I agree to"
                />
            </div>
        </div>
        <div class="flex flex-col md:items-center tablet-md:flex-row gap-4">
            <div class="basis-[248px] gap-1.5">
                <label class="text-sm font-semibold text-base-100">
                    Terms & Conditions Page
                </label>
            </div>
            <div class="flex-1">
                <v-select
                    v-model="gatewayMethodConsent.terms_condition_page"
                    :options="pages"
                    label="title"
                    class="max-w-[355px] w-full text-sm font-medium"
                    track-by="slug"
                    :clearable="false"
                    :searchable="false"
                />
            </div>
        </div>
        <div class="flex flex-col md:items-center tablet-md:flex-row gap-4">
            <div class="basis-[248px] gap-1.5">
                <label class="text-sm font-semibold text-base-100">
                    Privacy Policy
                </label>
            </div>
            <div class="flex-1">
                <v-select
                    v-model="gatewayMethodConsent.privacy_policy_page"
                    :options="pages"
                    label="title"
                    class="max-w-[355px] w-full text-sm font-medium"
                    track-by="slug"
                    :clearable="false"
                    :searchable="false"
                />
            </div>
        </div>
        <div class="border-t border-base-20 pt-2"></div>
        <Button class="pt-2" @click.prevent="saveSetting">Save</Button>
    </div>
</template>
<style scoped>
.flip-list-move {
    transition: transform 0.5s;
}

.no-move {
    transition: transform 0s;
}
</style>
