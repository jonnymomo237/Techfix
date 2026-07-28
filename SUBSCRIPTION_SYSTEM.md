# Subscription-Based Payment System Implementation

## Overview

This document describes the complete implementation of a subscription-only payment model for the TechFix platform. Under this model:

- **Admin revenue** comes exclusively from technician subscription fees (monthly or yearly)
- **No per-booking commissions** - admin does not take a cut from individual job payments
- **Client-to-technician payments** are direct and independent of the platform
- **Technician visibility** is restricted to those with active, paid subscriptions
- **Admin role** is purely to manage subscriptions, verify technicians, and oversee the platform

---

## Subscription System Architecture

### 1. Database Schema

#### Subscriptions Table
```sql
- id (PK)
- technician_id (FK → users) - who owns this subscription
- plan_type: enum[monthly, yearly] - billing cycle
- amount: decimal(10,2) - subscription fee in XAF
- status: enum[pending, active, expired, cancelled, failed] - current state
- payment_method: enum[stripe, mobile_money, bank_transfer, manual] - how paid
- transaction_id: varchar - external payment reference (Stripe charge ID, etc.)
- starts_at: timestamp - when subscription became active
- ends_at: timestamp - when subscription expires
- paid_at: timestamp - when payment was processed
- notes: text - admin notes or payment details
- timestamps - created_at, updated_at
```

#### User Table Additions
- `has_active_subscription`: boolean (default: false) - cached active status
- `subscription_status`: enum[none, active, expired, cancelled, pending] - user's subscription state
- `last_subscription_date`: timestamp - when last subscription started

---

## Pricing

- **Monthly Plan**: 50,000 XAF per month
- **Yearly Plan**: 500,000 XAF per year (17% savings vs. monthly)

---

## User Workflows

### For Technicians

#### Workflow 1: Initial Subscription Purchase
1. Technician registers on platform
2. After email verification, redirected to subscription page
3. Views available plans (monthly/yearly)
4. Selects payment method (Stripe, mobile money, bank transfer)
5. Enters payment details and completes transaction
6. On success: Subscription becomes active (pending admin approval)
7. Profile becomes visible to clients for booking requests

#### Workflow 2: Subscription Renewal
1. Technician receives email 7 days before expiration
2. Visits technician dashboard → Subscription section
3. Renews subscription using same or different payment method
4. New subscription period starts immediately on payment success

#### Workflow 3: View Subscription Status
- Dashboard shows: active subscription end date, upcoming renewal, payment history
- Can extend subscription duration or change payment method

### For Clients

#### Workflow: Book Services
1. Client browses technicians (only subscribed technicians are visible)
2. Selects technician and service
3. Books appointment
4. Pays technician directly (outside platform):
   - Mobile money (Orange Money, MTN Mobile Money)
   - Cash upon service completion
   - Online payment via Stripe (optional)
5. Once service is completed and confirmed by both parties, payment is recorded

### For Admin

#### Workflow 1: Review & Approve Subscriptions
1. Navigate to Admin → Subscriptions → Pending
2. Review subscription details and payment reference
3. Verify payment was received through external channel
4. Click "Approve" to activate subscription
5. Technician becomes visible to clients

#### Workflow 2: Monitor Revenue
1. Dashboard shows:
   - Number of active subscriptions
   - Total subscription revenue
   - Monthly/yearly revenue tracking
2. View revenue statistics by month/year
3. Export subscription reports

#### Workflow 3: Manage Subscriptions
- Extend subscription for existing subscribers
- Cancel subscriptions for suspended technicians
- View subscription payment history
- Monitor upcoming renewals and expirations

---

## API Routes

### Admin Subscription Routes

```
GET    /admin/subscriptions                    - List all subscriptions
GET    /admin/subscriptions/pending            - View pending subscriptions
GET    /admin/subscriptions/active             - View active subscriptions
GET    /admin/subscriptions/expired            - View expired subscriptions
GET    /admin/subscriptions/{id}               - View subscription details
POST   /admin/subscriptions/{id}/approve       - Approve subscription
POST   /admin/subscriptions/{id}/reject        - Reject subscription
POST   /admin/subscriptions/{id}/extend        - Extend subscription duration
DELETE /admin/subscriptions/{id}               - Delete subscription
```

### Technician Subscription Routes

```
GET    /technician/subscription                - View subscription status
GET    /technician/subscription/plans          - Browse plans
POST   /technician/subscription/purchase       - Create subscription
GET    /technician/subscription/payment/{id}   - Payment form
POST   /technician/subscription/payment/{id}/process - Process payment
```

---

## Models & Relationships

### Subscription Model
```php
public function technician()          // belongs to User
public function scopeActive()          // where status = 'active' AND ends_at > now
public function scopePending()         // where status = 'pending'
public function scopeExpired()         // where status = 'expired' OR ends_at <= now

public function isActive()             // boolean check if subscription is active
public function isExpired()            // boolean check if subscription is expired
public function daysRemaining()        // days until expiration
public function getPlanDuration()      // 30 for monthly, 365 for yearly
public function getStatusBadgeClass()  // CSS class for status badge
public function getStatusLabel()       // Human-readable status
```

### User Model Additions
```php
public function subscriptions()        // has many Subscriptions
public function getActiveSubscription()    // get current active subscription
public function hasActiveSubscription()    // boolean if has active subscription
```

---

## Key Implementation Details

### 1. Technician Visibility Filter

Only technicians with active, paid subscriptions appear in client searches:

```php
// HomeController::technicianQuery()
User::where('role', 'technician')
    ->where('is_verified', true)
    ->where('is_suspended', false)
    ->where('is_blocked', false)
    ->whereHas('subscriptions', fn($q) => 
        $q->where('status', 'active')
          ->where('ends_at', '>', now())
    )
    // ... other filters
```

**Result**: Technicians without active subscriptions are completely hidden from the platform, no bookings can be made.

### 2. Payment Processing

#### Stripe Payment Flow
1. Technician selects plan and enters Stripe token
2. `processSubscriptionPayment()` charges the card via Stripe API
3. On success:
   - Subscription status → `active`
   - Start/end dates calculated based on plan type
   - Transaction ID stored (Stripe charge ID)
   - Technician's `has_active_subscription` → `true`
4. Technician immediately visible to clients

#### Mobile Money / Bank Transfer
1. Technician selects plan and payment method
2. Admin provides payment instructions page with:
   - Account details
   - Reference number
   - Amount to pay
   - Confirmation note
3. Technician sends payment outside platform
4. Admin manually verifies and approves in subscription dashboard
5. `approveSubscription()` activates subscription

### 3. Subscription Lifecycle

```
PENDING → (payment succeeds) → ACTIVE → (auto-expiration) → EXPIRED
          ↓ (payment fails)     ↓ (admin rejects)
         FAILED              CANCELLED
```

### 4. Admin Dashboard Revenue Tracking

Dashboard displays:
- **Active Subscriptions**: Count of currently active subscriptions
- **Subscription Revenue**: Sum of amounts from active subscriptions
- **Monthly/Yearly Trends**: Subscription revenue broken down by time period

```php
$stats = [
    'active_subscriptions' => Subscription::active()->count(),
    'subscription_revenue' => Subscription::where('status', 'active')->sum('amount'),
];
```

---

## Database Migrations

### Migration 1: Create Subscriptions Table
- File: `2026_06_02_182501_create_subscriptions_table.php`
- Creates `subscriptions` table with all fields and indexes

### Migration 2: Add Subscription Fields to Users
- File: `2026_06_02_182636_add_subscription_fields_to_users_table.php`
- Adds `has_active_subscription`, `subscription_status`, `last_subscription_date` to users table

Run migrations:
```bash
php artisan migrate
```

---

## Views to Create

The system expects the following Blade templates (create as needed):

### Admin Views
- `resources/views/admin/subscriptions/index.blade.php` - List all subscriptions
- `resources/views/admin/subscriptions/pending.blade.php` - Pending subscriptions
- `resources/views/admin/subscriptions/active.blade.php` - Active subscriptions
- `resources/views/admin/subscriptions/expired.blade.php` - Expired subscriptions
- `resources/views/admin/subscriptions/view.blade.php` - Subscription details with actions

### Technician Views
- `resources/views/technician/subscription/status.blade.php` - Current subscription status
- `resources/views/technician/subscription/plans.blade.php` - Available plans
- `resources/views/technician/subscription/payment.blade.php` - Payment form (Stripe)
- `resources/views/technician/subscription/payment-instructions.blade.php` - Mobile money/bank instructions

---

## Configuration

### Stripe Setup

Ensure your `.env` file has Stripe keys:
```
STRIPE_PUBLIC_KEY=pk_test_...
STRIPE_SECRET_KEY=sk_test_...
```

### Email Notifications (Optional)

Consider adding email notifications:
- Subscription renewal reminder (7 days before expiration)
- Subscription activated confirmation
- Subscription expired notification
- Payment failure notice

---

## Testing

### Test Subscription Creation
```php
$sub = Subscription::create([
    'technician_id' => 2,
    'plan_type' => 'monthly',
    'amount' => 50000,
    'status' => 'pending',
    'payment_method' => 'stripe',
]);
```

### Test Visibility Filter
```php
// Only subscribed technicians visible
$technicians = User::where('role', 'technician')
    ->whereHas('subscriptions', fn($q) => 
        $q->where('status', 'active')->where('ends_at', '>', now())
    )->get();
```

### Test Admin Approval
```php
// Approve subscription and activate
$subscription->approve([
    'notes' => 'Payment verified via Stripe',
]);
// Result: status = 'active', technician visible to clients
```

---

## Future Enhancements

1. **Automatic Renewal**: Set up background jobs to auto-charge subscription renewals
2. **Tiered Plans**: Add more plan tiers (basic, professional, premium)
3. **Discounts**: Admin ability to apply discount codes for subscriptions
4. **Suspension**: Auto-suspend profile if subscription expires without renewal
5. **Invoice Generation**: Generate and email invoices to technicians
6. **Usage Analytics**: Track subscription adoption rates, churn, revenue trends
7. **Mobile Money Integration**: Direct API integration with Orange Money, MTN
8. **Referral Bonuses**: Incentivize technicians to refer other technicians

---

## Support

For issues or questions about the subscription system:
1. Check subscription status at `/technician/subscription`
2. Review admin dashboard at `/admin/dashboard`
3. Check subscription revenue at `/admin/statistics/revenue`
4. Review subscription payments at `/admin/subscriptions`
