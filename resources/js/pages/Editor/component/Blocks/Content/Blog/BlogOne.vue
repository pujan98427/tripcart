<script lang="ts" setup></script>
<template>
    <div class="m-[var(--section-spacing)] relative">
    <h2 class=" text-center text-6xl ">Travelling With Our Thoughts</h2>
    <p class="mt-2 md:mt-4 text-center lg:text-xl font-medium text-[rgb(var(--base-color-60))]">Recent Articles</p>
    <div class="container-1320 mx-auto grid md:grid-cols-2  gap-5 md:gap-8 lg:gap-14 mt-8 md:mt-14">
       <div class="">
            <div class=" " >
                <figure class="relative">
                    <img src="https://img.freepik.com/free-photo/beautiful-young-woman-smiling-outdoors_23-2149130659.jpg?t=st=1709106835~exp=1709110435~hmac=46fd4c35f6bb6aeb471c7a3db76de501b2530f16a0bb0ff44106812eccc12842&w=1380"
                        class="rounded-2xl" alt="" srcset="">
                        <div class="absolute top-6 left-6">
                            <span class=" inline-flex items-center gap-2           ">
                                <a href="" class="rounded-[30px] px-4 inline-block bg-[rgba(var(--white-color),0.8)] text-[rgb(var(--text-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Lifestyle</a>
                                <a href="" class="rounded-[30px] px-4 inline-block bg-[rgba(var(--white-color),0.8)] text-[rgb(var(--text-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Hiking</a>
                            </span>

                        </div>
                </figure>
                <div class=" pt-6  px-6 ">
                    <h2 class="text-3xl  "><a href="" class="hover:text-[rgb(var(--primary-color-100))]">Maximizing Your Wanderlust: How We Enhances Exploration</a></h2>
                    <div class=" inline-flex items-center gap-6 mt-4">
                        <span class="inline-flex items-center gap-2">
                            <span>
                                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.6654 16.0664C14.6654 14.9034 14.6654 14.3219 14.5218 13.8488C14.1987 12.7834 13.365 11.9498 12.2997 11.6266C11.8265 11.4831 11.245 11.4831 10.082 11.4831H5.91537C4.7524 11.4831 4.17091 11.4831 3.69775 11.6266C2.63241 11.9498 1.79873 12.7834 1.47556 13.8488C1.33203 14.3219 1.33203 14.9034 1.33203 16.0664M11.7487 4.81641C11.7487 6.88747 10.0698 8.56641 7.9987 8.56641C5.92763 8.56641 4.2487 6.88747 4.2487 4.81641C4.2487 2.74534 5.92763 1.06641 7.9987 1.06641C10.0698 1.06641 11.7487 2.74534 11.7487 4.81641Z" stroke="#2A85FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    

                            </span> Apr 18, 2024
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span>
                                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.6654 16.0664C14.6654 14.9034 14.6654 14.3219 14.5218 13.8488C14.1987 12.7834 13.365 11.9498 12.2997 11.6266C11.8265 11.4831 11.245 11.4831 10.082 11.4831H5.91537C4.7524 11.4831 4.17091 11.4831 3.69775 11.6266C2.63241 11.9498 1.79873 12.7834 1.47556 13.8488C1.33203 14.3219 1.33203 14.9034 1.33203 16.0664M11.7487 4.81641C11.7487 6.88747 10.0698 8.56641 7.9987 8.56641C5.92763 8.56641 4.2487 6.88747 4.2487 4.81641C4.2487 2.74534 5.92763 1.06641 7.9987 1.06641C10.0698 1.06641 11.7487 2.74534 11.7487 4.81641Z" stroke="#2A85FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    

                            </span> Travel_Engine
                        </span>
                    </div>
                    <p class="mt-2 text-lg">
                        Learn how features like destination insights, local recommendations, and interactive maps empower travelers to make the most out of every journey.
                    </p>
                </div>
            </div>
       </div>
       <div class="space-y-8" >
            <div class="flex items-center " v-for="i in 4" :key="i">
                <figure class="max-w-[202px]">
                    <img src="https://img.freepik.com/free-photo/beautiful-young-woman-smiling-outdoors_23-2149130659.jpg?t=st=1709106835~exp=1709110435~hmac=46fd4c35f6bb6aeb471c7a3db76de501b2530f16a0bb0ff44106812eccc12842&w=1380"
                        class="rounded-2xl" alt="" srcset="">
                </figure>
                <div class="px-6    ">
                    <div class=" inline-flex items-center gap-6">
                       
                        <span class="inline-flex items-center gap-2           ">
                            <a href="" class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Lifestyle</a>
                            <a href="" class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Hiking</a>
                        </span>
                    </div>
                    <h2 class="text-xl mt-3 "><a href="" class="hover:text-[rgb(var(--primary-color-100))]">Maximizing Your Wanderlust: How We Enhances Exploration</a></h2>
                    
                </div>
            </div>
       </div>
        
    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a href="" class=" inline-block group relative w-full overflow-hidden  rounded-lg border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))]  font-medium transition-all  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]  py-3.5 px-6 ">View All Articles</a>
    </div>
</div>
</template>
