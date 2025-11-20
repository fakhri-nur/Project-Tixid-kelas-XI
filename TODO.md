# TODO: Update PromoController to Enable Search Like MovieController

## Steps to Complete

- [x] Update PromoController's view (resources/views/staff/promo/index.blade.php):
  - Replace static table with DataTables-enabled table.
  - Set `searchable: true` and `orderable: true` for 'promo_code', 'formatted_discount', 'type', and 'status' columns.

- [x] Ensure `datatables()` method in PromoController works properly.

- [x] Test the search functionality in the promos index page after changes.

- [x] Verify DataTables loads and searches work properly.
