<script setup lang="ts">

</script>

<template>
    <div class="m-10">
        <div class="flex gap-4">
            <router-link :to="{name:'agency-info'}">Website Setup</router-link>
            <router-link :to="{name:'website-info'}">Website Information</router-link>
            <router-link :to="{name:'agency-address'}">Business Address</router-link>
        </div>
        <div>
            <router-view/>
        </div>
    </div>
</template>
