<?php

namespace App\Enums;

/**
 * Daftar Tailwind background color classes beserta hex value-nya untuk preview di admin.
 * Custom theme project ada di bagian paling atas.
 */
class BgColor
{
    /** @return array<string, string> map class → hex */
    private static function palette(): array
    {
        return [
            // ── Custom Theme ────────────────────────────────────────────────
            'bg-alt'            => ['label' => 'Alt (Krem)',         'hex' => '#E8DFD6'],
            'bg-primary-dark'   => ['label' => 'Primary Dark',       'hex' => '#2B1E1A'],
            'bg-secondary-brown'=> ['label' => 'Secondary Brown',    'hex' => '#4A342E'],
            'bg-accent'         => ['label' => 'Accent (Amber)',      'hex' => '#E3A12B'],

            // ── Putih & Hitam ────────────────────────────────────────────────
            'bg-white'  => ['label' => 'White',  'hex' => '#ffffff'],
            'bg-black'  => ['label' => 'Black',  'hex' => '#000000'],

            // ── Slate ────────────────────────────────────────────────────────
            'bg-slate-50'  => ['label' => 'Slate 50',  'hex' => '#f8fafc'],
            'bg-slate-100' => ['label' => 'Slate 100', 'hex' => '#f1f5f9'],
            'bg-slate-200' => ['label' => 'Slate 200', 'hex' => '#e2e8f0'],
            'bg-slate-300' => ['label' => 'Slate 300', 'hex' => '#cbd5e1'],
            'bg-slate-400' => ['label' => 'Slate 400', 'hex' => '#94a3b8'],
            'bg-slate-500' => ['label' => 'Slate 500', 'hex' => '#64748b'],
            'bg-slate-600' => ['label' => 'Slate 600', 'hex' => '#475569'],
            'bg-slate-700' => ['label' => 'Slate 700', 'hex' => '#334155'],
            'bg-slate-800' => ['label' => 'Slate 800', 'hex' => '#1e293b'],
            'bg-slate-900' => ['label' => 'Slate 900', 'hex' => '#0f172a'],
            'bg-slate-950' => ['label' => 'Slate 950', 'hex' => '#020617'],

            // ── Gray ─────────────────────────────────────────────────────────
            'bg-gray-50'  => ['label' => 'Gray 50',  'hex' => '#f9fafb'],
            'bg-gray-100' => ['label' => 'Gray 100', 'hex' => '#f3f4f6'],
            'bg-gray-200' => ['label' => 'Gray 200', 'hex' => '#e5e7eb'],
            'bg-gray-300' => ['label' => 'Gray 300', 'hex' => '#d1d5db'],
            'bg-gray-400' => ['label' => 'Gray 400', 'hex' => '#9ca3af'],
            'bg-gray-500' => ['label' => 'Gray 500', 'hex' => '#6b7280'],
            'bg-gray-600' => ['label' => 'Gray 600', 'hex' => '#4b5563'],
            'bg-gray-700' => ['label' => 'Gray 700', 'hex' => '#374151'],
            'bg-gray-800' => ['label' => 'Gray 800', 'hex' => '#1f2937'],
            'bg-gray-900' => ['label' => 'Gray 900', 'hex' => '#111827'],
            'bg-gray-950' => ['label' => 'Gray 950', 'hex' => '#030712'],

            // ── Zinc ─────────────────────────────────────────────────────────
            'bg-zinc-50'  => ['label' => 'Zinc 50',  'hex' => '#fafafa'],
            'bg-zinc-100' => ['label' => 'Zinc 100', 'hex' => '#f4f4f5'],
            'bg-zinc-200' => ['label' => 'Zinc 200', 'hex' => '#e4e4e7'],
            'bg-zinc-300' => ['label' => 'Zinc 300', 'hex' => '#d4d4d8'],
            'bg-zinc-400' => ['label' => 'Zinc 400', 'hex' => '#a1a1aa'],
            'bg-zinc-500' => ['label' => 'Zinc 500', 'hex' => '#71717a'],
            'bg-zinc-600' => ['label' => 'Zinc 600', 'hex' => '#52525b'],
            'bg-zinc-700' => ['label' => 'Zinc 700', 'hex' => '#3f3f46'],
            'bg-zinc-800' => ['label' => 'Zinc 800', 'hex' => '#27272a'],
            'bg-zinc-900' => ['label' => 'Zinc 900', 'hex' => '#18181b'],
            'bg-zinc-950' => ['label' => 'Zinc 950', 'hex' => '#09090b'],

            // ── Stone ─────────────────────────────────────────────────────────
            'bg-stone-50'  => ['label' => 'Stone 50',  'hex' => '#fafaf9'],
            'bg-stone-100' => ['label' => 'Stone 100', 'hex' => '#f5f5f4'],
            'bg-stone-200' => ['label' => 'Stone 200', 'hex' => '#e7e5e4'],
            'bg-stone-300' => ['label' => 'Stone 300', 'hex' => '#d6d3d1'],
            'bg-stone-400' => ['label' => 'Stone 400', 'hex' => '#a8a29e'],
            'bg-stone-500' => ['label' => 'Stone 500', 'hex' => '#78716c'],
            'bg-stone-600' => ['label' => 'Stone 600', 'hex' => '#57534e'],
            'bg-stone-700' => ['label' => 'Stone 700', 'hex' => '#44403c'],
            'bg-stone-800' => ['label' => 'Stone 800', 'hex' => '#292524'],
            'bg-stone-900' => ['label' => 'Stone 900', 'hex' => '#1c1917'],
            'bg-stone-950' => ['label' => 'Stone 950', 'hex' => '#0c0a09'],

            // ── Red ───────────────────────────────────────────────────────────
            'bg-red-50'  => ['label' => 'Red 50',  'hex' => '#fef2f2'],
            'bg-red-100' => ['label' => 'Red 100', 'hex' => '#fee2e2'],
            'bg-red-200' => ['label' => 'Red 200', 'hex' => '#fecaca'],
            'bg-red-300' => ['label' => 'Red 300', 'hex' => '#fca5a5'],
            'bg-red-400' => ['label' => 'Red 400', 'hex' => '#f87171'],
            'bg-red-500' => ['label' => 'Red 500', 'hex' => '#ef4444'],
            'bg-red-600' => ['label' => 'Red 600', 'hex' => '#dc2626'],
            'bg-red-700' => ['label' => 'Red 700', 'hex' => '#b91c1c'],
            'bg-red-800' => ['label' => 'Red 800', 'hex' => '#991b1b'],
            'bg-red-900' => ['label' => 'Red 900', 'hex' => '#7f1d1d'],
            'bg-red-950' => ['label' => 'Red 950', 'hex' => '#450a0a'],

            // ── Orange ────────────────────────────────────────────────────────
            'bg-orange-50'  => ['label' => 'Orange 50',  'hex' => '#fff7ed'],
            'bg-orange-100' => ['label' => 'Orange 100', 'hex' => '#ffedd5'],
            'bg-orange-200' => ['label' => 'Orange 200', 'hex' => '#fed7aa'],
            'bg-orange-300' => ['label' => 'Orange 300', 'hex' => '#fdba74'],
            'bg-orange-400' => ['label' => 'Orange 400', 'hex' => '#fb923c'],
            'bg-orange-500' => ['label' => 'Orange 500', 'hex' => '#f97316'],
            'bg-orange-600' => ['label' => 'Orange 600', 'hex' => '#ea580c'],
            'bg-orange-700' => ['label' => 'Orange 700', 'hex' => '#c2410c'],
            'bg-orange-800' => ['label' => 'Orange 800', 'hex' => '#9a3412'],
            'bg-orange-900' => ['label' => 'Orange 900', 'hex' => '#7c2d12'],
            'bg-orange-950' => ['label' => 'Orange 950', 'hex' => '#431407'],

            // ── Amber ─────────────────────────────────────────────────────────
            'bg-amber-50'  => ['label' => 'Amber 50',  'hex' => '#fffbeb'],
            'bg-amber-100' => ['label' => 'Amber 100', 'hex' => '#fef3c7'],
            'bg-amber-200' => ['label' => 'Amber 200', 'hex' => '#fde68a'],
            'bg-amber-300' => ['label' => 'Amber 300', 'hex' => '#fcd34d'],
            'bg-amber-400' => ['label' => 'Amber 400', 'hex' => '#fbbf24'],
            'bg-amber-500' => ['label' => 'Amber 500', 'hex' => '#f59e0b'],
            'bg-amber-600' => ['label' => 'Amber 600', 'hex' => '#d97706'],
            'bg-amber-700' => ['label' => 'Amber 700', 'hex' => '#b45309'],
            'bg-amber-800' => ['label' => 'Amber 800', 'hex' => '#92400e'],
            'bg-amber-900' => ['label' => 'Amber 900', 'hex' => '#78350f'],
            'bg-amber-950' => ['label' => 'Amber 950', 'hex' => '#451a03'],

            // ── Yellow ────────────────────────────────────────────────────────
            'bg-yellow-50'  => ['label' => 'Yellow 50',  'hex' => '#fefce8'],
            'bg-yellow-100' => ['label' => 'Yellow 100', 'hex' => '#fef9c3'],
            'bg-yellow-200' => ['label' => 'Yellow 200', 'hex' => '#fef08a'],
            'bg-yellow-300' => ['label' => 'Yellow 300', 'hex' => '#fde047'],
            'bg-yellow-400' => ['label' => 'Yellow 400', 'hex' => '#facc15'],
            'bg-yellow-500' => ['label' => 'Yellow 500', 'hex' => '#eab308'],
            'bg-yellow-600' => ['label' => 'Yellow 600', 'hex' => '#ca8a04'],
            'bg-yellow-700' => ['label' => 'Yellow 700', 'hex' => '#a16207'],
            'bg-yellow-800' => ['label' => 'Yellow 800', 'hex' => '#854d0e'],
            'bg-yellow-900' => ['label' => 'Yellow 900', 'hex' => '#713f12'],
            'bg-yellow-950' => ['label' => 'Yellow 950', 'hex' => '#422006'],

            // ── Lime ──────────────────────────────────────────────────────────
            'bg-lime-50'  => ['label' => 'Lime 50',  'hex' => '#f7fee7'],
            'bg-lime-100' => ['label' => 'Lime 100', 'hex' => '#ecfccb'],
            'bg-lime-200' => ['label' => 'Lime 200', 'hex' => '#d9f99d'],
            'bg-lime-300' => ['label' => 'Lime 300', 'hex' => '#bef264'],
            'bg-lime-400' => ['label' => 'Lime 400', 'hex' => '#a3e635'],
            'bg-lime-500' => ['label' => 'Lime 500', 'hex' => '#84cc16'],
            'bg-lime-600' => ['label' => 'Lime 600', 'hex' => '#65a30d'],
            'bg-lime-700' => ['label' => 'Lime 700', 'hex' => '#4d7c0f'],
            'bg-lime-800' => ['label' => 'Lime 800', 'hex' => '#3f6212'],
            'bg-lime-900' => ['label' => 'Lime 900', 'hex' => '#365314'],
            'bg-lime-950' => ['label' => 'Lime 950', 'hex' => '#1a2e05'],

            // ── Green ─────────────────────────────────────────────────────────
            'bg-green-50'  => ['label' => 'Green 50',  'hex' => '#f0fdf4'],
            'bg-green-100' => ['label' => 'Green 100', 'hex' => '#dcfce7'],
            'bg-green-200' => ['label' => 'Green 200', 'hex' => '#bbf7d0'],
            'bg-green-300' => ['label' => 'Green 300', 'hex' => '#86efac'],
            'bg-green-400' => ['label' => 'Green 400', 'hex' => '#4ade80'],
            'bg-green-500' => ['label' => 'Green 500', 'hex' => '#22c55e'],
            'bg-green-600' => ['label' => 'Green 600', 'hex' => '#16a34a'],
            'bg-green-700' => ['label' => 'Green 700', 'hex' => '#15803d'],
            'bg-green-800' => ['label' => 'Green 800', 'hex' => '#166534'],
            'bg-green-900' => ['label' => 'Green 900', 'hex' => '#14532d'],
            'bg-green-950' => ['label' => 'Green 950', 'hex' => '#052e16'],

            // ── Emerald ───────────────────────────────────────────────────────
            'bg-emerald-50'  => ['label' => 'Emerald 50',  'hex' => '#ecfdf5'],
            'bg-emerald-100' => ['label' => 'Emerald 100', 'hex' => '#d1fae5'],
            'bg-emerald-200' => ['label' => 'Emerald 200', 'hex' => '#a7f3d0'],
            'bg-emerald-300' => ['label' => 'Emerald 300', 'hex' => '#6ee7b7'],
            'bg-emerald-400' => ['label' => 'Emerald 400', 'hex' => '#34d399'],
            'bg-emerald-500' => ['label' => 'Emerald 500', 'hex' => '#10b981'],
            'bg-emerald-600' => ['label' => 'Emerald 600', 'hex' => '#059669'],
            'bg-emerald-700' => ['label' => 'Emerald 700', 'hex' => '#047857'],
            'bg-emerald-800' => ['label' => 'Emerald 800', 'hex' => '#065f46'],
            'bg-emerald-900' => ['label' => 'Emerald 900', 'hex' => '#064e3b'],
            'bg-emerald-950' => ['label' => 'Emerald 950', 'hex' => '#022c22'],

            // ── Teal ──────────────────────────────────────────────────────────
            'bg-teal-50'  => ['label' => 'Teal 50',  'hex' => '#f0fdfa'],
            'bg-teal-100' => ['label' => 'Teal 100', 'hex' => '#ccfbf1'],
            'bg-teal-200' => ['label' => 'Teal 200', 'hex' => '#99f6e4'],
            'bg-teal-300' => ['label' => 'Teal 300', 'hex' => '#5eead4'],
            'bg-teal-400' => ['label' => 'Teal 400', 'hex' => '#2dd4bf'],
            'bg-teal-500' => ['label' => 'Teal 500', 'hex' => '#14b8a6'],
            'bg-teal-600' => ['label' => 'Teal 600', 'hex' => '#0d9488'],
            'bg-teal-700' => ['label' => 'Teal 700', 'hex' => '#0f766e'],
            'bg-teal-800' => ['label' => 'Teal 800', 'hex' => '#115e59'],
            'bg-teal-900' => ['label' => 'Teal 900', 'hex' => '#134e4a'],
            'bg-teal-950' => ['label' => 'Teal 950', 'hex' => '#042f2e'],

            // ── Cyan ──────────────────────────────────────────────────────────
            'bg-cyan-50'  => ['label' => 'Cyan 50',  'hex' => '#ecfeff'],
            'bg-cyan-100' => ['label' => 'Cyan 100', 'hex' => '#cffafe'],
            'bg-cyan-200' => ['label' => 'Cyan 200', 'hex' => '#a5f3fc'],
            'bg-cyan-300' => ['label' => 'Cyan 300', 'hex' => '#67e8f9'],
            'bg-cyan-400' => ['label' => 'Cyan 400', 'hex' => '#22d3ee'],
            'bg-cyan-500' => ['label' => 'Cyan 500', 'hex' => '#06b6d4'],
            'bg-cyan-600' => ['label' => 'Cyan 600', 'hex' => '#0891b2'],
            'bg-cyan-700' => ['label' => 'Cyan 700', 'hex' => '#0e7490'],
            'bg-cyan-800' => ['label' => 'Cyan 800', 'hex' => '#155e75'],
            'bg-cyan-900' => ['label' => 'Cyan 900', 'hex' => '#164e63'],
            'bg-cyan-950' => ['label' => 'Cyan 950', 'hex' => '#083344'],

            // ── Sky ───────────────────────────────────────────────────────────
            'bg-sky-50'  => ['label' => 'Sky 50',  'hex' => '#f0f9ff'],
            'bg-sky-100' => ['label' => 'Sky 100', 'hex' => '#e0f2fe'],
            'bg-sky-200' => ['label' => 'Sky 200', 'hex' => '#bae6fd'],
            'bg-sky-300' => ['label' => 'Sky 300', 'hex' => '#7dd3fc'],
            'bg-sky-400' => ['label' => 'Sky 400', 'hex' => '#38bdf8'],
            'bg-sky-500' => ['label' => 'Sky 500', 'hex' => '#0ea5e9'],
            'bg-sky-600' => ['label' => 'Sky 600', 'hex' => '#0284c7'],
            'bg-sky-700' => ['label' => 'Sky 700', 'hex' => '#0369a1'],
            'bg-sky-800' => ['label' => 'Sky 800', 'hex' => '#075985'],
            'bg-sky-900' => ['label' => 'Sky 900', 'hex' => '#0c4a6e'],
            'bg-sky-950' => ['label' => 'Sky 950', 'hex' => '#082f49'],

            // ── Blue ──────────────────────────────────────────────────────────
            'bg-blue-50'  => ['label' => 'Blue 50',  'hex' => '#eff6ff'],
            'bg-blue-100' => ['label' => 'Blue 100', 'hex' => '#dbeafe'],
            'bg-blue-200' => ['label' => 'Blue 200', 'hex' => '#bfdbfe'],
            'bg-blue-300' => ['label' => 'Blue 300', 'hex' => '#93c5fd'],
            'bg-blue-400' => ['label' => 'Blue 400', 'hex' => '#60a5fa'],
            'bg-blue-500' => ['label' => 'Blue 500', 'hex' => '#3b82f6'],
            'bg-blue-600' => ['label' => 'Blue 600', 'hex' => '#2563eb'],
            'bg-blue-700' => ['label' => 'Blue 700', 'hex' => '#1d4ed8'],
            'bg-blue-800' => ['label' => 'Blue 800', 'hex' => '#1e40af'],
            'bg-blue-900' => ['label' => 'Blue 900', 'hex' => '#1e3a8a'],
            'bg-blue-950' => ['label' => 'Blue 950', 'hex' => '#172554'],

            // ── Indigo ────────────────────────────────────────────────────────
            'bg-indigo-50'  => ['label' => 'Indigo 50',  'hex' => '#eef2ff'],
            'bg-indigo-100' => ['label' => 'Indigo 100', 'hex' => '#e0e7ff'],
            'bg-indigo-200' => ['label' => 'Indigo 200', 'hex' => '#c7d2fe'],
            'bg-indigo-300' => ['label' => 'Indigo 300', 'hex' => '#a5b4fc'],
            'bg-indigo-400' => ['label' => 'Indigo 400', 'hex' => '#818cf8'],
            'bg-indigo-500' => ['label' => 'Indigo 500', 'hex' => '#6366f1'],
            'bg-indigo-600' => ['label' => 'Indigo 600', 'hex' => '#4f46e5'],
            'bg-indigo-700' => ['label' => 'Indigo 700', 'hex' => '#4338ca'],
            'bg-indigo-800' => ['label' => 'Indigo 800', 'hex' => '#3730a3'],
            'bg-indigo-900' => ['label' => 'Indigo 900', 'hex' => '#312e81'],
            'bg-indigo-950' => ['label' => 'Indigo 950', 'hex' => '#1e1b4b'],

            // ── Violet ────────────────────────────────────────────────────────
            'bg-violet-50'  => ['label' => 'Violet 50',  'hex' => '#f5f3ff'],
            'bg-violet-100' => ['label' => 'Violet 100', 'hex' => '#ede9fe'],
            'bg-violet-200' => ['label' => 'Violet 200', 'hex' => '#ddd6fe'],
            'bg-violet-300' => ['label' => 'Violet 300', 'hex' => '#c4b5fd'],
            'bg-violet-400' => ['label' => 'Violet 400', 'hex' => '#a78bfa'],
            'bg-violet-500' => ['label' => 'Violet 500', 'hex' => '#8b5cf6'],
            'bg-violet-600' => ['label' => 'Violet 600', 'hex' => '#7c3aed'],
            'bg-violet-700' => ['label' => 'Violet 700', 'hex' => '#6d28d9'],
            'bg-violet-800' => ['label' => 'Violet 800', 'hex' => '#5b21b6'],
            'bg-violet-900' => ['label' => 'Violet 900', 'hex' => '#4c1d95'],
            'bg-violet-950' => ['label' => 'Violet 950', 'hex' => '#2e1065'],

            // ── Purple ────────────────────────────────────────────────────────
            'bg-purple-50'  => ['label' => 'Purple 50',  'hex' => '#faf5ff'],
            'bg-purple-100' => ['label' => 'Purple 100', 'hex' => '#f3e8ff'],
            'bg-purple-200' => ['label' => 'Purple 200', 'hex' => '#e9d5ff'],
            'bg-purple-300' => ['label' => 'Purple 300', 'hex' => '#d8b4fe'],
            'bg-purple-400' => ['label' => 'Purple 400', 'hex' => '#c084fc'],
            'bg-purple-500' => ['label' => 'Purple 500', 'hex' => '#a855f7'],
            'bg-purple-600' => ['label' => 'Purple 600', 'hex' => '#9333ea'],
            'bg-purple-700' => ['label' => 'Purple 700', 'hex' => '#7e22ce'],
            'bg-purple-800' => ['label' => 'Purple 800', 'hex' => '#6b21a8'],
            'bg-purple-900' => ['label' => 'Purple 900', 'hex' => '#581c87'],
            'bg-purple-950' => ['label' => 'Purple 950', 'hex' => '#3b0764'],

            // ── Fuchsia ───────────────────────────────────────────────────────
            'bg-fuchsia-50'  => ['label' => 'Fuchsia 50',  'hex' => '#fdf4ff'],
            'bg-fuchsia-100' => ['label' => 'Fuchsia 100', 'hex' => '#fae8ff'],
            'bg-fuchsia-200' => ['label' => 'Fuchsia 200', 'hex' => '#f5d0fe'],
            'bg-fuchsia-300' => ['label' => 'Fuchsia 300', 'hex' => '#f0abfc'],
            'bg-fuchsia-400' => ['label' => 'Fuchsia 400', 'hex' => '#e879f9'],
            'bg-fuchsia-500' => ['label' => 'Fuchsia 500', 'hex' => '#d946ef'],
            'bg-fuchsia-600' => ['label' => 'Fuchsia 600', 'hex' => '#c026d3'],
            'bg-fuchsia-700' => ['label' => 'Fuchsia 700', 'hex' => '#a21caf'],
            'bg-fuchsia-800' => ['label' => 'Fuchsia 800', 'hex' => '#86198f'],
            'bg-fuchsia-900' => ['label' => 'Fuchsia 900', 'hex' => '#701a75'],
            'bg-fuchsia-950' => ['label' => 'Fuchsia 950', 'hex' => '#4a044e'],

            // ── Pink ──────────────────────────────────────────────────────────
            'bg-pink-50'  => ['label' => 'Pink 50',  'hex' => '#fdf2f8'],
            'bg-pink-100' => ['label' => 'Pink 100', 'hex' => '#fce7f3'],
            'bg-pink-200' => ['label' => 'Pink 200', 'hex' => '#fbcfe8'],
            'bg-pink-300' => ['label' => 'Pink 300', 'hex' => '#f9a8d4'],
            'bg-pink-400' => ['label' => 'Pink 400', 'hex' => '#f472b6'],
            'bg-pink-500' => ['label' => 'Pink 500', 'hex' => '#ec4899'],
            'bg-pink-600' => ['label' => 'Pink 600', 'hex' => '#db2777'],
            'bg-pink-700' => ['label' => 'Pink 700', 'hex' => '#be185d'],
            'bg-pink-800' => ['label' => 'Pink 800', 'hex' => '#9d174d'],
            'bg-pink-900' => ['label' => 'Pink 900', 'hex' => '#831843'],
            'bg-pink-950' => ['label' => 'Pink 950', 'hex' => '#500724'],

            // ── Rose ──────────────────────────────────────────────────────────
            'bg-rose-50'  => ['label' => 'Rose 50',  'hex' => '#fff1f2'],
            'bg-rose-100' => ['label' => 'Rose 100', 'hex' => '#ffe4e6'],
            'bg-rose-200' => ['label' => 'Rose 200', 'hex' => '#fecdd3'],
            'bg-rose-300' => ['label' => 'Rose 300', 'hex' => '#fda4af'],
            'bg-rose-400' => ['label' => 'Rose 400', 'hex' => '#fb7185'],
            'bg-rose-500' => ['label' => 'Rose 500', 'hex' => '#f43f5e'],
            'bg-rose-600' => ['label' => 'Rose 600', 'hex' => '#e11d48'],
            'bg-rose-700' => ['label' => 'Rose 700', 'hex' => '#be123c'],
            'bg-rose-800' => ['label' => 'Rose 800', 'hex' => '#9f1239'],
            'bg-rose-900' => ['label' => 'Rose 900', 'hex' => '#881337'],
            'bg-rose-950' => ['label' => 'Rose 950', 'hex' => '#4c0519'],
        ];
    }

    /**
     * Returns options for Filament Select with inline color swatch preview.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(static::palette())
            ->mapWithKeys(fn (array $data, string $class) => [
                $class => self::renderOption($data['label'], $data['hex']),
            ])
            ->toArray();
    }

    private static function renderOption(string $label, string $hex): string
    {
        return "<span style='display:inline-flex;align-items:center;gap:8px'>"
            . "<span style='display:inline-block;width:20px;height:14px;border-radius:3px;"
            . "background:{$hex};border:1px solid rgba(0,0,0,.12);flex-shrink:0'></span>"
            . "<span>{$label}</span>"
            . "</span>";
    }
}
