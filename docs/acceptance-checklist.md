# ARMA Final Demo Acceptance Checklist

## Customer
- [ ] Register, login, password reset, email verification
- [ ] Search, category/brand/price filters and sorting
- [ ] Product detail, variant and stock display
- [ ] Favorites and saved addresses
- [ ] Cart quantity validation and coupon edge cases
- [ ] Checkout creates one parent order and one sub-order per seller
- [ ] Repeated checkout submission does not duplicate the order
- [ ] Customer can only view own orders
- [ ] Delivered item can be reviewed / return requested within 14 days

## Seller
- [ ] Seller application and admin approval
- [ ] Seller can only manage own products and sub-orders
- [ ] Product approval workflow
- [ ] Shipment carrier and tracking number can be saved
- [ ] Invalid status transitions are rejected
- [ ] Seller commission and payout totals reconcile

## Admin
- [ ] Product / seller / review approval
- [ ] Category, brand, coupon and banner management
- [ ] Revenue and order reports reconcile to paid orders
- [ ] CSV export

## Engineering
- [ ] 40+ Pest tests pass
- [ ] Pint and Larastan pass
- [ ] API docs and Postman collection
- [ ] GitHub Actions green
- [ ] Production `.env`, HTTPS, queue worker, schedule and storage configured
- [ ] Mobile viewport review and final demo rehearsal

> Mark each item only after it has been exercised in the target environment.
