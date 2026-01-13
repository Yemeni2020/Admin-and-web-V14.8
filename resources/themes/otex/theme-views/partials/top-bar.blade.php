<div id="siteTopbar"
    class="top-bar sticky top-0 left-0 right-0 z-50 border-b border-slate-100 bg-gradient-to-r from-slate-900/5 via-slate-50/80 to-white/80 shadow-[0_25px_60px_rgba(15,23,42,0.15)] backdrop-blur-lg transition duration-300 topbar-transition">
    <div class="mx-auto flex w-full max-w-6xl items-center gap-4 px-4 py-3 sm:px-6 lg:px-0">

        <!-- Label -->
        <span
            class="shrink-0 rounded-2xl border border-slate-200 bg-slate-900 px-3 py-1 text-xs font-semibold uppercase tracking-[0.35em] text-white shadow-lg shadow-slate-900/40">
            Breaking
        </span>

        <!-- Viewport -->
        <div class="relative flex-1 overflow-hidden">
            <div class="ticker-track flex w-max items-center gap-8 whitespace-nowrap text-sm font-semibold text-slate-900 dark:text-slate-200">
                <!-- Set 1 -->
                <a href="#" class="hover:text-blue-600 transition-colors">
                    ?? Markets rally as inflation cools
                </a>
                <a href="#" class="hover:text-blue-600 transition-colors">
                    ?? New AI model boosts developer productivity
                </a>
                <a href="#" class="hover:text-blue-600 transition-colors">
                    ??? Weather update: clear skies this week
                </a>
                <a href="#" class="hover:text-blue-600 transition-colors">
                    ? Championship match ends in dramatic draw
                </a>

                <!-- Set 2 (duplicate for seamless loop) -->
                <a href="#" class="hover:text-blue-600 transition-colors">
                    ?? Markets rally as inflation cools
                </a>
                <a href="#" class="hover:text-blue-600 transition-colors">
                    ?? New AI model boosts developer productivity
                </a>
            </div>

            <div
                class="pointer-events-none absolute inset-y-0 left-0 w-12 bg-gradient-to-r from-slate-50/90 to-transparent dark:from-slate-900/60">
            </div>
            <div
                class="pointer-events-none absolute inset-y-0 right-0 w-12 bg-gradient-to-l from-slate-50/90 to-transparent dark:from-slate-900/60">
            </div>
        </div>

        <a href="/shop"
            class="hidden shrink-0 rounded-full border border-slate-200 bg-white/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-800 shadow-sm transition hover:border-slate-300 hover:bg-white sm:inline-flex">
            Shop deals
        </a>
    </div>
</div>

@push('scripts')
@endpush
