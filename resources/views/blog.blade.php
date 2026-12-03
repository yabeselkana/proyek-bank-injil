@extends('layouts.site')
@section('title', 'Kabar & Renungan')
@section('content')
<x-page-intro :title="$sections->get('journal')?->title ?? 'Benih kebenaran untuk kehidupan.'" :eyebrow="$sections->get('journal')?->eyebrow ?? 'KABAR & RENUNGAN'" :description="$sections->get('journal')?->description" label="Kabar & Renungan">
    <form class="search-form journal-search" method="get" action="{{ route('blog') }}">
        <label for="search" class="sr-only">Cari artikel</label><x-pbi-icon name="book"/>
        <input id="search" type="search" name="q" value="{{ $search }}" placeholder="Temukan tulisan untuk perjalananmu…" maxlength="120">
        <button class="button gold-button">Cari tulisan <span aria-hidden="true">→</span></button>
    </form>
</x-page-intro>
<section class="section journal-index">
    <div class="container">
        <div class="collection-heading"><div><span class="eyebrow">JURNAL PELAYANAN</span><h2>{{ $search ? 'Hasil pencarian' : 'Tulisan terbaru.' }}</h2></div><span class="collection-count">{{ $posts->total() }} tulisan @if($search)· “{{ $search }}”@endif</span></div>
        <div class="post-grid journal-grid">
            @forelse($posts as $post)<x-post-card :post="$post" :featured="$loop->first && !$search && $posts->currentPage() === 1"/>
            @empty<div class="empty-state"><x-pbi-icon name="book"/><h2>Belum ada tulisan ditemukan.</h2><p>Coba kata lain untuk menemukan renunganmu.</p><a href="{{ route('blog') }}" class="button outline-button">Tampilkan semua tulisan</a></div>@endforelse
        </div>
        <div class="pagination">{{ $posts->links() }}</div>
    </div>
</section>
@endsection
