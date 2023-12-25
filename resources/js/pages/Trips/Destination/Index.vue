<script setup lang="ts">
import { onMounted, ref } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import Modal from "@/components/Modal.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
const toast = createToaster();
const destinations = ref<Array<any>>([]);


    // const newDestinationModal = ref(false);
onMounted(() => {
    fetchDestinations();
});

const fetchDestinations = (): void => {
    axios
        .get("/api/v1/trip/destinations")
        .then((response: AxiosResponse) => {
            destinations.value = response.data.data.destinations;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
            console.log(error);
        });
};

const deleteDestination = (slug: string): void => {
    axios
        .delete(`/api/v1/trip/destinations/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success("Destination deleted successfully");
            fetchDestinations();
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};
</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div>
                        <h1>Destinations</h1>
                        <div class="py-8">
                            <router-link :to="{ name: 'create-destination' }">Add Destination</router-link>
                            <div
                            class="text-left bg-white mt-8 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                        >
                       
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-gray-25">
                                        <th
                                            class="px-6 py-3 border-b rounded-t-2xl  border-gray-200 text-base-70  text-left font-normal text-xs"
                                        >
                                            <span class="mr-3 inline-block">
                                                <input
                                                    class="hidden select-all-checkbox"
                                                    type="checkbox"
                                                />
                                                <label
                                                    for="selectSubmissionBulk"
                                                    class="align-middle inline-block rounded-md border border-dark w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>

                                            <span class="align-middle"
                                                >Destinations</span
                                            >
                                        </th>
                                        <th
                                            class="px-6 py-3 rounded-t-2xl border-b max-w-[461px] text-left border-gray-200 text-base-70 font-normal text-xs "
                                        >
                                            Description
                                        </th>
                                     
                                        <th
                                            class="px-6 py-3 border-b rounded-t-2xl border-gray-200 text-base-70 font-normal text-xs text-center"
                                        
                                            >
                                            Trip
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b rounded-t-2xl border-gray-200 text-base-70 font-normal text-xs"
                                        >
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template v-for="(destination, index) in destinations" :key="index">
                                        <tr
                                            class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                        >
                                            <td
                                                class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle"
                                            >
                                                <span
                                                    class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                                >
                                                    <input
                                                        class="hidden simple-checkbox"
                                                        type="checkbox"
                                                    />
                                                    <label
                                                    
                                                        class="align-middle inline-block rounded-md border border-dark w-5 h-5 cursor-pointer"
                                                    ></label>
                                                </span>
                                                <span
                                                    class="align-middle pl-8 inline-block mr-3"
                                                >
                                                    <!-- <img
                                                        :src="
                                                            submission.client.avatar
                                                        "
                                                        :alt="
                                                            submission.client_name
                                                        "
                                                        class="w-10 h-10 rounded-full"
                                                        v-if="submission.client"
                                                    /> -->
                                                    <PlaceholderSvg  class="w-10 h-10 rounded-lg" /> 
                                                    
                                                </span>

                                                <span
                                                    class="align-middle inline-block overflow-hidden"
                                                >
                                                    <span class="line-clamp-1">
                                                        {{ destination.name }}
                                                    </span>
                                                </span>
                                            </td>

                                            <td
                                                class="px-6 py-4 text-sm max-w-[461px]  overflow-hidden text-overflow-ellipsis"
                                            
                                            >
                                                <span class="line-clamp-2" 
                                                    > 
                                                    Nepal is an independent country in Southern Asia, between the Tibet autonomous region of China  Nepal is an independent country in Southern Asia, between the Tibet autonomous region of China and Indi...
                                                </span>
                                                
                                            </td>

                                            <td class="px-6 py-4 text-sm text-center  tablet-md:min-w-[200px]">
                                                -
                                            </td>
                                       
                                            <td
                                                class="px-6 py-4 whitespace-nowrap"
                                            >
                                                <span class="space-x-6">
                                                        <router-link class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                    :to="{ name: 'update-destination', params: { slug: destination.slug } }">
                                                        <EditSvg />
                                                        <span
                                                            class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                            ></span>
                                                            Edit
                                                        </span>
                                                    </router-link>

                                                    <span
                                                        class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                         @click="deleteDestination(destination.slug)"
                                                    >
                                                        <DeleteSvg />
                                                        <span
                                                            class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                            ></span>
                                                            Delete
                                                        </span>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>
                                        <template
                                            v-if="destination.child_destinations && destination.child_destinations.length">
                                            <tr
                                            class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                            v-for="(child, childIndex) in destination.child_destinations"
                                                :key="childIndex"
                                        >
                                            <td
                                                class="px-6 py-4 whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle"
                                            >
                                                <span
                                                    class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                                >
                                                    <input
                                                        class="hidden simple-checkbox"
                                                        type="checkbox"
                                                    />
                                                    <label
                                                    
                                                        class="align-middle inline-block rounded-md border border-dark w-5 h-5 cursor-pointer"
                                                    ></label>
                                                </span>
                                                <span
                                                    class="align-middle pl-8 inline-block mr-3"
                                                >
                                                    <!-- <img
                                                        :src="
                                                            submission.client.avatar
                                                        "
                                                        :alt="
                                                            submission.client_name
                                                        "
                                                        class="w-10 h-10 rounded-full"
                                                        v-if="submission.client"
                                                    /> -->
                                                    <PlaceholderSvg  class="w-10 h-10 rounded-lg" /> 
                                                    
                                                </span>

                                                <span
                                                    class="align-middle inline-block overflow-hidden"
                                                >
                                                    <span class="line-clamp-1">
                                                        <!-- {{ destination.name }} -->
                                                        —  {{ child.name }}
                                                    </span>
                                                </span>
                                            </td>

                                            <td
                                                class="px-6 py-4 text-sm hoverElement relative"
                                            
                                            >
                                                
                                                <span class="line-clamp-2" 
                                                    > 
                                                    Nepal is an independent country in Southern Asia, between the Tibet autonomous region of China and Indi...
                                                </span>
                                                
                                            </td>

                                          
                                            <td
                                                class="px-6 py-4 text-sm  text-center  tablet-md:min-w-[200px]"
                                            >
                                            date
                                            </td>
                                            <td
                                                class="px-6 py-4 whitespace-nowrap"
                                            >
                                                <span class="space-x-6">
                                                    <span
                                                        class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                    
                                                    >
                                                       
                                                        <router-link
                                                        :to="{ name: 'update-destination', params: { slug: child.slug } }">
                                                        <EditSvg />
                                                    </router-link>
                                                        <span
                                                            class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                            ></span>
                                                            Edit
                                                        </span>
                                                    </span>

                                                    <span
                                                        class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                        @click="deleteDestination(child.slug)"
                                                    >
                                                        <DeleteSvg />
                                                        <span
                                                            class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                            ></span>
                                                            Delete
                                                        </span>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>
                                            </template>
                                    </template>
                                
                                </tbody>
                            </table>
                        </div>
                        </div>

                        <table class="w-full rounded text-sm text-left text-gray-500 border border-dark">
                                <thead class="w-full">
                                    <tr class="text-xs text-gray-700 uppercase bg-gray-50">
                                        <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Name
                                        </th>
                                        <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">
                                            Parent
                                        </th>
                                        <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Edit
                                        </th>
                                        <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">
                                            Delete
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template v-for="(destination, index) in destinations" :key="index">
                                        <!-- Parent Destination -->
                                        <tr class="odd:bg-base-150 border-b border-gray-200 odd:rounded-lg last:border-b-0">
                                            <td class="px-6 py-3 text-center">{{ destination.name }}</td>
                                            <td class="px-6 py-3 text-center">-</td>
                                            <td class="px-6 py-3 text-center">
                                                <router-link
                                                    :to="{ name: 'update-destination', params: { slug: destination.slug } }">
                                                    Edit
                                                </router-link>
                                             
                                            </td>
                                            <td class="px-6 py-3 text-center">
                                                <button @click="deleteDestination(destination.slug)">Delete</button>
                                            </td>
                                        </tr>

                                        <!-- Child Destinations -->
                                        <template
                                            v-if="destination.child_destinations && destination.child_destinations.length">
                                            <tr v-for="(child, childIndex) in destination.child_destinations"
                                                :key="childIndex">
                                                <td class="px-6 py-3 text-center">pp{{ child.name }}</td>
                                                <td class="px-6 py-3 text-center">qq{{ destination.name }}</td>
                                                <td class="px-6 py-4 text-center">
                                                    <router-link
                                                        :to="{ name: 'update-destination', params: { slug: child.slug } }">
                                                        Edit
                                                    </router-link>
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    <button @click="deleteDestination(child.slug)">Delete</button>
                                                </td>
                                            </tr>
                                        </template>
                                    </template>
                                </tbody>
                            </table>
                    </div>
                </div>
                <!-- <Modal v-if="newDestinationModal" title="Add New Destinations" @closeModal="closeModal">
                    <div class="mt-4 border-t border-base-20"></div>
                    <div class="space-y-4 mt-8">
                        
                        <div class="flex flex-col  tablet-md:flex-row gap-4">
                            <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                <label for="email_address" class="text-sm font-semibold text-base-500"> Name</label>
                                <span class="inline-block text-base-50">
                                    <HelpToolSvg />
                                </span>
                            </div>
                            <div class=" flex-1">
                                <Input type="url" placeholder="Enter Destination Name" class="w-full" />

                            </div>
                        </div>
                        
                        <div class="flex flex-col  tablet-md:flex-row gap-4">
                            <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                <label for="email_address" class="text-sm font-semibold text-base-500"> Slug</label>
                                <span class="inline-block text-base-50">
                                    <HelpToolSvg />
                                </span>
                            </div>
                            <div class=" flex-1">
                                <Input type="url" placeholder="Enter Destination Name" class="w-full" />

                            </div>
                        </div>
                        
                        <div class="flex flex-col items-start  tablet-md:flex-row gap-4">
                            <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                <label for="email_address" class="text-sm font-semibold text-base-500"> Add Image</label>
                                <span class="inline-block text-base-50">
                                    <HelpToolSvg />
                                </span>
                            </div>
                            <div class=" flex-1">
                                <input class="hidden" type="file" name="gallery-upload" ref="imageElement"
                                    id="gallery-upload" multiple accept="image/*" @change="handleImageUpload" />
                                <label for="gallery-upload">
                                    <div class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full">
                                        <span class="inline-block text-center text-primary-100">
                                            <UploadSvg />
                                        </span>
                                        <p class="text-sm mt-3">
                                            <span class="font-semibold text-primary-100">Click to upload</span>
                                            or drag and drop
                                        </p>
                                        <p class="text-xs mt-1">PNG, JPG, Max upload size 2MB.</p>
                                    </div>
                                </label>

                            </div>
                        </div>

                        <Button classes="py-[7px] px-6 inline-flex mt-8">
                            Add
                        </Button>
                    </div>


                </Modal> -->
            </section>
        </main>
    </Layout>
</template>


