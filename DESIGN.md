---
name: Tenong Modern Heritage
colors:
  surface: '#fff8f5'
  surface-dim: '#e2d8d2'
  surface-bright: '#fff8f5'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#fcf2eb'
  surface-container: '#f6ece6'
  surface-container-high: '#f0e6e0'
  surface-container-highest: '#eae1da'
  on-surface: '#1f1b17'
  on-surface-variant: '#534434'
  inverse-surface: '#342f2b'
  inverse-on-surface: '#f9efe8'
  outline: '#867461'
  outline-variant: '#d8c3ad'
  surface-tint: '#855300'
  primary: '#855300'
  on-primary: '#ffffff'
  primary-container: '#f59e0b'
  on-primary-container: '#613b00'
  inverse-primary: '#ffb95f'
  secondary: '#565e74'
  on-secondary: '#ffffff'
  secondary-container: '#dae2fd'
  on-secondary-container: '#5c647a'
  tertiary: '#006c49'
  on-tertiary: '#ffffff'
  tertiary-container: '#30c88f'
  on-tertiary-container: '#004e34'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffddb8'
  primary-fixed-dim: '#ffb95f'
  on-primary-fixed: '#2a1700'
  on-primary-fixed-variant: '#653e00'
  secondary-fixed: '#dae2fd'
  secondary-fixed-dim: '#bec6e0'
  on-secondary-fixed: '#131b2e'
  on-secondary-fixed-variant: '#3f465c'
  tertiary-fixed: '#6ffbbe'
  tertiary-fixed-dim: '#4edea3'
  on-tertiary-fixed: '#002113'
  on-tertiary-fixed-variant: '#005236'
  background: '#fff8f5'
  on-background: '#1f1b17'
  surface-variant: '#eae1da'
  background-warm: '#FAFAF9'
  surface-card: '#FFFFFF'
  status-critical: '#EF4444'
  status-warning: '#F59E0B'
  status-success: '#10B981'
  piutang-accent: '#6366F1'
typography:
  display-lg:
    fontFamily: Hanken Grotesk
    fontSize: 48px
    fontWeight: '800'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Hanken Grotesk
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
  headline-lg-mobile:
    fontFamily: Hanken Grotesk
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
  headline-md:
    fontFamily: Hanken Grotesk
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Hanken Grotesk
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Hanken Grotesk
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Hanken Grotesk
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: JetBrains Mono
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
  label-sm:
    fontFamily: JetBrains Mono
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
  stat-value:
    fontFamily: Hanken Grotesk
    fontSize: 28px
    fontWeight: '700'
    lineHeight: 32px
    letterSpacing: -0.01em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base-unit: 4px
  container-margin: 1.5rem
  gutter: 1rem
  card-padding: 1.25rem
  input-height: 3.5rem
  touch-target: 44px
---

## Brand & Style

The design system is built on a **Corporate / Modern** foundation with a significant infusion of **Warm Minimalism**. It aims to professionalize the traditional *titip jual* (consignment) ecosystem without creating technical intimidation for UMKM (SME) users. The interface must feel like a reliable digital ledger: organized, precise, and supportive.

### Design Principles
- **Clarity over Decoration:** Every UI element serves a functional purpose, prioritizing data legibility and rapid input.
- **Trust through Transparency:** Financial data and "Buku Besar Piutang" are presented with distinct, unchanging structures to reinforce integrity.
- **Supportive Guidance:** Use of soft colors and rounded shapes to make the transition from paper-based recording to digital feel welcoming.
- **Efficiency-First:** High-contrast actions and optimized mobile touch targets to support traders who are often multi-tasking physically.

The style avoids harsh shadows or aggressive tech-heavy aesthetics, opting instead for soft depth, ample whitespace, and a "warm-paper" background feel.

## Colors

The palette is anchored by a warm, sun-drenched **Amber (#F59E0B)** that represents the energy of traditional markets and the warmth of community partnerships.

- **Primary (Amber):** Used for primary actions, branding, and highlighting active states.
- **Secondary (Slate):** Used for deep-contrast text and sidebar backgrounds to provide a professional, grounded feel.
- **Tertiary (Emerald):** Specifically reserved for "Laku" (sold) indicators and successful reconciliation.
- **Neutral (Stone):** Used for secondary text and borders, chosen for its warmer undertone compared to standard grays, complementing the background.

**Background Strategy:** The system uses `#FAFAF9` (Off-white/Warm Cream) as the base canvas to reduce eye strain during long periods of data entry. Pure White (`#FFFFFF`) is reserved strictly for interactive cards and input surfaces to create clear "elevation" through color alone.

## Typography

The choice of **Hanken Grotesk** provides a sharp, contemporary look that remains highly legible at small sizes on mobile devices. Its geometric yet friendly curves bridge the gap between "technical tool" and "UMKM partner."

For technical data—specifically quantities (pcs), currency amounts (Rp), and the "Immutable Piutang Ledger"—the system utilizes **JetBrains Mono**. This monospaced font ensures that digits align perfectly in tables and lists, making it easier for users to scan and compare numerical values rapidly.

**Hierarchy Rules:**
- **Numerical Data:** Always use `label-md` or `stat-value` to ensure 0s and 8s are easily distinguishable.
- **Primary Headers:** Use `headline-lg` for dashboard overviews to provide clear orientation.
- **Forms:** Use `body-md` for labels and `body-lg` for actual input text to prioritize visibility during fast-paced "batch input" sessions.

## Layout & Spacing

This design system employs a **Fluid Grid** model with a focus on mobile-first utility, as many traders will use tablets or smartphones at their points of sale.

### Layout Philosophy
- **Comfortable Denseness:** Elements are packed efficiently but never touch, separated by a 4px-base rhythm.
- **Mobile Grid:** A 4-column layout for mobile (max-width 640px) with 24px side margins.
- **Desktop Grid:** A 12-column layout with a fixed sidebar (280px) and a fluid content area.
- **Batch-Input Focus:** Spacing in transaction lists is slightly tighter (vertical 8px) to minimize scrolling while maintaining clear touch targets for quantity adjustments.

### Breakpoints
- **Mobile:** < 640px. Single column, bottom-sheet menus for filters.
- **Tablet:** 640px - 1024px. 2-column card layouts, persistent top navigation.
- **Desktop:** > 1024px. Multi-column dashboards with persistent sidebar.

## Elevation & Depth

To maintain a clean and professional look, the design system uses **Tonal Layers** combined with **Ambient Shadows**.

- **Level 0 (Base):** The `#FAFAF9` background. This is the lowest level and never contains interactive elements directly unless they are simple text links.
- **Level 1 (Cards):** Pure `#FFFFFF` surfaces with a very soft, diffused shadow (`box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05)`). These are used for product items, transaction forms, and data summaries.
- **Level 2 (Modals/Active Inputs):** These use a more pronounced shadow to indicate focus and priority. 
- **The "Traffic Light" Logic:** Elevation is secondary to color for status. "Evaluation" products or "Critical Low Stock" items may use a low-opacity tinted background (e.g., 5% Amber) rather than a higher shadow to show importance without breaking the layout flow.

## Shapes

The shape language is defined by **Rounded (12px / rounded-xl)** corners for structural elements and **Pill-shaped (rounded-full)** for interactive and status elements.

- **Structural (12px):** Applied to cards, input fields, and modal containers. This creates a modern, "app-like" feel that distinguishes the digital system from sharp-edged paper ledgers.
- **Interactive (Full):** Applied to buttons, badges (like "Masa Evaluasi"), and chips. The extreme roundness makes buttons feel "squishy" and tappable, inviting interaction.
- **Progress Bars:** All tracking bars (e.g., Laku vs Sisa ratios) must use `rounded-full` to emphasize a fluid, modern aesthetic.

## Components

### Buttons
- **Primary:** `rounded-full`, Amber background, White text. High-contrast and bold.
- **Secondary:** `rounded-full`, Stone-100 background, Slate-900 text. Used for "Cancel" or "Draft" actions.
- **Voice Trigger:** A specialized circular button with a pulse animation when active, utilizing the `piutang-accent` (Indigo) to distinguish it from standard inputs.

### Transaction Input (Batch)
- **Structure:** Horizontal rows on desktop, vertical cards on mobile.
- **The "Sisa" Field:** Styled with a light gray background and `pointer-events: none` to visually indicate it is a calculated, read-only value.
- **Quantity Adjusters:** Large +/- buttons flanking the input to facilitate quick adjustments without bringing up the virtual keyboard.

### Traffic Light Badges
- **Green (Success):** High sell-through ratio.
- **Amber (Warning):** High remaining stock (BS).
- **Red (Critical):** No sales or critical reconciliation error.
- All badges use `label-sm` with 10% opacity backgrounds and 100% opacity text of the same hue.

### Cards
- Standard cards use `rounded-xl` and a 1px border of `Stone-200` to define edges against the warm background, even before the soft shadow is applied.

### Data Tables
- Use `jetbrainsMono` for all numeric cells.
- Header rows use a subtle `Stone-50` background to separate them from the data rows.
- Row hover states use a 2% Amber tint to guide the eye across the horizontal axis.