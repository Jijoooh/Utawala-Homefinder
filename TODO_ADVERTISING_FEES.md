      erty Advertising and Transaction Fees Implementation

## New Requirements
- Charge property owners for displaying advertised properties
- Different fees: Images (lower cost, e.g., 50 Ksh) vs Videos (higher cost, e.g., 100 Ksh)
- Charge transaction fees when properties are rented or sold via M-Pesa API

## Plan
1. Update Property model with advertising fields
2. Create migration for new fields
3. Add payment methods for advertising fees
4. Add transaction fee charging when status changes
5. Update controllers and views
6. Update M-Pesa callback processing

## Implementation Steps
- [x] Update Property model with advertising_type, advertising_paid, transaction_fee_paid fields
- [x] Create migration for new property fields
- [x] Add advertising payment methods to PropertyController
- [x] Add transaction fee logic when property status changes
- [x] Update property creation/edit views for advertising options
- [x] Update M-Pesa callback to handle advertising and transaction fees
- [x] Add routes for advertising payments
- [x] Test the fee collection system
