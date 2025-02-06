<div class="text-center bg-white mt-8 py-16 px-8 rounded-2xl">
    <span
        class="inline-block p-2.5 rounded-full text-primary-100 bg-primary-20 shadow-[0_0_8px_8px_#F3FAFA] pulse-primary"

    >
        <svg
            width="38"
            height="38"
            viewBox="0 0 38 38"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >
        <path
            d="M19 12.3333V19M19 25.6667H19.0167M35.6667 19C35.6667 28.2048 28.2048 35.6667 19 35.6667C9.7953 35.6667 2.33337 28.2048 2.33337 19C2.33337 9.79527 9.7953 2.33334 19 2.33334C28.2048 2.33334 35.6667 9.79527 35.6667 19Z"
            stroke="currentcolor"
            stroke-width="3"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
      </svg>
    </span>

    <div class="max-w-[500px] mx-auto">
        @if ($title)
            <h3 class="text-2xl mt-7 leading-[1.5]">
                {{ $title }}
            </h3>
        @endif

        @if ($description)
            <p class="mt-4 max-w-[625px] mx-auto">
                {{ $description }}
            </p>
        @endif
    </div>
</div>
