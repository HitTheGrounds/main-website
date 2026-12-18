@php
    $logos = config('seasons.logos');
    $seasons = config('seasons.results');

    $champions = collect($seasons)->map(fn ($pair) => $pair[0])->all();
    $board = collect($seasons)->flatMap(fn ($pair, $year) => [
        ['team' => $pair[0], 'year' => $year, 'role' => 'champion'],
        ['team' => $pair[1], 'year' => $year, 'role' => 'runner'],
    ])->groupBy('team')->map(fn ($rows, $team) => [
        'team' => $team,
        'logo' => $logos[$team][0],
        'dark' => $logos[$team][1] ?? false,
        'total' => $rows->count(),
        'champion' => $rows->where('role', 'champion')->count(),
        'runner' => $rows->where('role', 'runner')->count(),
        'latest' => $rows->max('year'),
    ])->sort(fn ($a, $b) => [$b['total'], $b['champion'], $b['latest']] <=> [$a['total'], $a['champion'], $a['latest']])->values();
@endphp

<x-layouts.public title="Past Seasons" description="Champions and runners-up from every past season of Hit the Grounds, from 2015 to 2026, with an all-time leaderboard.">
    {{-- Title --}}
    <section class="bg-base-100">
        <x-PageContainer class="!pb-6">
            <h1 class="text-center font-heading text-[clamp(2.75rem,8vw,5.5rem)]" data-aos="fade-up">
                <span class="text-base-content">Past </span><span class="text-primary">Seasons</span>
            </h1>
        </x-PageContainer>
    </section>

    {{-- Champions ticker --}}
    <div class="overflow-hidden whitespace-nowrap bg-primary py-4 text-secondary" aria-hidden="true">
        <div class="aw-marquee">
            @foreach ([1, 2] as $copy)
                <span class="inline-flex items-center gap-9 pr-9 text-xl font-extrabold uppercase tracking-wider">
                    @foreach (array_reverse($champions, true) as $year => $name)
                        <span>{{ $year }}</span><span class="opacity-60">{{ $name }}</span><span class="opacity-45">&#9679;</span>
                    @endforeach
                </span>
            @endforeach
        </div>
    </div>

    <section class="bg-base-100">
        <x-PageContainer class="!pt-10">
            <x-SeasonsStage />
        </x-PageContainer>
    </section>

    {{-- Individual award winners of the newest season --}}
    <section class="bg-[#17120E] text-base-100">
        <x-PageContainer>
            <div class="mb-10 text-center" data-aos="fade-up">
                <p class="text-sm font-bold uppercase tracking-[0.22em] text-primary">{{ array_key_first($seasons) }} awards</p>
                <h2 class="mt-3 font-heading text-[clamp(2.2rem,5vw,3.6rem)]">The standout players</h2>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3">
                @foreach (config('seasons.awards') as $i => [$award, $img, $player, $company, $tint])
                    @php [$logo, $dark] = $logos[$company] + [1 => false]; @endphp
                    <article class="aw-card aw-still group flex flex-col items-center rounded-[1.25rem] border border-white/10 p-3 text-center sm:rounded-[1.75rem] sm:p-6"
                             style="background: radial-gradient(120% 80% at 50% 0%, color-mix(in srgb, {{ $tint }} 35%, transparent), transparent 70%), #211A14" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                        <div class="relative flex h-28 w-full items-center justify-center sm:h-44">
                            <span class="aw-glow absolute size-24 rounded-full blur-3xl sm:size-40" style="background: {{ $tint }}" aria-hidden="true"></span>
                            <img src="/award/{{ $img }}.avif" alt="{{ $award }} trophy" loading="lazy" class="aw-float aw-tilt relative h-full w-auto max-w-full object-contain drop-shadow-[0_18px_18px_rgb(0_0_0_/_.5)] transition-transform duration-500 group-hover:scale-110" style="animation-delay: -{{ $i }}s">
                        </div>
                        <p class="mt-3 text-[10px] font-bold uppercase leading-tight tracking-[0.14em] sm:mt-4 sm:text-xs sm:tracking-[0.18em]" style="color: {{ $tint }}">{{ $award }}</p>
                        <h3 class="mt-1 font-heading text-base leading-tight sm:text-3xl">{{ $player }}</h3>
                        <span class="mt-3 inline-flex max-w-full items-center gap-2 rounded-full bg-white/5 py-1 pl-1 pr-3 text-xs sm:mt-4 sm:gap-3 sm:py-1.5 sm:pl-2 sm:pr-4 sm:text-sm font-semibold text-base-100/80">
                            <span class="grid h-6 w-11 shrink-0 place-items-center rounded-full px-1.5 sm:h-8 sm:w-14 sm:px-2 {{ $dark ? 'bg-[#1F2A44]' : 'bg-[#FBFAF6]' }}"><img src="{{ $logo }}" alt="" class="max-h-5 w-auto max-w-full object-contain" loading="lazy"></span>{{ $company }}
                        </span>
                    </article>
                @endforeach
            </div>
        </x-PageContainer>
    </section>

    {{-- Leaderboard: appearances on the podium, as tally marks and numbers --}}
    <section class="bg-base-200">
        <x-PageContainer>
            <div class="mb-10 text-center" data-aos="fade-up">
                <p class="text-sm font-bold uppercase tracking-[0.22em] text-primary-ink">All time</p>
                <h2 class="mt-3 font-heading text-[clamp(2.2rem,5vw,3.6rem)] text-base-content">Who keeps making the podium</h2>
                <p class="mx-auto mt-3 max-w-xl text-base-content/70">Every time a company finishes as champion or runner-up, it earns a mark.</p>
            </div>

            <div class="ps-board mx-auto max-w-5xl overflow-hidden rounded-[2rem] bg-[#17120E] text-base-100 shadow-[0_30px_60px_-30px_rgb(31_27_22_/_.55)]" data-board data-aos="fade-up">
                <div class="hidden grid-cols-[3.5rem_minmax(0,1.3fr)_minmax(0,1.5fr)_5.5rem] items-center gap-4 border-b border-white/10 px-6 py-4 text-[11px] font-bold uppercase tracking-[0.16em] text-base-100/50 md:grid">
                    <span>#</span><span>Company</span><span>Tally</span><span class="text-center">Total</span>
                </div>

                @foreach ($board as $i => $row)
                    <div class="ps-row grid grid-cols-[2.5rem_minmax(0,1fr)_auto] items-center gap-x-4 gap-y-2 border-b border-white/[.07] px-4 py-4 last:border-b-0 sm:px-6 md:grid-cols-[3.5rem_minmax(0,1.3fr)_minmax(0,1.5fr)_5.5rem]" style="--i: {{ $i }}">
                        <span class="font-heading text-2xl text-primary sm:text-3xl">{{ $i + 1 }}</span>

                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-11 w-20 shrink-0 place-items-center rounded-xl px-2 sm:h-12 sm:w-24 {{ $row['dark'] ? 'bg-[#1F2A44]' : 'bg-[#FBFAF6]' }}">
                                <img src="{{ $row['logo'] }}" alt="" class="max-h-8 w-auto max-w-full object-contain sm:max-h-9" loading="lazy">
                            </span>
                            <span class="min-w-0 font-heading text-lg leading-tight sm:text-xl">{{ $row['team'] }}</span>
                        </div>

                        <span class="order-last col-span-2 col-start-2 -mt-1 flex items-center md:order-none md:col-span-1 md:col-start-auto md:mt-0" aria-hidden="true">
                            @php
                                $groups = intdiv($row['total'], 5);
                                $rest = $row['total'] % 5;
                                $n = 0;
                            @endphp
                            <svg class="ps-tally h-6 w-full max-w-[17rem] sm:h-8 md:h-12" preserveAspectRatio="xMinYMid meet" viewBox="0 0 {{ max(1, $groups) * 66 + ($rest ? $rest * 13 + 8 : 0) + 4 }} 56" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round">
                                @for ($g = 0; $g < $groups; $g++)
                                    @foreach ([8, 21, 34, 47] as $x)
                                        <path pathLength="1" class="ps-mark" style="--m: {{ $n++ }}" d="M{{ $g * 66 + $x }} 6 V50"/>
                                    @endforeach
                                    <path pathLength="1" class="ps-mark ps-slash" style="--m: {{ $n++ }}" d="M{{ $g * 66 + 1 }} 42 L{{ $g * 66 + 56 }} 14"/>
                                @endfor
                                @for ($r = 0; $r < $rest; $r++)
                                    <path pathLength="1" class="ps-mark" style="--m: {{ $n++ }}" d="M{{ $groups * 66 + 8 + $r * 13 }} 6 V50"/>
                                @endfor
                            </svg>
                        </span>

                        <span class="text-center font-heading text-4xl leading-none sm:text-5xl md:text-center">
                            <span data-count="{{ $row['total'] }}">{{ $row['total'] }}</span>
                        </span>
                    </div>
                @endforeach
            </div>
        </x-PageContainer>
    </section>


    <script>
        (() => {
            const board = document.querySelector('[data-board]');
            if (!board) return;
            board.classList.add('is-armed');
            const play = () => {
                board.classList.add('is-in');
                if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                board.querySelectorAll('[data-count]').forEach((el, k) => {
                    const end = +el.dataset.count;
                    el.textContent = '0';
                    const row = el.closest('.ps-row');
                    const start = performance.now() + (+row.style.getPropertyValue('--i') * 180) + 250;
                    const tick = (now) => {
                        const t = Math.min(1, Math.max(0, (now - start) / (end * 330)));
                        el.textContent = String(Math.round(end * t));
                        if (t < 1) requestAnimationFrame(tick);
                    };
                    requestAnimationFrame(tick);
                });
            };
            new IntersectionObserver((entries, io) => {
                if (entries.some((e) => e.isIntersecting)) { play(); io.disconnect(); }
            }, { threshold: 0.25 }).observe(board);
        })();
    </script>

    @vite(['resources/js/past-seasons-3d.js'])
</x-layouts.public>
