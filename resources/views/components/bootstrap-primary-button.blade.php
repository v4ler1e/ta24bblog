<button {{ $attributes->class('inline-block rounded-md border border-transparent bg-[#0d6efd] px-3 py-1.5 text-center text-base leading-6 font-normal text-white transition-colors enabled:cursor-pointer enabled:hover:bg-[#0b5ed7] enabled:active:bg-[#0a58ca] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#3184fd]/50 disabled:opacity-65')->merge(['type' => 'button']) }}>
    {{ $slot }}
</button>
