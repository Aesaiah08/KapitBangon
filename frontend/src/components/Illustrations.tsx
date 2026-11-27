// Hand-drawn SVG illustrations in the KapItBangon palette (cream, navy, red, gold).
const C = { cream: '#fff8ec', navy: '#14306a', red: '#e5483a', gold: '#ffbf2f', sand: '#ffe8cc', teal: '#1b9aa0', rose: '#ff9fb5', leaf: '#3fa36a' };

export function SunriseCommunity() {
  return <svg viewBox="0 0 560 360" role="img" aria-label="Sunrise over a rebuilding community" className="illus">
    <defs>
      <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stopColor="#ffc89a" /><stop offset="1" stopColor={C.cream} /></linearGradient>
    </defs>
    <rect width="560" height="360" fill="url(#sky)" />
    <g stroke={C.gold} strokeWidth="5" strokeLinecap="round" opacity=".7">
      {Array.from({ length: 11 }).map((_, i) => { const a = Math.PI + (i * Math.PI) / 10; return <line key={i} x1={280 + Math.cos(a) * 96} y1={250 + Math.sin(a) * 96} x2={280 + Math.cos(a) * 128} y2={250 + Math.sin(a) * 128} />; })}
    </g>
    <circle cx="280" cy="250" r="78" fill={C.gold} />
    <path d="M0 255 Q140 215 280 250 T560 240 V360 H0Z" fill="#c9ecd4" />
    <path d="M0 290 Q150 260 300 288 T560 280 V360 H0Z" fill="#8fd1a8" />
    {/* houses */}
    <g>
      <rect x="70" y="268" width="62" height="44" fill="#fffcf5" /><path d="M62 270 L101 238 L140 270Z" fill={C.red} /><rect x="92" y="286" width="16" height="26" fill={C.navy} />
      <rect x="400" y="262" width="74" height="50" fill="#fffcf5" /><path d="M392 264 L437 228 L482 264Z" fill={C.navy} /><rect x="408" y="278" width="14" height="14" fill={C.gold} /><rect x="440" y="278" width="14" height="14" fill={C.gold} />
      <rect x="215" y="285" width="52" height="38" fill="#fffcf5" /><path d="M208 287 L241 260 L274 287Z" fill={C.teal} /><rect x="233" y="300" width="14" height="23" fill={C.red} />
    </g>
    {/* bunting */}
    <path d="M20 40 Q140 90 280 50 T540 40" stroke={C.navy} strokeWidth="1.5" fill="none" />
    {[60, 130, 200, 280, 360, 430, 500].map((x, i) => <path key={x} d={`M${x} ${58 + (i % 2) * 6} l12 0 l-6 18Z`} fill={[C.red, C.gold, C.teal][i % 3]} />)}
    {/* birds */}
    <g stroke={C.navy} strokeWidth="2" fill="none" strokeLinecap="round"><path d="M110 110 q8 -10 16 0 q8 -10 16 0" /><path d="M455 140 q6 -8 12 0 q6 -8 12 0" /></g>
  </svg>;
}

export function HelpingHands() {
  return <svg viewBox="0 0 420 300" role="img" aria-label="People holding hands in a circle" className="illus">
    <rect width="420" height="300" fill="#ffe7dc" />
    <circle cx="210" cy="150" r="108" fill="#fffcf5" opacity=".8" />
    <circle cx="210" cy="150" r="108" fill="none" stroke={C.gold} strokeWidth="2" strokeDasharray="3 9" strokeLinecap="round" />
    {[0, 1, 2, 3, 4].map((i) => {
      const a = (i * 2 * Math.PI) / 5 - Math.PI / 2; const x = 210 + Math.cos(a) * 82; const y = 150 + Math.sin(a) * 82;
      const skin = ['#e0b08c', '#c98f6a', '#edc7a2', '#b97d58', '#d9a07c'][i]; const shirt = [C.red, C.navy, C.gold, C.teal, C.rose][i];
      return <g key={i}><circle cx={x} cy={y - 18} r="17" fill={skin} /><path d={`M${x - 15} ${y - 22} q15 -22 30 0`} fill="#2b2118" /><path d={`M${x - 22} ${y + 34} q0 -34 22 -34 q22 0 22 34Z`} fill={shirt} /></g>;
    })}
    <path d="M210 128 c-12 -14 -34 0 -22 16 l22 20 l22 -20 c12 -16 -10 -30 -22 -16Z" fill={C.red} />
  </svg>;
}

export function RebuildScene() {
  return <svg viewBox="0 0 500 320" role="img" aria-label="A house being rebuilt with a crane and a helper" className="illus">
    <rect width="500" height="320" fill="#dff1f2" />
    <circle cx="410" cy="70" r="34" fill={C.gold} opacity=".85" />
    <path d="M0 250 H500 V320 H0Z" fill="#b9e3c4" />
    <rect x="130" y="170" width="170" height="90" fill="#fffcf5" stroke={C.navy} strokeWidth="2" />
    <path d="M115 172 L215 108 L315 172Z" fill={C.red} />
    <rect x="195" y="205" width="36" height="55" fill={C.navy} /><rect x="145" y="190" width="30" height="28" fill={C.gold} /><rect x="255" y="190" width="30" height="28" fill={C.gold} />
    <g stroke={C.navy} strokeWidth="3" fill="none"><path d="M370 250 V90 H440" /><path d="M370 90 L430 90 M440 90 V130" /><path d="M370 120 L440 90" strokeWidth="1.5" /></g>
    <rect x="428" y="128" width="24" height="16" fill={C.gold} />
    <g><circle cx="80" cy="212" r="13" fill="#d9a07c" /><path d="M66 212 q14 -20 28 0Z" fill={C.gold} /><rect x="68" y="226" width="24" height="34" rx="4" fill={C.teal} /></g>
    <g fill={C.leaf}><ellipse cx="335" cy="246" rx="14" ry="8" /><ellipse cx="45" cy="250" rx="16" ry="8" /></g>
  </svg>;
}

export function WayIllustration({ kind }: { kind: 'dev' | 'net' | 'care' }) {
  if (kind === 'dev') return <svg viewBox="0 0 240 120" className="way-art" aria-hidden="true"><rect width="240" height="120" fill="#d9f1f1" /><rect x="60" y="22" width="120" height="74" rx="6" fill={C.navy} /><rect x="68" y="30" width="104" height="58" fill="#fffcf5" /><path d="M86 48 l-10 10 10 10 M154 48 l10 10 -10 10" stroke={C.red} strokeWidth="3" fill="none" strokeLinecap="round" /><path d="M112 74 l16 -28" stroke={C.teal} strokeWidth="3" strokeLinecap="round" /><rect x="44" y="96" width="152" height="8" rx="4" fill="#9bd3d3" /></svg>;
  if (kind === 'net') return <svg viewBox="0 0 240 120" className="way-art" aria-hidden="true"><rect width="240" height="120" fill="#fff0c4" /><g stroke={C.navy} strokeWidth="1.6" opacity=".6"><path d="M50 60 L120 28 L190 60 L120 94Z M120 28 V94 M50 60 H190" /></g>{[[50, 60], [120, 28], [190, 60], [120, 94]].map(([x, y], i) => <circle key={i} cx={x} cy={y} r="11" fill={[C.red, C.gold, C.teal, C.navy][i]} />)}</svg>;
  return <svg viewBox="0 0 240 120" className="way-art" aria-hidden="true"><rect width="240" height="120" fill="#ffe3ea" /><path d="M120 92 C60 56 80 22 120 46 C160 22 180 56 120 92Z" fill={C.red} /><circle cx="52" cy="84" r="9" fill={C.gold} /><circle cx="188" cy="84" r="9" fill={C.teal} /><path d="M40 100 q12 -22 24 0 M176 100 q12 -22 24 0" fill={C.navy} /></svg>;
}

export function SkylineBand() {
  return <svg viewBox="0 0 1200 120" preserveAspectRatio="none" className="skyline" aria-hidden="true">
    <path d="M0 120 V80 h60 v-30 l30 -22 l30 22 v30 h50 v-50 h40 v50 h70 v-40 l35 -26 l35 26 v40 h80 v-34 h50 v34 h90 v-44 l30 -22 l30 22 v44 h70 v-30 h60 v30 h80 v-46 h40 v46 h60 v-36 l32 -24 l32 24 v36 h90 v-28 h50 V120Z" fill="#ffffff" opacity=".07" />
  </svg>;
}

export function LaptopTech() {
  return <svg viewBox="0 0 360 200" role="img" aria-label="Laptop with code" className="illus">
    <rect width="360" height="200" fill="#ffecc9" />
    <rect x="80" y="30" width="200" height="120" rx="8" fill={C.navy} /><rect x="90" y="40" width="180" height="100" fill="#0a1c40" />
    {[[100, 52, 70, C.gold], [110, 66, 110, C.rose], [110, 80, 80, C.teal], [100, 94, 120, C.rose], [110, 108, 60, C.gold], [100, 122, 90, C.teal]].map(([x, y, w, c], i) => <rect key={i} x={x as number} y={y as number} width={w as number} height="6" rx="3" fill={c as string} />)}
    <path d="M50 150 H310 l-14 16 H64Z" fill="#a9b4d4" />
    <circle cx="300" cy="46" r="16" fill={C.red} opacity=".9" /><path d="M300 54 v-14 M293 47 h14" stroke="#fff" strokeWidth="2.5" strokeLinecap="round" />
  </svg>;
}
