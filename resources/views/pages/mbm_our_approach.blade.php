@extends('layouts.app')

@section('title', 'Our Approach | Maximize Business Marketing')

@push('styles')
<style>
    .approach-page { color: #263443; background: #f7f4ee; }
    .approach-container { max-width: 1280px; margin: 0 auto; padding-left: 48px; padding-right: 48px; }
    .approach-eyebrow { color: #3156a3; font-size: 11px; line-height: 1; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .approach-heading { color: #10263f; font-family: Manrope, sans-serif; letter-spacing: -.035em; }
    .approach-display { font-size: 52px; line-height: 1.02; }
    .approach-section-heading { font-size: 38px; line-height: 1.12; }
    .approach-body { color: #34485e; line-height: 1.72; }
    .approach-card { background: #fff; border: 1px solid #ece7dc; border-radius: 6px; }
    .approach-dark { background: #10263f; color: #fff; }
    .approach-dark h2, .approach-dark h3, .approach-dark h4 { color: #fff; }
    .approach-dark p { color: #dbe3ed; }
    .approach-dark .approach-eyebrow { color: #c7a46a; }
    .approach-rule { height: 1px; background: #e4dfd3; }

    @media (max-width: 1023px) {
        .approach-container { padding-left: 24px; padding-right: 24px; }
        .approach-display { font-size: 42px; }
        .approach-section-heading { font-size: 32px; }
    }
    @media (max-width: 640px) {
        .approach-container { padding-left: 20px; padding-right: 20px; }
        .approach-display { font-size: 36px; }
        .approach-section-heading { font-size: 28px; }
    }
</style>
@endpush

@section('content')
<div class="approach-page flex flex-col w-full">

    <!-- Hero -->
    <section class="bg-[#f7f4ee]">
        <div class="approach-container py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7">
                    <p class="approach-eyebrow mb-5">Our approach</p>
                    <h1 class="approach-heading approach-display font-bold mb-7">
                        Channel Growth Doesn't<br class="hidden sm:block">Happen in Silos.
                    </h1>
                    <p class="text-[17px] leading-7 font-semibold text-[#3156a3] mb-6">
                        Connecting strategy, partner readiness, market activation and performance.
                    </p>
                    <div class="approach-body space-y-4 text-[15px]">
                        <p>Enterprise channel ecosystems are complex. Vendors operate across multiple partner types, markets and customer segments, each with different capabilities, priorities and commercial objectives.</p>
                        <p>The challenge isn't simply developing more campaigns or creating more partner resources. It's ensuring that the right activities work together to help partners understand, position, promote and sell your solutions.</p>
                        <p>At Maximize Business Marketing, we take a connected approach to channel marketing, bringing together strategic planning, partner enablement, education, activation, demand generation and performance measurement.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:flex-wrap gap-x-5 gap-y-2 mt-5 mb-8">
                        <a href="{{ route('page.channel-marketing-assessment') }}" class="text-[#3156a3] text-[14px] font-semibold hover:underline">
                            Explore our Channel Marketing Assessment →
                        </a>
                        <a href="{{ route('page.channel-growth-consultation') }}" class="text-[#3156a3] text-[14px] font-semibold hover:underline">
                            Learn more about our Channel Growth Consultation →
                        </a>
                    </div>
                    <a href="#consultation-booking" class="inline-flex items-center justify-center bg-[#3156a3] hover:bg-[#10263f] text-white px-7 py-3.5 rounded-[4px] text-[14px] font-semibold transition-colors">
                        Talk to Max &amp; Mara
                    </a>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white border border-[#e4dfd3] rounded-[8px] p-7 shadow-[0_14px_35px_rgba(16,38,63,.08)]">
                        <div class="flex items-center justify-between pb-5 mb-5 border-b border-[#ebe6dc]">
                            <span class="approach-eyebrow">Connected system</span>
                            <span class="text-[10px] font-bold tracking-[.08em] text-[#3156a3]">MBM FRAMEWORK 4.0</span>
                        </div>
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between bg-[#f7f4ee] border border-[#ece7dc] rounded-[5px] px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-[4px] bg-[#3156a3] text-white flex items-center justify-center material-symbols-outlined text-[18px]">account_tree</span>
                                    <div><p class="text-[13px] font-bold text-[#10263f]">Channel Strategy</p><p class="text-[11px] text-[#718096]">Commercial alignment &amp; models</p></div>
                                </div>
                                <span class="material-symbols-outlined text-[17px] text-[#c7a46a]">arrow_forward</span>
                            </div>
                            <div class="flex items-center justify-between bg-[#f7f4ee] border border-[#ece7dc] rounded-[5px] px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-[4px] bg-[#10263f] text-white flex items-center justify-center material-symbols-outlined text-[18px]">school</span>
                                    <div><p class="text-[13px] font-bold text-[#10263f]">Enablement &amp; Education</p><p class="text-[11px] text-[#718096]">Readiness, capability &amp; fluency</p></div>
                                </div>
                                <span class="material-symbols-outlined text-[17px] text-[#c7a46a]">arrow_forward</span>
                            </div>
                            <div class="flex items-center justify-between bg-[#f7f4ee] border border-[#ece7dc] rounded-[5px] px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-[4px] bg-[#3156a3] text-white flex items-center justify-center material-symbols-outlined text-[18px]">campaign</span>
                                    <div><p class="text-[13px] font-bold text-[#10263f]">Activation &amp; Demand</p><p class="text-[11px] text-[#718096]">Through-channel campaign velocity</p></div>
                                </div>
                                <span class="material-symbols-outlined text-[17px] text-[#c7a46a]">arrow_forward</span>
                            </div>
                            <div class="flex items-center justify-between bg-[#10263f] rounded-[5px] px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-[4px] bg-[#c7a46a] text-[#10263f] flex items-center justify-center material-symbols-outlined text-[18px]">monitoring</span>
                                    <div><p class="text-[13px] font-bold text-white">Measured Performance</p><p class="text-[11px] text-[#b9c5d3]">MDF yield &amp; pipeline impact</p></div>
                                </div>
                                <span class="material-symbols-outlined text-[17px] text-[#c7a46a]">verified</span>
                            </div>
                        </div>
                        <p class="text-center text-[11px] text-[#7a8490] mt-5">Continuous synchronicity across the indirect lifecycle.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Philosophy -->
    <section class="bg-white">
        <div class="approach-container py-16 lg:py-20">
            <div class="max-w-3xl mb-12">
                <p class="approach-eyebrow mb-4">Our philosophy</p>
                <h2 class="approach-heading approach-section-heading font-bold">Built Around Your Channel Reality.<br>Not a Standard Playbook.</h2>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-7 approach-body text-[15px] space-y-5">
                    <p class="text-[17px] font-semibold text-[#263443]">Every enterprise channel ecosystem operates differently.</p>
                    <p>A global technology vendor expanding into new markets faces different challenges from a distributor activating an established reseller network. A partner selling complex infrastructure solutions requires a different level of support from one promoting transactional products.</p>
                    <p>That's why we begin with the commercial realities of your business rather than prescribing a predefined set of campaigns.</p>
                    <p>We look at how your partners operate, what influences their priorities, where execution breaks down and what will make your solutions easier to take to market.</p>
                    <p class="border-l-2 border-[#c7a46a] pl-5 font-semibold text-[#263443]">Our focus is on developing marketing programs that work within your existing channel structure while addressing the gaps that limit performance.</p>
                </div>
                <div class="lg:col-span-5 space-y-3">
                    <div class="approach-card p-6">
                        <p class="text-[11px] font-bold uppercase tracking-[.12em] text-[#73777d] mb-4">Standard generic playbook</p>
                        <ul class="space-y-3 text-[13px] text-[#5d6670]">
                            <li>— Off-the-shelf campaign templates forced onto diverse tiers</li>
                            <li>— Portal-dumped collateral with low partner awareness</li>
                            <li>— Disconnected MDF allocation focused on vanity clicks</li>
                        </ul>
                    </div>
                    <div class="approach-dark rounded-[6px] p-6">
                        <p class="!text-[#c7a46a] text-[11px] font-bold uppercase tracking-[.12em] mb-4">Channel reality alignment</p>
                        <ul class="space-y-3 text-[13px] text-[#dbe3ed]">
                            <li>✓ Commercial programs adapted to operational tier capacities</li>
                            <li>✓ Bespoke enablement aligned to customer journey friction</li>
                            <li>✓ MDF governance tied directly to closed-won contribution</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Five stages -->
    <section class="bg-[#f7f4ee]">
        <div class="approach-container py-16 lg:py-20">
            <div class="max-w-3xl mb-12">
                <p class="approach-eyebrow mb-4">How we work</p>
                <h2 class="approach-heading approach-section-heading font-bold mb-5">From Channel Complexity to Coordinated Execution.</h2>
                <p class="approach-body text-[15px]">Our approach follows five connected stages, adapted to the maturity, objectives and operational realities of your partner ecosystem.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach([
                    ['01','travel_explore','Understand','Establish a clear picture','We examine your business priorities, partner structure, target markets, current activities and the challenges affecting participation and performance.','Identify where the channel stands today.'],
                    ['02','tune','Prioritize','Focus where it matters','We identify the most relevant partner segments, commercial opportunities, capability gaps and activation priorities based on your objectives.','Align investment with channel opportunity.'],
                    ['03','architecture','Design','Build executable programs','We translate priorities into marketing programs, messaging frameworks, enablement resources, education and demand-generation campaigns.','Turn direction into an executable plan.'],
                    ['04','rocket_launch','Activate','Move into market','We support campaign deployment, partner communications, co-marketing, sales enablement and coordinated market activation.','Create meaningful customer-facing activity.'],
                    ['05','sync','Optimize','Improve through insight','We evaluate campaign, engagement and performance data to refine what works and address remaining friction.','Improve effectiveness and future investment.']
                ] as $stage)
                <article class="approach-card p-5 flex flex-col min-h-[390px]">
                    <div class="flex items-center justify-between mb-5">
                        <span class="text-[28px] leading-none font-bold text-[#3156a3]">{{ $stage[0] }}</span>
                        <span class="material-symbols-outlined text-[#c7a46a]">{{ $stage[1] }}</span>
                    </div>
                    <h3 class="text-[15px] font-bold text-[#10263f] mb-2">{{ $stage[2] }}</h3>
                    <p class="text-[12px] font-semibold text-[#3156a3] mb-3">{{ $stage[3] }}</p>
                    <p class="text-[12px] leading-5 text-[#5d6670] mb-5">{{ $stage[4] }}</p>
                    <div class="mt-auto bg-[#f7f4ee] border-t-2 border-[#c7a46a] p-3">
                        <p class="text-[10px] font-bold text-[#3156a3] mb-1">THE OBJECTIVE</p>
                        <p class="text-[11px] leading-4 text-[#263443]">{{ $stage[5] }}</p>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Collaboration -->
    <section class="approach-dark">
        <div class="approach-container py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-5">
                    <p class="approach-eyebrow mb-4">How we collaborate</p>
                    <h2 class="approach-section-heading font-bold mb-6 text-white">Working With Your Teams, Not Around Them.</h2>
                    <div class="space-y-4 text-[15px] leading-7">
                        <p>Effective channel marketing requires alignment between the vendor, distributor and partner ecosystem.</p>
                        <p>We work alongside channel marketing, partner management, sales and product teams to connect commercial priorities with practical marketing execution.</p>
                        <p>Depending on your requirements, our involvement may include strategic planning, program development, campaign execution support or ongoing channel marketing coordination.</p>
                        <p class="!text-[#c7a46a]">We adapt to your existing structure rather than expecting your organization to adopt an entirely new operating model.</p>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <p class="text-[22px] font-bold mb-7">What This Means for Your Business</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach([
                            ['handshake','Commercial alignment','Marketing activities support the priorities of channel and sales teams.'],
                            ['hub','Partner relevance','Resources and campaigns reflect how partners actually engage customers.'],
                            ['settings_suggest','Execution readiness','Programs are designed around partner capabilities and operational constraints.'],
                            ['visibility','Performance visibility','Success measures are established around agreed business objectives.']
                        ] as $item)
                        <div class="bg-[#1b3653] border border-white/10 rounded-[6px] p-5">
                            <span class="material-symbols-outlined text-[#c7a46a] mb-3">{{ $item[0] }}</span>
                            <h3 class="text-white text-[15px] font-bold mb-2">{{ $item[1] }}</h3>
                            <p class="text-[13px] leading-5">{{ $item[2] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Capabilities -->
    <section class="bg-white">
        <div class="approach-container py-16 lg:py-20">
            <div class="max-w-3xl mb-11">
                <p class="approach-eyebrow mb-4">Connected capabilities</p>
                <h2 class="approach-heading approach-section-heading font-bold mb-5">One Channel Ecosystem. Six Connected Marketing Capabilities.</h2>
                <p class="approach-body text-[15px]">Channel performance rarely depends on a single activity. Strategy, enablement, education, activation, demand generation and investment management reinforce one another.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach([
                    ['channel-marketing-strategy','corporate_fare','Channel Marketing Strategy','Define where to focus and how to structure channel marketing activity.','Explore Strategy'],
                    ['partner-enablement','auto_stories','Partner Enablement','Equip partners with the messaging, resources and sales support they need.','Explore Enablement'],
                    ['partner-education-training','workspace_premium','Partner Education & Training','Build product understanding and commercial selling confidence.','Explore Education'],
                    ['partner-activation-engagement','groups_3','Partner Activation & Engagement','Encourage participation and coordinated market execution.','Explore Activation'],
                    ['through-channel-demand-generation','dynamic_form','Through-Channel Demand Generation','Create customer engagement and demand through partner networks.','Explore Demand Gen'],
                    ['mdf-channel-performance','query_stats','MDF & Channel Performance','Connect marketing investment with execution and measurable outcomes.','Explore MDF']
                ] as $card)
                <a href="{{ route('page.' . $card[0]) }}" class="approach-card p-6 min-h-[220px] flex flex-col group hover:border-[#c7a46a] hover:shadow-[0_12px_28px_rgba(16,38,63,.08)] transition-all">
                    <span class="material-symbols-outlined text-[24px] text-[#3156a3] mb-5">{{ $card[1] }}</span>
                    <h3 class="text-[16px] font-bold text-[#10263f] mb-3">{{ $card[2] }}</h3>
                    <p class="text-[13px] leading-5 text-[#5d6670] mb-5">{{ $card[3] }}</p>
                    <span class="mt-auto text-[12px] font-bold text-[#3156a3]">{{ $card[4] }} →</span>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Measurement -->
    <section class="bg-[#f7f4ee]">
        <div class="approach-container py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-6">
                    <p class="approach-eyebrow mb-4">Measurement</p>
                    <h2 class="approach-heading approach-section-heading font-bold mb-6">Measure What Matters to Your Channel.</h2>
                    <div class="approach-body space-y-4 text-[15px]">
                        <p>Activity alone isn't a reliable indicator of marketing effectiveness.</p>
                        <p>Campaign launches, training attendance and MDF utilization provide useful operational information, but they don't tell the complete story.</p>
                        <p>We help establish relevant performance indicators based on the objectives and maturity of each program.</p>
                        <p>Depending on the engagement, these may include partner participation, enablement adoption, campaign engagement, qualified opportunities, pipeline contribution and marketing investment effectiveness.</p>
                        <p class="font-bold text-[#10263f]">The goal is to make channel marketing performance easier to understand, evaluate and improve.</p>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="approach-card p-6">
                        <div class="flex items-center justify-between pb-4 mb-4 border-b border-[#ebe6dc]">
                            <p class="approach-eyebrow">Governance &amp; value matrix</p>
                            <p class="text-[10px] font-bold text-[#3156a3]">DUAL-INDEX FRAMEWORK</p>
                        </div>
                        <div class="bg-[#f7f4ee] border border-[#ece7dc] rounded-[5px] p-4 mb-4">
                            <div class="flex justify-between mb-3 text-[10px] font-bold uppercase tracking-[.08em]">
                                <span class="text-[#73777d]">Operational indicators</span>
                                <span class="text-[#3156a3]">Activity depth</span>
                            </div>
                            <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-[12px] text-[#263443]">
                                <span>• Partner portal engagement</span><span>• Training completions</span>
                                <span>• Campaign kit utilization</span><span>• MDF allocation velocity</span>
                            </div>
                        </div>
                        <div class="text-center text-[10px] font-bold uppercase tracking-[.12em] text-[#73777d] mb-4">Elevated to</div>
                        <div class="bg-[#10263f] rounded-[5px] p-4">
                            <div class="flex justify-between mb-3 text-[10px] font-bold uppercase tracking-[.08em]">
                                <span class="text-[#c7a46a]">Commercial value impact</span>
                                <span class="text-white">Revenue direct</span>
                            </div>
                            <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-[12px] text-[#dbe3ed]">
                                <span>• Qualified opportunities</span><span>• Deal registration velocity</span>
                                <span>• Indirect pipeline contribution</span><span>• Attributed MDF ROI</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section id="consultation-booking" class="approach-dark">
        <div class="approach-container py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6">
                    <p class="approach-eyebrow mb-5">Strategic alignment</p>
                    <h2 class="approach-section-heading font-bold mb-5 text-white">Let's Identify What's Holding Your Channel Back.</h2>
                    <p class="text-white text-[15px] leading-7 mb-5">Whether you're developing a new partner program, strengthening an existing ecosystem or improving the return on channel marketing investment, the starting point is understanding where the greatest opportunities lie.</p>
                    <p class="text-[16px] font-bold !text-[#c7a46a]">Talk to Max &amp; Mara about your channel priorities.</p>
                </div>
                <div class="lg:col-span-6">
                    <div class="bg-white text-[#263443] rounded-[6px] p-7">
                        <h3 class="text-[20px] font-bold text-[#10263f] mb-1">Book a Channel Growth Consultation</h3>
                        <p class="text-[12px] text-[#73777d] mb-5" style="color:#454646">Direct access with MBM principal channel advisors.</p>
                        <form class="space-y-3" onsubmit="event.preventDefault();">
                            <div>
                                <label class="block text-[11px] font-semibold mb-1" for="consult-name">Full Name</label>
                                <input id="consult-name" class="w-full border border-[#dfe3e8] rounded-[4px] px-3 py-2 text-[13px]" placeholder="Full name" required>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div><label class="block text-[11px] font-semibold mb-1" for="consult-email">Work Email</label><input id="consult-email" type="email" class="w-full border border-[#dfe3e8] rounded-[4px] px-3 py-2 text-[13px]" placeholder="Work email" required></div>
                                <div><label class="block text-[11px] font-semibold mb-1" for="consult-company">Company</label><input id="consult-company" class="w-full border border-[#dfe3e8] rounded-[4px] px-3 py-2 text-[13px]" placeholder="Company" required></div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold mb-1" for="consult-challenge">Primary Channel Challenge</label>
                                <select id="consult-challenge" class="w-full border border-[#dfe3e8] rounded-[4px] px-3 py-2 text-[13px]">
                                    <option>Channel Marketing Strategy &amp; Tiering</option>
                                    <option>Partner Readiness &amp; Sales Enablement</option>
                                    <option>Low Partner Engagement &amp; Activation</option>
                                    <option>MDF Governance &amp; Channel ROI</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full bg-[#3156a3] hover:bg-[#10263f] text-white rounded-[4px] py-3 text-[13px] font-bold transition-colors">
                                Book a Channel Growth Consultation →
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
