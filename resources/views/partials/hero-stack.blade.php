{{--
  Home hero "Stack" drawing: a developer sets the last of three blocks in place
  (automation, apps, websites). Same line art and classes as partials/hero-desk.
  Inline SVG and CSS only, decorative (aria-hidden). Reduced motion shows the finished drawing.
--}}
<figure class="hero-desk" aria-hidden="true">
  <svg class="mh-illus mh-illus--desk mh-illus--stack" viewBox="0 0 480 380" width="480" height="380" fill="none" focusable="false">
    <defs>
      <linearGradient id="mh-il-stack-g" x1="0" y1="0" x2="1" y2="0"><stop class="il-s1" offset="0"/><stop class="il-s2" offset=".55"/><stop class="il-s3" offset="1"/></linearGradient>
      <linearGradient id="mh-il-stack-v" x1="0" y1="0" x2="1" y2="1"><stop class="il-s1" offset="0"/><stop class="il-s3" offset="1"/></linearGradient>
    </defs>
    <g class="il" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
      {{-- Floor --}}
      <path class="il-b" d="M60 348h360" stroke-opacity=".4"/>

      <g transform="translate(24 0)">
      {{-- Developer, standing: legs and shoes --}}
      <path class="il-card" d="M70 256h24l-5 86H71z" stroke="url(#mh-il-stack-v)"/>
      <path class="il-card" d="M98 256h26l8 86h-18z" stroke="url(#mh-il-stack-g)"/>
      <path class="il-card" d="M71 340h24a4 4 0 0 1 0 8H71zM114 340h24a4 4 0 0 1 0 8h-24z" stroke="url(#mh-il-stack-g)"/>

      {{-- Torso --}}
      <path class="il-card" d="M68 182c14-12 40-12 52 0l6 30c3 16 2 30-1 46H66c-4-30-4-54 2-76z" stroke="url(#mh-il-stack-v)"/>
      <path class="il-b" d="M86 174l8 14 8-14" stroke-opacity=".7"/>

      <g transform="translate(-56 30)">
      {{-- Head, nodding along --}}
      <g class="il-nod">
        <path class="il-card" d="M142 134v14h14v-14" stroke="url(#mh-il-stack-v)"/>
        <circle class="il-card" cx="150" cy="112" r="24" stroke="url(#mh-il-stack-g)"/>
        <path class="il-a" d="M127 112c-2-16 9-26 23-26 12 0 21 7 23 17-9-4-21-4-30 1-6 3-10 6-16 8z"/>
        <path class="il-b" d="M173 109l5 9-5 2"/>
        <circle class="il-fb" cx="166" cy="107" r="1.8"/>
        <path class="il-b" d="M160 126c3 2 7 2 10-1" stroke-opacity=".8"/>
        <path class="il-c" d="M140 114a4 4 0 1 0 0 8" stroke-opacity=".8"/>
      </g>

      </g>

      {{-- Automation --}}
      <rect class="il-card" x="199" y="281" width="156" height="66" rx="14" stroke="url(#mh-il-stack-v)"/>
      <path class="il-c" d="M281 296l-13 20h10l-5 16 16-23h-10z" stroke-width="2"/>

      {{-- Apps --}}
      <rect class="il-card" x="199" y="212" width="156" height="66" rx="14" stroke="url(#mh-il-stack-g)"/>
      <path class="il-c" d="M260 233l-12 12 12 12M294 233l12 12-12 12M283 229l-12 32" stroke-width="2"/>

      {{-- Websites, being set in place --}}
      <g class="il-seat">
        <rect class="il-card" x="199" y="143" width="156" height="66" rx="14" stroke="url(#mh-il-stack-v)"/>
        <path class="il-b" d="M199 162h156" stroke-opacity=".45"/>
        <circle class="il-fa" cx="212" cy="153" r="2.6"/><circle class="il-fb" cx="221" cy="153" r="2.6"/><circle class="il-fc" cx="230" cy="153" r="2.6"/>
        <rect class="il-fa il-type" x="240" y="175" width="74" height="7" rx="3.5"/>
        <rect class="il-bar il-type il-d2" x="240" y="189" width="56" height="6" rx="3"/>
      </g>

      {{-- Arm reaching to the front end --}}
      <path class="il-card" d="M104 188c9-5 18-1 21 6l12 20 34-28a9 9 0 0 1 12 13l-38 34c-5 4-12 3-15-2l-28-32c-3-4-2-8 2-11z" stroke="url(#mh-il-stack-g)"/>
      <circle class="il-card" cx="191" cy="186" r="8" stroke="url(#mh-il-stack-g)"/>

      </g>

      {{-- Sparkles --}}
      <path class="il-c il-twinkle" d="M400 116v12M394 122h12"/>
      <path class="il-b il-twinkle il-d3" d="M76 120v8M72 124h8"/>
    </g>
  </svg>
</figure>
