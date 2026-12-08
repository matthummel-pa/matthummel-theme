{{--
  Home hero "Desk" drawing (3.65.0): a developer at a desk, in the same line-art
  style as the section drawings (partials/section-illustration, resources/css/illustrations.css).
  The screen types code, a block card and a deploy check float beside it, the coffee steams.
  Inline SVG and CSS only: no image request, so the hero's largest paint is the heading text.
  Decorative, so aria-hidden. Under prefers-reduced-motion the finished drawing is the still frame.
--}}
<figure class="hero-desk" aria-hidden="true">
  <svg class="mh-illus mh-illus--desk" viewBox="0 0 480 380" width="480" height="380" fill="none" focusable="false">
    <defs>
      <linearGradient id="mh-il-desk-g" x1="0" y1="0" x2="1" y2="0"><stop class="il-s1" offset="0"/><stop class="il-s2" offset=".55"/><stop class="il-s3" offset="1"/></linearGradient>
      <linearGradient id="mh-il-desk-v" x1="0" y1="0" x2="1" y2="1"><stop class="il-s1" offset="0"/><stop class="il-s3" offset="1"/></linearGradient>
    </defs>
    <g class="il" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
      {{-- Floor --}}
      <path d="M20 346h440" stroke="url(#mh-il-desk-g)" stroke-opacity=".45"/>
      <path class="il-b" d="M60 356h60M330 356h90" stroke-opacity=".35"/>

      {{-- Chair --}}
      <rect class="il-card" x="92.9" y="146.9" width="22" height="112" rx="11" stroke="url(#mh-il-desk-v)"/>
      <path d="M104 259v8" stroke="url(#mh-il-desk-v)"/>
      <rect class="il-card" x="98.9" y="266.9" width="112" height="12" rx="6" stroke="url(#mh-il-desk-g)"/>
      <path d="M154 279v44M112 336l42-13 42 13" stroke="url(#mh-il-desk-g)"/>
      <circle class="il-a" cx="112" cy="339" r="4"/>
      <circle class="il-b" cx="154" cy="333" r="4"/>
      <circle class="il-c" cx="196" cy="339" r="4"/>

      {{-- Legs: thigh on the seat, shin down to the floor --}}
      <path class="il-card" d="M126 250h82a12 12 0 0 1 12 12l-4 76h-20l2-62h-72a12 12 0 0 1 0-26z" stroke="url(#mh-il-desk-g)"/>
      <path class="il-card" d="M196 338h30a6 6 0 0 1 0 8h-32z" stroke="url(#mh-il-desk-g)"/>

      {{-- Desk --}}
      <rect class="il-card" x="186.9" y="232.9" width="268" height="12" rx="6" stroke="url(#mh-il-desk-g)"/>
      <path d="M440 245v101" stroke="url(#mh-il-desk-v)"/>
      <path d="M234 245v101" stroke="url(#mh-il-desk-v)" stroke-opacity=".55"/>
      <path class="il-b" d="M378 245v40h62M378 265h62M400 255h18M400 275h18" stroke-opacity=".5"/>

      {{-- Torso --}}
      <path class="il-card" d="M120 160c16-12 42-12 54 0l8 34c4 20 4 40-2 62h-64c-6-32-4-64 4-96z" stroke="url(#mh-il-desk-v)"/>
      <path class="il-b" d="M140 152l8 14 8-14" stroke-opacity=".7"/>

      {{-- Head, nodding along --}}
      <g class="il-nod">
        <path class="il-card" d="M142 134v14h14v-14" stroke="url(#mh-il-desk-v)"/>
        <circle class="il-card" cx="150" cy="112" r="24" stroke="url(#mh-il-desk-g)"/>
        <path class="il-a" d="M127 112c-2-16 9-26 23-26 12 0 21 7 23 17-9-4-21-4-30 1-6 3-10 6-16 8z"/>
        <path class="il-b" d="M173 109l5 9-5 2"/>
        <circle class="il-fb" cx="166" cy="107" r="1.8"/>
        <path class="il-b" d="M160 126c3 2 7 2 10-1" stroke-opacity=".8"/>
        <path class="il-c" d="M140 114a4 4 0 1 0 0 8" stroke-opacity=".8"/>
      </g>

      {{-- Arm on the keyboard; the hand taps --}}
      <path class="il-card" d="M150 164c12-4 24 4 27 15l9 34 38 4a8 8 0 0 1-1 16l-48-3c-6 0-10-4-12-10l-14-42c-2-6 0-12 1-14z" stroke="url(#mh-il-desk-g)"/>
      <g class="il-tap">
        <path class="il-card" d="M222 216h14a7 7 0 0 1 0 14h-14z" stroke="url(#mh-il-desk-g)"/>
      </g>

      {{-- Keyboard --}}
      <rect class="il-card" x="214.9" y="226.9" width="78" height="6" rx="3" stroke="url(#mh-il-desk-g)"/>

      {{-- Monitor --}}
      <rect class="il-card" x="252.9" y="84.9" width="190" height="126" rx="12" stroke="url(#mh-il-desk-g)"/>
      <path d="M252.9 106.9h190" stroke="url(#mh-il-desk-g)" stroke-opacity=".4"/>
      <circle class="il-fa il-blink" cx="266" cy="96" r="3"/>
      <circle class="il-fb il-blink il-d2" cx="277" cy="96" r="3" fill-opacity=".85"/>
      <circle class="il-fc il-blink il-d3" cx="288" cy="96" r="3" fill-opacity=".85"/>
      <rect class="il-bar" x="304" y="92.5" width="90" height="7" rx="3.5"/>
      {{-- Code types in, line by line --}}
      <rect class="il-fb il-type" x="268" y="120" width="52" height="6" rx="3"/>
      <rect class="il-fa il-type" x="326" y="120" width="34" height="6" rx="3"/>
      <rect class="il-bar il-type il-d2" x="280" y="134" width="96" height="5" rx="2.5"/>
      <rect class="il-fc il-type il-d3" x="280" y="147" width="58" height="5" rx="2.5"/>
      <rect class="il-bar il-type il-d3" x="344" y="147" width="40" height="5" rx="2.5"/>
      <rect class="il-fb il-type il-d4" x="292" y="160" width="70" height="5" rx="2.5"/>
      <rect class="il-bar il-type il-d5" x="280" y="173" width="44" height="5" rx="2.5"/>
      <rect class="il-fa il-type il-d5" x="268" y="186" width="28" height="5" rx="2.5"/>
      <rect class="il-fc il-caret" x="300" y="184" width="3" height="10" rx="1"/>
      {{-- A block preview on the right of the screen --}}
      <rect class="il-b" x="392.9" y="118.9" width="38" height="78" rx="6" stroke-opacity=".55"/>
      <rect class="il-fc il-pulse" x="398" y="124" width="28" height="18" rx="3" fill-opacity=".75"/>
      <rect class="il-bar" x="398" y="148" width="28" height="5" rx="2.5"/>
      <rect class="il-bar" x="398" y="158" width="20" height="5" rx="2.5"/>
      <rect class="il-fb" x="398" y="176" width="22" height="9" rx="4.5" fill-opacity=".8"/>
      <path d="M347.9 211v14M326 229.5h44" stroke="url(#mh-il-desk-g)"/>

      {{-- Coffee --}}
      <path class="il-card" d="M412 212h24v18a6 6 0 0 1-6 6h-12a6 6 0 0 1-6-6z" stroke="url(#mh-il-desk-v)"/>
      <path d="M436 216a6 6 0 0 1 0 12" stroke="url(#mh-il-desk-v)"/>
      <path class="il-c il-steam" d="M418 204c-4-5 4-9 0-15"/>
      <path class="il-b il-steam il-d3" d="M428 204c-4-5 4-9 0-15"/>

      {{-- Floating: a block card --}}
      <g class="il-float">
        <rect class="il-card" x="22.9" y="22.9" width="104" height="72" rx="12" stroke="url(#mh-il-desk-v)"/>
        <path class="il-b" d="M22.9 40.9h104" stroke-opacity=".45"/>
        <circle class="il-fa" cx="33" cy="31.5" r="2.2"/>
        <circle class="il-fb" cx="41" cy="31.5" r="2.2"/>
        <rect class="il-b" x="34.9" y="50.9" width="36" height="16" rx="4" stroke-opacity=".8"/>
        <rect class="il-fc il-pulse il-d2" x="76" y="51" width="38" height="16" rx="4" fill-opacity=".8"/>
        <rect class="il-bar il-type il-d3" x="35" y="74" width="78" height="5" rx="2.5"/>
        <path class="il-c il-draw il-draw--code" d="M48 58.5l-5 0M62 54l-4 9" pathLength="1" stroke-width="2"/>
      </g>

      {{-- Floating: deploy passed --}}
      <g class="il-float il-d3">
        <rect class="il-card" x="318.9" y="22.9" width="128" height="36" rx="18" stroke="url(#mh-il-desk-g)"/>
        <g class="il-pop">
          <circle class="il-fc" cx="338" cy="41" r="10"/>
          <path class="il-check il-step-2" d="M333.5 41l3 3 5.5-6" pathLength="1" stroke="#081527" stroke-width="2.25"/>
        </g>
        <rect class="il-fb il-type il-step-2" x="356" y="34" width="62" height="6" rx="3"/>
        <rect class="il-bar il-type il-step-3" x="356" y="45" width="44" height="5" rx="2.5"/>
      </g>

      {{-- Floating: a speed gauge that sweeps up --}}
      <g class="il-float il-d5">
        <path d="M196 70a28 28 0 0 1 56 0" stroke="url(#mh-il-desk-g)" stroke-opacity=".35" stroke-width="5"/>
        <path class="il-draw il-draw--gauge" d="M196 70a28 28 0 0 1 52-14" pathLength="1" stroke="url(#mh-il-desk-g)" stroke-width="5"/>
        <circle class="il-fc" cx="224" cy="70" r="3"/>
        <path class="il-c il-needle" d="M224 70l14-14" stroke-width="2"/>
      </g>

      {{-- Sparkles --}}
      <path class="il-c il-twinkle" d="M170 30v10M165 35h10"/>
      <path class="il-b il-twinkle il-d3" d="M462 120v8M458 124h8"/>
      <circle class="il-a il-twinkle il-d2" cx="40" cy="170" r="2.5"/>
      <circle class="il-fc il-blink il-d4" cx="300" cy="64" r="2"/>
    </g>
  </svg>
</figure>
