<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-ws-surface']) }}>
    {{ $slot }}
</button>
