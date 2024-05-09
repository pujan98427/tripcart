<script setup>
import Button from "@/components/Button.vue";
// import RankSvg from "@/components/RankSvg.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import GoBackButtton from "@/pages/Trips/nav/GoBackButton.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
</script>

<template>
    <div
        class="flex items-center justify-between px-8 py-4 sticky top-0 z-[99999] border-b"
    >
        <GoBackButtton />
        <div class="flex items-center justify-end gap-4">
            <router-link to="/" class="text-base-100 hover:text-primary-100">
                <svg
                    width="18"
                    height="17"
                    viewBox="0 0 18 17"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M16.5 6L16.5 1M16.5 1H11.5M16.5 1L9.83333 7.66667M7.33333 2.66667H5.5C4.09987 2.66667 3.3998 2.66667 2.86502 2.93915C2.39462 3.17883 2.01217 3.56129 1.77248 4.03169C1.5 4.56647 1.5 5.26654 1.5 6.66667V12C1.5 13.4001 1.5 14.1002 1.77248 14.635C2.01217 15.1054 2.39462 15.4878 2.86502 15.7275C3.3998 16 4.09987 16 5.5 16H10.8333C12.2335 16 12.9335 16 13.4683 15.7275C13.9387 15.4878 14.3212 15.1054 14.5608 14.635C14.8333 14.1002 14.8333 13.4001 14.8333 12V10.1667"
                        stroke="currentcolor"
                        stroke-width="1.67"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </router-link>
            <button
                class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[6px]"
            >
                <span>
                    <RankSvg />
                </span>
                SEO
            </button>
            <Button classes="py-[11px]  inline-flex   px-6  text-sm">
                Publish
            </Button>
            <ButtonOutlinePrimary
                classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
            >
                Copy this
            </ButtonOutlinePrimary>
            <span class="text-base-50 border-l border-base-30 pl-4">
                <SettingSvg />
            </span>
        </div>
    </div>
</template>
