<footer
    class="mx-auto max-w-5xl px-5 pt-20 pb-5 xl:max-w-7xl 2xl:max-w-360"
    aria-labelledby="footer-heading"
>
    <h2
        id="footer-heading"
        class="sr-only"
    >
        Footer
    </h2>
    <div
        class="flex flex-col flex-wrap gap-x-6 gap-y-4 xl:flex-row xl:items-end xl:justify-between"
    >
        {{-- Left side --}}
        <div class="flex flex-col items-center gap-6 xl:items-start">
            {{-- Logo --}}
            <div
                x-init="
                    () => {
                        motion.inView($el, (element) => {
                            motion.animate(
                                $el,
                                {
                                    opacity: [0, 1],
                                    x: [-10, 0],
                                },
                                {
                                    duration: 0.7,
                                    ease: motion.circOut,
                                },
                            )
                        })
                    }
                "
                class="opacity-0"
            >
                <a
                    href="/"
                    class="transition duration-200 will-change-transform hover:scale-[1.02]"
                    x-on:contextmenu.prevent="window.location.href = @js(route('brand'))"
                >
                    <x-logo
                        class="h-6"
                        aria-hidden="true"
                    />
                    <span class="sr-only">NativePHP homepage</span>
                </a>
            </div>
            {{-- Social links --}}
            <nav
                x-init="
                    () => {
                        motion.inView($el, (element) => {
                            motion.animate(
                                Array.from($el.children),
                                {
                                    y: [10, 0],
                                    opacity: [0, 1],
                                },
                                {
                                    duration: 0.7,
                                    ease: motion.backOut,
                                    delay: motion.stagger(0.1),
                                },
                            )
                        })
                    }
                "
                class="flex flex-wrap items-center justify-center gap-x-3 gap-y-2 *:opacity-0"
                aria-label="Social networks"
            >
                <x-social-networks-all />
            </nav>

            {{-- Newsletter --}}
            <div
                x-init="
                    () => {
                        motion.inView($el, (element) => {
                            motion.animate(
                                $el,
                                {
                                    opacity: [0, 1],
                                    y: [-10, 0],
                                },
                                {
                                    duration: 0.7,
                                    ease: motion.circOut,
                                },
                            )
                        })
                    }
                "
            >
                <button
                    type="button"
                    x-on:click="
                        $dispatch('open-newsletter-modal')
                        window.fathom?.trackEvent('newsletter_footer_click')
                    "
                    class="group relative z-0 flex max-w-105 items-center gap-6 overflow-hidden rounded-2xl bg-cyan-50/50 py-5 pr-7 pl-6 text-left ring-1 ring-black/5 transition duration-300 ease-in-out hover:bg-cyan-50 hover:ring-black/10 dark:bg-mirage dark:hover:bg-haiti dark:hover:ring-cloud"
                >
                    {{-- Decorative circle --}}
                    <div
                        class="absolute top-1/2 left-3 -z-10 size-16 -translate-y-1/2 rounded-full bg-cyan-400/60 blur-2xl dark:block"
                        aria-hidden="true"
                    ></div>

                    {{-- Content --}}
                    <div class="flex items-center gap-5 text-sm">
                        <div class="flex flex-col items-center gap-2">
                            {{-- Icon --}}
                            <x-icons.email-document
                                aria-hidden="true"
                                class="size-7 shrink-0"
                            />

                            {{-- Title --}}
                            <span
                                class="transition duration-300 will-change-transform group-hover:scale-105"
                            >
                                Newsletter
                            </span>
                        </div>

                        {{-- Message --}}
                        <p
                            class="leading-relaxed opacity-70 transition duration-300 will-change-transform group-hover:translate-x-0.5"
                        >
                            Get a
                            <b class="font-semibold">10% discount code</b>
                            plus the latest NativePHP updates and news delivered
                            to your inbox.
                        </p>
                    </div>

                    {{-- Right arrow --}}
                    <x-icons.right-arrow
                        x-init="
                        () => {
                            motion.animate(
                                $el,
                                {
                                    x: [0, 10],
                                },
                                {
                                    repeat: Infinity,
                                    repeatType: 'reverse',
                                    type: 'spring',
                                    stiffness: 100,
                                    damping: 20
                                },
                            )
                        }
                    "
                        aria-hidden="true"
                        class="size-4 shrink-0"
                    />
                </button>
            </div>
        </div>

        {{-- Right side --}}
        <nav
            class="grid w-full grid-cols-2 gap-x-5 gap-y-3 sm:w-auto xl:gap-x-10"
            aria-label="Footer navigation"
            x-init="
                () => {
                    motion.inView($el, (element) => {
                        motion.animate(
                            Array.from($el.children),
                            {
                                x: [-10, 0],
                                opacity: [0, 1],
                            },
                            {
                                duration: 0.7,
                                ease: motion.backOut,
                                delay: motion.stagger(0.1),
                            },
                        )
                    })
                }
            "
        >
            {{-- Column --}}
            <section
                class="flex flex-col items-start gap-1"
                aria-labelledby="footer-explore-heading"
            >
                <h3
                    id="footer-explore-heading"
                    class="font-medium"
                >
                    Explore
                </h3>
                <ul
                    class="grid gap-x-6 text-sm text-gray-500 sm:auto-cols-fr sm:grid-flow-col sm:grid-rows-5 dark:text-gray-400"
                >
                    <li>
                        <a
                            href="{{ route('welcome') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Home
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('blog') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Blog
                        </a>
                    </li>
                    {{--
                        <li>
                        <a
                        href="https://shop.nativephp.com/"
                        class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                        Swag
                        </a>
                        </li>
                    --}}
                    <li>
                        <a
                            href="/partners"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Partners
                        </a>
                    </li>
                    <li>
                        <a
                            href="/sponsor"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Sponsor
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('pricing') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            <span class="inline-flex items-center gap-1.5">
                                Ultra
                            </span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('consulting') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            <span class="inline-flex items-center gap-1.5">
                                Consulting
                            </span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('build-my-app') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            <span class="inline-flex items-center gap-1.5">
                                Build
                            </span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('course') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            <span class="inline-flex items-center gap-1.5">
                                Learn
                                <span
                                    class="rounded-full bg-emerald-500 px-1.5 py-px text-[10px] leading-tight font-bold text-white"
                                >
                                    New
                                </span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('support.index') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            <span class="inline-flex items-center gap-1.5">
                                Support
                            </span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('wall-of-love') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Wall of Love
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('mcp') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            MCP
                        </a>
                    </li>
                    @feature(App\Features\ShowAuthButtons::class)
                        <li>
                            <a
                                href="{{ route('customer.login') }}"
                                class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                            >
                                Dashboard
                            </a>
                        </li>
                    @endfeature

                    <li>
                        <a
                            href="{{ route('contributing') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Contributing
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('security') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Security
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('brand') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Brand assets
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('privacy-policy') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Privacy Policy
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('terms-of-service') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Terms of Service
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('developer-terms') }}"
                            class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                        >
                            Developer Terms
                        </a>
                    </li>
                </ul>
            </section>

            {{-- Column --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:gap-10">
                <section
                    class="flex flex-col items-start gap-1"
                    aria-labelledby="footer-mobile-heading"
                >
                    <h3
                        id="footer-mobile-heading"
                        class="font-medium"
                    >
                        Mobile
                    </h3>
                    <ul
                        class="flex flex-col items-start text-sm text-gray-500 dark:text-gray-400"
                    >
                        <li>
                            <a
                                href="/docs/mobile/getting-started/introduction"
                                class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                            >
                                Documentation
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('vs-react-native-expo') }}"
                                class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                            >
                                vs React Native
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('vs-flutter') }}"
                                class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                            >
                                vs Flutter
                            </a>
                        </li>
                        <li>
                            <a
                                href="/plugins"
                                class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                            >
                                Plugins
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('showcase', 'mobile') }}"
                                class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                            >
                                Showcase
                            </a>
                        </li>
                        <li>
                            <a
                                href="https://github.com/nativephp/mobile-air"
                                class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                            >
                                GitHub
                            </a>
                        </li>
                    </ul>
                </section>

                <section
                    class="flex flex-col items-start gap-1"
                    aria-labelledby="footer-desktop-heading"
                >
                    <h3
                        id="footer-desktop-heading"
                        class="font-medium"
                    >
                        Desktop
                    </h3>
                    <ul
                        class="flex flex-col items-start text-sm text-gray-500 dark:text-gray-400"
                    >
                        <li>
                            <a
                                href="/docs/desktop/getting-started/introduction"
                                class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                            >
                                Documentation
                            </a>
                        </li>
                        @foreach (config('docs.prerelease_versions.desktop', []) as $betaVersion)
                            <li>
                                <a
                                    href="/docs/desktop/{{ $betaVersion }}/getting-started/introduction"
                                    class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                                >
                                    Documentation (v{{ $betaVersion }} beta)
                                </a>
                            </li>
                        @endforeach
                        <li>
                            <a
                                href="{{ route('showcase', 'desktop') }}"
                                class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                            >
                                Showcase
                            </a>
                        </li>
                        <li>
                            <a
                                href="https://github.com/nativephp/desktop"
                                class="inline-block px-px py-1.5 transition duration-300 will-change-transform hover:translate-x-1 hover:text-gray-700 dark:hover:text-gray-300"
                            >
                                GitHub
                            </a>
                        </li>
                    </ul>
                </section>
            </div>
        </nav>
    </div>

    {{-- Divider --}}
    <x-divider />

    {{-- Copyright --}}
    <section
        class="flex flex-col flex-wrap items-center gap-x-5 gap-y-3 text-center text-sm text-gray-500 md:flex-row md:justify-between md:text-left xl:gap-x-10 dark:text-gray-400/80"
        aria-label="Credits and copyright information"
    >
        <div
            x-init="
                () => {
                    motion.inView($el, (element) => {
                        motion.animate(
                            $el,
                            {
                                opacity: [0, 1],
                                x: [-10, 0],
                            },
                            {
                                duration: 0.7,
                                ease: motion.circOut,
                            },
                        )
                    })
                }
            "
            class="flex flex-col flex-wrap items-center gap-2 opacity-0 md:flex-row"
        >
            <div class="flex gap-1">
                <div>Website designed by</div>
                <a
                    href="https://zahirnia.com"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group relative font-medium text-black/80 transition duration-200 hover:text-black dark:text-white/80 dark:hover:text-white"
                >
                    Hassan Zahirnia
                    <div
                        class="absolute -bottom-0.5 left-0 h-px w-full origin-right scale-x-0 bg-current transition duration-300 ease-out will-change-transform group-hover:origin-left group-hover:scale-x-100"
                    ></div>
                </a>
            </div>
            <div
                class="hidden h-3 w-0.5 bg-gray-300 md:block dark:bg-[#242734]"
            ></div>
            <div class="flex gap-1">
                <div>Logo by</div>
                <a
                    href="https://x.com/caneco"
                    target="_blank"
                    class="group relative font-medium text-black/80 transition duration-200 hover:text-black dark:text-white/80 dark:hover:text-white"
                    rel="noopener noreferrer"
                >
                    Caneco
                    <div
                        class="absolute -bottom-0.5 left-0 h-px w-full origin-right scale-x-0 bg-current transition duration-300 ease-out will-change-transform group-hover:origin-left group-hover:scale-x-100"
                    ></div>
                </a>
            </div>
        </div>
        <div
            x-init="
                () => {
                    motion.inView($el, (element) => {
                        motion.animate(
                            $el,
                            {
                                opacity: [0, 1],
                                x: [10, 0],
                            },
                            {
                                duration: 0.7,
                                ease: motion.circOut,
                            },
                        )
                    })
                }
            "
            class="opacity-0"
        >
            <span>© {{ date('Y') }} Bifrost Technology, LLC</span>
        </div>
    </section>
</footer>
