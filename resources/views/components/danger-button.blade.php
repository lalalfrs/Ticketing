<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 focus-visible:ring-offset-2 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400 dark:focus-visible:ring-offset-ws-surface']) }}>
    {{ $slot }}
</button>
