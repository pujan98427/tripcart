<script setup lang="ts">
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import Layout from "@/layouts/Layout.vue";
import SearchField from "@/components/SearchField.vue";
import { onMounted, ref } from "vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import TableLoader from "@/components/TableLoader.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import { RouterLink } from "vue-router";
import { deleteMultipleCoupons, getCoupons } from "@/services/Coupon";
import { CouponList } from "@/services/Coupon/type";
import { watch } from "vue";
import { useDebounceFn } from "@vueuse/core";
import { useRouter } from "vue-router";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import { createToaster } from "@/toast";

const router = useRouter();
const toast = createToaster();
const loading = ref(false);
const filter = ref({
    status: "",
    search: "",
    page: 1,
});
const couponList = ref<CouponList>(<CouponList>{});
const emptyMessage = ref({
    title: "No Coupons available",
});
const copied = ref(null);
const filterOptions = [
    { value: "", label: "All" },
    { value: "active", label: "Active" },
    { value: "inactive", label: "Inactive" },
    { value: "expired", label: "Expired" },
];

const getCouponList = async () => {
    loading.value = true;
    const response = await getCoupons(filter.value);
    couponList.value = response.data;
    loading.value = false;
};
const addNewCoupon = () => {
    router.push({
        name: "create-coupon",
    });
};
const copyToClipboard = (text: string, index: number): void => {
    navigator.clipboard
        .writeText(text)
        .then(() => {
            copied.value = index;
            setTimeout(() => {
                copied.value = null;
            }, 2000);
        })
        .catch((err) => {
            console.error("Failed to copy text: ", err);
        });
};

// Multi Delete
const isAllSelected = ref(false);
const isAllChecked = ref(false);
const checkedCoupons = ref([]);
const showDeleteModal = ref(false);
const deleteSubmitting = ref(false);
const checkAllCoupons = () => {
    isAllSelected.value = !isAllSelected.value;
    if (isAllSelected.value) {
        checkedCoupons.value = couponList.value.data
            .filter((coupon) => coupon.usage_count < 1) // Filter out coupons that don't meet the condition
            .map((coupon) => coupon.id); // Map to get only the IDs
    } else {
        checkedCoupons.value = [];
    }
};
const toggleDeleteModal = (id) => {
    showDeleteModal.value = !showDeleteModal.value;
};
const cancelDeleteSelected = () => {
    checkedCoupons.value = [];
    isAllSelected.value = false;
};
const confirmDelete = async () => {
    try {
        deleteSubmitting.value = true;
        let formData;
        if (checkedCoupons.value.length > 0) {
            formData = { couponId: checkedCoupons.value };
        }
        const response = await deleteMultipleCoupons(formData);
        if (response) {
            showDeleteModal.value = false;
            checkedCoupons.value = [];
            isAllSelected.value = false;
            toast.success(response.data.message);
            await getCouponList();
        }
    } catch (e) {
        toast.error(e.response.data.message);
    } finally {
        deleteSubmitting.value = false;
    }
};

const debounceFn = useDebounceFn(async () => {
    await getCouponList();
}, 500);
onMounted(() => {
    getCouponList();
});
watch(
    filter,
    () => {
        debounceFn();
    },
    { deep: true },
);
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1200px] p-8 bg-white mx-auto">
                    <div class=" mb-6">
                        <h1 class="text-3xl">Banner</h1>
                    </div>
                    <!-- <div v-if="loading" class="-mt-6">
                        <TableLoader />
                    </div> -->
                    <div >
                        
                    </div>
                </div>
            </section>
        </main>
        <DeleteModal
            :submitting="deleteSubmitting"
            v-if="showDeleteModal"
            @confirm-delete="confirmDelete"
            @cancel-delete="showDeleteModal = false"
        />
        <MultiDelete
            v-if="checkedCoupons.length > 0"
            :image-ids="checkedCoupons"
            @delete-clicked="toggleDeleteModal"
            @delete-cancelled="cancelDeleteSelected"
        ></MultiDelete>
    </Layout>
</template>
