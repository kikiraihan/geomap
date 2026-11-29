<?php

namespace App\Enums;

/**
 * Daftar Tailwind text color classes beserta hex value-nya untuk preview di admin.
 * Custom theme project ada di bagian paling atas.
 */
class TextColor
{
    /** @return array<string, string> map class → hex */
    private static function palette(): array
    {
        return [
            // ── Custom Theme ────────────────────────────────────────────────
            'text-primary-dark' => ['label' => 'Primary Dark',    'hex' => '#2B1E1A'],
            'text-accent'       => ['label' => 'Accent (Amber)',   'hex' => '#E3A12B'],
            'text-body'         => ['label' => 'Body',             'hex' => '#2F2A28'],

            // ── Putih & Hitam ────────────────────────────────────────────────
            'text-white' => ['label' => 'White', 'hex' => '#ffffff'],
            'text-black' => ['label' => 'Black', 'hex' => '#000000'],

            // ── Slate ────────────────────────────────────────────────────────
            'text-slate-50'  => ['label' => 'Slate 50',  'hex' => '#f8fafc'],
            'text-slate-100' => ['label' => 'Slate 100', 'hex' => '#f1f5f9'],
            'text-slate-200' => ['label' => 'Slate 200', 'hex' => '#e2e8f0'],
            'text-slate-300' => ['label' => 'Slate 300', 'hex' => '#cbd5e1'],
            'text-slate-400' => ['label' => 'Slate 400', 'hex' => '#94a3b8'],
            'text-slate-500' => ['label' => 'Slate 500', 'hex' => '#64748b'],
            'text-slate-600' => ['label' => 'Slate 600', 'hex' => '#475569'],
            'text-slate-700' => ['label' => 'Slate 700', 'hex' => '#334155'],
            'text-slate-800' => ['label' => 'Slate 800', 'hex' => '#1e293b'],
            'text-slate-900' => ['label' => 'Slate 900', 'hex' => '#0f172a'],
            'text-slate-950' => ['label' => 'Slate 950', 'hex' => '#020617'],

            // ── Gray ─────────────────────────────────────────────────────────
            'text-gray-50'  => ['label' => 'Gray 50',  'hex' => '#f9fafb'],
            'text-gray-100' => ['label' => 'Gray 100', 'hex' => '#f3f4f6'],
            'text-gray-200' => ['label' => 'Gray 200', 'hex' => '#e5e7eb'],
            'text-gray-300' => ['label' => 'Gray 300', 'hex' => '#d1d5db'],
            'text-gray-400' => ['label' => 'Gray 400', 'hex' => '#9ca3af'],
            'text-gray-500' => ['label' => 'Gray 500', 'hex' => '#6b7280'],
            'text-gray-600' => ['label' => 'Gray 600', 'hex' => '#4b5563'],
            'text-gray-700' => ['label' => 'Gray 700', 'hex' => '#374151'],
            'text-gray-800' => ['label' => 'Gray 800', 'hex' => '#1f2937'],
            'text-gray-900' => ['label' => 'Gray 900', 'hex' => '#111827'],
            'text-gray-950' => ['label' => 'Gray 950', 'hex' => '#030712'],

            // ── Zinc ─────────────────────────────────────────────────────────
            'text-zinc-50'  => ['label' => 'Zinc 50',  'hex' => '#fafafa'],
            'text-zinc-100' => ['label' => 'Zinc 100', 'hex' => '#f4f4f5'],
            'text-zinc-200' => ['label' => 'Zinc 200', 'hex' => '#e4e4e7'],
            'text-zinc-300' => ['label' => 'Zinc 300', 'hex' => '#d4d4d8'],
            'text-zinc-400' => ['label' => 'Zinc 400', 'hex' => '#a1a1aa'],
            'text-zinc-500' => ['label' => 'Zinc 500', 'hex' => '#71717a'],
            'text-zinc-600' => ['label' => 'Zinc 600', 'hex' => '#52525b'],
            'text-zinc-700' => ['label' => 'Zinc 700', 'hex' => '#3f3f46'],
            'text-zinc-800' => ['label' => 'Zinc 800', 'hex' => '#27272a'],
            'text-zinc-900' => ['label' => 'Zinc 900', 'hex' => '#18181b'],
            'text-zinc-950' => ['label' => 'Zinc 950', 'hex' => '#09090b'],

            // ── Stone ─────────────────────────────────────────────────────────
            'text-stone-50'  => ['label' => 'Stone 50',  'hex' => '#fafaf9'],
            'text-stone-100' => ['label' => 'Stone 100', 'hex' => '#f5f5f4'],
            'text-stone-200' => ['label' => 'Stone 200', 'hex' => '#e7e5e4'],
            'text-stone-300' => ['label' => 'Stone 300', 'hex' => '#d6d3d1'],
            'text-stone-400' => ['label' => 'Stone 400', 'hex' => '#a8a29e'],
            'text-stone-500' => ['label' => 'Stone 500', 'hex' => '#78716c'],
            'text-stone-600' => ['label' => 'Stone 600', 'hex' => '#57534e'],
            'text-stone-700' => ['label' => 'Stone 700', 'hex' => '#44403c'],
            'text-stone-800' => ['label' => 'Stone 800', 'hex' => '#292524'],
            'text-stone-900' => ['label' => 'Stone 900', 'hex' => '#1c1917'],
            'text-stone-950' => ['label' => 'Stone 950', 'hex' => '#0c0a09'],

            // ── Red ───────────────────────────────────────────────────────────
            'text-red-50'  => ['label' => 'Red 50',  'hex' => '#fef2f2'],
            'text-red-100' => ['label' => 'Red 100', 'hex' => '#fee2e2'],
            'text-red-200' => ['label' => 'Red 200', 'hex' => '#fecaca'],
            'text-red-300' => ['label' => 'Red 300', 'hex' => '#fca5a5'],
            'text-red-400' => ['label' => 'Red 400', 'hex' => '#f87171'],
            'text-red-500' => ['label' => 'Red 500', 'hex' => '#ef4444'],
            'text-red-600' => ['label' => 'Red 600', 'hex' => '#dc2626'],
            'text-red-700' => ['label' => 'Red 700', 'hex' => '#b91c1c'],
            'text-red-800' => ['label' => 'Red 800', 'hex' => '#991b1b'],
            'text-red-900' => ['label' => 'Red 900', 'hex' => '#7f1d1d'],
            'text-red-950' => ['label' => 'Red 950', 'hex' => '#450a0a'],

            // ── Orange ────────────────────────────────────────────────────────
            'text-orange-50'  => ['label' => 'Orange 50',  'hex' => '#fff7ed'],
            'text-orange-100' => ['label' => 'Orange 100', 'hex' => '#ffedd5'],
            'text-orange-200' => ['label' => 'Orange 200', 'hex' => '#fed7aa'],
            'text-orange-300' => ['label' => 'Orange 300', 'hex' => '#fdba74'],
            'text-orange-400' => ['label' => 'Orange 400', 'hex' => '#fb923c'],
            'text-orange-500' => ['label' => 'Orange 500', 'hex' => '#f97316'],
            'text-orange-600' => ['label' => 'Orange 600', 'hex' => '#ea580c'],
            'text-orange-700' => ['label' => 'Orange 700', 'hex' => '#c2410c'],
            'text-orange-800' => ['label' => 'Orange 800', 'hex' => '#9a3412'],
            'text-orange-900' => ['label' => 'Orange 900', 'hex' => '#7c2d12'],
            'text-orange-950' => ['label' => 'Orange 950', 'hex' => '#431407'],

            // ── Amber ─────────────────────────────────────────────────────────
            'text-amber-50'  => ['label' => 'Amber 50',  'hex' => '#fffbeb'],
            'text-amber-100' => ['label' => 'Amber 100', 'hex' => '#fef3c7'],
            'text-amber-200' => ['label' => 'Amber 200', 'hex' => '#fde68a'],
            'text-amber-300' => ['label' => 'Amber 300', 'hex' => '#fcd34d'],
            'text-amber-400' => ['label' => 'Amber 400', 'hex' => '#fbbf24'],
            'text-amber-500' => ['label' => 'Amber 500', 'hex' => '#f59e0b'],
            'text-amber-600' => ['label' => 'Amber 600', 'hex' => '#d97706'],
            'text-amber-700' => ['label' => 'Amber 700', 'hex' => '#b45309'],
            'text-amber-800' => ['label' => 'Amber 800', 'hex' => '#92400e'],
            'text-amber-900' => ['label' => 'Amber 900', 'hex' => '#78350f'],
            'text-amber-950' => ['label' => 'Amber 950', 'hex' => '#451a03'],

            // ── Yellow ────────────────────────────────────────────────────────
            'text-yellow-50'  => ['label' => 'Yellow 50',  'hex' => '#fefce8'],
            'text-yellow-100' => ['label' => 'Yellow 100', 'hex' => '#fef9c3'],
            'text-yellow-200' => ['label' => 'Yellow 200', 'hex' => '#fef08a'],
            'text-yellow-300' => ['label' => 'Yellow 300', 'hex' => '#fde047'],
            'text-yellow-400' => ['label' => 'Yellow 400', 'hex' => '#facc15'],
            'text-yellow-500' => ['label' => 'Yellow 500', 'hex' => '#eab308'],
            'text-yellow-600' => ['label' => 'Yellow 600', 'hex' => '#ca8a04'],
            'text-yellow-700' => ['label' => 'Yellow 700', 'hex' => '#a16207'],
            'text-yellow-800' => ['label' => 'Yellow 800', 'hex' => '#854d0e'],
            'text-yellow-900' => ['label' => 'Yellow 900', 'hex' => '#713f12'],
            'text-yellow-950' => ['label' => 'Yellow 950', 'hex' => '#422006'],

            // ── Lime ──────────────────────────────────────────────────────────
            'text-lime-50'  => ['label' => 'Lime 50',  'hex' => '#f7fee7'],
            'text-lime-100' => ['label' => 'Lime 100', 'hex' => '#ecfccb'],
            'text-lime-200' => ['label' => 'Lime 200', 'hex' => '#d9f99d'],
            'text-lime-300' => ['label' => 'Lime 300', 'hex' => '#bef264'],
            'text-lime-400' => ['label' => 'Lime 400', 'hex' => '#a3e635'],
            'text-lime-500' => ['label' => 'Lime 500', 'hex' => '#84cc16'],
            'text-lime-600' => ['label' => 'Lime 600', 'hex' => '#65a30d'],
            'text-lime-700' => ['label' => 'Lime 700', 'hex' => '#4d7c0f'],
            'text-lime-800' => ['label' => 'Lime 800', 'hex' => '#3f6212'],
            'text-lime-900' => ['label' => 'Lime 900', 'hex' => '#365314'],
            'text-lime-950' => ['label' => 'Lime 950', 'hex' => '#1a2e05'],

            // ── Green ─────────────────────────────────────────────────────────
            'text-green-50'  => ['label' => 'Green 50',  'hex' => '#f0fdf4'],
            'text-green-100' => ['label' => 'Green 100', 'hex' => '#dcfce7'],
            'text-green-200' => ['label' => 'Green 200', 'hex' => '#bbf7d0'],
            'text-green-300' => ['label' => 'Green 300', 'hex' => '#86efac'],
            'text-green-400' => ['label' => 'Green 400', 'hex' => '#4ade80'],
            'text-green-500' => ['label' => 'Green 500', 'hex' => '#22c55e'],
            'text-green-600' => ['label' => 'Green 600', 'hex' => '#16a34a'],
            'text-green-700' => ['label' => 'Green 700', 'hex' => '#15803d'],
            'text-green-800' => ['label' => 'Green 800', 'hex' => '#166534'],
            'text-green-900' => ['label' => 'Green 900', 'hex' => '#14532d'],
            'text-green-950' => ['label' => 'Green 950', 'hex' => '#052e16'],

            // ── Emerald ───────────────────────────────────────────────────────
            'text-emerald-50'  => ['label' => 'Emerald 50',  'hex' => '#ecfdf5'],
            'text-emerald-100' => ['label' => 'Emerald 100', 'hex' => '#d1fae5'],
            'text-emerald-200' => ['label' => 'Emerald 200', 'hex' => '#a7f3d0'],
            'text-emerald-300' => ['label' => 'Emerald 300', 'hex' => '#6ee7b7'],
            'text-emerald-400' => ['label' => 'Emerald 400', 'hex' => '#34d399'],
            'text-emerald-500' => ['label' => 'Emerald 500', 'hex' => '#10b981'],
            'text-emerald-600' => ['label' => 'Emerald 600', 'hex' => '#059669'],
            'text-emerald-700' => ['label' => 'Emerald 700', 'hex' => '#047857'],
            'text-emerald-800' => ['label' => 'Emerald 800', 'hex' => '#065f46'],
            'text-emerald-900' => ['label' => 'Emerald 900', 'hex' => '#064e3b'],
            'text-emerald-950' => ['label' => 'Emerald 950', 'hex' => '#022c22'],

            // ── Teal ──────────────────────────────────────────────────────────
            'text-teal-50'  => ['label' => 'Teal 50',  'hex' => '#f0fdfa'],
            'text-teal-100' => ['label' => 'Teal 100', 'hex' => '#ccfbf1'],
            'text-teal-200' => ['label' => 'Teal 200', 'hex' => '#99f6e4'],
            'text-teal-300' => ['label' => 'Teal 300', 'hex' => '#5eead4'],
            'text-teal-400' => ['label' => 'Teal 400', 'hex' => '#2dd4bf'],
            'text-teal-500' => ['label' => 'Teal 500', 'hex' => '#14b8a6'],
            'text-teal-600' => ['label' => 'Teal 600', 'hex' => '#0d9488'],
            'text-teal-700' => ['label' => 'Teal 700', 'hex' => '#0f766e'],
            'text-teal-800' => ['label' => 'Teal 800', 'hex' => '#115e59'],
            'text-teal-900' => ['label' => 'Teal 900', 'hex' => '#134e4a'],
            'text-teal-950' => ['label' => 'Teal 950', 'hex' => '#042f2e'],

            // ── Cyan ──────────────────────────────────────────────────────────
            'text-cyan-50'  => ['label' => 'Cyan 50',  'hex' => '#ecfeff'],
            'text-cyan-100' => ['label' => 'Cyan 100', 'hex' => '#cffafe'],
            'text-cyan-200' => ['label' => 'Cyan 200', 'hex' => '#a5f3fc'],
            'text-cyan-300' => ['label' => 'Cyan 300', 'hex' => '#67e8f9'],
            'text-cyan-400' => ['label' => 'Cyan 400', 'hex' => '#22d3ee'],
            'text-cyan-500' => ['label' => 'Cyan 500', 'hex' => '#06b6d4'],
            'text-cyan-600' => ['label' => 'Cyan 600', 'hex' => '#0891b2'],
            'text-cyan-700' => ['label' => 'Cyan 700', 'hex' => '#0e7490'],
            'text-cyan-800' => ['label' => 'Cyan 800', 'hex' => '#155e75'],
            'text-cyan-900' => ['label' => 'Cyan 900', 'hex' => '#164e63'],
            'text-cyan-950' => ['label' => 'Cyan 950', 'hex' => '#083344'],

            // ── Sky ───────────────────────────────────────────────────────────
            'text-sky-50'  => ['label' => 'Sky 50',  'hex' => '#f0f9ff'],
            'text-sky-100' => ['label' => 'Sky 100', 'hex' => '#e0f2fe'],
            'text-sky-200' => ['label' => 'Sky 200', 'hex' => '#bae6fd'],
            'text-sky-300' => ['label' => 'Sky 300', 'hex' => '#7dd3fc'],
            'text-sky-400' => ['label' => 'Sky 400', 'hex' => '#38bdf8'],
            'text-sky-500' => ['label' => 'Sky 500', 'hex' => '#0ea5e9'],
            'text-sky-600' => ['label' => 'Sky 600', 'hex' => '#0284c7'],
            'text-sky-700' => ['label' => 'Sky 700', 'hex' => '#0369a1'],
            'text-sky-800' => ['label' => 'Sky 800', 'hex' => '#075985'],
            'text-sky-900' => ['label' => 'Sky 900', 'hex' => '#0c4a6e'],
            'text-sky-950' => ['label' => 'Sky 950', 'hex' => '#082f49'],

            // ── Blue ──────────────────────────────────────────────────────────
            'text-blue-50'  => ['label' => 'Blue 50',  'hex' => '#eff6ff'],
            'text-blue-100' => ['label' => 'Blue 100', 'hex' => '#dbeafe'],
            'text-blue-200' => ['label' => 'Blue 200', 'hex' => '#bfdbfe'],
            'text-blue-300' => ['label' => 'Blue 300', 'hex' => '#93c5fd'],
            'text-blue-400' => ['label' => 'Blue 400', 'hex' => '#60a5fa'],
            'text-blue-500' => ['label' => 'Blue 500', 'hex' => '#3b82f6'],
            'text-blue-600' => ['label' => 'Blue 600', 'hex' => '#2563eb'],
            'text-blue-700' => ['label' => 'Blue 700', 'hex' => '#1d4ed8'],
            'text-blue-800' => ['label' => 'Blue 800', 'hex' => '#1e40af'],
            'text-blue-900' => ['label' => 'Blue 900', 'hex' => '#1e3a8a'],
            'text-blue-950' => ['label' => 'Blue 950', 'hex' => '#172554'],

            // ── Indigo ────────────────────────────────────────────────────────
            'text-indigo-50'  => ['label' => 'Indigo 50',  'hex' => '#eef2ff'],
            'text-indigo-100' => ['label' => 'Indigo 100', 'hex' => '#e0e7ff'],
            'text-indigo-200' => ['label' => 'Indigo 200', 'hex' => '#c7d2fe'],
            'text-indigo-300' => ['label' => 'Indigo 300', 'hex' => '#a5b4fc'],
            'text-indigo-400' => ['label' => 'Indigo 400', 'hex' => '#818cf8'],
            'text-indigo-500' => ['label' => 'Indigo 500', 'hex' => '#6366f1'],
            'text-indigo-600' => ['label' => 'Indigo 600', 'hex' => '#4f46e5'],
            'text-indigo-700' => ['label' => 'Indigo 700', 'hex' => '#4338ca'],
            'text-indigo-800' => ['label' => 'Indigo 800', 'hex' => '#3730a3'],
            'text-indigo-900' => ['label' => 'Indigo 900', 'hex' => '#312e81'],
            'text-indigo-950' => ['label' => 'Indigo 950', 'hex' => '#1e1b4b'],

            // ── Violet ────────────────────────────────────────────────────────
            'text-violet-50'  => ['label' => 'Violet 50',  'hex' => '#f5f3ff'],
            'text-violet-100' => ['label' => 'Violet 100', 'hex' => '#ede9fe'],
            'text-violet-200' => ['label' => 'Violet 200', 'hex' => '#ddd6fe'],
            'text-violet-300' => ['label' => 'Violet 300', 'hex' => '#c4b5fd'],
            'text-violet-400' => ['label' => 'Violet 400', 'hex' => '#a78bfa'],
            'text-violet-500' => ['label' => 'Violet 500', 'hex' => '#8b5cf6'],
            'text-violet-600' => ['label' => 'Violet 600', 'hex' => '#7c3aed'],
            'text-violet-700' => ['label' => 'Violet 700', 'hex' => '#6d28d9'],
            'text-violet-800' => ['label' => 'Violet 800', 'hex' => '#5b21b6'],
            'text-violet-900' => ['label' => 'Violet 900', 'hex' => '#4c1d95'],
            'text-violet-950' => ['label' => 'Violet 950', 'hex' => '#2e1065'],

            // ── Purple ────────────────────────────────────────────────────────
            'text-purple-50'  => ['label' => 'Purple 50',  'hex' => '#faf5ff'],
            'text-purple-100' => ['label' => 'Purple 100', 'hex' => '#f3e8ff'],
            'text-purple-200' => ['label' => 'Purple 200', 'hex' => '#e9d5ff'],
            'text-purple-300' => ['label' => 'Purple 300', 'hex' => '#d8b4fe'],
            'text-purple-400' => ['label' => 'Purple 400', 'hex' => '#c084fc'],
            'text-purple-500' => ['label' => 'Purple 500', 'hex' => '#a855f7'],
            'text-purple-600' => ['label' => 'Purple 600', 'hex' => '#9333ea'],
            'text-purple-700' => ['label' => 'Purple 700', 'hex' => '#7e22ce'],
            'text-purple-800' => ['label' => 'Purple 800', 'hex' => '#6b21a8'],
            'text-purple-900' => ['label' => 'Purple 900', 'hex' => '#581c87'],
            'text-purple-950' => ['label' => 'Purple 950', 'hex' => '#3b0764'],

            // ── Fuchsia ───────────────────────────────────────────────────────
            'text-fuchsia-50'  => ['label' => 'Fuchsia 50',  'hex' => '#fdf4ff'],
            'text-fuchsia-100' => ['label' => 'Fuchsia 100', 'hex' => '#fae8ff'],
            'text-fuchsia-200' => ['label' => 'Fuchsia 200', 'hex' => '#f5d0fe'],
            'text-fuchsia-300' => ['label' => 'Fuchsia 300', 'hex' => '#f0abfc'],
            'text-fuchsia-400' => ['label' => 'Fuchsia 400', 'hex' => '#e879f9'],
            'text-fuchsia-500' => ['label' => 'Fuchsia 500', 'hex' => '#d946ef'],
            'text-fuchsia-600' => ['label' => 'Fuchsia 600', 'hex' => '#c026d3'],
            'text-fuchsia-700' => ['label' => 'Fuchsia 700', 'hex' => '#a21caf'],
            'text-fuchsia-800' => ['label' => 'Fuchsia 800', 'hex' => '#86198f'],
            'text-fuchsia-900' => ['label' => 'Fuchsia 900', 'hex' => '#701a75'],
            'text-fuchsia-950' => ['label' => 'Fuchsia 950', 'hex' => '#4a044e'],

            // ── Pink ──────────────────────────────────────────────────────────
            'text-pink-50'  => ['label' => 'Pink 50',  'hex' => '#fdf2f8'],
            'text-pink-100' => ['label' => 'Pink 100', 'hex' => '#fce7f3'],
            'text-pink-200' => ['label' => 'Pink 200', 'hex' => '#fbcfe8'],
            'text-pink-300' => ['label' => 'Pink 300', 'hex' => '#f9a8d4'],
            'text-pink-400' => ['label' => 'Pink 400', 'hex' => '#f472b6'],
            'text-pink-500' => ['label' => 'Pink 500', 'hex' => '#ec4899'],
            'text-pink-600' => ['label' => 'Pink 600', 'hex' => '#db2777'],
            'text-pink-700' => ['label' => 'Pink 700', 'hex' => '#be185d'],
            'text-pink-800' => ['label' => 'Pink 800', 'hex' => '#9d174d'],
            'text-pink-900' => ['label' => 'Pink 900', 'hex' => '#831843'],
            'text-pink-950' => ['label' => 'Pink 950', 'hex' => '#500724'],

            // ── Rose ──────────────────────────────────────────────────────────
            'text-rose-50'  => ['label' => 'Rose 50',  'hex' => '#fff1f2'],
            'text-rose-100' => ['label' => 'Rose 100', 'hex' => '#ffe4e6'],
            'text-rose-200' => ['label' => 'Rose 200', 'hex' => '#fecdd3'],
            'text-rose-300' => ['label' => 'Rose 300', 'hex' => '#fda4af'],
            'text-rose-400' => ['label' => 'Rose 400', 'hex' => '#fb7185'],
            'text-rose-500' => ['label' => 'Rose 500', 'hex' => '#f43f5e'],
            'text-rose-600' => ['label' => 'Rose 600', 'hex' => '#e11d48'],
            'text-rose-700' => ['label' => 'Rose 700', 'hex' => '#be123c'],
            'text-rose-800' => ['label' => 'Rose 800', 'hex' => '#9f1239'],
            'text-rose-900' => ['label' => 'Rose 900', 'hex' => '#881337'],
            'text-rose-950' => ['label' => 'Rose 950', 'hex' => '#4c0519'],
        ];
    }

    /**
     * Returns options for Filament Select with inline color circle preview.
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
        // Determine border for very light colors so the circle is visible
        $border = in_array($hex, ['#ffffff', '#f8fafc', '#f9fafb', '#fafafa', '#fafaf9',
            '#f1f5f9', '#f3f4f6', '#f4f4f5', '#f5f5f4', '#fef2f2', '#fff7ed',
            '#fffbeb', '#fefce8', '#f7fee7', '#f0fdf4', '#ecfdf5', '#f0fdfa',
            '#ecfeff', '#f0f9ff', '#eff6ff', '#eef2ff', '#f5f3ff', '#faf5ff',
            '#fdf4ff', '#fdf2f8', '#fff1f2', '#E8DFD6'])
            ? 'border:1px solid #d1d5db' : 'border:1px solid rgba(0,0,0,.1)';

        return "<span style='display:inline-flex;align-items:center;gap:8px'>"
            . "<span style='display:inline-block;width:16px;height:16px;border-radius:50%;"
            . "background:{$hex};{$border};flex-shrink:0'></span>"
            . "<span>{$label}</span>"
            . "</span>";
    }
}
