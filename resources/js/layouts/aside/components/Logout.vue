<script setup>
</script>

<template>
	<li
		class="d-menu-list-item px-4 py-4 cursor-pointer font-semibold text-sm text-base-20 hyphen bg-white fixed bottom-0 min-w-[280px] w-[280px] before:content-[''] before:border-t before:border-base-20 before:absolute before:top-0 before:left-4 before:w-[calc(100%_-_32px)]"
	>
		<span
			class="highlight invisible absolute transition-all duration-300 ease-in-out top-4 left-0 bg-primary-100 rounded-r-lg h-10 w-0 bg"
		></span>
		<div
			class="d-menu-list-content transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:bg-primary-100"
		>
			<div>
				<span class="inline-block align-middle mr-3.5">
					<svg
						width="18"
						height="18"
						viewBox="0 0 18 18"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M12.3333 13.1667L16.5 9M16.5 9L12.3333 4.83333M16.5 9H6.5M6.5 1.5H5.5C4.09987 1.5 3.3998 1.5 2.86502 1.77248C2.39462 2.01217 2.01217 2.39462 1.77248 2.86502C1.5 3.3998 1.5 4.09987 1.5 5.5V12.5C1.5 13.9001 1.5 14.6002 1.77248 15.135C2.01217 15.6054 2.39462 15.9878 2.86502 16.2275C3.3998 16.5 4.09987 16.5 5.5 16.5H6.5"
							stroke="currentcolor"
							stroke-width="1.66667"
							stroke-linecap="round"
							stroke-linejoin="round"
						/>
					</svg>
				</span>
				<span class="align-middle">Log out </span>
			</div>
		</div>
	</li>
</template>