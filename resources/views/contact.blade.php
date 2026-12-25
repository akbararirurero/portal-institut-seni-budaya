@extends('layouts.public')

@section('title', 'Kontak')
@section('meta_description', 'Hubungi Institut Seni dan Budaya untuk informasi akademik, kunjungan galeri, kolaborasi seni, dan publikasi karya.')

@section('content')
<x-page-header eyebrow="Terhubung dengan Kami" title="Hubungi Institut Seni dan Budaya" description="Kami terbuka untuk pertanyaan seputar akademik, kunjungan galeri, kolaborasi seni, maupun publikasi karya." breadcrumb="Kontak" />

<section class="bg-cream-50 py-16 lg:py-24">
    <div class="container-custom grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <span class="eyebrow">Informasi Kontak</span>
            <h2 class="section-title mt-5">Mari Berbincang</h2>
            <p class="mt-4 text-sm leading-7 text-muted">Tim kami siap membantu Anda. Silakan hubungi kami melalui salah satu kanal berikut.</p>

            <div class="mt-8 space-y-4">
                <div class="card flex gap-4 rounded-2xl p-5">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16v12H4z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m4 7 8 6 8-6"/></svg>
                    </span>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-muted">Email</p>
                        <a href="mailto:{{ $profile?->contact_email ?? 'info@institutsenibudaya.ac.id' }}" class="mt-1 block font-semibold text-ink hover:text-burgundy-700">{{ $profile?->contact_email ?? 'info@institutsenibudaya.ac.id' }}</a>
                    </div>
                </div>
                <div class="card flex gap-4 rounded-2xl p-5">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>
                    </span>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-muted">Telepon</p>
                        <p class="mt-1 font-semibold text-ink">{{ $profile?->contact_phone ?? '(022) 1234 5678' }}</p>
                    </div>
                </div>
                <div class="card flex gap-4 rounded-2xl p-5">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5" stroke-width="1.8"/></svg>
                    </span>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-muted">Alamat Kampus</p>
                        <p class="mt-1 text-sm leading-7 font-semibold text-ink">{{ $profile?->address ?? 'Jalan Budaya Nusantara No. 7, Sukasari, Bandung, Jawa Barat 40152' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="card overflow-hidden rounded-[2.5rem]">
                <div class="relative overflow-hidden bg-burgundy-900">
                    <img src="{{ asset('images/seed/facility-1.svg') }}" alt="Galeri Institut Seni dan Budaya" class="aspect-[16/9] w-full object-cover opacity-90">
                    <div class="absolute inset-0 bg-gradient-to-t from-burgundy-950/80 via-burgundy-950/20 to-transparent"></div>
                    <div class="absolute bottom-6 left-7 right-7 text-cream-50">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold-300">Kunjungi Kampus</p>
                        <h3 class="mt-2 font-display text-2xl leading-snug font-semibold text-white sm:text-3xl">Galeri dan ruang seni kami terbuka untuk publik.</h3>
                    </div>
                </div>
                <div class="grid gap-6 p-7 sm:grid-cols-2 sm:p-9">
                    <div>
                        <h4 class="font-display text-xl font-semibold text-ink">Jam Operasional</h4>
                        <ul class="mt-4 space-y-2.5 text-sm text-muted">
                            <li class="flex justify-between gap-4 border-b border-cream-200 pb-2.5"><span>Senin – Jumat</span><span class="font-semibold text-ink">08.00 – 16.00 WIB</span></li>
                            <li class="flex justify-between gap-4 border-b border-cream-200 pb-2.5"><span>Sabtu</span><span class="font-semibold text-ink">09.00 – 13.00 WIB</span></li>
                            <li class="flex justify-between gap-4"><span>Minggu &amp; Hari Libur</span><span class="font-semibold text-ink">Sesuai Agenda</span></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-display text-xl font-semibold text-ink">Topik Layanan</h4>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="rounded-full bg-cream-100 px-3 py-1.5 text-xs font-medium text-ink/75">Informasi Akademik</span>
                            <span class="rounded-full bg-cream-100 px-3 py-1.5 text-xs font-medium text-ink/75">Kunjungan Galeri</span>
                            <span class="rounded-full bg-cream-100 px-3 py-1.5 text-xs font-medium text-ink/75">Kolaborasi Seni</span>
                            <span class="rounded-full bg-cream-100 px-3 py-1.5 text-xs font-medium text-ink/75">Publikasi Karya</span>
                            <span class="rounded-full bg-cream-100 px-3 py-1.5 text-xs font-medium text-ink/75">Pameran</span>
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <div class="flex flex-col gap-4 rounded-2xl border border-cream-200 bg-cream-50 p-6 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-display text-lg font-semibold text-ink">Ada pertanyaan atau rencana kolaborasi?</p>
                                <p class="mt-1 text-sm text-muted">Kirim email langsung ke bagian humas kami.</p>
                            </div>
                            <a href="mailto:{{ $profile?->contact_email ?? 'info@institutsenibudaya.ac.id' }}" class="btn-primary shrink-0">Kirim Email</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
