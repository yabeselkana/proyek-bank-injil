@props(['variant' => 'blue'])
<div class="motion-orbit motion-orbit-{{ $variant }}" aria-hidden="true">
    <svg viewBox="0 0 240 240" fill="none" focusable="false">
        <g class="gospel-emblem-halo">
            <circle class="motion-orbit-pulse" cx="120" cy="86" r="72" stroke="currentColor" stroke-opacity=".28"/>
            <g class="motion-orbit-spin">
                <circle cx="120" cy="86" r="79" stroke="currentColor" stroke-opacity=".3" stroke-dasharray="1 8"/>
                <circle cx="56" cy="40" r="3" fill="currentColor"/>
                <circle cx="184" cy="132" r="2" fill="currentColor"/>
            </g>
        </g>
        <g class="gospel-emblem-earth">
            <circle cx="120" cy="86" r="63" fill="currentColor" fill-opacity=".055"/>
            <circle class="motion-orbit-draw" cx="120" cy="86" r="63" pathLength="1" stroke="currentColor" stroke-width="1.4"/>
            <path d="M59 71Q120 92 181 71M59 102Q120 121 181 102M105 25C78 60 78 113 105 147M135 25C161 60 161 113 135 147" stroke="currentColor" stroke-opacity=".18"/>
            <path d="M104 53L114 49L122 55L128 52L136 60L132 68L143 73L147 82L137 88L134 104L126 120L117 122L111 111L110 99L99 93L95 82L101 74L112 72L114 65L102 63Z" fill="currentColor" fill-opacity=".2" stroke="currentColor" stroke-linejoin="round"/>
            <path d="M131 42L147 40L163 49L172 61L179 74L172 80L160 76L154 86L148 81L145 70L135 66L138 58L127 52ZM146 112L151 105L154 111L151 123L147 125Z" fill="currentColor" fill-opacity=".16" stroke="currentColor" stroke-linejoin="round"/>
            <path d="M74 44L86 42L91 50L86 59L93 66L90 77L81 79L76 70L64 67M80 91L89 88L98 98L97 111L91 126L87 122L84 106L78 99Z" fill="currentColor" fill-opacity=".16" stroke="currentColor" stroke-linejoin="round"/>
        </g>
        <g class="gospel-emblem-light">
            <path d="M120 181L86 121Q120 143 154 121Z" fill="currentColor" fill-opacity=".12"/>
            <g class="gospel-emblem-rays" stroke="currentColor" stroke-linecap="round"><path d="M120 171V118M112 166L94 132M128 166L146 132"/><path d="M102 151L90 144M138 151L150 144" stroke-opacity=".5"/></g>
            <path class="motion-orbit-draw" d="M120 179Q81 154 36 163V206Q80 198 120 223Q160 198 204 206V163Q159 154 120 179Z" pathLength="1" fill="currentColor" fill-opacity=".06" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
            <path class="motion-orbit-draw" d="M120 179V217M42 171Q82 165 113 185M198 171Q158 165 127 185M42 212Q82 205 120 229Q158 205 198 212" pathLength="1" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
            <path d="M53 181Q82 180 103 192M53 191Q82 190 103 202M187 181Q158 180 137 192M187 191Q158 190 137 202" stroke="currentColor" stroke-opacity=".4" stroke-linecap="round"/>
            <circle cx="120" cy="178" r="3" fill="currentColor"/>
        </g>
    </svg>
</div>
