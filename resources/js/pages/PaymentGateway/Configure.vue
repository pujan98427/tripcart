<script lang="ts" setup>
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import Header from '@/components/Header.vue';
import Button from '@/components/Button.vue';
import EyeOffSvg from '@/svgs/EyeOffSvg.vue';
import EyeSvg from '@/svgs/EyeSvg.vue';
import Input from '@/components/Input.vue';
import { useRoute, useRouter } from 'vue-router';
import ButtonOutline from '@/components/ButtonOutline.vue';
import { createToaster } from '@/toast';
import { onMounted, ref,computed } from 'vue';
import TableLoader from '@/components/TableLoader.vue';
import ValidationError from '@/components/ValidationError.vue';
import DeleteModal from '@/components/DeleteModal.vue';
import { getPaymentConfiguration, savePaymentConfiguration, deletePaymentConfiguration } from "@/services/payment";

const toast = createToaster();
const route = useRoute();
const router = useRouter();
const configurations = ref({});
const paymentGatewayType = ref(null);
const loading = ref(true);
const validationErrors = ref({});
const showDelete = ref(false);
const showDeleteModal = ref(false);
let passwordTypePassword = ref<boolean[]>([true, true]);

onMounted(() => {
    if (typeof paymentGatewayType.value != 'undefined') {
        fetchConfigurations();
    }
});

const fetchConfigurations = async (): void => {
    try{
        paymentGatewayType.value = route.params.paymentGatewayType;

        const response = await getPaymentConfiguration(paymentGatewayType.value)
        configurations.value = response.data;
        loading.value = false;
        configurations.value.data.forEach((configure) => {
            if(configure.value){
                showDelete.value = true;
            }
        });
    }catch (error){
        toast.error(error.response.data.message);
    }
};

const saveConfiguration = async (): void => {
    try{
        paymentGatewayType.value = route.params.paymentGatewayType;
        const formData = ref({});
        configurations.value.data.forEach((configuration) => {
            formData.value[configuration.field_name] =configuration.value;
        });

        const response = await savePaymentConfiguration(paymentGatewayType.value, { ...formData.value });
        toast.success(response.data.message);
        validationErrors.value = {};
        showDelete.value = true;
    }catch (error) {
        if (error.response?.status === 422) {
            toast.error('Please, validate your data before saving');
            validationErrors.value = error.response.data.errors;
        }
    }
}

const deleteConfiguration = async (): void => {

    try{
        paymentGatewayType.value = route.params.paymentGatewayType;
        const formData = ref({});
        configurations.value.data.forEach((configuration) => {
            formData.value[configuration.field_name] =configuration.value;
        });

        const response = await deletePaymentConfiguration(paymentGatewayType.value, { ...formData.value });
        toast.success('Payment gateway configuration deleted successfully');
        fetchConfigurations();
        validationErrors.value = {};
        showDelete.value = false;
    }catch (error) {
        toast.error(error.response.data.message);
    }
};

const toggleDeleteModal = (): void => {
    showDeleteModal.value = !showDeleteModal.value
}

const confirmDelete = (): void => {
    showDeleteModal.value = false;
    deleteConfiguration();
}

const cancelDelete = (): void => {
    showDeleteModal.value = false;
}

</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <form @submit.prevent="saveConfiguration">
                        <h1 class="text-3xl"> <span class="capitalize">{{paymentGatewayType}}</span> Payment - Integration</h1>
                        <div class="border-t border-base-20 mt-6 mb-8"></div>
                        <div v-if="loading" class="mt-8">
                            <TableLoader />
                        </div>
                        <div v-else class="space-y-6">
                            <div v-for="(credential, index) in configurations.data" :key="index"
                                 class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[248px] inline-flex items-center gap-1.5">
                                    <label class="text-sm font-semibold text-base-100" for="enable_breadcrumb">
                                        {{ credential.label }}</label>

                                </div>
                                <div class="flex-1">
                                    <div class="relative">
                                        <Input v-model="credential.value" :placeholder="credential.label" :value="credential.value" class="w-full  flex-1 pr-10"
                                               :type="passwordTypePassword[index] ? 'password' : 'text'"
                                        />
                                        <span
                                            class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                                            v-if="!passwordTypePassword[index]"
                                            @click="passwordTypePassword[index] = !passwordTypePassword[index]"
                                        >
                                            <EyeSvg class="stroke-base-50 w-5" />
                                        </span>
                                        <span
                                            class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                                            @click="passwordTypePassword[index] = !passwordTypePassword[index]"
                                            v-else
                                        >
                                            <EyeOffSvg class="stroke-base-50 w-5" />
                                        </span>
                                    </div>

                                    <ValidationError :errors="validationErrors[credential.field_name]"/>
                                </div>
                            </div>
                            <div class="border-t border-base-20 "></div>

                            <div class="flex gap-4">
                                <Button classes="py-[7px] px-6 " type="submit">
                                    Save
                                </Button>

                                <router-link
                                    :to="{ name: 'payment-gateways'}"
                                    class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                >
                                    <ButtonOutline
                                        class="py-[7px] px-6"
                                    >
                                        Cancel
                                    </ButtonOutline>
                                </router-link>

                                <span
                                    @click="toggleDeleteModal()"
                                    v-if="showDelete"
                                    class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                >
                            <ButtonOutline
                                class="py-[7px] px-6"
                            >
                              Delete
                            </ButtonOutline>
                          </span>
                            </div>
                        </div>
                    </form>
                </div>
                <DeleteModal v-if="showDeleteModal" @confirmDelete="confirmDelete" @cancelDelete="cancelDelete"/>
            </section>
        </main>
    </Layout>
</template>
