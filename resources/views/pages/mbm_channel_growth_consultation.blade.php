@extends('layouts.app')

@section('title', 'Channel Growth Consultation | Maximize Business Marketing')

@push('styles')
<style>
    .consult-page { background:#f7f4ee; color:#263443; }
    .consult-container { max-width:1280px; margin:0 auto; padding-left:48px; padding-right:48px; }
    .consult-eyebrow { color:#3156a3; font-size:11px; line-height:1; font-weight:700; letter-spacing:.12em; text-transform:uppercase; }
    .consult-heading { color:#10263f; font-family:Manrope,sans-serif; letter-spacing:-.035em; }
    .consult-display { font-size:52px; line-height:1.04; }
    .consult-section { font-size:38px; line-height:1.12; }
    .consult-body { color:#34485e; line-height:1.72; }
    .consult-card { background:#fff; border:1px solid #e8e3d8; border-radius:6px; }
    .consult-dark { background:#10263f; color:#fff; }
    .consult-dark .consult-heading { color:#fff!important; }
    .consult-dark .consult-eyebrow { color:#c7a46a; }
    .consult-dark p { color:#dbe3ed; }
    @media(max-width:1023px){ .consult-container{padding-left:24px;padding-right:24px}.consult-display{font-size:42px}.consult-section{font-size:32px} }
    @media(max-width:640px){ .consult-container{padding-left:20px;padding-right:20px}.consult-display{font-size:36px}.consult-section{font-size:28px} }
</style>
@endpush

@section('content')
<div class="consult-page flex flex-col w-full">

    <!-- Hero -->
    <section>
        <div class="consult-container py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7">
                    <p class="consult-eyebrow mb-5">Channel Growth Consultation</p>
                    <h1 class="consult-heading consult-display font-bold mb-6">Your Channel Has Potential. Let's Find What's Holding It Back.</h1>
                    <p class="consult-body text-[15px] mb-8">
                        Your products may be competitive. Your partner network may be established. Your marketing investments may already be significant. But if partners aren't consistently engaged, enabled or generating meaningful customer opportunities, there's a gap worth understanding.
                    </p>
                    <p class="consult-body text-[15px] mb-8">At Maximize Business Marketing, we help enterprise vendors and distributors identify the friction between channel strategy and market execution.</p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="button" data-open-modal="consultation" class="bg-[#3156a3] hover:bg-[#10263f] text-white px-7 py-3.5 rounded-[4px] text-[14px] font-bold transition-colors">Let's Talk Channel Growth →</button>
                        <a href="{{ route('page.our-approach') }}" class="bg-white border border-[#ddd7ca] text-[#10263f] px-7 py-3.5 rounded-[4px] text-[14px] font-bold text-center">Explore Our Approach</a>
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <div class="relative h-[300px] lg:h-[350px] rounded-[6px] overflow-hidden bg-[#10263f]">
                        <img src="https://lh3.googleusercontent.com/aida/ALJJyrD_Sl4Q4l6eV7Qmd8mJWeYoUuL60TTQQWMjbea5ygSs6aoyo7TiMGVLhw-l-hUrUyVlPt40BdlbyW0CohtVfOFD4aZhY2tU4oSLQlZnKDOvHCIBYuQA1Z9cGZaJwxY3dZcA_qn3o6AreXGMdTLxyIADOhSaxLflM5QBFCU84W59uuiTzIVDcnpQtxhjMSvYKSiJSwUnsoQyHAK--RpuuNaU2CjjBFjI6SnmbbOj5NyYYg" alt="Executive strategy session" class="w-full h-full object-cover opacity-75">
                        <div class="absolute bottom-4 left-4 right-4 bg-[#10263f]/95 border-l-2 border-[#c7a46a] p-4">
                            <p class="text-[10px] font-bold uppercase tracking-[.1em] !text-[#c7a46a] mb-1">Ecosystem advisory</p>
                            <p class="text-[12px] leading-5 !text-white">Strategic discussions with enterprise channel leadership teams.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Challenges -->
    <section class="bg-white">
        <div class="consult-container py-16 lg:py-20">
            <div class="max-w-3xl mb-10">
                <p class="consult-eyebrow mb-4">The channel reality</p>
                <h2 class="consult-heading consult-section font-bold mb-5">Growth Challenges Rarely Exist in Isolation.</h2>
                <p class="consult-body text-[15px]">A channel ecosystem can have the right products, partners and market opportunities yet still struggle to translate potential into performance. Challenges often emerge across readiness, engagement, execution and visibility.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach([
                    ['01','Unclear Channel Priorities','Too many partner segments, markets or initiatives compete for limited resources, causing diluted investment and unclear ROI.','Strategic Resource Allocation','balance'],
                    ['02','Partners Aren’t Sales-Ready','Partners lack the messaging, confidence or commercial resources to position solutions effectively to executive buyers.','Partner Enablement Gaps','verified'],
                    ['03','Complex Solutions Are Difficult to Sell','Technical capabilities aren’t translated into customer problems, business value and relevant use cases.','Narrative Translation','psychology'],
                    ['04','Partner Engagement Is Inconsistent','Programs launch with enthusiasm, but participation drops and sustained market activity remains limited.','Activation Lifecycle','cycle'],
                    ['05','Demand Generation Isn’t Connecting','Campaigns run in siloes without tactical coordination between vendors, partners and sales teams.','Through-Channel Alignment','hub'],
                    ['06','Marketing Investment Lacks Visibility','Activity is completed, but the relationship between investment, participation and commercial outcomes remains unclear.','MDF Governance','query_stats']
                ] as $item)
                <article class="consult-card p-6 min-h-[190px] flex flex-col">
                    <p class="text-[10px] font-bold text-[#c7a46a] mb-3">{{ $item[0] }}</p>
                    <h3 class="text-[16px] font-bold text-[#10263f] mb-3">{{ $item[1] }}</h3>
                    <p class="text-[12px] leading-5 text-[#5d6670] mb-5">{{ $item[2] }}</p>
                    <div class="mt-auto pt-3 border-t border-[#eee9df] flex items-center gap-2 text-[11px] font-bold text-[#3156a3]">
                        <span class="material-symbols-outlined text-[16px]">{{ $item[4] }}</span>{{ $item[3] }}
                    </div>
                </article>
                @endforeach
            </div>
            <div class="mt-6 bg-[#f7f4ee] border border-[#e8e3d8] rounded-[6px] px-6 py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
                <div class="flex items-start gap-4">
                    <span class="material-symbols-outlined text-[#3156a3]">insights</span>
                    <p class="text-[14px] font-bold text-[#10263f]">These challenges require a clearer understanding of where the channel is losing momentum.</p>
                </div>
                <button type="button" data-open-modal="consultation" class="shrink-0 bg-[#10263f] text-white px-5 py-3 rounded-[4px] text-[12px] font-bold">Discuss Your Challenges</button>
            </div>
        </div>
    </section>

    <!-- What we uncover -->
    <section>
        <div class="consult-container py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5 lg:sticky lg:top-28">
                    <p class="consult-eyebrow mb-4">Where we start</p>
                    <h2 class="consult-heading consult-section font-bold mb-5">Before Recommending Solutions, We Understand the Problem.</h2>
                    <p class="consult-body text-[15px] mb-6">Every channel ecosystem is different. Our initial conversation focuses on your business context, not a predetermined service package.</p>
                    <div class="h-[210px] rounded-[6px] overflow-hidden mb-5">
                        <img src="https://lh3.googleusercontent.com/aida/ALJJyrA6N5h9cakhB9UG--NV3D_J5aG80BMAon8nKFuujMVnb81RU1kyDBIlzO0Urzc8ROSAxF_gZgM-7M7pCJkoCc7IJhRPdsnZyw4uzEJVKHasR2g_Ep64_Gqcv-VxLiBYW0QGlRoAAhh2AS3JIpdAi87gnLw8NLwYJb6bjM6xZz7evZqEmIr2bPjQm3sN3Aj64THGPXPmciax6S6lP36MJNwytbZvOzEBtcoD5BHUdrNh0Q" alt="Consultation team" class="w-full h-full object-cover">
                    </div>
                    <button type="button" data-open-modal="consultation" class="bg-[#3156a3] text-white px-6 py-3 rounded-[4px] text-[13px] font-bold">Discuss Your Channel Challenges</button>
                </div>
                <div class="lg:col-span-7 space-y-3">
                    @foreach([
                        ['corporate_fare','Your Business Priorities','What you’re trying to achieve across markets, solution lines, product transitions and core partner relationships.'],
                        ['diversity_3','Your Partner Ecosystem','How distributors, resellers, systems integrators and alliance partners operate, earn revenue and engage with your portfolio.'],
                        ['auto_transmission','Your Current Marketing Execution','How enablement, engagement, partner campaigns and MDF investments are deployed and governed.'],
                        ['speed','Your Commercial Friction','Where execution slows down, opportunities slip through the cracks or marketing ROI is difficult to substantiate.']
                    ] as $area)
                    <article class="consult-card p-5 flex items-start gap-4">
                        <span class="material-symbols-outlined text-[#3156a3]">{{ $area[0] }}</span>
                        <div><h3 class="text-[15px] font-bold text-[#10263f] mb-2">{{ $area[1] }}</h3><p class="text-[12px] leading-5 text-[#5d6670]">{{ $area[2] }}</p></div>
                    </article>
                    @endforeach
                    <div class="bg-[#eae7df] border-l-2 border-[#c7a46a] p-5 text-[13px] text-[#263443]">
                        The objective is to identify whether there is a meaningful opportunity for MBM to support your priorities. Looking for a baseline? <a href="{{ route('page.channel-marketing-assessment') }}" class="font-bold text-[#3156a3] underline">Explore our Channel Marketing Assessment.</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Conversation -->
    <section class="bg-white">
        <div class="consult-container py-16 lg:py-20">
            <div class="text-center max-w-3xl mx-auto mb-10">
                <p class="consult-eyebrow mb-4">The conversation</p>
                <h2 class="consult-heading consult-section font-bold mb-4">A Focused Business Discussion. Not Another Generic Sales Pitch.</h2>
                <p class="consult-body text-[15px]">Our strategic discovery calls are candid, rigorous and commercially anchored.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach([
                    ['01','Tell Us About Your Channel','We’ll start with your business model, solutions, target markets, partner mix and commercial targets.','chat'],
                    ['02','Explore the Friction','We’ll discuss where readiness, activation or performance measurement may be limiting progress.','troubleshoot'],
                    ['03','Identify a Practical Way Forward','If there’s a fit, we’ll outline high-leverage areas and agree on practical next steps.','route']
                ] as $stage)
                <article class="consult-card p-6">
                    <div class="flex items-center justify-between mb-5"><span class="text-[22px] font-bold text-[#c7a46a]">{{ $stage[0] }}</span><span class="material-symbols-outlined text-[#3156a3]">{{ $stage[3] }}</span></div>
                    <h3 class="text-[16px] font-bold text-[#10263f] mb-3">{{ $stage[1] }}</h3>
                    <p class="text-[12px] leading-5 text-[#5d6670]">{{ $stage[2] }}</p>
                </article>
                @endforeach
            </div>
            <p class="text-center mt-7 text-[12px] text-[#5d6670]">No predetermined package. No unrealistic promises. Just a commercially relevant discussion.</p>
        </div>
    </section>

    <!-- Leaders -->
    <section>
        <div class="consult-container py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6">
                    <p class="consult-eyebrow mb-4">Who we work with</p>
                    <h2 class="consult-heading consult-section font-bold mb-5">For Leaders Responsible for Making Channel Growth Happen.</h2>
                    <p class="consult-body text-[15px] mb-6">Whether you're designing a new initiative or improving an established program, the starting point is understanding what needs to change.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach(['Channel Marketing Directors','Channel Sales Leaders','Enterprise Marketing Teams','Regional & Global BD Leaders','Technology Vendors','Organizations Scaling Ecosystems'] as $role)
                        <div class="bg-white border border-[#e8e3d8] rounded-[5px] p-3 flex items-start gap-2 text-[12px] font-bold text-[#263443]"><span class="material-symbols-outlined text-[#3156a3] text-[16px]">check_circle</span>{{ $role }}</div>
                        @endforeach
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="h-[300px] rounded-[6px] overflow-hidden">
                        <img src="https://lh3.googleusercontent.com/aida/ALJJyrAjD2fzkCgqSeNuiQT2XYh62dd9AWGkdct2qXG6jnoVIwI-OTj8w5TomlCPqPWT4-L6b_EL01GRhDsxQJ4rCaXTyIThDEQ73PnTtjg5kzFHwuKiiaMzN0cLZ37gmzjltoi9IUq3qARqaMHJ6HFQS9TXQ8RFeJuEVx60sxhP8fV5YxPxA7MPfHxNuEF186KM7m_68WVO3j0BtN6xD6qkGrc-fpsyLQL-aKXVwackPWAbJQ" alt="Enterprise headquarters" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MBM distinction -->
    <section class="consult-dark">
        <div class="consult-container py-16 lg:py-20">
            <div class="max-w-3xl">
                <p class="consult-eyebrow mb-4">The MBM distinction</p>
                <h2 class="consult-heading consult-section font-bold mb-6">We Connect the Pieces That Make Channel Marketing Work.</h2>
                <div class="space-y-4 text-[15px] leading-7">
                    <p>Channel marketing is often divided between strategy, content, partner programs, campaigns and performance reporting.</p>
                    <p class="font-bold !text-white">MBM approaches these as connected commercial capabilities.</p>
                    <p>We align priorities, equip partners, coordinate execution and create clearer visibility into outcomes.</p>
                    <p>Our focus is not simply on delivering more marketing activity. It’s on making it more relevant, coordinated and commercially useful.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 mt-8">
                    <a href="{{ route('page.channel-marketing-strategy') }}" class="bg-white text-[#10263f] px-7 py-3 rounded-[4px] text-[13px] font-bold text-center">Explore Our Services</a>
                    <button type="button" data-open-modal="consultation" class="bg-[#3156a3] text-white px-7 py-3 rounded-[4px] text-[13px] font-bold">Talk to Max &amp; Mara</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Final -->
    <section class="bg-white">
        <div class="consult-container py-16 lg:py-20">
            <div class="bg-[#f7f4ee] border border-[#e8e3d8] rounded-[7px] px-7 py-10 lg:px-12">
                <div class="max-w-2xl">
                    <p class="consult-eyebrow mb-4">Start the conversation</p>
                    <h2 class="consult-heading consult-section font-bold mb-5">Let’s Understand What Your Channel Needs Next.</h2>
                    <p class="consult-body text-[15px] mb-6">You don't need to arrive with a detailed brief or fully defined scope. Tell us where you're seeing challenges and what you'd like to improve.</p>
                    <button type="button" data-open-modal="consultation" class="bg-[#3156a3] hover:bg-[#10263f] text-white px-7 py-3.5 rounded-[4px] text-[13px] font-bold">Talk to Max &amp; Mara</button>
                    <p class="text-[11px] text-[#73777d] mt-4">Share a little about your business and we'll take the conversation from there.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Consultation modal -->
    <div id="consult-modal" class="fixed inset-0 z-[80] hidden items-center justify-center p-4 bg-[#10263f]/75" role="dialog" aria-modal="true" aria-labelledby="consult-modal-title">
        <div id="consult-modal-box" class="relative w-full max-w-xl max-h-[90vh] overflow-y-auto bg-white rounded-[6px] p-6 sm:p-8">
            <button type="button" id="consult-close" aria-label="Close" class="absolute top-5 right-5 text-[#263443]"><span class="material-symbols-outlined">close</span></button>
            <div id="consult-form-state">
                <p class="consult-eyebrow mb-2">Let's connect</p>
                <h3 id="consult-modal-title" class="text-[24px] font-bold text-[#10263f] mb-2">Tell Us What's Happening in Your Channel.</h3>
                <p class="text-[12px] text-[#73777d] mb-6">Share a few details about your business and what you'd like to discuss.</p>
                <form id="consult-form" class="space-y-3" novalidate>
                    <div><label class="block text-[11px] font-bold mb-1" for="consult-fullname">Full Name *</label><input id="consult-fullname" class="w-full border border-[#dfe3e8] rounded-[4px] px-3 py-2.5 text-[13px]" required></div>
                    <div><label class="block text-[11px] font-bold mb-1" for="consult-email">Work Email *</label><input id="consult-email" type="email" class="w-full border border-[#dfe3e8] rounded-[4px] px-3 py-2.5 text-[13px]" required></div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div><label class="block text-[11px] font-bold mb-1" for="consult-company">Company *</label><input id="consult-company" class="w-full border border-[#dfe3e8] rounded-[4px] px-3 py-2.5 text-[13px]" required></div>
                        <div><label class="block text-[11px] font-bold mb-1" for="consult-title">Job Title *</label><input id="consult-title" class="w-full border border-[#dfe3e8] rounded-[4px] px-3 py-2.5 text-[13px]" required></div>
                    </div>
                    <div><label class="block text-[11px] font-bold mb-1" for="consult-topic">What Would You Like to Discuss? *</label><select id="consult-topic" class="w-full border border-[#dfe3e8] rounded-[4px] px-3 py-2.5 text-[13px]" required><option value="">Select an area...</option><option>Channel Marketing Strategy</option><option>Partner Enablement</option><option>Partner Education & Training</option><option>Partner Activation & Engagement</option><option>Through-Channel Demand Generation</option><option>MDF & Channel Performance</option><option>General Channel Growth Challenge</option></select></div>
                    <p id="consult-error" class="hidden text-[12px] text-red-700">Please complete all required fields with a valid email address.</p>
                    <button type="submit" class="w-full bg-[#3156a3] hover:bg-[#10263f] text-white rounded-[4px] py-3 text-[13px] font-bold">Request a Consultation</button>
                </form>
            </div>
            <div id="consult-success" class="hidden text-center py-10">
                <span class="material-symbols-outlined text-[44px] text-[#3156a3] mb-4">check_circle</span>
                <h3 class="text-[22px] font-bold text-[#10263f] mb-2">Thank You for Reaching Out.</h3>
                <p class="text-[13px] text-[#73777d]">We'll be in touch to discuss the next steps.</p>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
 const modal=document.getElementById('consult-modal'), box=document.getElementById('consult-modal-box');
 function openModal(){modal.classList.remove('hidden');modal.classList.add('flex');document.body.style.overflow='hidden';setTimeout(()=>document.getElementById('consult-fullname').focus(),50)}
 function closeModal(){modal.classList.add('hidden');modal.classList.remove('flex');document.body.style.overflow=''}
 document.addEventListener('click',function(e){const trigger=e.target.closest('[data-open-modal=\"consultation\"]');if(trigger){e.preventDefault();openModal()}});
 document.getElementById('consult-close').addEventListener('click',closeModal);
 modal.addEventListener('click',function(e){if(!box.contains(e.target))closeModal()});
 document.addEventListener('keydown',function(e){if(e.key==='Escape')closeModal()});
 document.getElementById('consult-form').addEventListener('submit',function(e){
  e.preventDefault();
  const name=document.getElementById('consult-fullname'),email=document.getElementById('consult-email'),company=document.getElementById('consult-company'),title=document.getElementById('consult-title'),topic=document.getElementById('consult-topic');
  const valid=name.value.trim()&&email.value.includes('@')&&email.value.includes('.')&&company.value.trim()&&title.value.trim()&&topic.value;
  if(!valid){document.getElementById('consult-error').classList.remove('hidden');return}
  document.getElementById('consult-form-state').classList.add('hidden');document.getElementById('consult-success').classList.remove('hidden');
 });
})();
</script>
@endsection
