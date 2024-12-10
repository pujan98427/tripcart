<script setup lang="ts">
import SiteBranding from '@/components/SiteBranding.vue';

interface PropsInterface {
    title?: string;
    // subTitle?: string;
   is_register?: boolean;
}

const props = defineProps<PropsInterface>();

</script>

<template>
    <div class="max-w-[610px] w-full ">
        <div
            class="  bg-white py-10 px-6  md:px-10 rounded-lg my-10 mx-4"
        >
            <SiteBranding class="mb-4 " classes="max-w-[112px]" main />
            <h2 class="text-5xl font-medium" v-if="props.title">
                {{ props.title }}
            </h2>
            <!-- <span class="text-base-60 inline-block mt-3 leading-[1.21]" for="">{{
                props.subTitle
            }}</span> -->
            <slot></slot>
        </div>

    </div>
    <p v-if="props.is_register" 
        class="text-white text-sm max-w-[360px] mx-auto font-medium text-center"
                >
                Already have an account?
              
                <router-link
                :to="{ name: 'login' }"
                        class=""
                    > Sign in! </ router-link
                    >
                 
    </p>
</template>
