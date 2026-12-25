@props(['eyebrow', 'title', 'description' => null])
<section class="relative overflow-hidden bg-burgundy-900 py-14 text-cream-50 lg:py-20">
    <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full bg-burgundy-600/50 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-28 left-10 h-72 w-72 rounded-full bg-gold-500/10 blur-3xl"></div>
    <div class="bg-artistic-grid pointer-events-none absolute inset-0 opacity-10"></div>
    <div class="container-custom relative">
        @if(isset($breadcrumb))
            <nav class="mb-5 flex items-center gap-2 text-xs text-cream-200/60" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition hover:text-gold-300">Beranda</a>
                <span>/</span>
                <span class="text-gold-300">{{ $breadcrumb }}</span>
            </nav>
        @endif
        <span class="eyebrow-light">{{ $eyebrow }}</span>
        <h1 class="mt-4 max-w-4xl text-balance font-display text-3xl leading-[1.12] font-semibold text-white sm:text-4xl lg:text-5xl">{{ $title }}</h1>
        @if($description)
            <p class="mt-5 max-w-2xl text-sm leading-7 text-cream-100/70 sm:text-base">{{ $description }}</p>
        @endif
        {{ $slot ?? '' }}
    </div>
</section>
