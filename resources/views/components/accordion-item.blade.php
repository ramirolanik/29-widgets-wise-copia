<div class="accordion-item border-b border-sky-200">
    <button class="accordion-header flex w-full items-center justify-between py-3 px-5 text-left">
        <div class="flex items-center">
            <div class="w-6 text-sky-500">
                {{ $slot }}
            </div>
            <div class="ml-3 flex-1 text-sm font-semibold text-sky-700 uppercase">
                {{ $label }}
            </div>
            <svg class="accordion-icon w-5 h-5 ml-2 transform transition-transform text-sky-500" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </div>
    </button>

    <div class="accordion-content hidden px-5 pb-4 text-sm text-gray-600">
        {{ $content ?? '' }}
    </div>
</div>


@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const accordions = document.querySelectorAll(".accordion-item");

            accordions.forEach(item => {
                const header = item.querySelector(".accordion-header");
                const content = item.querySelector(".accordion-content");
                const icon = item.querySelector(".accordion-icon");

                header.addEventListener("click", () => {
                    const isOpen = !content.classList.contains("hidden");

                    if (isOpen) {
                        content.classList.add("hidden");
                        icon.classList.remove("rotate-180");
                    } else {
                        content.classList.remove("hidden");
                        icon.classList.add("rotate-180");
                    }
                });
            });
        });
    </script>
@endpush
