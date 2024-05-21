<script setup>

</script>

<template>
    <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
        <div class="ml-auto mr-auto">
            <form class="text-left shadow-3 bg-white p-8 rounded-2xl">

                <div class="flex flex-col md:flex-row  border-gray-200 mb-4">
                    <div class="w-64 font-semibold h-6 mx-2 mt-3 text-gray-800">Profile Picture</div>
                    <div class="flex-1 flex flex-col md:flex-row">
                        <div class="w-full flex-1 mx-2">
                            <div class="my-2 p-1 bg-white flex rounded">
                                <img class="w-20 h-20 rounded-full" src="/images/avatar.png" alt="Rounded avatar">
                                <button class="rounded-lg border shadow-1 cursor-pointer hover:bg-transparent py-[7px] px-8 mt-8 ml-4 border-primary-100 hover:text-primary-100">Change Avatar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row  border-gray-200 mb-4">
                    <div class="w-64 font-semibold h-6 mx-2 mt-3 text-gray-800">Username</div>
                    <div class="flex-1 flex flex-col md:flex-row">
                        <div class="w-full flex-1 mx-2">
                            <div class="my-2 p-1 bg-white flex border border-gray-200 rounded">
                                <input placeholder="First Name" class="p-1 px-2 appearance-none outline-none w-full text-gray-800 "> </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row border-gray-200 mb-4">
                    <div class="w-64 font-semibold h-6 mx-2 mt-3 text-gray-800">Full Name</div>
                    <div class="flex-1 flex flex-col md:flex-row">
                        <div class="w-full flex-1 mx-2">
                            <div class="my-2 p-1 bg-white flex border border-gray-200 rounded">
                                <input placeholder="First Name" class="p-1 px-2 appearance-none outline-none w-full text-gray-800 "> </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row  border-gray-200 mb-4">
                    <div class="w-64 font-semibold h-6 mx-2 mt-3 text-gray-800">Email</div>
                    <div class="flex-1 flex flex-col md:flex-row">
                        <div class="w-full flex-1 mx-2">
                            <div class="my-2 p-1 bg-white flex border border-gray-200 rounded">
                                <input placeholder="First Name" class="p-1 px-2 appearance-none outline-none w-full text-gray-800 "> </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row  border-gray-200 mb-4">
                    <div class="w-64 font-bold h-6 mx-2 text-gray-800">Bio</div>
                    <div class="flex-1 flex flex-col md:flex-row">
                        <div class="w-full flex-1 mx-2">
                            <div class="my-2 p-1 bg-white flex border border-gray-200 rounded">
                                <textarea name="" id="" cols="30" rows="7"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="rounded-lg border shadow-1 inline-block align-middle cursor-pointer text-white hover:bg-transparent py-[7px] px-8 mt-8 border-primary-100 bg-primary-100 hover:text-primary-100">
                    Update
                </button>
            </form>
        </div>
    </section>
</template>

<style scoped>

</style>
