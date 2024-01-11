<script setup>
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import Header from '@/components/Header.vue';
import Button from '@/components/Button.vue';
import Input from '@/components/Input.vue';
import { useRouter } from 'vue-router';

const router = useRouter();
function NavigateTo() {
    router.push({
        name: 'integration-detail',
    });
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <h1 class="text-3xl">Integration Detail</h1>
                    <div class="border-t border-base-20 mt-6 mb-8"></div>
                    <div class="space-y-6">
                        <!--    field -->
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[248px] inline-flex items-center gap-1.5">
                                <label for="enable_breadcrumb" class="text-sm font-semibold text-base-500">
                                    Title</label>
    
                            </div>
                            <div class="flex-1">
                                <Input type="text" placeholder="Title" class="w-full  w-full flex-1 " />
                            </div>
                        </div>
                        <!--    field -->
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[248px] inline-flex items-center gap-1.5">
                                <label for="enable_breadcrumb" class="text-sm font-semibold text-base-500">
                                    Private key</label>
    
                            </div>
                            <div class="flex-1 ">
                                <div class="flex">
                                    <Input type="text" placeholder="Title" class=" rounded-tr-[0] rounded-br-[0] flex-1 " />
                                    <Button type="button" class="py-[6px] px-6 rounded-tl-[0] rounded-bl-[0]">
                                        Verify
                                    </Button>
                                </div>
                                <span class="text-xs font-medium inline-block mt-1.5 xl:max-w-[90%]">
                                    <a class="text-primary-100" href="https://docs.coachpodium.com/article/zapier/" target="_blank"
                                        rel="noopener noreferrer nofollow">
                                        <span
                                            class="text-primary-500 cursor-pointer font-semibold hover:text-primary-500 underline-offset-4 hover:underline-offset-[6px] underline">
                                            Click here
                                        </span> </a >for step-by-step instructions to connect {this} with
                                    Travel Engine</span>
                            </div>
                        </div>
                        <!--    field -->
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[248px] inline-flex items-center gap-1.5">
                                <label for="enable_breadcrumb" class="text-sm font-semibold text-base-500">
                                    Public key</label>
    
                            </div>
                            <div class="flex-1 ">
                                <div class="flex">
                                    <Input type="text" placeholder="Title" class=" rounded-tr-[0] rounded-br-[0] flex-1 " />
                                    <Button type="button" class="py-[6px] px-6 rounded-tl-[0] rounded-bl-[0]">
                                        Verify
                                    </Button>
                                </div>
                                <span class="text-xs font-medium inline-block mt-1.5 xl:max-w-[90%]">
                                    <a class="text-primary-100" href="https://docs.coachpodium.com/article/zapier/" target="_blank"
                                        rel="noopener noreferrer nofollow">
                                        <span
                                            class="text-primary-500 cursor-pointer font-semibold hover:text-primary-500 underline-offset-4 hover:underline-offset-[6px] underline">
                                            Click here
                                        </span> </a >for step-by-step instructions to connect {this} with
                                    Travel Engine</span>
                            </div>
                        </div>
                        <div class="border-t border-base-20 "></div>

                        <Button type="submit" classes="py-[7px] px-6 ">
                            Save
                        </Button>

                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
