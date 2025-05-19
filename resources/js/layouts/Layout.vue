<script setup>
const navItems = [
    {
        href: "https://docs.tripcart.com/",
        label: "Documentation",
        icon: `<svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M11.6663 1.89127V5.33339C11.6663 5.8001 11.6663 6.03346 11.7572 6.21172C11.8371 6.36852 11.9645 6.496 12.1213 6.5759C12.2996 6.66672 12.533 6.66672 12.9997 6.66672H16.4418M13.333 10.8333H6.66634M13.333 14.1667H6.66634M8.33301 7.5H6.66634M11.6663 1.66666H7.33301C5.93288 1.66666 5.23281 1.66666 4.69803 1.93915C4.22763 2.17883 3.84517 2.56128 3.60549 3.03169C3.33301 3.56647 3.33301 4.26653 3.33301 5.66666V14.3333C3.33301 15.7335 3.33301 16.4335 3.60549 16.9683C3.84517 17.4387 4.22763 17.8212 4.69803 18.0608C5.23281 18.3333 5.93288 18.3333 7.33301 18.3333H12.6663C14.0665 18.3333 14.7665 18.3333 15.3013 18.0608C15.7717 17.8212 16.1542 17.4387 16.3939 16.9683C16.6663 16.4335 16.6663 15.7335 16.6663 14.3333V6.66666L11.6663 1.66666Z"
                            stroke="currentcolor" stroke-width="1.39" stroke-linecap="round" stroke-linejoin="round"/></svg>`,
    },
    {
        href: "https://www.youtube.com/@getTripcart",
        label: "Video Tutorial",
        icon: `<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.0003 18.3333C14.6027 18.3333 18.3337 14.6024 18.3337 10C18.3337 5.39763 14.6027 1.66667 10.0003 1.66667C5.39795 1.66667 1.66699 5.39763 1.66699 10C1.66699 14.6024 5.39795 18.3333 10.0003 18.3333Z" stroke="currentcolor" stroke-width="1.39" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7.91699 7.47112C7.91699 7.07338 7.91699 6.87451 8.00011 6.76349C8.07254 6.66673 8.18342 6.6062 8.30397 6.59759C8.44231 6.58771 8.6096 6.69525 8.94416 6.91033L12.878 9.43922C13.1683 9.62585 13.3135 9.71917 13.3636 9.83783C13.4074 9.94151 13.4074 10.0585 13.3636 10.1622C13.3135 10.2808 13.1683 10.3742 12.878 10.5608L8.94416 13.0897C8.6096 13.3048 8.44231 13.4123 8.30397 13.4024C8.18342 13.3938 8.07254 13.3333 8.00011 13.2365C7.91699 13.1255 7.91699 12.9266 7.91699 12.5289V7.47112Z" stroke="currentcolor" stroke-width="1.39" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>`,
    },
    {
        href: "https://tripcart.com/roadmap/",
        label: "Roadmap",
        icon: ` <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.66667 1.5L12.3333 16.5M1.5 13.1667L9 9M5.5 16.5H12.5C13.9001 16.5 14.6002 16.5 15.135 16.2275C15.6054 15.9878 15.9878 15.6054 16.2275 15.135C16.5 14.6002 16.5 13.9001 16.5 12.5V5.5C16.5 4.09987 16.5 3.3998 16.2275 2.86502C15.9878 2.39462 15.6054 2.01217 15.135 1.77248C14.6002 1.5 13.9001 1.5 12.5 1.5H5.5C4.09987 1.5 3.3998 1.5 2.86502 1.77248C2.39462 2.01217 2.01217 2.39462 1.77248 2.86502C1.5 3.3998 1.5 4.09987 1.5 5.5V12.5C1.5 13.9001 1.5 14.6002 1.77248 15.135C2.01217 15.6054 2.39462 15.9878 2.86502 16.2275C3.3998 16.5 4.09987 16.5 5.5 16.5Z" stroke="currentcolor" stroke-width="1.39" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>`,
    },
    {
        href: "https://www.facebook.com/groups/tripcart",
        label: "Join Community",
        icon: ` <svg width="10" height="20" viewBox="0 0 10 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.22319 11.1342L9.72721 7.84993H6.57587V5.71867C6.57587 4.82017 7.01608 3.94434 8.42747 3.94434H9.86012V1.14815C9.86012 1.14815 8.56003 0.92627 7.317 0.92627C4.72178 0.92627 3.02543 2.49928 3.02543 5.34687V7.84993H0.140625V11.1342H3.02543V19.0737H6.57587V11.1342H9.22319Z" fill="currentcolor"/>
                    </svg>`,
    },
];
</script>

<template>
    <div class="bg-white min-h-full">
        <slot></slot>
    </div>
    <div class="fixed right-0 top-0 bottom-0 z-[999]">
        <div class="bg-[#EFF1F5] pt-20 pb-2 px-1  h-full">
            <template v-for="item in navItems" :key="item.href">
                <a
                    :href="item.href"
                    target="_blank"
            class="text-xs laptop-md:text-[13px] flex flex-col gap-2 items-center font-semibold transition-all text-base-60 hover:bg-white hover:text-base-100 rounded-full py-4 laptop-md:py-6 px-0.5 laptop-md:px-2.5 shadow-none hover:shadow-[-2px_0px_3px_0px_#00000014]"
        >
            <span class="max-laptop-md:w-4 inline-flex" v-html="item.icon"></span>
            <span class="[writing-mode:vertical-rl] rotate-[360deg]">
                {{ item.label }}
                    </span>
                </a>
            </template>
        </div>
    </div>
</template>
