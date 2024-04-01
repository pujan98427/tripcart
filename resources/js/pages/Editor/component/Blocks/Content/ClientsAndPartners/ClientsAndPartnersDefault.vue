<script lang="ts" setup></script>
<template>
    <div class="m-[var(--section-spacing)] relative">
        <div class=" container-1320 mx-auto">
            <h2 class=" text-center  relative before:content-[''] before:absolute before:top-4 before:left-0 before:w-full before:h-[1px] before:bg-base-30 before:-z-[1]"> <span class="bg-[rgb(var(--white-color))] inline-block px-6">Associated with:</span> </h2>
           
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5 md:gap-[22px] mt-8 ">
                
                    <div v-for="i in 6" class=" "  :key="i">
                        <figure class="">
                            <img src="https://img.freepik.com/free-vector/gradient-quill-pen-logo-template_23-2149840303.jpg?w=826&t=st=1709111687~exp=1709112287~hmac=bfe21b2c660b684897e34eba5cbe9d97ae93b01db5ea5866b844c08ed1a33eac"
                                class="rounded-full max-w-[202px] max-h-[280px] w-full h-full" alt="" srcset="">
                        </figure>
                    </div>
               
        
            </div>
          
        </div>
    </div>
</template>
