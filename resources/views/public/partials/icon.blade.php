@php
  $iconName = $name ?? 'document';
  $iconSize = $size ?? 24;
@endphp
<svg
  aria-hidden="true"
  class="ui-icon ui-icon-{{ $iconName }}"
  width="{{ $iconSize }}"
  height="{{ $iconSize }}"
  viewBox="0 0 24 24"
  fill="none"
  stroke-linecap="round"
  stroke-linejoin="round"
>
  @switch($iconName)
    @case('sun')
      <circle cx="12" cy="12" r="5" fill="#FFD15C" stroke="#8C5308" stroke-width="1.85"></circle>
      <path d="M9.6 9.6a3 3 0 0 1 3.8-1.1" stroke="#FFF9E3" stroke-width="1.5"></path>
      <path d="M12 2.4v2M12 19.6v2M4.9 4.9l1.45 1.45M17.65 17.65l1.45 1.45M2.4 12h2M19.6 12h2M6.35 17.65l-1.45 1.45M19.1 4.9l-1.45 1.45" stroke="#D98A16" stroke-width="2"></path>
      @break
    @case('cloud-sun')
      <circle cx="15.5" cy="8.5" r="3.8" fill="#FFD15C" stroke="#8C5308" stroke-width="1.75"></circle>
      <path d="M15.5 2.3v1.3M21.7 8.5h-1.3M19.9 4.1l-.9.9" stroke="#D98A16" stroke-width="1.8"></path>
      <path d="M8.5 19.5h8.2a3.3 3.3 0 0 0 .35-6.58A4.6 4.6 0 0 0 8.1 11.4a3.9 3.9 0 0 0 .4 8.1Z" fill="#E8FAFC" stroke="#186D78" stroke-width="1.85"></path>
      <path d="M9.4 13.4a3.1 3.1 0 0 1 4.1-1.2" stroke="#FFFFFF" stroke-width="1.45"></path>
      @break
    @case('cloud')
      <path d="M7.5 18.8h9.8a3.8 3.8 0 0 0 .32-7.59 5.5 5.5 0 0 0-10.65-1.16A4.25 4.25 0 0 0 7.5 18.8Z" fill="#D8F4F6" stroke="#186D78" stroke-width="1.85"></path>
      <path d="M9.1 10.6a3.9 3.9 0 0 1 5.1-1.3" stroke="#FFFFFF" stroke-width="1.5"></path>
      @break
    @case('rain')
      <path d="M6.8 15.2h10.2a3.5 3.5 0 0 0 .28-6.99 5.1 5.1 0 0 0-9.92-1.08A3.95 3.95 0 0 0 6.8 15.2Z" fill="#CBEFF4" stroke="#0B515A" stroke-width="1.85"></path>
      <path d="M8.2 18.2l-.7 2.2M12.2 17.6l-.7 2.8M16.2 18.2l-.7 2.2" stroke="#1B7F8C" stroke-width="2"></path>
      @break
    @case('document')
      <path d="M6.5 3h7.2L18.5 7.8V19a2 2 0 0 1-2 2h-10a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" fill="#FFF8E2" stroke="#18603A" stroke-width="1.85"></path>
      <path d="M13.5 3v4.8h5" fill="#CBEFBB" stroke="#18603A" stroke-width="1.75"></path>
      <path d="M8.2 12.2h7.4M8.2 16h5.2" stroke="#257A4B" stroke-width="1.8"></path>
      @break
    @case('shield')
      <path d="M12 21.5s7.4-3.6 7.4-9.5V5.6L12 3 4.6 5.6V12c0 5.9 7.4 9.5 7.4 9.5Z" fill="#B6EC9E" stroke="#18603A" stroke-width="1.85"></path>
      <path d="M7.2 7.2 12 5.4" stroke="#F4FFEB" stroke-width="1.45"></path>
      <path d="m9.2 12.1 2.1 2.1 4.1-4.3" stroke="#144A2D" stroke-width="2.1"></path>
      @break
    @case('wheat')
      <path d="M12 21.2V7.5" stroke="#8C5308" stroke-width="1.9"></path>
      <path d="M12 8.2c0-2.8 2.2-4.7 4.7-4.7 0 2.4-2 4.7-4.7 4.7Z" fill="#FFD15C" stroke="#8C5308" stroke-width="1.65"></path>
      <path d="M12 12.2c0-2.8-2.2-4.7-4.7-4.7 0 2.4 2 4.7 4.7 4.7Z" fill="#FFD15C" stroke="#8C5308" stroke-width="1.65"></path>
      <path d="M12 15.2c0-2.8 2.2-4.7 4.7-4.7 0 2.4-2 4.7-4.7 4.7Z" fill="#9EE06F" stroke="#18603A" stroke-width="1.65"></path>
      <path d="M12 18.6c0-2.6-2.2-4.5-4.7-4.5 0 2.3 2 4.5 4.7 4.5Z" fill="#9EE06F" stroke="#18603A" stroke-width="1.65"></path>
      @break
    @case('calculator')
      <rect x="4.5" y="2.8" width="15" height="18.4" rx="3" fill="#FFF5D4" stroke="#8C5308" stroke-width="1.85"></rect>
      <rect x="7.4" y="5.5" width="9.2" height="3.6" rx="1.2" fill="#BCEDF2" stroke="#0B515A" stroke-width="1.5"></rect>
      <circle cx="8.5" cy="12.5" r="1" fill="#18603A"></circle>
      <circle cx="12" cy="12.5" r="1" fill="#18603A"></circle>
      <circle cx="15.5" cy="12.5" r="1" fill="#D97A16"></circle>
      <circle cx="8.5" cy="16.4" r="1" fill="#18603A"></circle>
      <rect x="11.2" y="15.5" width="5.3" height="2" rx="1" fill="#5FB336"></rect>
      @break
    @case('store')
      <path d="M4.6 10.5V19a1.5 1.5 0 0 0 1.5 1.5h11.8a1.5 1.5 0 0 0 1.5-1.5v-8.5" fill="#FFF7DF" stroke="#18603A" stroke-width="1.85"></path>
      <path d="M3.2 8.8 4.8 4h14.4l1.6 4.8a2.2 2.2 0 0 1-4.4 0 2.2 2.2 0 0 1-4.4 0 2.2 2.2 0 0 1-4.4 0 2.2 2.2 0 0 1-4.4 0Z" fill="#7CD9E2" stroke="#0B515A" stroke-width="1.85"></path>
      <rect x="9.5" y="13.5" width="5" height="7" rx="1.2" fill="#FFD15C" stroke="#8C5308" stroke-width="1.65"></rect>
      @break
    @case('clock')
      <circle cx="12" cy="12" r="9" fill="#D8F4F6" stroke="#0B515A" stroke-width="1.85"></circle>
      <circle cx="12" cy="12" r="6.2" fill="#FFFDF7"></circle>
      <path d="M12 7.5v4.8l3.2 1.8" stroke="#18603A" stroke-width="2"></path>
      @break
    @case('map-pin')
      <path d="M19.2 9.8c0 5.6-7.2 11.4-7.2 11.4S4.8 15.4 4.8 9.8a7.2 7.2 0 1 1 14.4 0Z" fill="#FFD15C" stroke="#18603A" stroke-width="1.85"></path>
      <circle cx="12" cy="9.8" r="2.8" fill="#8EE3EC" stroke="#18603A" stroke-width="1.65"></circle>
      @break
    @case('users')
      <circle cx="9.2" cy="8.2" r="3.4" fill="#FAD2AA" stroke="#18603A" stroke-width="1.8"></circle>
      <path d="M3.2 19.8a5.8 5.8 0 0 1 12 0" fill="#9EE06F" stroke="#18603A" stroke-width="1.8"></path>
      <circle cx="16.4" cy="9.3" r="2.6" fill="#FFD15C" stroke="#0B515A" stroke-width="1.65"></circle>
      <path d="M16.2 14.4c2.4.4 4.4 2.4 4.7 5.2" stroke="#0B515A" stroke-width="1.8"></path>
      @break
    @case('camera')
      <rect x="3" y="6.2" width="18" height="13.6" rx="3" fill="#D8F4F6" stroke="#0B515A" stroke-width="1.85"></rect>
      <path d="M8.2 6.2 9.8 4h4.4l1.6 2.2" fill="#7CD9E2" stroke="#0B515A" stroke-width="1.75"></path>
      <circle cx="12" cy="13" r="3.6" fill="#FFD15C" stroke="#18603A" stroke-width="1.75"></circle>
      @break
    @case('egg')
      <path d="M12 21c4.4 0 7-3.4 7-8.1C19 7.8 15.8 2.5 12 2.5S5 7.8 5 12.9C5 17.6 7.6 21 12 21Z" fill="#FDE0BC" stroke="#8C5308" stroke-width="1.85"></path>
      <path d="M9 8.8c-.9 1.6-1.2 3.4-.9 5" stroke="#FFFDF7" stroke-width="1.65"></path>
      @break
    @default
      <circle cx="12" cy="12" r="8.8" fill="#B6EC9E" stroke="#18603A" stroke-width="1.85"></circle>
      <path d="m8.4 12.2 2.5 2.5 4.8-5.1" stroke="#144A2D" stroke-width="2.1"></path>
  @endswitch
</svg>
