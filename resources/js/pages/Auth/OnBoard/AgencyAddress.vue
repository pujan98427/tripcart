<script setup>

import SelectField from "@/components/SelectField.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import ValidationError from "@/components/ValidationError.vue";
</script>

<template>
    <form class="mt-10" @submit.prevent="storeAgency">
        <div class="">
            <label class="text-base-100 text-sm font-medium">Company Name
                <span class="text-alert-red">*</span>
            </label>
            <Input
                type="text"
                class="mt-1.5"
                placeholder="eg: Explore Himalaya"
                v-model="agency.name"
            />
            <ValidationError :errors="agencyError.title ?? []" />
        </div>
        <div class=" mt-4">
            <label class="text-base-100 text-sm font-medium">Subdomain Name
                <span class="text-alert-red">*</span>
            </label>
            <Input
                type="text"
                class="mt-1.5"
                placeholder="eg: Explore Himalaya"
                v-model="agency.subdomain"
            />
            <ValidationError :errors="agencyError.subdomain ?? []" />
        </div>
        <div class=" mt-4">
            <label class="text-base-100 text-sm font-medium"
            >Travel Category
                <span class="text-alert-red">*</span></label
            >
            <SelectField
                :lists="categories"
                valueKey="slug"
                nameKey="title"
                v-model="agency.category"
                class="mt-1.5"
            />
            <ValidationError :errors="agencyError.category ?? []" />
        </div>

        <div class=" text-right mt-14">
            <Button button-type="submit" classes="py-[11px] px-6">
                Next
            </Button>
        </div>
    </form>
</template>

<style scoped>

</style>
