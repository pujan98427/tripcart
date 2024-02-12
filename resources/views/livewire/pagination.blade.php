<div>
    <div class="  text-sm text-base-100 flex justify-between items-center flex-wrap gap-4">
        <a 
            class="bg-base-20 rounded-lg cursor-pointer font-semibold flex-nowrap inline-flex items-center justify-center text-base-100 hover:bg-primary-500 shadow-1 px-3.5 py-2 hover:bg-primary-100 hover:text-white ">
            <span class="inline-block mr-3 ">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.6668 6.00001H1.3335M1.3335 6.00001L6.00016 10.6667M1.3335 6.00001L6.00016 1.33334"
                        stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
            <span class=""> Previous </span>
        </a>
        
        <div class="space-x-2 flex justify-center items-center ">
            <!-- for current page : text-white bg-primary-100  -->
            <a v-if="pagination.meta.current_page - 3 > 0"
                class="text-base-90 rounded-lg cursor-pointer font-medium  w-10 h-10 flex justify-center items-center  hover:text-primary-100 text-white bg-primary-100  hover:shadow-1">
                1
            </a>
            <a v-if="pagination.meta.current_page - 3 > 0"
                class="text-base-100 rounded-lg cursor-pointer font-medium  w-10 h-10 flex justify-center items-center flex-nowrap hover:text-white hover:bg-primary-100 hover:shadow-1"
                href="javascript:void(0);">
                ...
            </a>

            <a v-if="pagination.meta.current_page - 2 > 0"
                class="text-base-100 rounded-lg font-medium cursor-pointer  w-10 h-10 flex justify-center items-center hover:text-white hover:bg-primary-100  hover:shadow-1">
                3
            </a>
         
       
            <a 
                class="text-base-100 rounded-lg font-medium cursor-pointer  w-10 h-10 flex justify-center items-center hover:text-white hover:bg-primary-100 hover:shadow-1">
               4
            </a>
          
          
           
        </div>

        <a 
            class="bg-base-20 shadow-1 font-semibold cursor-pointer rounded-lg px-3.5 py-2 inline-flex flex-nowrap items-center text-base-100 hover:bg-primary-100 hover:text-white ">
            <span class="">Next</span>

            <span class="inline-block ml-3">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.3335 6.00001H10.6668M10.6668 6.00001L6.00016 1.33334M10.6668 6.00001L6.00016 10.6667"
                        stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
        </a>
       
    </div>
</div>