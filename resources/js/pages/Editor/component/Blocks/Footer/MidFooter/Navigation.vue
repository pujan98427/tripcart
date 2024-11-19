<script setup lang="ts">
import { onMounted, ref, watch } from "vue";
import { getSpecificNavigation } from "@/services/editor";

const navigations = ref({});

interface PropsInterface {
    navigation_id: string| number;
    navigation_name: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    navigation_id: 'default',
    navigation_name: 'Default',
});
const getNavigations = async () => {
    try{
        const response = await getSpecificNavigation(props.navigation_id);
        navigations.value = response.data;
    }catch (error) {
        console.warn(error.message);
    }
}

onMounted(() => {
    getNavigations();
});

watch( props, () => {
    getNavigations();
}, { deep: true });
</script>
<template>
    
    <div class="widget">
                <div class="space-y-6">
                    <h2 class="widget-title text-[rgb(var(--footerTextColor))] text-tc_xl">{{ props.navigation_name }}</h2>
                    <ul class="footer-menu text-[rgb(var(--footerTextColor))] [font-size:var(--footerMenuFontSize,16px)]  space-y-3">
                        <li
                        class=""
                            v-for="(navigation, index) in navigations"
                            :key="index"
                        >
                            <a
                                :href="navigation.link? navigation.link : 'javascript:void(0);'"
                                :target="
                                   navigation.link ? '_blank' : '_self'
                                "
                                class="hover:text-[rgb(var(--primary-color-100))]"
                                >{{ navigation.label }}
                            </a>
                        </li>
                    </ul>
                </div>
             </div>
</template>
