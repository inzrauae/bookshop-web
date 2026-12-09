<section class="page-hero">
  <div class="container page-hero__inner">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a>
      @foreach (($crumbs ?? []) as $label => $url)
        <i class="fa-solid fa-chevron-right"></i>
        @if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span>{{ $label }}</span>@endif
      @endforeach
    </nav>
    <h1>{{ $title }}</h1>
    @isset($subtitle)<p>{{ $subtitle }}</p>@endisset
  </div>
</section>
