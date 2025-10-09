<!-- growLog logo: sprout growing from an open book -->
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" role="img" aria-labelledby="titleDesc" {{ $attributes }}>
  <title id="titleDesc">growLog logo — a sprout growing from an open book</title>
  <desc>Minimal flat icon: an open book with a small green sprout rising from its center, symbolizing learning and growth.</desc>

  <!-- Book base (left & right pages) -->
  <g fill="none" stroke="#1F2937" stroke-width="6" stroke-linecap="round" stroke-linejoin="round">
    <!-- left page outline -->
    <path d="M30 90
             C70 60, 120 60, 128 86
             L128 170
             C100 158, 60 150, 30 170 Z"
          fill="#ffffff" stroke="#0F172A"/>
    <!-- right page outline -->
    <path d="M226 90
             C186 60, 136 60, 128 86
             L128 170
             C156 158, 196 150, 226 170 Z"
          fill="#ffffff" stroke="#0F172A"/>
    <!-- book spine / center fold -->
    <path d="M128 86 L128 170" stroke="#0F172A" stroke-width="4"/>
    <!-- subtle page lines on right page -->
    <path d="M150 110h48" stroke="#9CA3AF" stroke-width="3" stroke-linecap="round"/>
    <path d="M150 128h40" stroke="#9CA3AF" stroke-width="3" stroke-linecap="round"/>
  </g>

  <!-- Book bottom shadow -->
  <ellipse cx="128" cy="178" rx="78" ry="10" fill="#E6EEF6" opacity="0.6"/>

  <!-- Sprout (stem + two leaves) rising from center -->
  <g fill="none" stroke-linecap="round" stroke-linejoin="round">
    <!-- stem -->
    <path d="M128 96
             C128 86, 132 74, 132 64
             C132 54, 122 46, 118 56
             C114 66, 122 78, 124 86"
          fill="none" stroke="#166534" stroke-width="6"/>
    <!-- left leaf -->
    <path d="M124 78
             C110 70, 96 78, 106 90
             C116 102, 132 96, 124 78 Z"
          fill="#16A34A" stroke="#127A2E" stroke-width="2"/>
    <!-- right leaf -->
    <path d="M132 70
             C146 62, 162 70, 154 82
             C146 94, 130 88, 132 70 Z"
          fill="#22C55E" stroke="#127A2E" stroke-width="2"/>
  </g>

  <!-- Optional small accent: dotted sparkles (growth feel) -->
  <g fill="#F59E0B" opacity="0.9">
    <circle cx="172" cy="52" r="3"/>
    <circle cx="190" cy="68" r="2"/>
    <circle cx="152" cy="46" r="2.2"/>
  </g>
</svg>
