<script lang="ts" setup>
import { ref,reactive, watch } from 'vue';

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings:Object;
    style_settings:Object;
}
interface Style{
    "buttonType": string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings:null,
    style_settings:null
});

const styles = reactive<Style>({
    "buttonType": props.style_settings && props.style_settings[2] && props.style_settings[2].options?props.style_settings[2].value:'filled',
})

watch( props, () => {
    styles.buttonType= props.style_settings && props.style_settings[0] && props.style_settings[0].value?props.style_settings[0].value:'filled';
});
</script>
<template>
    <div :id="`userBlockLayout-${index}`" class="m-[var(--section-spacing)] relative">
        <h2 class="text-center text-6xl">{{ props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value?props.layout_settings[1].value:"Next Travel Destinations" }}</h2>
        <p
            class="mt-2 md:mt-4 text-center lg:text-xl font-medium text-base-60"
        >
        {{ props.layout_settings && props.layout_settings[2] && props.layout_settings[2].value?props.layout_settings[2].value:"Popular Destinations" }}
        </p>
        <div
            class="container-1320 mx-auto  destination-two  gap-5 md:gap-[22px] mt-8 md:mt-14"
        >
            <div
                v-for="item in 3"
                class="relative group overflow-hidden grid-item"
            >
                <figure class="w-full h-full ">
                    <img
                        src="https://img.freepik.com/free-photo/maldives-island_1203-7357.jpg"
                        alt=""
                        class="rounded-3xl w-full h-full object-cover "
                    />
                </figure>
                <div class="absolute bottom-0  left-0 right-0">
                    <div
                        class=" px-6 pb-7 rounded-b-3xl pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                    >
                        <div
                            class=" "
                        >
                            <h3 class="text-lg text-white">
                                <a
                                    class="hover:text-primary-100"
                                    href="javascript:void()"
                                >Nepal</a
                                >
                            </h3>

                            <p class="text-white inline-flex items-center gap-2.5 mt-2 ">
                               <span>
                                <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M8 2.38871C4.77834 2.38871 2.16667 5.00039 2.16667 8.22205C2.16667 10.5052 3.36609 11.7488 4.8897 13.0268C5.04919 13.1606 5.21494 13.2961 5.3843 13.4346C6.28643 14.1722 7.29123 14.9938 8 16.0819C8.70877 14.9938 9.71356 14.1722 10.6157 13.4346C10.7851 13.2961 10.9508 13.1606 11.1103 13.0268C12.6339 11.7488 13.8333 10.5052 13.8333 8.22205C13.8333 5.00039 11.2217 2.38871 8 2.38871ZM0.5 8.22205C0.5 4.07991 3.85786 0.722046 8 0.722046C12.1421 0.722046 15.5 4.07991 15.5 8.22205C15.5 11.2874 13.7828 12.9605 12.1814 14.3037C12.0121 14.4457 11.8461 14.5831 11.684 14.7173C10.2504 15.9039 9.12758 16.8333 8.81715 18.3855C8.73925 18.775 8.39723 19.0554 8 19.0554C7.60277 19.0554 7.26075 18.775 7.18285 18.3855C6.87242 16.8333 5.74956 15.9039 4.31596 14.7173C4.15391 14.5831 3.98789 14.4457 3.81863 14.3037C2.21724 12.9605 0.5 11.2874 0.5 8.22205ZM8 6.55538C7.07953 6.55538 6.33333 7.30157 6.33333 8.22205C6.33333 9.14252 7.07953 9.88871 8 9.88871C8.92047 9.88871 9.66667 9.14252 9.66667 8.22205C9.66667 7.30157 8.92047 6.55538 8 6.55538ZM4.66667 8.22205C4.66667 6.3811 6.15905 4.88871 8 4.88871C9.84095 4.88871 11.3333 6.3811 11.3333 8.22205C11.3333 10.063 9.84095 11.5554 8 11.5554C6.15905 11.5554 4.66667 10.063 4.66667 8.22205Z" fill="white"/>
                                </svg>
                                </span> 
                                15 tours
                            </p>
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
            <a
                class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6"
                :class="props.style_settings && props.style_settings[0] && props.style_settings[0].value && props.style_settings[0].value=='filled'?'text-white bg-gradient-custom':'border-2 text-primary-100 border-primary-100 hover:bg-primary-100 hover:text-white hover:border-primary-100'"
                :href="props.layout_settings && props.layout_settings[6] && props.layout_settings[6].value?props.layout_settings[6].value:'#'"
            >{{ props.layout_settings && props.layout_settings[5] && props.layout_settings[5].value?props.layout_settings[5].value:'View All Destinations' }}</a
            >
        </div>
    </div>
    <!--    </section>-->
</template>
<style lang="scss">
.destination-two{
    @apply flex  flex-wrap;
    .grid-item {
        @apply w-[30%];
        &:nth-child(1),&:nth-child(4),&:nth-child(5),&:nth-child(8){
            @apply w-[67%];
        }
  }
}
  
</style>
