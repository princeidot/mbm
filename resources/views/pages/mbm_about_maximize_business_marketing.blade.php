@extends('layouts.app')

@section('title', 'About MBM | Maximize Business Marketing')

@push('styles')
<style>
    .about-page { background: #f7f4ee; color: #263443; }
    .about-container { max-width: 1280px; margin: 0 auto; padding-left: 48px; padding-right: 48px; }
    .about-eyebrow { color: #3156a3; font-size: 11px; line-height: 1; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .about-heading { color: #10263f; font-family: Manrope, sans-serif; letter-spacing: -.035em; }
    .about-display { font-size: 52px; line-height: 1.04; }
    .about-section-heading { font-size: 38px; line-height: 1.12; }
    .about-body { color: #34485e; line-height: 1.72; }
    .about-card { background: #fff; border: 1px solid #e8e3d8; border-radius: 6px; }
    .about-dark { background: #10263f; color: #fff; }
    .about-dark .about-heading { color: #fff; }
    .about-dark .about-eyebrow { color: #c7a46a; }
    .about-dark p { color: #dbe3ed; }

    @media (max-width: 1023px) {
        .about-container { padding-left: 24px; padding-right: 24px; }
        .about-display { font-size: 42px; }
        .about-section-heading { font-size: 32px; }
    }
    @media (max-width: 640px) {
        .about-container { padding-left: 20px; padding-right: 20px; }
        .about-display { font-size: 36px; }
        .about-section-heading { font-size: 28px; }
    }
</style>
@endpush

@section('content')
<div class="about-page flex flex-col w-full">

    <!-- Hero -->
    <section class="bg-[#f7f4ee]">
        <div class="about-container py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7">
                    <p class="about-eyebrow mb-5">About MBM</p>
                    <h1 class="about-heading about-display font-bold mb-7">
                        We Understand the Complexity Behind Channel Growth.
                    </h1>
                    <div class="about-body space-y-4 text-[15px]">
                        <p>Enterprise growth doesn't happen simply because a business has great products, an extensive partner network or a substantial marketing budget.</p>
                        <p>It happens when partners understand what they're selling, know how to position its value and have the right support to reach customers.</p>
                        <p class="font-semibold text-[#10263f]">At Maximize Business Marketing, we connect channel strategy, partner enablement, market activation and demand generation to help enterprise vendors and distributors build more effective routes to market.</p>
                    </div>
                    <a href="{{ route('page.contact-us') }}" class="inline-flex items-center justify-center bg-[#3156a3] hover:bg-[#10263f] text-white px-7 py-3.5 rounded-[4px] text-[14px] font-semibold transition-colors mt-8">
                        Talk to Max &amp; Mara
                    </a>
                </div>
                <div class="lg:col-span-5">
                    <div class="bg-white p-3 border border-[#e4dfd3] rounded-[6px]">
                        <div class="h-[280px] lg:h-[320px] overflow-hidden rounded-[3px] bg-[#dfe5e8]">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtaQwRzsAITH83vB7reNTWp37H-FOmOLQgLVNN-u0F5PtF-fztGrv22q-NLX1_cS1rURIWaUkpLo31QSj90YKIhqULyOcfZC8R591QnbTGg0W_kkgvlf6lKkJZ56yIJyLsChfbh9FvjVJ45rVKeQ5UZbQea4REchrYMPzBg369MOmfiBh3Ix1N1n5-EtWnL7KWPjYV8fEUjCs8kECTaYaoWyaTXIs3gaWPCAQKvxWd" alt="Modern enterprise workspace" class="w-full h-full object-cover">
                        </div>
                        <div class="px-1 pt-3 flex items-center justify-between">
                            <span class="text-[10px] uppercase tracking-[.1em] font-bold text-[#10263f]">Route-to-market cadence</span>
                            <span class="text-[9px] text-[#747782]">Commercial alignment</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gap -->
    <section class="bg-white">
        <div class="about-container py-16 lg:py-20">
            <div class="max-w-3xl mb-10">
                <p class="about-eyebrow mb-4">The partner performance gap</p>
                <h2 class="about-heading about-section-heading font-bold mb-5">The Gap Between Channel Strategy and Market Execution.</h2>
                <div class="about-body text-[15px] space-y-3">
                    <p>Enterprise organizations invest heavily in products, partnerships, sales programs and marketing initiatives.</p>
                    <p>Yet the gap between what a vendor wants to achieve and what its partners actually execute can remain significant.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach([
                    ['01','Partners represent multiple brands','Attention is divided across diverse vendor catalogues, leaving your proposition competing for basic cognitive share.'],
                    ['02','Sales teams operate under competing priorities','Partner reps instinctively pitch the easiest path to quota, rarely adopting dense technical updates without clear incentive.'],
                    ['03','Marketing resources often go unused','High-production portal collateral and rigid playbooks remain dormant due to complex localized deployment barriers.'],
                    ['04','Campaigns do not translate into conversations','High-level brand messaging fails to equip reps with contextual, problem-oriented customer dialogue.']
                ] as $item)
                <article class="about-card p-5">
                    <p class="text-[10px] font-bold uppercase tracking-[.1em] text-[#c7a46a] mb-4">Friction {{ $item[0] }}</p>
                    <div class="w-7 h-[2px] bg-[#c7a46a] mb-4"></div>
                    <h3 class="text-[15px] font-bold text-[#10263f] mb-3">{{ $item[1] }}</h3>
                    <p class="text-[12px] leading-5 text-[#5d6670]">{{ $item[2] }}</p>
                </article>
                @endforeach
            </div>

            <div class="mt-8 max-w-4xl border-l-4 border-[#c7a46a] bg-[#f7f4ee] border-y border-r border-[#e8e3d8] rounded-r-[5px] px-7 py-6">
                <p class="text-[17px] font-bold text-[#10263f] mb-2">"We believe channel marketing should do more than produce assets, organize campaigns or distribute budgets."</p>
                <p class="text-[13px] text-[#34485e]">It should make it easier for partners to understand, promote and sell the solutions they represent.</p>
                <p class="text-[10px] font-bold uppercase tracking-[.1em] text-[#3156a3] mt-4">That's the commercial challenge MBM is built to address.</p>
            </div>
        </div>
    </section>

    <!-- Capabilities -->
    <section class="bg-[#f7f4ee]">
        <div class="about-container py-16 lg:py-20">
            <div class="max-w-3xl mb-10">
                <p class="about-eyebrow mb-4">Connected channel capabilities</p>
                <h2 class="about-heading about-section-heading font-bold mb-4">Strategy Is Only Valuable When It Reaches the Market.</h2>
                <p class="text-[15px] font-semibold text-[#34485e]">We bring together six connected capabilities:</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach([
                    ['channel-marketing-strategy','hub','Channel Marketing Strategy','Align channel priorities, partner segmentation and go-to-market planning.'],
                    ['partner-enablement','handshake','Partner Enablement','Equip partners with relevant messaging, resources and sales support.'],
                    ['partner-education-training','school','Partner Education & Training','Make complex products and solutions easier to understand and position.'],
                    ['partner-activation-engagement','bolt','Partner Activation & Engagement','Encourage meaningful partner participation and coordinated market activity.'],
                    ['through-channel-demand-generation','trending_up','Through-Channel Demand Generation','Create customer engagement and qualified demand through partner ecosystems.'],
                    ['mdf-channel-performance','account_balance','MDF & Channel Performance','Connect marketing investment with execution and measurable outcomes.']
                ] as $card)
                <a href="{{ route('page.' . $card[0]) }}" class="about-card p-6 min-h-[210px] flex flex-col group hover:border-[#c7a46a] transition-colors">
                    <div class="flex justify-between items-center mb-5">
                        <span class="text-[22px] font-bold text-[#c7a46a]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="material-symbols-outlined text-[#10263f]">{{ $card[1] }}</span>
                    </div>
                    <h3 class="text-[16px] font-bold text-[#10263f] mb-3">{{ $card[2] }}</h3>
                    <p class="text-[12px] leading-5 text-[#5d6670] mb-5">{{ $card[3] }}</p>
                    <span class="mt-auto text-[11px] font-bold uppercase tracking-[.06em] text-[#3156a3]">View capability →</span>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Work in practice -->
    <section class="about-dark">
        <div class="about-container py-16 lg:py-20">
            <div class="max-w-3xl mb-10">
                <p class="about-eyebrow mb-4">Our work in practice</p>
                <h2 class="about-heading about-section-heading font-bold mb-5 text-white">Real Commercial Challenges. Focused Marketing Interventions.</h2>
                <p class="text-[15px]">Our work focuses on identifying where market execution breaks down and building practical marketing programs around those gaps.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <article class="lg:col-span-7 bg-[#183350] border border-[#c7a46a]/25 rounded-[6px] p-7">
                    <p class="text-[10px] font-bold uppercase tracking-[.1em] text-[#c7a46a] mb-3">Industrial products &amp; international B2B trade</p>
                    <h3 class="text-[21px] font-bold text-white mb-5">Turning Exhibition Contacts Into Commercial Conversations.</h3>
                    <div class="space-y-5 text-[13px] leading-6">
                        <div><p class="text-[10px] font-bold uppercase tracking-[.08em] text-[#c7a46a] mb-1">The challenge</p><p>International exhibition contacts needed a structured approach to enrichment, follow-up and opportunity identification.</p></div>
                        <div><p class="text-[10px] font-bold uppercase tracking-[.08em] text-[#c7a46a] mb-1">Our approach</p><p>We organized the contact pipeline, enriched prospect information and created targeted communications around relevant product requirements.</p></div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 mt-6 pt-5 border-t border-white/10">
                        <div class="bg-[#10263f] rounded-[4px] p-4"><strong class="block text-[24px] text-[#c7a46a]">71</strong><span class="text-[11px]">contacts in the follow-up pipeline</span></div>
                        <div class="bg-[#10263f] rounded-[4px] p-4"><strong class="block text-[24px] text-[#c7a46a]">7</strong><span class="text-[11px]">interested responses documented</span></div>
                    </div>
                    <p class="text-[10px] !text-[#9fb0c1] mt-3">Documented campaign activity, not closed sales or revenue attribution.</p>
                </article>

                <div class="lg:col-span-5 space-y-4">
                    <div class="h-[210px] overflow-hidden rounded-[6px] border border-white/10">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCVyi_I3VV3HklArMGtd_NVy8AQf9_fOLZwm4AgXKtzRDhiiV9ez19t3pCBIUUB5Eyu4tw7EiTVsDivJhn-yTgtyz6j5dt5p5pj01TnzKiY2MHGeUUe19z1or48YYo7TZN5S-RJUkGARDKbZyp7zaDgA9_fNi9tTeHw7l0ZPvsEGcGd7ACY0kVR_NdlPiyqgUosE4fST-4bRGzM3CM2hZ4_miNIdbwgTYF8PR0gfQGa" alt="Industrial precision infrastructure" class="w-full h-full object-cover">
                    </div>
                    <article class="bg-[#183350] border border-[#c7a46a]/25 rounded-[6px] p-6">
                        <p class="text-[10px] font-bold uppercase tracking-[.1em] text-[#c7a46a] mb-3">Industrial B2B account targeting</p>
                        <h3 class="text-[17px] font-bold text-white mb-3">From Broad Outreach to Relevant Buyer Conversations.</h3>
                        <p class="text-[12px] leading-5">We refined account segmentation around business relevance and buying roles, then organized outreach into focused audience groups with tailored messaging.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- Engagement model -->
    <section class="bg-white">
        <div class="about-container py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-6">
                    <p class="about-eyebrow mb-4">Engagement model</p>
                    <h2 class="about-heading about-section-heading font-bold mb-6">Built to Work With Your Business, Not Around It.</h2>
                    <div class="about-body space-y-4 text-[15px]">
                        <p>Every channel ecosystem has its own commercial priorities, organizational structure and operational challenges.</p>
                        <p>We work alongside channel marketing, sales, partner management and product teams to identify execution gaps and develop practical solutions.</p>
                        <p>Our involvement can range from strategic planning and program development to campaign execution and ongoing marketing coordination.</p>
                        <p class="font-bold text-[#10263f]">We focus on what the business needs rather than prescribing a fixed engagement model.</p>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <p class="about-eyebrow mb-5">Operating principles</p>
                    <div class="space-y-3">
                        @foreach([
                            ['1','Commercial relevance','Marketing decisions should connect to real business priorities.'],
                            ['2','Partner practicality','Programs should reflect how partners actually operate and sell.'],
                            ['3','Execution focus','Plans should translate into activities that can be implemented.'],
                            ['4','Measurable progress','Performance should be evaluated against agreed objectives.']
                        ] as $principle)
                        <div class="about-card p-4 flex items-start gap-4">
                            <span class="w-8 h-8 rounded-[4px] bg-[#f7f4ee] text-[#10263f] text-[13px] font-bold flex items-center justify-center shrink-0">{{ $principle[0] }}</span>
                            <div><h3 class="text-[14px] font-bold text-[#10263f]">{{ $principle[1] }}</h3><p class="text-[12px] text-[#5d6670] mt-1">{{ $principle[2] }}</p></div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Industries -->
    <section class="bg-[#f7f4ee]">
        <div class="about-container py-16 lg:py-20">
            <div class="max-w-3xl mb-9">
                <p class="about-eyebrow mb-4">Ecosystem profile</p>
                <h2 class="about-heading about-section-heading font-bold mb-5">Designed for Businesses That Grow Through Partners.</h2>
                <p class="about-body text-[15px]">MBM focuses on enterprise vendors, distributors and technology-led businesses operating through complex partner ecosystems.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach([
                    ['router','Enterprise technology and IT infrastructure providers'],
                    ['precision_manufacturing','Industrial automation and manufacturing businesses'],
                    ['electric_bolt','Energy, power and electrical infrastructure companies'],
                    ['dns','Data centre and digital infrastructure providers'],
                    ['settings_input_antenna','Telecommunications and connectivity businesses'],
                    ['smart_toy','AI and emerging technology vendors']
                ] as $industry)
                <div class="about-card p-5 flex items-start gap-3">
                    <span class="material-symbols-outlined text-[#c7a46a] text-[20px]">{{ $industry[0] }}</span>
                    <p class="text-[13px] font-bold text-[#10263f]">{{ $industry[1] }}</p>
                </div>
                @endforeach
            </div>
            <div class="mt-7 pt-6 border-t border-[#ded8cb] flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
                <p class="text-[13px] text-[#34485e] max-w-2xl">Our focus is on businesses where channel marketing requires coordination across products, partners, markets and customer buying journeys.</p>
                <a href="{{ route('page.industries') }}" class="shrink-0 border border-[#10263f] text-[#10263f] hover:bg-[#10263f] hover:text-white px-6 py-3 rounded-[4px] text-[13px] font-bold transition-colors">Explore Industries →</a>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="about-dark">
        <div class="about-container py-16 lg:py-20 text-center">
            <h2 class="about-heading about-section-heading !text-white mb-6">Your Channel Has Potential.<br>Let's Make More of It.</h2>
            <div class="max-w-3xl mx-auto text-[15px] leading-7 space-y-3">
                <p>Whether you're entering new markets, improving partner readiness, activating an established network or looking for stronger returns from channel marketing, meaningful progress starts with understanding the problem.</p>
                <p>Take our <a href="{{ route('page.channel-marketing-assessment') }}" class="!text-[#c7a46a] underline underline-offset-4">Channel Marketing Assessment</a> or learn more about a <a href="{{ route('page.channel-growth-consultation') }}" class="!text-[#c7a46a] underline underline-offset-4">Channel Growth Consultation</a>.</p>
                <p class="font-bold text-white">Let's discuss where your channel marketing can create greater commercial value.</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mt-8">
                <a href="{{ route('page.contact-us') }}" class="w-full sm:w-auto bg-[#3156a3] hover:bg-[#3c63af] text-white px-8 py-3.5 rounded-[4px] text-[14px] font-bold transition-colors">Talk to Max &amp; Mara</a>
                <a href="{{ route('page.our-approach') }}" class="w-full sm:w-auto border border-[#c7a46a] text-[#c7a46a] hover:bg-[#c7a46a] hover:text-[#10263f] px-8 py-3.5 rounded-[4px] text-[14px] font-bold transition-colors">Explore Our Approach</a>
            </div>
            <p class="text-[10px] mt-5">Initial conversation to explore partner readiness, enablement and demand generation.</p>
        </div>
    </section>
</div>
@endsection
