<div class="relative inputField">
    <textarea
        class="peer w-full min-h-[80px] [field-sizing:content] bg-transparent placeholder:text-base-50 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-20))] rounded px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
        placeholder="Enter your notes here..."
        name="note"
    ></textarea>
    <label
        class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95"
    >
    {{ $translations['Special Request / Comments'] }}
    </label>
</div>