import TopHeader from "../component/TopHeader.vue";
import Navigation from "../component/Navigation.vue";

import { storeToRefs } from "pinia";
import { useBuilderStore } from "@/store/useBuilderStore";

const builderStore = useBuilderStore();
const { headerBlocks, allHeaderBlocks } = storeToRefs(builderStore);

function randomBlockIdProvider(): string {
    const arr = new Uint8Array((length || 40) / 2);
    window.crypto.getRandomValues(arr);
    const randomString = Array.from(arr, (num) =>
        num.toString().padStart(2, "0"),
    ).join("");

    return `block-${randomString}`;
}

export function populateHeaderBlocks(): void {
    headerBlocks.value = [
        {
            name: "Top Header",
            identifier: "top_header",
            component: TopHeader,
            id: randomBlockIdProvider(),
        },
        {
            name: "Navigation",
            identifier: "navigation",
            component: Navigation,
            id: randomBlockIdProvider(),
        },
    ];
}

export function populateAllHeaderBlocks(): void {
    allHeaderBlocks.value = [
        {
            name: "Top Header",
            identifier: "top_header",
            component: TopHeader,
            id: randomBlockIdProvider(),
        },
        {
            name: "Navigation",
            identifier: "navigation",
            component: Navigation,
            id: randomBlockIdProvider(),
        },
    ];
}
