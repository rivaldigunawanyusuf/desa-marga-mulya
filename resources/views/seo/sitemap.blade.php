{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($staticPages as $page)
  <url>
    <loc>{{ $page['loc'] }}</loc>
@if(!empty($page['lastmod']))
    <lastmod>{{ $page['lastmod'] }}</lastmod>
@endif
    <priority>{{ $page['priority'] }}</priority>
  </url>
@endforeach
@foreach($posts as $post)
  <url>
    <loc>{{ route('kabar.show', $post->slug) }}</loc>
    <lastmod>{{ ($post->updated_at ?? $post->published_at ?? $post->created_at)?->toAtomString() }}</lastmod>
    <priority>0.7</priority>
  </url>
@endforeach
</urlset>
