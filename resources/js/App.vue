<script setup></script>

<template>
    <transition name="fade" mode="out-in">
        <router-view />
    </transition>
</template>
<style lang="scss" scoped>
.fade-enter-active,
.face-leave-active {
    transition: opacity 0.5s ease;
}
.fade-enter-from,
.fade-leave-to {
    @apply opacity-0;
}
</style>
