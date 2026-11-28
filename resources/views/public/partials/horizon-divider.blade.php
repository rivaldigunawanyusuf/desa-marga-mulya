@php
  $variant = $variant ?? 'cream-to-sand';
@endphp
<div class="horizon-divider horizon-{{ $variant }}" aria-hidden="true">
  @switch($variant)
    @case('paper-to-canopy')
      <svg viewBox="0 0 1440 56" preserveAspectRatio="none">
        <path d="M0,30 C240,52 460,8 760,26 C1060,44 1260,12 1440,24 L1440,56 L0,56 Z" fill="#D8F4F6" opacity="0.55"></path>
        <path d="M0,38 C280,14 580,50 920,30 C1180,15 1330,34 1440,28 L1440,56 L0,56 Z" fill="#1F593A"></path>
        <path d="M0,44 C320,24 640,52 980,36 C1210,25 1350,40 1440,38 L1440,56 L0,56 Z" fill="#133223"></path>
      </svg>
      @break
    @case('sand-to-cream')
      <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path d="M0,18 C320,38 640,2 980,22 C1220,36 1350,14 1440,20 L1440,44 L0,44 Z" fill="#E0F5CE" opacity="0.6"></path>
        <path d="M0,26 C340,8 680,40 1020,20 C1240,8 1360,26 1440,22 L1440,44 L0,44 Z" fill="#FAF5E8"></path>
      </svg>
      @break
    @default
      <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path d="M0,20 C300,40 600,4 940,22 C1200,36 1340,14 1440,22 L1440,44 L0,44 Z" fill="#D8F4F6" opacity="0.65"></path>
        <path d="M0,28 C360,10 700,40 1040,22 C1250,11 1360,26 1440,24 L1440,44 L0,44 Z" fill="#F2E9D5"></path>
      </svg>
  @endswitch
</div>
