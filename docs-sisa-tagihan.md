# Walkthrough: Sisa Tagihan (Payable Ledger)

## Changes Made
1. **Livewire Component (`SisaTagihanIndex`)**:
   - Created a backend Livewire component that automatically calculates debt per product by grouping `daily_transactions` globally for the user.
   - Implemented the `bayarSetoran($productId)` method. When a payment is made, it securely wraps the insertion inside a Database Transaction. It creates or updates a `DailyTransaction` record for *today* with the paid amount, and subsequently updates today's `DailySettlement` global snapshot to properly represent the overall debt reduction.

2. **Livewire View (`sisa-tagihan-index.blade.php`)**:
   - Built a sleek, responsive data table focusing exclusively on products with remaining debt.
   - Designed using the "Tenong Modern Heritage" visual tokens, including `bg-surface-card`, `font-mono` for all numerical data, and highly visible action buttons.
   - Embedded a direct input field with debounced reactivity and a loading spinner for seamless UX.

3. **Routing and Navigation**:
   - Added the new route `Route::get('/sisa-tagihan')` in `routes/web.php`.
   - Updated `navigation.blade.php` to include the "Sisa Tagihan" menu item seamlessly integrated into both Desktop and Mobile navigation drawers.

## Validation Results
- **Debt Calculation**: Debt is mathematically formulated dynamically as `max(0, expected_amount - actual_amount)` based on total historic transaction records.
- **Independence of Setoran Harian**: Pure payments recorded today using this interface will naturally update the exact product balance. As agreed, if the product wasn't sold today (laku = 0), the "Setoran Harian" form for today ignores it, keeping daily operational data pristine.
- **Database Consistency**: Payments successfully create a normalized `Y-m-d 00:00:00` date timestamp, allowing `updateOrCreate` to perfectly integrate with the previous SQLite patch.

> [!TIP]
> Try filling in an amount and clicking **Bayar**. You will immediately see the overall `Total` indicator at the top right, as well as the per-product `Sisa Harus Dibayar`, instantly decrease!
