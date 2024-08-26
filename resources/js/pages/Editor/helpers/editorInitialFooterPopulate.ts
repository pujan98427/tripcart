import Footer from "../component/Blocks/Footer/FooterDefault.vue";

import { storeToRefs } from "pinia";
import { useBuilderStore } from "@/store/useBuilderStore";

const builderStore = useBuilderStore();
const { footerBlocks, allFooterBlocks } = storeToRefs(builderStore);

function randomBlockIdProvider(): string {
    const arr = new Uint8Array((length || 40) / 2);
    window.crypto.getRandomValues(arr);
    const randomString = Array.from(arr, (num) =>
        num.toString().padStart(2, "0"),
    ).join("");

    return `block-${randomString}`;
}

export function populateFooterBlocks(): void {
    footerBlocks.value = [
        {
            name: "Footer",
            identifier: "footer",
            component: Footer,
            id: randomBlockIdProvider(),
        },
    ];
}

export function populateAllFooterBlocks(): void {
    allFooterBlocks.value = [
        {
            name: "Footer",
            identifier: "footer",
            component: Footer,
            id: randomBlockIdProvider(),
        },
    ];
}
