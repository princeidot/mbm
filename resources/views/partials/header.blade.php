
<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#E3DDD2]">
    <div class="h-[74px] max-w-7xl mx-auto px-gutter flex items-center justify-between">

        <!-- Logo -->
        <div class="flex items-center shrink-0">
            <a href="{{ route('home') }}"
               class="flex items-center focus:outline-none focus:ring-2 focus:ring-[#3156A3]">
                <img
                    src="{{ asset('assets/image/logo.png') }}"
                    alt="Maximize Business Marketing"
                    class="h-9 md:h-10 w-auto object-contain">
            </a>
        </div>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-7">

            <!-- Solutions Dropdown -->
            <div class="relative group">

                <button type="button"
                    class="inline-flex items-center gap-1.5 py-6 text-[15px] font-medium text-[#3156A3] hover:text-[#3156A3] transition-colors">

                    <span>Solutions</span>

                    <span class="material-symbols-outlined text-[17px] transition-transform duration-200 group-hover:rotate-180">
                        keyboard_arrow_down
                    </span>
                </button>

                <!-- Dropdown -->
                <div class="absolute left-0 top-full pt-0 w-[288px]
                    opacity-0 invisible translate-y-1
                    group-hover:opacity-100 group-hover:visible group-hover:translate-y-0
                    group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-0
                    transition-all duration-200 z-50">

                    <div class="bg-white border border-[#E3DDD2] rounded-md shadow-lg p-2 flex flex-col">

                        <a href="{{ route('page.channel-marketing-strategy') }}"
                           class="text-[14px] font-medium text-[#263443] hover:text-[#3156A3] hover:bg-[#F7F4EE] px-2 py-2.5 rounded transition-colors">
                            Channel Marketing Strategy
                        </a>

                        <a href="{{ route('page.partner-enablement') }}"
                           class="text-[14px] text-[#263443] hover:text-[#3156A3] hover:bg-[#F7F4EE] px-4 py-2.5 rounded transition-colors">
                            Partner Enablement
                        </a>

                        <a href="{{ route('page.partner-education-training') }}"
                           class="text-[14px] text-[#263443] hover:text-[#3156A3] hover:bg-[#F7F4EE] px-4 py-2.5 rounded transition-colors">
                            Partner Education &amp; Training
                        </a>

                        <a href="{{ route('page.partner-activation-engagement') }}"
                           class="text-[14px] text-[#263443] hover:text-[#3156A3] hover:bg-[#F7F4EE] px-4 py-2.5 rounded transition-colors">
                            Partner Activation &amp; Engagement
                        </a>

                        <a href="{{ route('page.through-channel-demand-generation') }}"
                           class="text-[14px] text-[#263443] hover:text-[#3156A3] hover:bg-[#F7F4EE] px-4 py-2.5 rounded transition-colors">
                            Through-Channel Demand Generation
                        </a>

                        <a href="{{ route('page.mdf-channel-performance') }}"
                           class="text-[14px] text-[#263443] hover:text-[#3156A3] hover:bg-[#F7F4EE] px-4 py-2.5 rounded transition-colors">
                            MDF &amp; Channel Performance
                        </a>

                        <a href="{{ route('page.channel-growth-consultation') }}"
                           class="text-[14px] text-[#263443] hover:text-[#3156A3] hover:bg-[#F7F4EE] px-4 py-2.5 rounded transition-colors">
                            Channel Growth Consultation
                        </a>

                        <a href="{{ route('page.channel-marketing-assessment') }}"
                           class="text-[14px] text-[#263443] hover:text-[#3156A3] hover:bg-[#F7F4EE] px-4 py-2.5 rounded transition-colors">
                            Channel Marketing Assessment
                        </a>

                    </div>
                </div>
            </div>

            <!-- Other Navigation Links -->
            <a href="{{ route('page.our-approach') }}"
               class="text-[15px] font-medium text-[#263443] hover:text-[#3156A3] transition-colors">
                Our Approach
            </a>

            <a href="{{ route('page.industries') }}"
               class="text-[15px] font-medium text-[#263443] hover:text-[#3156A3] transition-colors">
                Industries
            </a>

            <a href="{{ route('page.about') }}"
               class="text-[15px] font-medium text-[#263443] hover:text-[#3156A3] transition-colors">
                About MBM
            </a>

            <a href="{{ route('page.contact-us') }}"
               class="text-[15px] font-medium text-[#263443] hover:text-[#3156A3] transition-colors">
                Contact
            </a>

        </nav>

        <!-- CTA Button -->
        <div class="hidden lg:flex items-center shrink-0">
            <a href="{{ route('page.contact-us') }}"
               class="inline-flex items-center justify-center bg-[#3156A3] hover:bg-[#264887] text-white text-[14px] font-semibold px-6 py-2.5 rounded-[4px] transition-all duration-200">
                Talk to Max &amp; Mara
            </a>
        </div>

        <button
            type="button"
            class="inline-flex lg:hidden items-center justify-center rounded p-2 text-[#10263F] hover:bg-[#F7F4EE] focus:outline-none focus:ring-2 focus:ring-[#3156A3]"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="mobile-navigation"
            data-mobile-menu-toggle>
            <svg data-menu-open-icon xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg data-menu-close-icon xmlns="http://www.w3.org/2000/svg" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>

    </div>

    <nav id="mobile-navigation" class="hidden lg:hidden max-h-[calc(100vh-74px)] overflow-y-auto border-t border-[#E3DDD2] bg-white px-gutter-mobile py-3 shadow-lg" aria-label="Mobile navigation" data-mobile-menu>
        <details class="group">
            <summary class="flex cursor-pointer list-none items-center justify-between py-3 text-[15px] font-semibold text-[#10263F]">
                Solutions
                <span class="material-symbols-outlined text-[20px] transition-transform group-open:rotate-180" aria-hidden="true">keyboard_arrow_down</span>
            </summary>
            <div class="flex flex-col border-l-2 border-[#E3DDD2] pl-4 pb-2">
                <a href="{{ route('page.channel-marketing-strategy') }}" class="py-2 text-[14px] text-[#263443] hover:text-[#3156A3]">Channel Marketing Strategy</a>
                <a href="{{ route('page.partner-enablement') }}" class="py-2 text-[14px] text-[#263443] hover:text-[#3156A3]">Partner Enablement</a>
                <a href="{{ route('page.partner-education-training') }}" class="py-2 text-[14px] text-[#263443] hover:text-[#3156A3]">Partner Education &amp; Training</a>
                <a href="{{ route('page.partner-activation-engagement') }}" class="py-2 text-[14px] text-[#263443] hover:text-[#3156A3]">Partner Activation &amp; Engagement</a>
                <a href="{{ route('page.through-channel-demand-generation') }}" class="py-2 text-[14px] text-[#263443] hover:text-[#3156A3]">Through-Channel Demand Generation</a>
                <a href="{{ route('page.mdf-channel-performance') }}" class="py-2 text-[14px] text-[#263443] hover:text-[#3156A3]">MDF &amp; Channel Performance</a>
                <a href="{{ route('page.channel-growth-consultation') }}" class="py-2 text-[14px] text-[#263443] hover:text-[#3156A3]">Channel Growth Consultation</a>
                <a href="{{ route('page.channel-marketing-assessment') }}" class="py-2 text-[14px] text-[#263443] hover:text-[#3156A3]">Channel Marketing Assessment</a>
            </div>
        </details>
        <a href="{{ route('page.our-approach') }}" class="block py-3 text-[15px] font-semibold text-[#10263F] hover:text-[#3156A3]">Our Approach</a>
        <a href="{{ route('page.industries') }}" class="block py-3 text-[15px] font-semibold text-[#10263F] hover:text-[#3156A3]">Industries</a>
        <a href="{{ route('page.about') }}" class="block py-3 text-[15px] font-semibold text-[#10263F] hover:text-[#3156A3]">About MBM</a>
        <a href="{{ route('page.contact-us') }}" class="block py-3 text-[15px] font-semibold text-[#10263F] hover:text-[#3156A3]">Contact</a>
        <a href="{{ route('page.contact-us') }}" class="mt-2 inline-flex w-full items-center justify-center rounded-[4px] bg-[#3156A3] px-6 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-[#264887]">
            Talk to Max &amp; Mara
        </a>
    </nav>
</header>

@push('scripts')
    <script>
        (() => {
            const toggle = document.querySelector('[data-mobile-menu-toggle]');
            const menu = document.querySelector('[data-mobile-menu]');

            if (!toggle || !menu) {
                return;
            }

            const openIcon = toggle.querySelector('[data-menu-open-icon]');
            const closeIcon = toggle.querySelector('[data-menu-close-icon]');

            const setMenuOpen = (isOpen) => {
                menu.classList.toggle('hidden', !isOpen);
                toggle.setAttribute('aria-expanded', String(isOpen));
                toggle.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
                openIcon.classList.toggle('hidden', isOpen);
                closeIcon.classList.toggle('hidden', !isOpen);
            };

            toggle.addEventListener('click', () => {
                setMenuOpen(toggle.getAttribute('aria-expanded') !== 'true');
            });

            menu.addEventListener('click', (event) => {
                if (event.target.closest('a')) {
                    setMenuOpen(false);
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                    setMenuOpen(false);
                    toggle.focus();
                }
            });
        })();
    </script>
@endpush
