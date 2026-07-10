import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */

// ============================================================
// TENONG MODERN HERITAGE — Tailwind CSS v3 Configuration
// Sumber: DESIGN.md (Tenong Modern Heritage)
// ============================================================

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            // ── FONTS ──────────────────────────────────────────────
            // DESIGN.md: Typography — Hanken Grotesk (display/body) + JetBrains Mono (numerik)
            fontFamily: {
                sans: ['Hanken Grotesk', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },

            // ── COLORS ─────────────────────────────────────────────
            // DESIGN.md: Full Tenong Modern Heritage color palette
            colors: {
                // Surfaces — warm cream hierarchy (Level 0 base = background-warm)
                surface: {
                    DEFAULT:  '#fff8f5',   // surface
                    dim:      '#e2d8d2',
                    card:     '#ffffff',   // Level 1: pure white cards
                    low:      '#fcf2eb',   // surface-container-low
                    base:     '#f6ece6',   // surface-container
                    high:     '#f0e6e0',   // surface-container-high
                    highest:  '#eae1da',   // surface-container-highest
                    variant:  '#eae1da',
                    tint:     '#855300',
                },

                // Foreground/text colors
                'on-surface':   '#1f1b17',
                'on-surface-v': '#534434',

                // Inverse (for dark surfaces)
                'inverse-surface':    '#342f2b',
                'inverse-on-surface': '#f9efe8',

                // Outline / borders — warm stone tones
                outline:    '#867461',
                'outline-v': '#d8c3ad',

                // Primary — deep amber (used on light backgrounds for text/icons)
                // primary.container (F59E0B) used for button backgrounds
                primary: {
                    DEFAULT:    '#855300',  // deep amber — icon & text on light bg
                    container:  '#f59e0b',  // amber 500 — primary button bg
                    fixed:      '#ffddb8',
                    'fixed-dim':'#ffb95f',
                    inverse:    '#ffb95f',
                },
                'on-primary':             '#ffffff',
                'on-primary-container':   '#613b00',
                'on-primary-fixed':       '#2a1700',
                'on-primary-fixed-v':     '#653e00',

                // Secondary — slate for sidebar/professional depth
                secondary: {
                    DEFAULT:    '#565e74',
                    container:  '#dae2fd',
                    fixed:      '#dae2fd',
                    'fixed-dim':'#bec6e0',
                },
                'on-secondary':           '#ffffff',
                'on-secondary-container': '#5c647a',

                // Tertiary — emerald for "Laku"/success states
                tertiary: {
                    DEFAULT:    '#006c49',
                    container:  '#30c88f',
                    fixed:      '#6ffbbe',
                    'fixed-dim':'#4edea3',
                },
                'on-tertiary':           '#ffffff',
                'on-tertiary-container': '#004e34',

                // Error states
                error: {
                    DEFAULT:   '#ba1a1a',
                    container: '#ffdad6',
                },
                'on-error':           '#ffffff',
                'on-error-container': '#93000a',

                // Background (page canvas)
                background: {
                    DEFAULT: '#fff8f5',
                    warm:    '#FAFAF9',  // Level 0 base — reduce eye strain
                },

                // Status: Traffic Light (US-03, Task 3.2)
                status: {
                    critical: '#EF4444',  // Merah — no sales / error
                    warning:  '#F59E0B',  // Amber — high remaining stock (BS)
                    success:  '#10B981',  // Emerald — high sell-through
                },

                // Piutang accent — Indigo, khusus Buku Besar Piutang (PRD Aturan #2)
                piutang: '#6366F1',
            },

            // ── BORDER RADIUS ──────────────────────────────────────
            // DESIGN.md Shapes: rounded-xl (12px) structural, rounded-full interactive
            borderRadius: {
                'sm':     '0.25rem',   //  4px
                DEFAULT:  '0.5rem',    //  8px
                'md':     '0.75rem',   // 12px — inputs, badges
                'lg':     '1rem',      // 16px
                'xl':     '1.5rem',    // 24px — cards ("app-like")
                '2xl':    '2rem',      // 32px
                '3xl':    '2.5rem',    // 40px
                'full':   '9999px',    // pill — buttons, chips, progress bars
            },

            // ── FONT SIZE TOKENS ───────────────────────────────────
            // Mapped from DESIGN.md typography tokens
            fontSize: {
                'display-lg':  ['3rem',    { lineHeight: '3.5rem',  letterSpacing: '-0.02em', fontWeight: '800' }],
                'headline-lg': ['2rem',    { lineHeight: '2.5rem',  fontWeight: '700' }],
                'headline-md': ['1.5rem',  { lineHeight: '2rem',    fontWeight: '600' }],
                'stat-value':  ['1.75rem', { lineHeight: '2rem',    letterSpacing: '-0.01em', fontWeight: '700' }],
                'body-lg':     ['1.125rem',{ lineHeight: '1.75rem' }],
                'body-md':     ['1rem',    { lineHeight: '1.5rem'  }],
                'body-sm':     ['0.875rem',{ lineHeight: '1.25rem' }],
                'label-md':    ['0.875rem',{ lineHeight: '1.25rem', fontWeight: '500' }],
                'label-sm':    ['0.75rem', { lineHeight: '1rem',    fontWeight: '500' }],
            },

            // ── SPACING EXTRAS ─────────────────────────────────────
            spacing: {
                '4.5': '1.125rem',  // 18px
                '13':  '3.25rem',   // 52px
                '15':  '3.75rem',   // 60px
                '18':  '4.5rem',    // 72px
                '22':  '5.5rem',    // 88px
            },

            // ── SHADOWS ────────────────────────────────────────────
            // DESIGN.md Elevation: ambient shadows, NOT harsh drops
            boxShadow: {
                // Level 1 — cards, product rows (default card elevation)
                'card':       '0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05)',
                // Level 2 — modals, active/focused inputs
                'modal':      '0 10px 25px -3px rgb(0 0 0 / 0.08), 0 4px 6px -4px rgb(0 0 0 / 0.06)',
                // Amber glow — focus ring untuk primary buttons & inputs
                'amber-glow': '0 0 0 3px rgb(245 158 11 / 0.30)',
                // Indigo glow — focus untuk piutang/voice elements
                'piutang-glow': '0 0 0 3px rgb(99 102 241 / 0.30)',
            },

            // ── ANIMATIONS ─────────────────────────────────────────
            keyframes: {
                // Voice button pulse ring (Task 4.2, piutang-accent)
                'pulse-ring': {
                    '0%, 100%': { boxShadow: '0 0 0 0 rgb(99 102 241 / 0.5)' },
                    '50%':      { boxShadow: '0 0 0 8px rgb(99 102 241 / 0)' },
                },
                // Flash message slide-up
                'slide-up': {
                    '0%':   { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                // Spinner (loading states)
                'spin-slow': {
                    from: { transform: 'rotate(0deg)' },
                    to:   { transform: 'rotate(360deg)' },
                },
            },
            animation: {
                'pulse-ring': 'pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'slide-up':   'slide-up 0.25s ease-out',
                'spin-slow':  'spin-slow 2s linear infinite',
            },
        },
    },

    plugins: [
        forms({ strategy: 'class' }),
    ],
};
