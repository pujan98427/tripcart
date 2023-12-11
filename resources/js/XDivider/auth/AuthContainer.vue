<script setup></script>

<template>
    <div class="coach-site container-gradient">
        <div class="flex justify-center h-screen py-[118px]">
            <div class="max-w-[540px] w-full">
                <slot></slot>
            </div>
        </div>
    </div>
</template>

<style scoped>
.container-gradient {
    background-image: linear-gradient(180deg, #f3fafa 50%, #fff 50%);
}
</style>