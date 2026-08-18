@extends('layouts2.app')

@section(
    'title',
    'Terms & Conditions | SPINCRASHAPK'
)

@section(
    'meta_description',
    $page['meta_description']
)

@section('content')

<section class="mx-auto max-w-5xl px-4 py-10 sm:py-14 lg:px-8 lg:py-16">

    {{-- Header --}}
    <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-gradient-to-br from-brand-500/15 via-white/[.04] to-transparent p-6 sm:p-10">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-brand-500/10 blur-3xl"></div>

        <div class="relative">

            <div class="inline-flex items-center gap-2 rounded-full border border-brand-400/20 bg-brand-400/10 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-brand-300">
                Legal Information
            </div>

            <h1 class="mt-5 text-3xl font-black sm:text-4xl lg:text-5xl">
                {{ $page['title'] }}
            </h1>

            <p class="mt-4 max-w-3xl text-sm leading-7 text-white/55 sm:text-base">
                {{ $page['intro'] }}
            </p>

            <div class="mt-5 flex flex-wrap items-center gap-3 text-xs text-white/35">

                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                    Last Updated:
                    {{ $page['updated_at'] }}
                </span>

                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                    SPINCRASHAPK
                </span>

            </div>

        </div>

    </div>


    {{-- Content --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-[240px_1fr]">

        {{-- Sidebar --}}
        <aside class="h-fit lg:sticky lg:top-24">

            <div class="glass rounded-2xl p-5">

                <p class="text-xs font-black uppercase tracking-wider text-brand-300">
                    Legal Pages
                </p>

                <div class="mt-4 space-y-2">

                    <a
                        href="{{ route('terms') }}"
                        class="block rounded-xl bg-brand-500 px-4 py-3 text-sm font-bold text-white"
                    >
                        Terms & Conditions
                    </a>

                    <a
                        href="{{ route('privacy') }}"
                        class="block rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold text-white/60 transition hover:bg-white/10 hover:text-white"
                    >
                        Privacy Policy
                    </a>

                </div>

            </div>

        </aside>


        {{-- Sections --}}
        <div class="space-y-5">

            @foreach($page['sections'] as $section)

                <article class="glass rounded-3xl p-6 sm:p-7">

                    <h2 class="text-xl font-black sm:text-2xl">
                        {{ $section['title'] }}
                    </h2>


                    <div class="mt-4 space-y-4">

                        @foreach($section['content'] as $paragraph)

                            <p class="text-sm leading-7 text-white/55 sm:text-base">
                                {{ $paragraph }}
                            </p>

                        @endforeach

                    </div>


                    @if(!empty($section['support_url']))

                        <a
                            href="{{ $section['support_url'] }}"
                            target="_blank"
                            rel="noopener"
                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-sky-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-sky-400"
                        >
                            ✈ Contact Customer Support
                        </a>

                    @endif

                </article>

            @endforeach

        </div>

    </div>

</section>

@endsection
