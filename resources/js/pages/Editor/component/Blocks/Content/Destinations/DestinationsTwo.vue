<script lang="ts" setup>
import axios from 'axios';
import { ref,reactive, watch, onMounted } from 'vue';
import { getDestination } from "@/services/editor";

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
    "buttonType": props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].value:'filled',
})

const destinationsData = ref([]);
const indexData = ref([]);
const showDummyData = ref(true);
const defaultLayoutSettings =ref(
    [
        {
            "type":"layout_selection",
            "text" : "Layout",
            "name":"layout_selector",
            "options" : {
                "image" : {"text" : "Image", "value" : null},
                "video" : {"text" : "Video", "value" : null}
            },
            "value":null,
            "classes":'border-b my-4',
        },
        {
            "type":"text",
            "name":"title",
            "text" : "Title",
            "value" : "Choose Your Destination",
            "classes":'my-2',
        },
        {
            "type":"description",
            "name":"description",
            "text" : "Description",
            "value" : "You can change this section from Website Settings > Website Builder > Destinations.",
            "classes":'border-b my-4',
        },
        {
            "type":"select",
            "name":"destination_filter",
            "text" : "Choose Destinations",
            "value":"custom",
            "options":[
                "custom"
            ],
            "destinations_id":null,
            "classes":'border-b my-4',
        },
        {
            "type":"text",
            "name":"destionation_button_label",
            "text" : "Destination Button Label",
            "value" : "Explore All Tours",
            "classes":'my-2',
        },
        {
            "type":"text",
            "name":"button_label",
            "text" : "Button Label",
            "value" : "View All Destinations",
            "classes":'my-2',
        },
        {
            "type":"url",
            "name":"button_url",
            "text" : "Button URL",
            "value" : null,
            "classes":'border-b my-4',
        },
    ]);
const defaultStyleSettings = ref(
    [
        {
            "type":"selection_option",
            "text" : "Button Type",
            "name" : "button_type",
            "value" : "ghost",
            "options" : {
                "filled" : {"text" : "Filled", "value" : null},
                "ghost" : {"text" : "Ghost", "value" : null},
            },
            "classes":'border-b my-4',
        },
        {
            "name": "custom_css",
            "type": "custom_css",
            "text": "Custom CSS",
            "value": null,
            "classes": "",
        },
    ]);
watch( props, () => {
    showDummyData.value = false;
    styles.buttonType= props.style_settings && props.style_settings[0] && props.style_settings[0].value?props.style_settings[0].value:'filled';
    getDestinationsData();
});
onMounted(() => {
    if(JSON.stringify(props.layout_settings) !== JSON.stringify(defaultLayoutSettings.value)){
        showDummyData.value = false;
    }
    if(JSON.stringify(props.style_settings) !== JSON.stringify(defaultStyleSettings.value)){
        showDummyData.value = false;
    }
    getDestinationsData();
});
const getDestinationsData = async () => {
    try{
        const response = await getDestination({layout_settings:props.layout_settings,count:4});
        destinationsData.value = response.data.data;
        await getImageIndexes();
    }catch (error) {
        console.warn(error.message);
    }
}

const getImageIndexes = () => {
    indexData.value = [1];
    for (let i = 1; i < ((destinationsData.value.length/4)*2+1); i++) {
        if (i % 2 === 1) {
            indexData.value.push(indexData.value[i - 1] + 3);
        } else {
            indexData.value.push(indexData.value[i - 1] + 1);
        }
    }
    console.log(indexData.value);
    
}
</script>
<template>
    <component :is="'style'">
        {{ props.style_settings[1]?props.style_settings[1].value:'' }}
    </component>
    <div  class="m-[var(--section-spacing)] relative destination-section">
        <h2 class="text-center text-tc_5xl section-title max-w-[620px] mx-auto" v-if="props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value">{{ props.layout_settings[1].value }}</h2>
        <p
            class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[620px] mx-auto"
            v-if="props.layout_settings && props.layout_settings[2] && props.layout_settings[2].value"
        >
            {{ props.layout_settings[2].value }}
        </p>
        <!-- <div
            class="container-1320 mx-auto  destination-two flex flex-wrap  gap-5 md:gap-[22px] mt-8 md:mt-14 md:[&>*:not(:nth-child(1),:nth-child(4),:nth-child(5),:nth-child(8))]:w-[32%] md:[&>*:is(:nth-child(1),:nth-child(4),:nth-child(5),:nth-child(8))]:w-[66%]"
        >
            <template v-if="showDummyData">
                <div
                    v-for="(item,index) in 4"
                    class="relative group overflow-hidden grid-item rounded-3xl"
                >
                    <figure class="">
                        <img
                            :src="`/images/blocks/destination-2/destination-${index}.jpg`"
                            alt="destination fallback image"
                            class="rounded-lg"
                        />
                    </figure>
                    <div class="absolute bottom-0  left-0 right-0">
                        <div
                            class=" px-6 pb-7 rounded-b-3xl pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                        >
                            <div
                                class=" "
                            >
                                <h3 class="text-white dest-title">
                                    <a
                                        class="hover:text-primary-100"
                                        href="javascript:void()"
                                    >Nepal</a
                                    >
                                </h3>

                                <p class="text-white text-tc_sm inline-flex items-center gap-2.5 mt-2 dest-description">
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
            </template>
            <template v-else>
                <div
                    v-for="(destination,index) in destinationsData" :key="index"
                    class="relative group overflow-hidden grid-item max-h-[450px] h-full w-full rounded-3xl"
                >
                    <figure class="w-full h-full thumbnail">
                        <img
                            :src="destination.image"
                            alt=""
                            v-if="destination.image"
                            class="rounded-lg aspect-video md:aspect-square object-cover w-full h-full"
                        />
                        <img
                        v-else
                            :src="`/images/blocks/destination-2/destination-${index}.jpg`"
                            alt="destination fallback image"
                            class="rounded-lg"
                        />
                    </figure>
                    <div class="absolute bottom-0  left-0 right-0">
                        <div
                            class=" px-6 pb-7 rounded-b-3xl pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                        >
                            <div
                                class=" "
                            >
                                <h3 class="text-white dest-title">
                                    <a
                                        class="hover:text-[rgb(var(--primary-color-100))"
                                        href="javascript:void()"
                                    >{{ destination.name }}</a
                                    >
                                </h3>

                                <p class="text-white text-tc_sm inline-flex items-center gap-2.5 mt-2 dest-description">
                                <span>
                                    <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8 2.38871C4.77834 2.38871 2.16667 5.00039 2.16667 8.22205C2.16667 10.5052 3.36609 11.7488 4.8897 13.0268C5.04919 13.1606 5.21494 13.2961 5.3843 13.4346C6.28643 14.1722 7.29123 14.9938 8 16.0819C8.70877 14.9938 9.71356 14.1722 10.6157 13.4346C10.7851 13.2961 10.9508 13.1606 11.1103 13.0268C12.6339 11.7488 13.8333 10.5052 13.8333 8.22205C13.8333 5.00039 11.2217 2.38871 8 2.38871ZM0.5 8.22205C0.5 4.07991 3.85786 0.722046 8 0.722046C12.1421 0.722046 15.5 4.07991 15.5 8.22205C15.5 11.2874 13.7828 12.9605 12.1814 14.3037C12.0121 14.4457 11.8461 14.5831 11.684 14.7173C10.2504 15.9039 9.12758 16.8333 8.81715 18.3855C8.73925 18.775 8.39723 19.0554 8 19.0554C7.60277 19.0554 7.26075 18.775 7.18285 18.3855C6.87242 16.8333 5.74956 15.9039 4.31596 14.7173C4.15391 14.5831 3.98789 14.4457 3.81863 14.3037C2.21724 12.9605 0.5 11.2874 0.5 8.22205ZM8 6.55538C7.07953 6.55538 6.33333 7.30157 6.33333 8.22205C6.33333 9.14252 7.07953 9.88871 8 9.88871C8.92047 9.88871 9.66667 9.14252 9.66667 8.22205C9.66667 7.30157 8.92047 6.55538 8 6.55538ZM4.66667 8.22205C4.66667 6.3811 6.15905 4.88871 8 4.88871C9.84095 4.88871 11.3333 6.3811 11.3333 8.22205C11.3333 10.063 9.84095 11.5554 8 11.5554C6.15905 11.5554 4.66667 10.063 4.66667 8.22205Z" fill="white"/>
                                    </svg>
                                    </span>
                                    {{ destination.trips_count }} {{ destination.trips_count>1?'tours':'tour' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div> -->
        
        
            <template v-if="showDummyData">
                <div
                    class="container-1320 mx-auto  destination-two grid md:grid-cols-2  lg:grid-cols-3 lg:[&>*:nth-child(1)]:col-span-2 lg:[&>*:nth-child(4)]:col-span-2 gap-5 md:gap-[22px] mt-8 md:mt-14 "
                >
                    <div
                        v-for="(item,index) in 4"
                        class="relative group overflow-hidden grid-item rounded-3xl"
                    >
                        <figure class="">
                            <img
                                :src="`/images/blocks/destination-2/destination-${index%4}.jpg`"
                                alt="destination fallback image"
                                class="rounded-lg"
                            />
                        </figure>
                        <div class="absolute bottom-0  left-0 right-0">
                            <div
                                class=" px-6 pb-7 rounded-b-3xl pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                            >
                                <div
                                    class=" "
                                >
                                    <h3 class="text-white dest-title">
                                        <a
                                            class="hover:text-[rgb(var(--primary-color-100))]"
                                            href="javascript:void()"
                                        >Nepal</a
                                        >
                                    </h3>

            
                                    <p class="text-white text-tc_sm inline-flex items-center gap-2.5 mt-2 dest-description">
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
            </template>
            <template v-else>
                <div
                    class="container-1320 mx-auto  destination-two grid md:grid-cols-2  lg:grid-cols-3  gap-5 md:gap-[22px] mt-8 md:mt-14 "
                >
                    <div
                        v-for="(destination,index) in destinationsData" :key="index"
                        class="relative group overflow-hidden grid-item max-h-[450px]  rounded-3xl"
                        :class="indexData.includes(index+1) ? 'lg:col-span-2':''"
                    >
                        <figure class=" thumbnail w-full h-full">
                            <img
                                :src="destination.image"
                                alt=""
                                v-if="destination.image"
                                class="rounded-lg  object-cover w-full h-full"
                            />
                            <img
                            v-else
                                :src="`/images/blocks/destination-2/destination-${index%4}.jpg`"
                                alt="destination fallback image"
                                class="rounded-lg"
                            />
                        </figure>
                        <div class="absolute bottom-0  left-0 right-0">
                            <div
                                class=" px-6 pb-7 rounded-b-3xl pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                            >
                                <div
                                    class=" "
                                >
                                    <h3 class="text-white dest-title">
                                        <a
                                            class="hover:text-[rgb(var(--primary-color-100))]"
                                            href="javascript:void()"
                                        >{{ destination.name }}</a
                                        >
                                    </h3>

                                    <p class="text-white text-tc_sm inline-flex items-center gap-2.5 mt-2 dest-description">
                                    <span>
                                        <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8 2.38871C4.77834 2.38871 2.16667 5.00039 2.16667 8.22205C2.16667 10.5052 3.36609 11.7488 4.8897 13.0268C5.04919 13.1606 5.21494 13.2961 5.3843 13.4346C6.28643 14.1722 7.29123 14.9938 8 16.0819C8.70877 14.9938 9.71356 14.1722 10.6157 13.4346C10.7851 13.2961 10.9508 13.1606 11.1103 13.0268C12.6339 11.7488 13.8333 10.5052 13.8333 8.22205C13.8333 5.00039 11.2217 2.38871 8 2.38871ZM0.5 8.22205C0.5 4.07991 3.85786 0.722046 8 0.722046C12.1421 0.722046 15.5 4.07991 15.5 8.22205C15.5 11.2874 13.7828 12.9605 12.1814 14.3037C12.0121 14.4457 11.8461 14.5831 11.684 14.7173C10.2504 15.9039 9.12758 16.8333 8.81715 18.3855C8.73925 18.775 8.39723 19.0554 8 19.0554C7.60277 19.0554 7.26075 18.775 7.18285 18.3855C6.87242 16.8333 5.74956 15.9039 4.31596 14.7173C4.15391 14.5831 3.98789 14.4457 3.81863 14.3037C2.21724 12.9605 0.5 11.2874 0.5 8.22205ZM8 6.55538C7.07953 6.55538 6.33333 7.30157 6.33333 8.22205C6.33333 9.14252 7.07953 9.88871 8 9.88871C8.92047 9.88871 9.66667 9.14252 9.66667 8.22205C9.66667 7.30157 8.92047 6.55538 8 6.55538ZM4.66667 8.22205C4.66667 6.3811 6.15905 4.88871 8 4.88871C9.84095 4.88871 11.3333 6.3811 11.3333 8.22205C11.3333 10.063 9.84095 11.5554 8 11.5554C6.15905 11.5554 4.66667 10.063 4.66667 8.22205Z" fill="white"/>
                                        </svg>
                                        </span>
                                        {{ destination.trips_count }} {{ destination.trips_count>1?'tours':'tour' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        
        <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
            <a
                v-if="props.layout_settings && props.layout_settings[5] && props.layout_settings[5].value"
                class="inline-block text-tc_sm group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6 section-btn"
                :class="props.style_settings && props.style_settings[0] && props.style_settings[0].value && props.style_settings[0].value=='filled'
                            ? 'border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))]'
                            : 'border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-white hover:border-[rgb(var(--primary-color-100))]'"
                :href="props.layout_settings && props.layout_settings[6] && props.layout_settings[6].value?props.layout_settings[6].value:'#'"
            >{{ props.layout_settings[5].value }}</a
            >
        </div>
    </div>
    <!--    </section>-->
</template>

