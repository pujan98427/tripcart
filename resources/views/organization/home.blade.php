@extends('layouts.master', ['class' => 'home'])
<style>
    @keyframes scroll {
        to{
            translate:calc(-4 * 15rem)
        }
    }

    .animate{
        animation:scroll 10s linear infinite;
    }
    .animate:hover {
        animation-play-state: paused; /* Stop the animation on hover */
        transform: translatex(10px); /* Move the element up slightly */
        transition: transform 0.3s ease; /* Smooth transition duration and easing */
    }
    .animationRight{
        animation:scroll 10s reverse infinite;
    }
    .animationRight:hover {
        animation-play-state: paused; /* Stop the animation on hover */
        transform: translatex(-10px); /* Move the element up slightly */
        transition: transform 0.3s ease; /* Smooth transition duration and easing */
    }
    
</style>

@section('title')
    Home
@endsection

@section('content')
    @livewire('header', ['navigations' => $navigations])
    <div class="">
        <div class="bg-cover bg-center bg-no-repeat"
            style="background-image: linear-gradient(90deg, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0) 69.03%), url('https://img.freepik.com/free-photo/tourist-sitting-phu-sub-lek-viewpoint-sunset-lopburi-thailand_335224-1390.jpg?w=1380&t=st=1709020375~exp=1709020975~hmac=bf7b593c9bbaa78661ce78fd41d849fe1706417572529b6d8f1e590ee6753a62')">
            <div class="container-1320 mx-auto">
                <div class="max-w-[634px] py-[100px] md:pt-[170px] md:pb-[276px]">
                    <h2 class="text-6xl md:text-[4rem]  font-bold   text-[rgb(var(--white-color))] md:leading-[1.18]">Let’s Explore Next Great Adventure!</h2>
                    <p class="mt-6 text-[rgb(var(--white-color))]">Explore and book a great experience.</p>
                    <a href=""
                        class="inline-block px-10 py-3.5 bg-[rgb(var(--white-color))]  mt-8 rounded-lg font-semibold hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]" aria-label="link">
                        Explore Now
                    </a>
                </div>
            </div>

        </div>
        <div class="-mt-[46px] px-4">
            <div class="shadow-15 bg-[rgb(var(--white-color))] max-w-[1098px] mx-auto md:flex md:items-center p-4 rounded-2xl">
                <div
                    class="flex items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-[rgb(var(--base-color-30))]">
                    <span class="">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M2.84422 8.95373C2.3481 8.7608 2.10004 8.66433 2.02761 8.52533C1.96483 8.40483 1.96475 8.26129 2.02739 8.14071C2.09965 8.00163 2.34759 7.90486 2.84349 7.71134L16.9166 2.21939C17.3643 2.0447 17.5881 1.95736 17.7311 2.00514C17.8553 2.04663 17.9528 2.1441 17.9943 2.26831C18.0421 2.41133 17.9547 2.63516 17.78 3.08281L12.2881 17.1559C12.0946 17.6518 11.9978 17.8998 11.8587 17.972C11.7381 18.0347 11.5946 18.0346 11.4741 17.9718C11.3351 17.8994 11.2386 17.6513 11.0457 17.1552L8.85559 11.5235C8.81643 11.4228 8.79685 11.3725 8.7666 11.3301C8.7398 11.2925 8.70693 11.2596 8.66935 11.2328C8.62695 11.2026 8.5766 11.183 8.47589 11.1438L2.84422 8.95373Z"
                                stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <select name="" id="" class="w-full sass-ui openInput pl-2">
                        <option>Destinations</option>
                        <option>Nepal</option>
                        <option>Illam</option>
                        <option>Kathmandu</option>
                    </select>
                </div>
                <div
                    class="flex items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-[rgb(var(--base-color-30))]">
                    <span class="">
                        <svg width="13" height="19" viewBox="0 0 13 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M6.08398 11.5L4.72982 17.5C4.68815 17.6944 4.58732 17.8542 4.42732 17.9792C4.26732 18.1042 4.08343 18.1667 3.87565 18.1667C3.59787 18.1667 3.37565 18.0625 3.20898 17.8542C3.04232 17.6458 2.98676 17.4097 3.04232 17.1458L5.39648 5.20833C5.47982 4.80555 5.66732 4.50333 5.95898 4.30167C6.25065 4.1 6.55621 3.99944 6.87565 4C7.1951 4 7.49037 4.06944 7.76148 4.20833C8.03259 4.34722 8.25121 4.55556 8.41732 4.83333L9.25065 6.16667C9.50065 6.56944 9.82371 6.93389 10.2198 7.26C10.6159 7.58611 11.0707 7.82583 11.584 7.97917V7.125C11.584 6.94444 11.6431 6.79528 11.7615 6.6775C11.8798 6.55972 12.029 6.50056 12.209 6.5C12.3895 6.5 12.539 6.55917 12.6573 6.6775C12.7757 6.79583 12.8345 6.945 12.834 7.125V17.5417C12.834 17.7222 12.7748 17.8717 12.6565 17.99C12.5381 18.1083 12.389 18.1672 12.209 18.1667C12.0284 18.1667 11.8793 18.1075 11.7615 17.9892C11.6437 17.8708 11.5845 17.7217 11.584 17.5417V9.70833C10.9173 9.55556 10.2993 9.3125 9.72982 8.97917C9.16037 8.64583 8.66732 8.23611 8.25065 7.75L7.75065 10.25L9.25065 11.6667C9.33398 11.75 9.39648 11.8439 9.43815 11.9483C9.47982 12.0528 9.50065 12.1603 9.50065 12.2708V17.3333C9.50065 17.5694 9.42065 17.7675 9.26065 17.9275C9.10065 18.0875 8.90287 18.1672 8.66732 18.1667C8.43121 18.1667 8.23343 18.0867 8.07398 17.9267C7.91454 17.7667 7.83454 17.5689 7.83398 17.3333V13.1667L6.08398 11.5ZM2.37565 9.79167L1.41732 9.60417C1.1951 9.5625 1.02148 9.44778 0.896484 9.26C0.771484 9.07222 0.729818 8.86055 0.771484 8.625L1.39648 5.35417C1.47982 4.88194 1.72982 4.52444 2.14648 4.28167C2.56315 4.03889 3.01454 3.96583 3.50065 4.0625C3.73676 4.10417 3.91398 4.21889 4.03232 4.40667C4.15065 4.59444 4.18871 4.80611 4.14648 5.04167L3.35482 9.125C3.31315 9.36111 3.19871 9.54167 3.01148 9.66667C2.82426 9.79167 2.61232 9.83333 2.37565 9.79167ZM8.25065 3.58333C7.79232 3.58333 7.40009 3.42028 7.07398 3.09417C6.74787 2.76806 6.58454 2.37556 6.58398 1.91667C6.58398 1.45833 6.74732 1.06611 7.07398 0.74C7.40065 0.413889 7.79287 0.250556 8.25065 0.25C8.70898 0.25 9.10148 0.413333 9.42815 0.74C9.75482 1.06667 9.91787 1.45889 9.91732 1.91667C9.91732 2.375 9.75426 2.7675 9.42815 3.09417C9.10204 3.42083 8.70954 3.58389 8.25065 3.58333Z"
                                fill="#7D89AF" />
                        </svg>

                    </span>
                    <select name="" id="" class="w-full sass-ui openInput pl-2">
                        <option>Activities</option>
                        <option>Hiking</option>
                        <option>Skiing</option>
                        <option>Ride</option>
                    </select>
                </div>
                <div
                    class="flex items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-[rgb(var(--base-color-30))]">
                    <span class="">
                        <svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M4.99935 7.16683V10.5002M14.9993 5.50016V8.83349M14.166 1.3335C16.2066 1.3335 17.3103 1.6458 17.8594 1.88803C17.9326 1.92029 17.9691 1.93642 18.0747 2.03714C18.1379 2.09751 18.2534 2.27466 18.2831 2.3569C18.3327 2.49411 18.3327 2.56911 18.3327 2.71911V11.6761C18.3327 12.4334 18.3327 12.8121 18.2191 13.0067C18.1036 13.2047 17.9922 13.2967 17.776 13.3728C17.5634 13.4476 17.1343 13.3652 16.2762 13.2003C15.6755 13.0849 14.9631 13.0002 14.166 13.0002C11.666 13.0002 9.16601 14.6668 5.83268 14.6668C3.79209 14.6668 2.6884 14.3545 2.13925 14.1123C2.06612 14.08 2.02955 14.0639 1.92402 13.9632C1.86075 13.9028 1.74528 13.7257 1.71557 13.6434C1.66602 13.5062 1.66602 13.4312 1.66602 13.2812L1.66602 4.32421C1.66602 3.5669 1.66602 3.18825 1.77958 2.99362C1.8951 2.79563 2.00651 2.70359 2.22273 2.62751C2.4353 2.55271 2.86438 2.63515 3.72254 2.80004C4.3232 2.91545 5.03558 3.00016 5.83268 3.00016C8.33268 3.00016 10.8327 1.3335 14.166 1.3335ZM12.0827 8.00016C12.0827 9.15075 11.1499 10.0835 9.99935 10.0835C8.84875 10.0835 7.91601 9.15075 7.91601 8.00016C7.91601 6.84957 8.84875 5.91683 9.99935 5.91683C11.1499 5.91683 12.0827 6.84957 12.0827 8.00016Z"
                                stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </span>
                    <select name="" id="" class="w-full sass-ui openInput pl-2">
                        <option>Budget</option>
                        <option>Hiking</option>
                        <option>Skiing</option>
                        <option>Ride</option>
                    </select>
                </div>
                <div class="flex items-center flex-1 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3">
                    <span class="">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17.5 8.33317H2.5M13.3333 1.6665V4.99984M6.66667 1.6665V4.99984M7.5 13.3332L9.16667 14.9998L12.9167 11.2498M6.5 18.3332H13.5C14.9001 18.3332 15.6002 18.3332 16.135 18.0607C16.6054 17.821 16.9878 17.4385 17.2275 16.9681C17.5 16.4334 17.5 15.7333 17.5 14.3332V7.33317C17.5 5.93304 17.5 5.23297 17.2275 4.69819C16.9878 4.22779 16.6054 3.84534 16.135 3.60565C15.6002 3.33317 14.9001 3.33317 13.5 3.33317H6.5C5.09987 3.33317 4.3998 3.33317 3.86502 3.60565C3.39462 3.84534 3.01217 4.22779 2.77248 4.69819C2.5 5.23297 2.5 5.93304 2.5 7.33317V14.3332C2.5 15.7333 2.5 16.4334 2.77248 16.9681C3.01217 17.4385 3.39462 17.821 3.86502 18.0607C4.3998 18.3332 5.09987 18.3332 6.5 18.3332Z"
                                stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <select name="" id="" class="w-full sass-ui outline-none border-0 openInput pl-2">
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
        @for ($i=0; $i < 3; $i++) <div class="text-center ">
            <span class="inline-block">
                <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="70" height="70" rx="16" fill="#F2F2FF" />
                    <path
                        d="M28.1337 41.8666L23.8671 39.5332L25.2671 38.1332L28.6004 38.5999L33.8004 33.3999L23.4004 27.7332L25.2671 25.8666L38.0004 29.1332L43.2337 23.9666C43.6115 23.5888 44.0839 23.3999 44.6511 23.3999C45.2182 23.3999 45.6902 23.5888 46.0671 23.9666C46.4448 24.3443 46.6337 24.8168 46.6337 25.3839C46.6337 25.951 46.4448 26.423 46.0671 26.7999L40.8671 31.9999L44.1337 44.7332L42.2671 46.5999L36.6004 36.1999L31.4004 41.3999L31.8671 44.7332L30.4671 46.1332L28.1337 41.8666Z"
                        fill="#878CFF" />
                </svg>
            </span>
            <h2 class="text-tc_2xl mt-4 md:mt-8">Best Price Guarantee</h2>
            <p class="mt-2">Discover diverse destinations tailored to your interests through our user-friendly platform.
            </p>
    </div>
    @endfor
</div>

</div>
<div class="mt-10 md:mt-24 ">
    <h2 class=" text-center text-6xl ">Most Popular Packages</h2>
    <p class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium text-[rgb(var(--base-color-60))]">Find and book a great experience.</p>
    <div class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14">
        @for ($i=0; $i < 6; $i++)
            <div class=" ">
                <figure>
                    <img src="https://img.freepik.com/free-photo/two-female-tourists-hold-map-find-places_1150-5742.jpg?w=1380&t=st=1709031740~exp=1709032340~hmac=ec686ea3c7b4a639e2f84dbf5fc195b29341899ee66c6341f3ab7d4ebec5c8d0"
                        class="rounded-t-2xl" alt="" srcset="">
                </figure>
                <div class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl">
                    <div class="  inline-flex items-center">
                        <a href="" class="hover:text-[rgb(var(--primary-color-100))]" aria-label="link">Solukhumbu</a>,
                        <a href="" class="hover:text-[rgb(var(--primary-color-100))]" aria-label="link">Nepal</a>
                    </div>
                    <h2 class="text-tc_2xl mt-2 "><a href="" class="hover:text-[rgb(var(--primary-color-100))]" aria-label="link">Everest Base Camp Trek Without Lukla Flight</a></h2>
                    <div class="mt-6">
                        <ul
                            class="flex items-center gap-4 flex-wrap [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[#DADADA] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:mr-4">
                            <li class="inline-flex items-center flex-nowrap">
                                <span class="inline-flex items-center gap-2">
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
                                </span>
                            </li>
                            <li class="inline-flex items-center flex-nowrap">
                                <span class="inline-flex items-center gap-2">
                                    <span>
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M13.3346 2.8898C14.5694 3.50343 15.418 4.77762 15.418 6.25C15.418 7.72238 14.5694 8.99657 13.3346 9.6102M15.0013 13.972C16.2608 14.5419 17.3951 15.4708 18.3346 16.6667M1.66797 16.6667C3.29004 14.6021 5.49228 13.3333 7.91797 13.3333C10.3437 13.3333 12.5459 14.6021 14.168 16.6667M11.668 6.25C11.668 8.32107 9.98904 10 7.91797 10C5.8469 10 4.16797 8.32107 4.16797 6.25C4.16797 4.17893 5.8469 2.5 7.91797 2.5C9.98904 2.5 11.668 4.17893 11.668 6.25Z"
                                                stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>

                                    </span> 5 People</span>
                            </li>
                            <li class="inline-flex items-center flex-nowrap">
                                <span class="inline-flex items-center gap-2">
                                    <span>
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M18.3346 10.0001C18.3346 14.6025 14.6037 18.3334 10.0013 18.3334C5.39893 18.3334 1.66797 14.6025 1.66797 10.0001M18.3346 10.0001C18.3346 5.39771 14.6037 1.66675 10.0013 1.66675M18.3346 10.0001H16.2513M1.66797 10.0001C1.66797 5.39771 5.39893 1.66675 10.0013 1.66675M1.66797 10.0001H3.7513M10.0013 1.66675V3.75008M15.9 4.16675L11.2512 8.75008M15.9 15.8988L15.7301 15.7289C15.1536 15.1523 14.8653 14.8641 14.5289 14.658C14.2307 14.4752 13.9055 14.3405 13.5654 14.2589C13.1818 14.1668 12.7741 14.1668 11.9588 14.1668L8.04377 14.1668C7.22847 14.1668 6.82082 14.1668 6.43719 14.2589C6.09707 14.3405 5.77193 14.4752 5.47369 14.658C5.1373 14.8641 4.84905 15.1524 4.27255 15.7289L4.10266 15.8988M4.10266 4.16675L5.5497 5.61379M11.668 10.0001C11.668 10.9206 10.9218 11.6667 10.0013 11.6667C9.08083 11.6667 8.33464 10.9206 8.33464 10.0001C8.33464 9.07961 9.08083 8.33341 10.0013 8.33341C10.9218 8.33341 11.668 9.07961 11.668 10.0001Z"
                                                stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>


                                    </span>Medium
                                </span>
                            </li>
                        </ul>
                    </div>
                    <div class="border-t border-[rgb(var(--base-color-30))] my-6"></div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="inline-flex items-start gap-2">
                            <del class="text-alert-red">$499</del>
                            <strong class="text-tc_4xl">$339</strong>
                        </span>
                        <a href=""
                            aria-label="link"
                            class="group relative  overflow-hidden  rounded-lg border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))]  font-medium transition-all  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] px-6 py-3.5">View
                            Details</a>
                    </div>
                </div>
            </div>
        @endfor

    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a href=""
            aria-label="link"
            class=" inline-block group rounded-lg w-full text-[rgb(var(--white-color))]    font-medium transition-all  bg-gradient-custom   py-3.5 px-6 ">View
            All Packages</a>
    </div>
</div>
<div class=" mt-10 md:mt-24">
    <div class="container-1320 mx-auto flex items-center flex-col md:flex-row  gap-10 md:gap-24">
        <figure class="md:basis-[572px]">
            <img class="md:max-h-[672px] w-full h-full object-cover rounded-3xl"
                src="https://img.freepik.com/free-photo/full-shot-people-jumping_23-2149153254.jpg?t=st=1709097673~exp=1709101273~hmac=4ff12c5c63e4221d94b54ff8cec40144c862ba8c179f6310418dc97a3b88fd0b&w=740"
                alt="about us image">
        </figure>
        <div class="flex-1">
            <h2 class="text-6xl ">Unleashing the Power of Your Wanderlust </h2>
            <div class="space-y-6 mt-6    ">
                <p class="">Welcome to Travel Engine, where every journey is an exploration of passion, discovery, and
                    the boundless beauty our world has to offer. Established with the vision of simplifying travel, we
                    are not just a travel agency; we are your ultimate partner in crafting unforgettable experiences.
                </p>
                <p class="">Welcome to Travel Engine, where every journey is an exploration of passion, discovery, and
                    the boundless beauty our world has to offer. Established with the vision of simplifying travel, we
                    are not just a travel agency; we are your ultimate partner in crafting unforgettable experiences.
                </p>
            </div>
            <a href=""
                aria-label="link"
                class=" inline-block group rounded-lg  mt-10 text-[rgb(var(--white-color))]    font-medium transition-all  bg-gradient-custom   py-3.5 px-6 ">More
                About Us</a>

        </div>
    </div>

</div>
<div class="mt-10 md:mt-24 ">
    <h2 class=" text-center text-6xl ">Next Travel Destinations</h2>
    <p class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium text-[rgb(var(--base-color-60))]">Popular Destinations</p>
    <div class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14">
        @for ($i=0; $i < 3; $i++)
            
            <div class="relative group overflow-hidden">
                <figure class="w-full h-full min-h-[426px]">
                    <img class="rounded-lg w-full object-cover h-full" srcset="https://img.freepik.com/free-photo/light-view-nature-blue-health_1203-4895.jpg?t=st=1709098857~exp=1709102457~hmac=36c7f2e83f44dbf89f16efbfe0f58182a1684655e413d424a562312260c0a381&w=1380 428w" sizes="(max-width: 767px) 428px,
                        427px" src="https://img.freepik.com/free-photo/light-view-nature-blue-health_1203-4895.jpg?t=st=1709098857~exp=1709102457~hmac=36c7f2e83f44dbf89f16efbfe0f58182a1684655e413d424a562312260c0a381&w=1380" alt="" />
                    
                </figure>
                <div class="absolute bottom-0 text-center left-0 right-0  ">
                    <div class="pb-8 rounded-b-lg  pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]">
                        <div class=" group-hover:translate-y-0 translate-y-[64px] duration-300 transition-all ease-in-out">
                            <h3 class="text-tc_xl text-[rgb(var(--white-color))]"><a href="" class="hover:text-[rgb(var(--primary-color-100))]" aria-label="link">Nepal</a> </h3>
                            
                            <p class=" text-[rgb(var(--white-color))] mt-2  ">
                                1,238 tours
                            </p>
                          
                        </div>
                        <div
                            class="relative mt-4  translate-y-[97px]  opacity-0 group-hover:opacity-100 group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out">
                            <a href="" aria-label="link" class="inline-block rounded-lg py-[7px] px-6  group  text-[rgb(var(--white-color))]    font-medium transition-all   bg-gradient-custom">Explore All Tours</a>
                        </div>
                    </div>
                </div>
            </div>
        @endfor

    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a href=""
            class=" inline-block group relative w-full overflow-hidden  rounded-lg border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))]  font-medium transition-all  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]  py-3.5 px-6 " aria-label="link">View All Destinations</a>
    </div>
</div>

<div class="mt-10 md:mt-24 bg-primary-10 mx-5 rounded-[32px] py-6 md:py-24">
    <h2 class=" text-center text-6xl ">Our Tour Packages</h2>
    <p class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium text-[rgb(var(--base-color-60))]">Keep calm and travel</p>
    <div class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14">
        @for ($i=0; $i < 6; $i++)
            <div class="bg-[rgb(var(--white-color))] shadow-[0px_0px_0px_0px)_rgba(0,_0,_0,_0)] hover:shadow-16 rounded-2xl transition-all ease-in-out">
                <figure>
                    <img src="https://img.freepik.com/free-photo/maldives-island_1203-7357.jpg?w=1380&t=st=1709105373~exp=1709105973~hmac=ffbd953a186906afdff0ac2316b9b778ecb72dcbff63f7ad7462bc036ade40e8"
                        class="rounded-t-2xl" alt="" srcset="">
                </figure>
                <div class="px-6 pt-4 pb-8  ">
                    <div class="  inline-flex items-center">
                        <a href="" class="hover:text-[rgb(var(--primary-color-100))]" aria-label="link">Solukhumbu</a>,
                        <a href="" class="hover:text-[rgb(var(--primary-color-100))]" aria-label="link">Nepal</a>
                    </div>
                    <h2 class="text-tc_lg mt-2 "><a href="" class="hover:text-[rgb(var(--primary-color-100))]" aria-label="link">Everest Base Camp Trek Without Lukla Flight</a></h2>
                    <div class="border-t border-[rgb(var(--base-color-20))] my-4"></div>
                    <div class="">
                        <ul
                            class="flex items-center gap-4 flex-wrap justify-between">
                            <li class="inline-flex items-center flex-nowrap">
                                <span class="inline-flex items-center gap-2">
                                    <span>
                                        <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.1654 22.5285C12.1654 24.6762 13.9065 26.4174 16.0543 26.4174H19.6654C21.9666 26.4174 23.832 24.5519 23.832 22.2507C23.832 19.9495 21.9666 18.084 19.6654 18.084H16.332C14.0308 18.084 12.1654 16.2185 12.1654 13.9174C12.1654 11.6162 14.0308 9.75069 16.332 9.75069H19.9431C22.0909 9.75069 23.832 11.4918 23.832 13.6396M17.9987 7.25069V9.75069M17.9987 26.4174V28.9174M34.6654 18.084C34.6654 27.2888 27.2034 34.7507 17.9987 34.7507C8.79395 34.7507 1.33203 27.2888 1.33203 18.084C1.33203 8.87928 8.79395 1.41736 17.9987 1.41736C27.2034 1.41736 34.6654 8.87928 34.6654 18.084Z" stroke="#2A85FF" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            
                                    </span>
                                    <span>
                                        <del class="text-alert-red block">$499</del>
                                        <strong class="text-tc_xl block">$339</strong>
                                    </span>
                                </span>
                                
                            </li>
                            <li class="inline-flex items-center flex-nowrap">
                                <span class="inline-flex items-center gap-2  ">
                                    <span>
                                        <svg width="31" height="35" viewBox="0 0 31 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M30.5 14.2506H0.5M22.1667 0.917297V7.58396M8.83333 0.917297V7.58396M8.5 34.2506H22.5C25.3003 34.2506 26.7004 34.2506 27.77 33.7057C28.7108 33.2263 29.4757 32.4614 29.955 31.5206C30.5 30.451 30.5 29.0509 30.5 26.2506V12.2506C30.5 9.45037 30.5 8.05024 29.955 6.98068C29.4757 6.03987 28.7108 5.27496 27.77 4.7956C26.7004 4.25063 25.3003 4.25063 22.5 4.25063H8.5C5.69974 4.25063 4.29961 4.25063 3.23005 4.7956C2.28924 5.27496 1.52433 6.03987 1.04497 6.98068C0.5 8.05024 0.5 9.45037 0.5 12.2506V26.2506C0.5 29.0509 0.5 30.451 1.04497 31.5206C1.52433 32.4614 2.28924 33.2263 3.23005 33.7057C4.29961 34.2506 5.69974 34.2506 8.5 34.2506Z" stroke="#2A85FF" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span>
                                        <span class="text-[rgb(var(--base-color-50))] text-tc_xxs block">
                                            Duration
                                           
                                        </span>
                                        5 Days
                                    </span>
                                </span>
                            </li>
                            <li class="inline-flex items-center flex-nowrap">
                                <span class="inline-flex items-center gap-2  ">
                                    <span>
                                        <svg width="36" height="35" viewBox="0 0 36 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M34.6654 17.584C34.6654 26.7888 27.2034 34.2507 17.9987 34.2507C8.79395 34.2507 1.33203 26.7888 1.33203 17.584M34.6654 17.584C34.6654 8.37928 27.2034 0.917358 17.9987 0.917358M34.6654 17.584H30.4987M1.33203 17.584C1.33203 8.37928 8.79395 0.917358 17.9987 0.917358M1.33203 17.584H5.4987M17.9987 0.917358V5.08402M29.7961 5.91736L20.4985 15.084M29.7961 29.3814L29.4562 29.0416C28.3032 27.8886 27.7267 27.312 27.0539 26.8998C26.4574 26.5342 25.8071 26.2649 25.1269 26.1016C24.3596 25.9174 23.5443 25.9174 21.9137 25.9174L14.0836 25.9174C12.453 25.9174 11.6377 25.9174 10.8705 26.1016C10.1902 26.2649 9.53995 26.5343 8.94347 26.8998C8.2707 27.3121 7.69419 27.8886 6.54119 29.0416L6.20142 29.3814M6.20142 5.91736L9.0955 8.81144M21.332 17.584C21.332 19.425 19.8396 20.9174 17.9987 20.9174C16.1577 20.9174 14.6654 19.425 14.6654 17.584C14.6654 15.7431 16.1577 14.2507 17.9987 14.2507C19.8396 14.2507 21.332 15.7431 21.332 17.584Z" stroke="#2A85FF" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            
                                    </span>
                                    <span>
                                        <span class="text-[rgb(var(--base-color-50))] text-tc_xxs block">
                                            Grade
                                           
                                        </span>
                                        Easy
                                    </span>
                                </span>
                            </li>
                          
                          
                        </ul>
                    </div>
                 
                
                </div>
            </div>
        @endfor

    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a href=""
        aria-label="link"
        class=" inline-block group relative w-full overflow-hidden  rounded-lg border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))]  font-medium transition-all  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]  py-3.5 px-6 ">View All Packages</a>
    </div>
</div>

<div class="mt-10 md:mt-24 ">
    <div class="container-1320 mx-auto">
        <h2 class=" text-center text-6xl ">Most Popular Activities</h2>
        <p class=" mt-2 md:mt-4 text-center lg:text-tc_lg font-medium text-[rgb(var(--base-color-60))]">Find and book a great experience.</p>
    </div>
    <div class="container-1320 mx-auto grid grid-cols-2 lg:grid-cols-6 gap-5 md:gap-[22px] mt-8 md:mt-14">
        @for ($i=0; $i < 6; $i++)
            <div class=" text-center">
                <figure >
                    <img src="https://img.freepik.com/free-photo/hiker-standing-rock_23-2148106678.jpg?t=st=1709106013~exp=1709109613~hmac=96bd1fb0ce7b22a6d1f434da79b11b1506e1f93fd1bbce65d0546cd806632dc7&w=740"
                        class="rounded-full max-w-[202px] max-h-[280px] mx-auto w-full h-full" alt="" srcset="">
                </figure>
                <div class=" pt-6 ">
                    
                    <h2 class="text-tc_xl  "><a href="" class="hover:text-[rgb(var(--primary-color-100))]" aria-label="link">Adventure 
                    </a></h2>
                    <p class="text-[rgb(var(--base-color-40))]   mt-1">72 tours</p>
                </div>
            </div>
        @endfor

    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a href=""
        aria-label="link"
        class=" inline-block group relative w-full overflow-hidden  rounded-lg border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))]  font-medium transition-all  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]  py-3.5 px-6 ">View All Activities</a>
    </div>
</div>
<div class=" mt-10 md:mt-24 bg-primary-10 mx-5 rounded-[32px] py-6 md:py-14">
    <div class="container-1320 mx-auto flex items-center flex-col-reverse md:flex-row gap-10 md:gap-24">
        
        <div class="flex-1">
            <h2 class="text-6xl ">Embark on Your Next Adventure: Where Every Journey Begins! </h2>
            <div class="space-y-6 mt-6    ">
                <p class="">Start your next adventure with Travel Engine – your ultimate travel companion. Let your wanderlust soar! Start exploring today and let unforgettable experiences await!</p>
                
            </div>
            <a href=""
                aria-label="link"
                class=" inline-block group rounded-lg  mt-8 text-[rgb(var(--white-color))]    font-medium transition-all  bg-gradient-custom   py-3.5 px-6 ">Plan Your Trip</a>
        </div>
        <figure class="md:basis-[561px]">
            <img class="max-h-[450px] w-full h-full object-cover rounded-3xl"
                src="https://img.freepik.com/free-photo/paraglider-tandem-flying-sea-shore-with-blue-water-sky-horison-view-paraglider-blue-lagoon-turkey_158595-6947.jpg?t=st=1709106446~exp=1709110046~hmac=e3c7d343317aeaf99c1e2235513db52e652e138143333312454c8c8fddbd8b02&w=1380"
                alt="">
        </figure>
    </div>

</div>
<div class="mt-10 md:mt-24 ">
    <div class="md:flex md:items-center md:justify-between text-center md:text-left container-1320 mx-auto">
        <div class="">
            <h2 class="  text-6xl ">The Magnificence Gallery</h2>
            <p class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium text-[rgb(var(--base-color-60))]">Photos by the amazing travellers</p>
        </div>
       
            <a href="" aria-label="link" class="hidden md:inline-block group text-center relative  overflow-hidden  rounded-lg border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))]  font-medium transition-all  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]  py-3.5 md:px-20 ">View All Photos</a>
        
    </div>
    
    <div class=" mt-8 md:mt-14 overflow-hidden">
      
            <div class="  grid grid-flow-col auto-cols-[29rem]  gap-4 justify-stretch animate">
                @for ($i=0; $i < 6; $i++)
                <figure>
                    <img src="https://img.freepik.com/free-photo/portrait-beautiful-young-asian-woman-happy-smile-relax-swimming-pool-travel-vacation_74190-8322.jpg?t=st=1709114524~exp=1709118124~hmac=baf7dd3094acdefe6edf210e4154030fa281c3fb07f1cc888db6d9bc318101f6&w=1380"
                        class="rounded-2xl max-h-[230px] h-full max-w-[500px] w-full object-cover" alt="" srcset="">
                </figure>
             
                @endfor 
            </div>
            <div class=" mt-5 grid grid-flow-col auto-cols-[29rem]  gap-4 justify-stretch animationRight">
                @for ($i=0; $i < 6; $i++)
                <figure>
                    <img src="https://img.freepik.com/free-photo/athletic-girl-standing-stairs-tying-shoelaces_23-2148264960.jpg?t=st=1709118206~exp=1709118806~hmac=f66aad66f9c97ed3ad327189800e868f165bf6ff91d01adc7f777e4a81fc0fe1"
                        class="rounded-2xl max-h-[230px] h-full max-w-[500px] w-full object-cover" alt="" srcset="">
                </figure>
             
                @endfor 
            </div>

    </div>
    <div class="block md:hidden text-center mt-6 max-w-[326px] w-full mx-auto">
        <a href="" aria-label="link" class="inline-block group text-center relative w-full  overflow-hidden  rounded-lg border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))]  font-medium transition-all  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]  py-3.5 px-6 ">View All Photos</a>
    </div>
</div>
<div class="mt-10 md:mt-24 ">
    <h2 class=" text-center text-6xl ">Travelling With Our Thoughts</h2>
    <p class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium text-[rgb(var(--base-color-60))]">Recent Articles</p>
    <div class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14">
        @for ($i=0; $i < 6; $i++)
            <div class=" ">
                <figure>
                    <img src="https://img.freepik.com/free-photo/beautiful-young-woman-smiling-outdoors_23-2149130659.jpg?t=st=1709106835~exp=1709110435~hmac=46fd4c35f6bb6aeb471c7a3db76de501b2530f16a0bb0ff44106812eccc12842&w=1380"
                        class="rounded-t-2xl" alt="" srcset="">
                </figure>
                <div class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl">
                    <div class=" inline-flex items-center gap-6">
                        <span class="inline-flex items-center gap-2">
                            <span>
                                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.6654 16.0664C14.6654 14.9034 14.6654 14.3219 14.5218 13.8488C14.1987 12.7834 13.365 11.9498 12.2997 11.6266C11.8265 11.4831 11.245 11.4831 10.082 11.4831H5.91537C4.7524 11.4831 4.17091 11.4831 3.69775 11.6266C2.63241 11.9498 1.79873 12.7834 1.47556 13.8488C1.33203 14.3219 1.33203 14.9034 1.33203 16.0664M11.7487 4.81641C11.7487 6.88747 10.0698 8.56641 7.9987 8.56641C5.92763 8.56641 4.2487 6.88747 4.2487 4.81641C4.2487 2.74534 5.92763 1.06641 7.9987 1.06641C10.0698 1.06641 11.7487 2.74534 11.7487 4.81641Z" stroke="#2A85FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    

                            </span> Travel_Engine
                        </span>
                        <span class="inline-flex items-center gap-2           ">
                            <a href="" aria-label="link" class="rounded-[30px] px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-tc_xs font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Lifestyle</a>
                            <a href="" aria-label="link" class="rounded-[30px] px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-tc_xs font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Hiking</a>
                        </span>
                    </div>
                    <h2 class="text-tc_2xl mt-4 "><a href="" class="hover:text-[rgb(var(--primary-color-100))]" aria-label="link">Maximizing Your Wanderlust: How We Enhances Exploration</a></h2>
                    <p class="mt-2  ">
                        Learn how features like destination insights, local recommendations, and interactive maps empower travelers...
                    </p>
                    <a href="" class="mt-3 inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] hover:text-primary-90 group" aria-label="link">
                        Read more  <span class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1">
                            <svg width="14" height="10" viewBox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641" stroke="#2A85FF" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                
                        </span>
                    </a>
                </div>
            </div>
        @endfor

    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a href="" class=" inline-block group relative w-full overflow-hidden  rounded-lg border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))]  font-medium transition-all  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]  py-3.5 px-6 " aria-label="link">View All Articles</a>
    </div>
</div>
<div class="mt-10 md:mt-24 container-1320 mx-auto">
    <h2 class=" text-center  relative before:content-[''] before:absolute before:top-4 before:left-0 before:w-full before:h-[1px] before:bg-base-30 before:-z-[1]"> <span class="bg-[rgb(var(--white-color))] inline-block px-6">Associated with:</span> </h2>
   
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5 md:gap-[22px] mt-8 ">
        @for ($i=0; $i < 6; $i++)
            <div class=" ">
                <figure class="">
                    <img src="https://img.freepik.com/free-vector/gradient-quill-pen-logo-template_23-2149840303.jpg?w=826&t=st=1709111687~exp=1709112287~hmac=bfe21b2c660b684897e34eba5cbe9d97ae93b01db5ea5866b844c08ed1a33eac"
                        class="rounded-full max-w-[202px] max-h-[280px] w-full h-full" alt="" srcset="">
                </figure>
            </div>
        @endfor

    </div>
  
</div>
<div class="mt-10 md:mt-12 container-1320 mx-auto">
    <h2 class=" text-center  relative before:content-[''] before:absolute before:top-4 before:left-0 before:w-full before:h-[1px] before:bg-base-30 before:-z-[1]"> <span class="bg-[rgb(var(--white-color))] inline-block px-6">Featured in:</span> </h2>
   
    <div class=" grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5 md:gap-[22px] mt-8 ">
        @for ($i=0; $i < 6; $i++)
            <div class=" ">
                <figure class="">
                    <img src="https://img.freepik.com/free-vector/gradient-quill-pen-logo-template_23-2149840303.jpg?w=826&t=st=1709111687~exp=1709112287~hmac=bfe21b2c660b684897e34eba5cbe9d97ae93b01db5ea5866b844c08ed1a33eac"
                        class="rounded-full max-w-[202px] max-h-[280px] w-full h-full" alt="" srcset="">
                </figure>
            </div>
        @endfor

    </div>
  
</div>
<h3>This will be your subdomain : <b>{{ $domain }}</b></h3>
@endsection
