<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue disabled:opacity-40 dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400']) }}>
    {{ $slot }}
</button>
