@extends('layouts.master')
@section('title')
    Home
@endsection
@section('content')
    @livewire('header', ['navigations' => $navigations])
    <div class="">
        <div class="bg-cover bg-center bg-no-repeat"
            style="background-image: linear-gradient(90deg, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0) 69.03%), url('https://img.freepik.com/free-photo/tourist-sitting-phu-sub-lek-viewpoint-sunset-lopburi-thailand_335224-1390.jpg?w=1380&t=st=1709020375~exp=1709020975~hmac=bf7b593c9bbaa78661ce78fd41d849fe1706417572529b6d8f1e590ee6753a62')">
            <div class="container-1320 mx-auto">
                <div class="max-w-[634px] pt-[170px] pb-[276px]">
                    <h2 class="text-[4rem] font-bold   text-white leading-[1.18]">Let’s Explore Next Great Adventure!</h2>
                    <p class="mt-6 text-white">Explore and book a great experience.</p>
                    <a href=""
                        class="inline-block px-10 py-3.5 bg-white  mt-8 rounded-lg font-semibold hover:bg-primary-100 hover:text-white">
                        Explore Now
                    </a>
                </div>
            </div>

        </div>
        <div class="-mt-[46px] px-4">
            <div class="shadow-15 bg-white max-w-[1098px] mx-auto md:flex md:items-center p-4 rounded-2xl">
                <div
                    class="flex items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-base-30">
                    <span class="mr-2">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M2.84422 8.95373C2.3481 8.7608 2.10004 8.66433 2.02761 8.52533C1.96483 8.40483 1.96475 8.26129 2.02739 8.14071C2.09965 8.00163 2.34759 7.90486 2.84349 7.71134L16.9166 2.21939C17.3643 2.0447 17.5881 1.95736 17.7311 2.00514C17.8553 2.04663 17.9528 2.1441 17.9943 2.26831C18.0421 2.41133 17.9547 2.63516 17.78 3.08281L12.2881 17.1559C12.0946 17.6518 11.9978 17.8998 11.8587 17.972C11.7381 18.0347 11.5946 18.0346 11.4741 17.9718C11.3351 17.8994 11.2386 17.6513 11.0457 17.1552L8.85559 11.5235C8.81643 11.4228 8.79685 11.3725 8.7666 11.3301C8.7398 11.2925 8.70693 11.2596 8.66935 11.2328C8.62695 11.2026 8.5766 11.183 8.47589 11.1438L2.84422 8.95373Z"
                                stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <select name="" id="" class="w-full openInput">
                        <option>Destinations</option>
                        <option>Nepal</option>
                        <option>Illam</option>
                        <option>Kathmandu</option>
                    </select>
                </div>
                <div
                    class="flex items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-base-30">
                    <span class="mr-2">
                        <svg width="13" height="19" viewBox="0 0 13 19" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M6.08398 11.5L4.72982 17.5C4.68815 17.6944 4.58732 17.8542 4.42732 17.9792C4.26732 18.1042 4.08343 18.1667 3.87565 18.1667C3.59787 18.1667 3.37565 18.0625 3.20898 17.8542C3.04232 17.6458 2.98676 17.4097 3.04232 17.1458L5.39648 5.20833C5.47982 4.80555 5.66732 4.50333 5.95898 4.30167C6.25065 4.1 6.55621 3.99944 6.87565 4C7.1951 4 7.49037 4.06944 7.76148 4.20833C8.03259 4.34722 8.25121 4.55556 8.41732 4.83333L9.25065 6.16667C9.50065 6.56944 9.82371 6.93389 10.2198 7.26C10.6159 7.58611 11.0707 7.82583 11.584 7.97917V7.125C11.584 6.94444 11.6431 6.79528 11.7615 6.6775C11.8798 6.55972 12.029 6.50056 12.209 6.5C12.3895 6.5 12.539 6.55917 12.6573 6.6775C12.7757 6.79583 12.8345 6.945 12.834 7.125V17.5417C12.834 17.7222 12.7748 17.8717 12.6565 17.99C12.5381 18.1083 12.389 18.1672 12.209 18.1667C12.0284 18.1667 11.8793 18.1075 11.7615 17.9892C11.6437 17.8708 11.5845 17.7217 11.584 17.5417V9.70833C10.9173 9.55556 10.2993 9.3125 9.72982 8.97917C9.16037 8.64583 8.66732 8.23611 8.25065 7.75L7.75065 10.25L9.25065 11.6667C9.33398 11.75 9.39648 11.8439 9.43815 11.9483C9.47982 12.0528 9.50065 12.1603 9.50065 12.2708V17.3333C9.50065 17.5694 9.42065 17.7675 9.26065 17.9275C9.10065 18.0875 8.90287 18.1672 8.66732 18.1667C8.43121 18.1667 8.23343 18.0867 8.07398 17.9267C7.91454 17.7667 7.83454 17.5689 7.83398 17.3333V13.1667L6.08398 11.5ZM2.37565 9.79167L1.41732 9.60417C1.1951 9.5625 1.02148 9.44778 0.896484 9.26C0.771484 9.07222 0.729818 8.86055 0.771484 8.625L1.39648 5.35417C1.47982 4.88194 1.72982 4.52444 2.14648 4.28167C2.56315 4.03889 3.01454 3.96583 3.50065 4.0625C3.73676 4.10417 3.91398 4.21889 4.03232 4.40667C4.15065 4.59444 4.18871 4.80611 4.14648 5.04167L3.35482 9.125C3.31315 9.36111 3.19871 9.54167 3.01148 9.66667C2.82426 9.79167 2.61232 9.83333 2.37565 9.79167ZM8.25065 3.58333C7.79232 3.58333 7.40009 3.42028 7.07398 3.09417C6.74787 2.76806 6.58454 2.37556 6.58398 1.91667C6.58398 1.45833 6.74732 1.06611 7.07398 0.74C7.40065 0.413889 7.79287 0.250556 8.25065 0.25C8.70898 0.25 9.10148 0.413333 9.42815 0.74C9.75482 1.06667 9.91787 1.45889 9.91732 1.91667C9.91732 2.375 9.75426 2.7675 9.42815 3.09417C9.10204 3.42083 8.70954 3.58389 8.25065 3.58333Z"
                                fill="#7D89AF" />
                        </svg>

                    </span>
                    <select name="" id="" class="w-full openInput">
                        <option>Activities</option>
                        <option>Hiking</option>
                        <option>Skiing</option>
                        <option>Ride</option>
                    </select>
                </div>
                <div
                    class="flex items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-base-30">
                    <span class="mr-2">
                        <svg width="20" height="16" viewBox="0 0 20 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M4.99935 7.16683V10.5002M14.9993 5.50016V8.83349M14.166 1.3335C16.2066 1.3335 17.3103 1.6458 17.8594 1.88803C17.9326 1.92029 17.9691 1.93642 18.0747 2.03714C18.1379 2.09751 18.2534 2.27466 18.2831 2.3569C18.3327 2.49411 18.3327 2.56911 18.3327 2.71911V11.6761C18.3327 12.4334 18.3327 12.8121 18.2191 13.0067C18.1036 13.2047 17.9922 13.2967 17.776 13.3728C17.5634 13.4476 17.1343 13.3652 16.2762 13.2003C15.6755 13.0849 14.9631 13.0002 14.166 13.0002C11.666 13.0002 9.16601 14.6668 5.83268 14.6668C3.79209 14.6668 2.6884 14.3545 2.13925 14.1123C2.06612 14.08 2.02955 14.0639 1.92402 13.9632C1.86075 13.9028 1.74528 13.7257 1.71557 13.6434C1.66602 13.5062 1.66602 13.4312 1.66602 13.2812L1.66602 4.32421C1.66602 3.5669 1.66602 3.18825 1.77958 2.99362C1.8951 2.79563 2.00651 2.70359 2.22273 2.62751C2.4353 2.55271 2.86438 2.63515 3.72254 2.80004C4.3232 2.91545 5.03558 3.00016 5.83268 3.00016C8.33268 3.00016 10.8327 1.3335 14.166 1.3335ZM12.0827 8.00016C12.0827 9.15075 11.1499 10.0835 9.99935 10.0835C8.84875 10.0835 7.91601 9.15075 7.91601 8.00016C7.91601 6.84957 8.84875 5.91683 9.99935 5.91683C11.1499 5.91683 12.0827 6.84957 12.0827 8.00016Z"
                                stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </span>
                    <select name="" id="" class="w-full openInput">
                        <option>Budget</option>
                        <option>Hiking</option>
                        <option>Skiing</option>
                        <option>Ride</option>
                    </select>
                </div>
                <div class="flex items-center flex-1 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3">
                    <span class="mr-2">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17.5 8.33317H2.5M13.3333 1.6665V4.99984M6.66667 1.6665V4.99984M7.5 13.3332L9.16667 14.9998L12.9167 11.2498M6.5 18.3332H13.5C14.9001 18.3332 15.6002 18.3332 16.135 18.0607C16.6054 17.821 16.9878 17.4385 17.2275 16.9681C17.5 16.4334 17.5 15.7333 17.5 14.3332V7.33317C17.5 5.93304 17.5 5.23297 17.2275 4.69819C16.9878 4.22779 16.6054 3.84534 16.135 3.60565C15.6002 3.33317 14.9001 3.33317 13.5 3.33317H6.5C5.09987 3.33317 4.3998 3.33317 3.86502 3.60565C3.39462 3.84534 3.01217 4.22779 2.77248 4.69819C2.5 5.23297 2.5 5.93304 2.5 7.33317V14.3332C2.5 15.7333 2.5 16.4334 2.77248 16.9681C3.01217 17.4385 3.39462 17.821 3.86502 18.0607C4.3998 18.3332 5.09987 18.3332 6.5 18.3332Z"
                                stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <select name="" id="" class="w-full openInput">
                        <option>Duration</option>
                        <option>Hiking</option>
                        <option>Skiing</option>
                        <option>Ride</option>
                    </select>
                </div>
                <div class="flex items-center basis-[57px]">
                    <x-button class=" flex justify-center items-center p-[17px] w-full md:w-auto"><svg width="20"
                            height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19 19L13.0001 13M15 8C15 11.866 11.866 15 8 15C4.13401 15 1 11.866 1 8C1 4.13401 4.13401 1 8 1C11.866 1 15 4.13401 15 8Z"
                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </x-button>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-10 md:mt-24 ">
        <div class="container-1320 mx-auto grid md:grid-cols-3 gap-10 md:gap-20 ">
            @for ($i = 0; $i < 3; $i++)
                <div class="text-center ">
                    <span class="inline-block">
                        <svg width="70" height="70" viewBox="0 0 70 70" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect width="70" height="70" rx="16" fill="#F2F2FF" />
                            <path
                                d="M28.1337 41.8666L23.8671 39.5332L25.2671 38.1332L28.6004 38.5999L33.8004 33.3999L23.4004 27.7332L25.2671 25.8666L38.0004 29.1332L43.2337 23.9666C43.6115 23.5888 44.0839 23.3999 44.6511 23.3999C45.2182 23.3999 45.6902 23.5888 46.0671 23.9666C46.4448 24.3443 46.6337 24.8168 46.6337 25.3839C46.6337 25.951 46.4448 26.423 46.0671 26.7999L40.8671 31.9999L44.1337 44.7332L42.2671 46.5999L36.6004 36.1999L31.4004 41.3999L31.8671 44.7332L30.4671 46.1332L28.1337 41.8666Z"
                                fill="#878CFF" />
                        </svg>
                    </span>
                    <h2 class="text-3xl mt-4 md:mt-8">Best Price Guarantee</h2>
                    <p class="mt-2">Discover diverse destinations tailored to your interests through our user-friendly
                        platform.
                    </p>
                </div>
            @endfor
        </div>

    </div>
    <div class="mt-10 md:mt-24 ">
        <h2 class=" text-center text-6xl ">Most Popular Packages</h2>
        <p class="mt-4 text-center text-base-60">Find and book a great experience.</p>
        <div class="container-1320 mx-auto grid md:grid-cols-3 gap-10 md:gap-20 mt-8 md:mt-16">
            @for ($i = 0; $i < 3; $i++)
                <div class=" ">
                    <figure>
                        <img src="https://img.freepik.com/free-photo/two-female-tourists-hold-map-find-places_1150-5742.jpg?w=1380&t=st=1709031740~exp=1709032340~hmac=ec686ea3c7b4a639e2f84dbf5fc195b29341899ee66c6341f3ab7d4ebec5c8d0"
                            class="rounded-t-2xl" alt="" srcset="">
                    </figure>
                    <div class="text-base-80 inline-flex items-center mt-4">
                        <a href="" class="hover:text-primary-100">Solukhumbu</a>,
                        <a href="" class="hover:text-primary-100">Nepal</a>
                    </div>
                    <h2 class="text-3xl mt-2 ">Everest Base Camp Trek Without Lukla Flight</h2>
                    <div class="">
                        <ul>
                            <li>
                                <span><svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_2255_765)">
                                            <path
                                                d="M10.0013 5.00008V10.0001L13.3346 11.6667M18.3346 10.0001C18.3346 14.6025 14.6037 18.3334 10.0013 18.3334C5.39893 18.3334 1.66797 14.6025 1.66797 10.0001C1.66797 5.39771 5.39893 1.66675 10.0013 1.66675C14.6037 1.66675 18.3346 5.39771 18.3346 10.0001Z"
                                                stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_2255_765">
                                                <rect width="20" height="20" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span> 5 Days
                            </li>
                        </ul>
                    </div>
                </div>
            @endfor
        </div>

    </div>

    <h3>This will be your subdomain : <b>{{ $domain }}</b></h3>
@endsection
