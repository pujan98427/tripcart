<script setup>
const notificationMethods = [
    { id: 'email', title: 'I’m just starting out' },
    { id: 'sms', title: 'I already have a website' },
];
</script>
<template>
    <div>
        <fieldset class="mt-4">
            <div class="space-y-4">
                <div
                    v-for="notificationMethod in notificationMethods"
                    :key="notificationMethod.id"
                    class="flex items-center"
                >
                    <input
                        :id="notificationMethod.id"
                        name="notification-method"
                        type="radio"
                        :checked="notificationMethod.id === 'email'"
                        class="h-4 w-4 border-gray-300 text-primary-900 focus:ring-primary-900"
                    />
                    <label
                        :for="notificationMethod.id"
                        class="ml-3 block text-sm font-medium leading-6 text-gray-900"
                        >{{ notificationMethod.title }}</label
                    >
                </div>
            </div>
        </fieldset>
    </div>
</template>
