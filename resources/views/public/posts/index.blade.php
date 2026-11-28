@extends('layouts.public')

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('og_image', \App\Support\TextHelper::ogImageUrl('posts/panen-jagung-bumdes.jpg') ?: asset('storage/hero/hamparan-sawah-marga-mulya.jpg'))
@if($isSearch)
  @section('robots', 'noindex, follow')
  @section('suppress_canonical', '1')
@endif

@push('jsonld')
@php
  $listItems = [];
  foreach ($posts as $idx => $item) {
    $listItems[] = [
      '@type' => 'ListItem',
      'position' => $idx + 1,
      'url' => route('kabar.show', $item->slug),
      'name' => $item->title,
    ];
  }
  $itemListJson = [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => $pageHeading,
    'itemListElement' => $listItems,
  ];
  $crumbs = [
    ['name' => 'Beranda', 'url' => route('beranda')],
    ['name' => 'Kabar & Agenda', 'url' => route('kabar.index')],
  ];
  if ($categoryLabel) {
    $crumbs[] = ['name' => $categoryLabel, 'url' => route('kabar.index', ['kategori' => $activeCategory])];
  }
  $breadcrumbJson = \App\Support\SeoHelper::breadcrumbSchema($crumbs);
@endphp
<script type="application/ld+json">{!! json_encode($itemListJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  <section class="page-header">
    <div class="container">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
          <li><a href="{{ route('beranda') }}">Beranda</a></li>
          <li aria-hidden="true">/</li>
          @if($categoryLabel)
            <li><a href="{{ route('kabar.index') }}">Kabar &amp; Agenda</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">{{ $categoryLabel }}</li>
          @else
            <li aria-current="page">Kabar &amp; Agenda</li>
          @endif
        </ol>
      </nav>
      <h1>{{ $pageHeading }}</h1>
      <p>{{ $pageDescription }}</p>
    </div>
  </section>

  <section class="section-block">
    <div class="container">
      <div class="filter-panel">
        <search>
          <form action="{{ route('kabar.index') }}" method="GET" class="filter-form">
            <div class="field">
              <label for="cari-informasi">Cari Berita, Panduan Tani, PKH, atau Surat</label>
              <input
                type="search"
                id="cari-informasi"
                name="cari"
                value="{{ $search }}"
                placeholder="Misal: jagung, Bulog, KA 14, PKH, surat..."
              >
            </div>
            @if($activeCategory)
              <input type="hidden" name="kategori" value="{{ $activeCategory }}">
            @endif
            <button type="submit" class="btn btn-primary">Cari Kabar</button>
            @if($search !== '' || $activeCategory)
              <a href="{{ route('kabar.index') }}" class="btn btn-outline">Tampilkan Semua</a>
            @endif
          </form>
        </search>

        <div class="filter-pills" role="navigation" aria-label="Kategori Kabar">
          <a
            href="{{ route('kabar.index', $search !== '' ? ['cari' => $search] : []) }}"
            class="pill-btn {{ !$activeCategory ? 'is-active' : '' }}"
            @if(!$activeCategory) aria-current="page" @endif
          >
            Semua Kategori
          </a>
          @foreach($categories as $key => $label)
            <a
              href="{{ route('kabar.index', array_filter(['kategori' => $key, 'cari' => $search])) }}"
              class="pill-btn {{ $activeCategory === $key ? 'is-active' : '' }}"
              @if($activeCategory === $key) aria-current="page" @endif
            >
              {{ $label }}
            </a>
          @endforeach
        </div>
      </div>

      @if($posts->isEmpty())
        <div class="empty-state">
          <p>Tidak ditemukan kabar atau artikel yang cocok dengan kata kunci tersebut.</p>
          <a href="{{ route('kabar.index') }}" class="btn btn-primary">Reset Pencarian</a>
        </div>
      @else
        <div class="cards-grid">
          @foreach($posts as $post)
            <article class="post-card">
              @if($post->thumbnailUrl())
                <div class="media-box">
                  <img
                    src="{{ \App\Support\TextHelper::variantUrl($post->thumbnail, '480w') ?: $post->thumbnailUrl() }}"
                    @if(\App\Support\TextHelper::srcset($post->thumbnail))
                      srcset="{{ \App\Support\TextHelper::srcset($post->thumbnail) }}"
                      sizes="(max-width: 639px) 92vw, (max-width: 1179px) 46vw, 31vw"
                    @endif
                    alt="{{ $post->effectiveImageAlt() }}"
                    width="640"
                    height="400"
                    loading="lazy"
                  >
                </div>
              @endif
              <div class="card-body">
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                  <span class="category-tag">{{ $post->categoryLabel() }}</span>
                  <span class="meta-line">{{ $post->formattedDate() }}</span>
                </div>
                <h3>
                  <a href="{{ route('kabar.show', $post->slug) }}">{{ $post->title }}</a>
                </h3>
                <p class="meta-line">{{ $post->excerpt }}</p>
                <div class="card-footer-push" style="display: flex; gap: 0.65rem; flex-wrap: wrap; align-items: center;">
                  <a href="{{ route('kabar.show', $post->slug) }}" class="btn btn-outline btn-sm">
                    Baca Selengkapnya
                  </a>
                  <a
                    href="{{ $post->whatsappShareUrl(route('kabar.show', $post->slug)) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="editorial-sublink"
                  >
                    Bagikan WA
                  </a>
                </div>
              </div>
            </article>
          @endforeach
        </div>

        {{ $posts->links('vendor.pagination.desa') }}
      @endif
    </div>
  </section>
@endsection
