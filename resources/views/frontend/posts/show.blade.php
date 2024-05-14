@extends('layouts.master')
@section('title')
Posts
@endsection
<style>
    :root {
        --section-spacing: 40px 0 0 0;
    }

    @media screen and (min-width: 767px) {
        :root {
            --section-spacing: 96px 0 0 0;
        }
    }
    

</style>
@section('content')
<div class="shadow-11">
    @livewire('header', ['navigations' => $navigations])
</div>

<div class=" ">
    <div class="container-1320 mx-auto pt-6">
        @if ($breadcrumb_settings['enabled'])
        <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
        @endif

    </div>
    <div class=" w-[min(calc(100%_-_32px),_873px)]  mx-auto pt-8  md:pt-20  text-center">
        <span class="inline-flex items-center justify-center gap-2 mb-2           ">
            <a href=""
                class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Lifestyle</a>
            <a href=""
                class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Hiking</a>
        </span>
        <h1 class="text-6xl  ">Maximizing Your Wanderlust: How We Enhances Exploration</h1>
        <div
            class="mt-4 inline-flex items-center gap-3 text-[rgba(var(--base-color-80),1)] [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[rgba(var(--base-color-40),1)] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:align-middle [&>*:not(:first-child)]:before:inline-block  [&>*:not(:first-child)]:before:mr-2">
            <span>
                Written by: Amit Acharya
            </span>
            <span>
                Updated on April 18, 2024
            </span>

        </div>
        </span>
    </div>
    <figure class="container-1320 mx-auto mt-10 md:mt-24">
        <img src="https://img.freepik.com/free-photo/three-woman-tourists-friends-travel-around-khao-sok-national-park-vacation-thailand-sailing-asian-boat-lake-sunny-day-with-amazing-view_343596-1252.jpg?t=st=1715579290~exp=1715582890~hmac=a0054a19eec3356bb0e333d9077743d50b4ec34734963fe4ab52f6b4ba4ff752&w=1380"
            class="rounded-[32px]" alt="" srcset="">
    </figure>

</div>
<div class="w-[min(calc(100%_-_32px),_873px)]  mx-auto mt-8  md:mt-14 editor-content space-y-4  ">
    <h2>Introduction -H2</h2>
    <p>Embarking on a journey ignites the soul, awakening our senses to the beauty and wonder of the world. At Travel
        SaaS, we understand the insatiable urge to explore, to seek out new experiences, and to immerse ourselves in
        diverse cultures. In this blog post, we delve into how our platform goes above and beyond to enhance your
        exploration, catering to your wanderlust in ways that exceed expectations.</p>
    <h3>Curated Travel Experiences -H3</h3>
    <p>One of the hallmarks of a truly unforgettable adventure is experiencing destinations through a unique lens. We
        pride ourselves on curating travel experiences that transcend the ordinary, offering a handpicked selection of
        destinations and activities that promise to captivate and inspire. </p>
        <h1>Heading One</h1>
        <h2>Heading two</h2>
        <h3>Heading three</h3>
        <h4>Heading four</h4>
        <h5>Heading five</h5>
        <h6>Heading six</h6>
    <ul>
        <li>Trek to the world-famous Everest Base Camp</li>
        <li>Enjoy the amazing view of the Himalayas from Kala Patthar
            <ol>
                <li>Trek to the world-famous Everest Base Camp</li>
                <li>Enjoy the amazing view of the Himalayas from Kala Patthar</li>
                <li>Travel through the Sherpa villages of Namche, Khumjung, Khunde, and Dingboche</li>
                <li>Visit Tengboche the biggest and oldest monastery n the region.</li>
            </ol>
        </li>
        <li>Travel through the Sherpa villages of Namche, Khumjung, Khunde, and Dingboche</li>
        <li>Visit Tengboche the biggest and oldest monastery n the region.</li>
    </ul>
    <ol>
        <li>Trek to the world-famous Everest Base Camp</li>
        <li>Enjoy the amazing view of the Himalayas from Kala Patthar</li>
        <li>Travel through the Sherpa villages of Namche, Khumjung, Khunde, and Dingboche</li>
        <li>Visit Tengboche the biggest and oldest monastery n the region.</li>
    </ol>

    
</div>

@endsection