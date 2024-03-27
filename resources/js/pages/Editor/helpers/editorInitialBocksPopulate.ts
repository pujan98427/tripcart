import Activity from "../component/Activity.vue";
import Destination from "../component/Blocks/Content/DestinationsDefault.vue";
import FeatureSection from "../component/Blocks/Content/FeatureSectionDefault.vue";
import HeroSection from "../component/Blocks/Content/Hero/HeroDefault.vue";
import PopularPackage from "../component/Blocks/Content/PopularPackagesDefault.vue";
import TourPackages from "../component/Blocks/Content/TourPackages/TourPackagesDefault.vue";
import TripGallery from "../component/Blocks/Content/TripGalleryDefault.vue";
import { storeToRefs } from "pinia";
import { useBuilderStore } from "@/store/useBuilderStore";

const builderStore = useBuilderStore();
const { contentBlocks, allBlocks } = storeToRefs(builderStore);

function randomBlockIdProvider(): string {
    const arr = new Uint8Array((length || 40) / 2);
    window.crypto.getRandomValues(arr);
    const randomString = Array.from(arr, (num) =>
        num.toString().padStart(2, "0"),
    ).join("");

    return `block-${randomString}`;
}

export function populateContentBlocks(): void {
    contentBlocks.value = [
        {
            name: "Hero Section",
            identifier: "hero_section",
            component: HeroSection,
            id: randomBlockIdProvider(),
            layout_settings:{
                selection_option:[
                    {
                        text:"Banner Type",
                        name:"banner_type",
                        value:null,
                        options:{
                            image:{text:"Image",value:null},
                            video:{text:"Video",value:null},
                        }
                    }
                ],
                text:[
                    {
                        text:"Title",
                        value:null,
                    },
                    {
                        text:"Button Label",
                        value:null,
                    },
                    {
                        text:"Button URL",
                        value:null,
                    }
                ],
                description:[
                    {
                        text:"Description",
                        value:null,
                    }
                ],
                toggle_switch:[
                    {
                        text:"Show Trip Search",
                        value:null,
                        description:'Enable this option to show the trip search'
                    }
                ]
            },
            style_settings:{
                selection_option:[
                    {
                        text:"Alignment",
                        name:"alignment",
                        value:null,
                        options:{
                            left:{text:"Left",value:null},
                            center:{text:"Center",value:null},
                            right:{text:"Right",value:null},
                        }
                    }
                ],
                slider:[
                    {
                        text:"Font Size",
                        options:{
                            title:{text:'Title',value:null},
                            description:{text:'Description',value:null}
                        }
                    }
                ],
            }
        },
        {
            name: "Featured Section",
            identifier: "featured_section",
            component: FeatureSection,
            id: randomBlockIdProvider(),
        },
        {
            name: "Featured Activities",
            identifier: "featured_activities",
            component: Activity,
            id: randomBlockIdProvider(),
        },
    ];
}

export function populateAllBlocks(): void {
    allBlocks.value = [
        {
            name: "Hero Section",
            identifier: "hero_section",
            component: HeroSection,
            layout_settings:{
                selection_option:[
                    {
                        text:"Banner Type",
                        options:{
                            image:{text:"Image",value:null},
                            video:{text:"Video",value:null},
                        }
                    }
                ],
                text:[
                    {
                        text:"Title",
                        value:null,
                    },
                    {
                        text:"Button Label",
                        value:null,
                    },
                    {
                        text:"Button URL",
                        value:null,
                    }
                ],
                description:[
                    {
                        text:"Description",
                        value:null,
                    }
                ],
                toggle_switch:[
                    {
                        text:"Show Trip Search",
                        value:null,
                        description:'Enable this option to show the trip search'
                    }
                ]
            },
            style_settings:{
                selection_option:[
                    {
                        text:"Alignment",
                        options:{
                            left:{text:"Left",value:null},
                            center:{text:"Center",value:null},
                            right:{text:"Right",value:null},
                        }
                    }
                ],
                slider:[
                    {
                        text:"Font Size",
                        options:{
                            title:{text:'Title',value:null},
                            description:{text:'Description',value:null}
                        }
                    }
                ],
            }
        },
        {
            name: "Featured Section",
            identifier: "featured_section",
            component: FeatureSection,
        },
        {
            name: "Featured Packages",
            identifier: "featured_packages",
            component: PopularPackage,
        },
        {
            name: "Featured Destinations",
            identifier: "destinations",
            component: Destination,
        },
        {
            name: "Tour packages",
            identifier: "tour_packages",
            component: TourPackages,
        },
        {
            name: "Featured Activities",
            identifier: "featured_activities",
            component: Activity,
        },
        {
            name: "Gallery",
            identifier: "gallery",
            component: TripGallery,
        },
    ];
}
