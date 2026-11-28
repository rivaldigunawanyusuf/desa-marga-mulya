@extends('layouts.public')

@section('title', \App\Support\SeoHelper::formatArticleTitle($post->meta_title ?: $post->title, $profile->village_name))
@section('meta_description', \Illuminate\Support\Str::limit($post->meta_description ?: $post->excerpt, 155, ''))
@section('og_type', 'article')
@if($post->thumbnailUrl())
  @section('og_image', \App\Support\TextHelper::ogImageUrl($post->thumbnail) ?: $post->thumbnailUrl())
@endif

@push('jsonld')
@php
  $authorName = $post->author?->name ?? 'Tim Layanan & Informasi Desa';
  $authorRole = $post->author?->position_title ?? 'Pengelola Portal Desa';
  $coverOg = $post->thumbnail ? (\App\Support\TextHelper::ogImageUrl($post->thumbnail) ?: $post->thumbnailUrl()) : null;

  if ($post->category === 'agenda' && $post->event_date) {
    $mainSchema = [
      '@context' => 'https://schema.org',
      '@type' => 'Event',
      'name' => $post->title,
      'startDate' => $post->event_date->toAtomString(),
      'endDate' => $post->event_date->copy()->addHours(3)->toAtomString(),
      'eventStatus' => 'https://schema.org/EventScheduled',
      'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
      'description' => $post->excerpt,
      'location' => [
        '@type' => 'Place',
        'name' => $post->event_location ?: 'Balai Kantor ' . $profile->village_name,
        'address' => $profile->address,
      ],
      'organizer' => [
        '@type' => 'Organization',
        'name' => 'Tim Pengelola Portal MULYA & ' . $profile->bumdes_name,
        'url' => route('beranda'),
      ],
    ];
  } else {
    $mainSchema = [
      '@context' => 'https://schema.org',
      '@type' => 'Article',
      'headline' => $post->title,
      'description' => $post->excerpt,
      'datePublished' => ($post->published_at ?? $post->created_at)?->toAtomString(),
      'dateModified' => ($post->updated_at ?? $post->published_at ?? $post->created_at)?->toAtomString(),
      'author' => [
        '@type' => 'Person',
        'name' => $authorName,
        'jobTitle' => $authorRole,
      ],
      'publisher' => [
        '@type' => 'Organization',
        'name' => 'Tim Pengelola Portal MULYA',
      ],
    ];
    if ($coverOg) {
      $mainSchema['image'] = [$coverOg];
    }
  }

  $breadcrumbJson = \App\Support\SeoHelper::breadcrumbSchema([
    ['name' => 'Beranda', 'url' => route('beranda')],
    ['name' => 'Kabar & Agenda', 'url' => route('kabar.index')],
    ['name' => $post->categoryLabel(), 'url' => route('kabar.index', ['kategori' => $post->category])],
    ['name' => $post->title, 'url' => route('kabar.show', $post->slug)],
  ]);
@endphp
<script type="application/ld+json">{!! json_encode($mainSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  <section class="page-header">
    <div class="container">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
          <li><a href="{{ route('beranda') }}">Beranda</a></li>
          <li aria-hidden="true">/</li>
          <li><a href="{{ route('kabar.index') }}">Kabar &amp; Agenda</a></li>
          <li aria-hidden="true">/</li>
          <li><a href="{{ route('kabar.index', ['kategori' => $post->category]) }}">{{ $post->categoryLabel() }}</a></li>
          <li aria-hidden="true">/</li>
          <li aria-current="page">{{ \Illuminate\Support\Str::limit($post->title, 48) }}</li>
        </ol>
      </nav>
      <h1>{{ $post->title }}</h1>
      <p>
        <span class="category-tag">{{ $post->categoryLabel() }}</span>
        &nbsp; Terbit {{ $post->formattedDate() }}
        &middot; Diperbarui {{ $post->formattedUpdatedDate() }}
        &middot; oleh {{ $authorName }}
      </p>
    </div>
  </section>

  <section class="section-block">
    <div class="container article-layout">
      <article>
        @if($post->thumbnailUrl())
          <div class="article-cover">
            <img
              src="{{ \App\Support\TextHelper::variantUrl($post->thumbnail, '960w') ?: $post->thumbnailUrl() }}"
              @if(\App\Support\TextHelper::srcset($post->thumbnail))
                srcset="{{ \App\Support\TextHelper::srcset($post->thumbnail) }}"
                sizes="(max-width: 1179px) 92vw, 720px"
              @endif
              alt="{{ $post->effectiveImageAlt() }}"
              width="1200"
              height="675"
              fetchpriority="high"
            >
          </div>
        @endif

        @if($post->category === 'agenda' && ($post->event_date || $post->event_location))
          <div class="surface-card" style="margin-bottom: 1.5rem; border-top: 3px solid var(--gold-harvest);">
            <h2 style="margin-top: 0; font-family: var(--font-display); font-size: 1.2rem;">Jadwal &amp; Lokasi Kegiatan</h2>
            @if($post->event_date)
              <p class="meta-line"><strong>Waktu:</strong> {{ \App\Support\TextHelper::formatDate($post->event_date) }} pukul {{ $post->event_date->format('H.i') }} WIB</p>
            @endif
            @if($post->event_location)
              <p class="meta-line"><strong>Lokasi:</strong> {{ $post->event_location }}</p>
            @endif
          </div>
        @endif

        <div class="article-body">
          {!! \App\Support\TextHelper::renderArticleBody($post->content) !!}
        </div>

        @if($post->source_reference)
          <p class="meta-line" style="margin-top: 1.5rem; padding: 0.75rem 1rem; background: var(--bg-stone); border: 1px solid var(--hairline-light);">
            <strong>Sumber Rujukan:</strong> {{ $post->source_reference }}
          </p>
        @endif

        <div style="margin-top: 2rem; padding-top: 1.25rem; border-top: 1px solid var(--border-subtle); display: flex; flex-wrap: wrap; gap: 0.75rem;">
          <a href="{{ route('kabar.index') }}" class="btn btn-outline">Kembali ke Kabar Desa</a>
          <a
            href="{{ $post->whatsappShareUrl(route('kabar.show', $post->slug)) }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-primary"
          >
            Bagikan ke WhatsApp Warga
          </a>
          <button type="button" class="btn btn-outline" data-copy-url="{{ route('kabar.show', $post->slug) }}?utm_source=whatsapp&utm_medium=copy">
            Salin Tautan Artikel
          </button>
        </div>
        <p id="copy-article-status" class="meta-line" aria-live="polite" style="margin-top: 0.5rem;"></p>
      </article>

      <aside style="display: flex; flex-direction: column; gap: 1.25rem;">
        @if($post->relatedProduct)
          <div class="surface-card" style="border-top: 3px solid var(--gold-harvest);">
            <span class="category-tag" style="margin-bottom: 0.45rem;">Komoditas Terkait</span>
            <h2 style="margin: 0 0 0.45rem; font-family: var(--font-display); font-size: 1.2rem;">{{ $post->relatedProduct->name }}</h2>
            <p class="price-line" style="margin-bottom: 0.5rem;">{{ $post->relatedProduct->price_info }}</p>
            <p class="meta-line" style="margin-bottom: 0.85rem;">{{ $post->relatedProduct->seller_name }} ({{ $post->relatedProduct->statusLabel() }})</p>
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
              <a href="{{ $post->relatedProduct->anchorUrl() }}" class="btn btn-primary btn-sm">Lihat di Pasar BUMDes</a>
              <a href="{{ route('bumdes.index') }}#kalkulator-jemur" class="btn btn-outline btn-sm">Hitung Kadar Air 14%</a>
            </div>
          </div>
        @endif

        <div class="surface-card" style="border-top: 3px solid var(--green-primary);">
          <h2 style="margin-top: 0; font-family: var(--font-display); font-size: 1.2rem;">Jam Pelayanan Kantor Desa</h2>
          <p style="margin: 0 0 0.5rem;"><strong>{{ $profile->operating_hours }}</strong></p>
          <p class="meta-line" style="margin-bottom: 1rem;">{{ $profile->weekend_note }}</p>
          <a href="{{ route('kontak.index') }}" class="btn btn-outline btn-sm">Tanya Staf via Kontak</a>
        </div>

        @if($relatedPosts->isNotEmpty())
          <div class="surface-card">
            <h2 style="margin-top: 0; font-size: 1.125rem;">Kabar &amp; Panduan Terkait</h2>
            <div style="display: flex; flex-direction: column; gap: 0.9rem;">
              @foreach($relatedPosts as $related)
                <div style="padding-top: 0.75rem; border-top: 1px solid var(--border-subtle);">
                  <span class="category-tag">{{ $related->categoryLabel() }}</span>
                  <h3 style="margin: 0.35rem 0 0.25rem; font-size: 1rem;">
                    <a href="{{ route('kabar.show', $related->slug) }}" style="color: var(--ink); text-decoration: none;">
                      {{ $related->title }}
                    </a>
                  </h3>
                  <p class="meta-line">{{ $related->formattedDate() }}</p>
                </div>
              @endforeach
            </div>
          </div>
        @endif
      </aside>
    </div>
  </section>
@endsection
