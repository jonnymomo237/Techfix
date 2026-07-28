# 📝 Devis (Quote) System - Complete Workflow Documentation

## Overview

The Devis (Quote) system is a comprehensive workflow that ensures transparency and prevents disputes by requiring technicians to provide detailed quotes before starting work. Payment is made directly from client to technician only after work completion is confirmed by both parties.

---

## 🔄 Complete Workflow

### Step 1: Client Creates Booking Request
**Actor:** Client  
**Location:** `/client/book/{technician}/{service}`

1. Client selects a technician and service
2. Fills in booking details:
   - Scheduled date
   - Address
   - Description of work needed
3. Submits booking request
4. Booking status: `pending`

---

### Step 2: Technician Accepts Booking
**Actor:** Technician  
**Location:** `/technician/bookings`

1. Technician views pending bookings
2. Reviews booking details
3. Accepts the booking (status changes to `confirmed`)
4. Client receives notification

---

### Step 3: Technician Creates Devis (Quote)
**Actor:** Technician  
**Location:** `/technician/bookings/{booking}/devis/create`

**Required Information:**
- **Scope of Work**: Detailed description of work to be performed
- **Estimated Duration**: Time in hours (1-720 hours)
- **Cost Breakdown**:
  - Labor costs
  - Materials costs
  - Transport costs
  - Other costs
- **Special Conditions**: Terms, warranty, payment terms (optional)
- **Notes**: Additional information (optional)

**Process:**
```php
POST /technician/bookings/{booking}/devis
```

**Devis Status:** `pending`

---

### Step 4: Client Reviews Devis
**Actor:** Client  
**Location:** `/client/devis/{devis}`

**Client has 3 options:**

#### Option A: Accept Devis ✅
```php
POST /client/devis/{devis}/accept
```
- Devis status → `accepted`
- Booking status → `confirmed`
- Technician can now start work

#### Option B: Request Modification 🔄
```php
POST /client/devis/{devis}/modify
```
- Client provides feedback explaining desired changes
- Devis status → `modified`
- Technician receives notification to update devis
- Technician can modify devis (up to 3 times)

#### Option C: Reject Devis ❌
```php
POST /client/devis/{devis}/reject
```
- Client provides reason for rejection
- Devis status → `rejected`
- Booking may be cancelled or new devis requested

---

### Step 5: Technician Performs Work
**Actor:** Technician  
**Prerequisite:** Devis must be accepted

1. Technician proceeds with work as outlined in devis
2. Work is performed according to agreed scope
3. Scheduled date arrives and work begins

---

### Step 6: Technician Marks Work as Completed
**Actor:** Technician  
**Location:** `/technician/bookings/{booking}`

```php
POST /technician/bookings/{booking}/complete-work
```

**Actions:**
- `work_completed_by_tech` → `true`
- `work_completed_at` → current timestamp
- Booking status → `in_progress`
- Client receives notification to confirm

---

### Step 7: Client Confirms Work Completion
**Actor:** Client  
**Location:** `/client/bookings/{booking}`

```php
POST /client/bookings/{booking}/confirm-work
```

**Actions:**
- `work_confirmed_by_client` → `true`
- `work_confirmed_at` → current timestamp
- Booking status → `completed`
- Payment can now be processed

---

### Step 8: Client Makes Direct Payment
**Actor:** Client  
**Location:** `/client/bookings/{booking}/direct-payment`

**Payment Methods:**
- **Mobile Money** (Orange Money, MTN Mobile Money)
- **Cash** (upon completion)
- **Stripe** (card payment)

**Process:**
```php
POST /client/bookings/{booking}/direct-payment
```

**Payment Details:**
- Amount: Total from devis
- Commission: 0 XAF (subscription model - no commission)
- Technician receives: Full amount
- Transaction reference recorded

**Important:** Payment is made directly from client to technician. The platform does NOT hold funds.

---

### Step 9: Client Leaves Review (Optional)
**Actor:** Client  
**Location:** `/client/bookings/{booking}/review`

```php
POST /client/bookings/{booking}/review
```

**Review Details:**
- Rating: 1-5 stars
- Comment: Written feedback
- Helps build technician reputation

---

## 📊 Database Schema

### Devis Table
```sql
- id
- booking_id (FK → bookings)
- technician_id (FK → users)
- client_id (FK → users)
- scope_of_work (text)
- estimated_duration_hours (integer)
- cost_breakdown (json)
  {
    "labor": 50000,
    "materials": 30000,
    "transport": 5000,
    "other": 0
  }
- total_amount (decimal)
- special_conditions (text, nullable)
- notes (text, nullable)
- status (enum: pending, accepted, rejected, modified, cancelled)
- accepted_at (timestamp, nullable)
- rejected_at (timestamp, nullable)
- modification_count (integer, default: 0)
- client_feedback (text, nullable)
- timestamps
```

### Bookings Table (Additional Fields)
```sql
- devis_id (FK → devis, nullable)
- devis_accepted (boolean, default: false)
- work_completed_by_tech (boolean, default: false)
- work_confirmed_by_client (boolean, default: false)
- work_completed_at (timestamp, nullable)
- work_confirmed_at (timestamp, nullable)
```

---

## 🎯 Key Features

### 1. Transparency
- Detailed cost breakdown visible to client
- Clear scope of work defined upfront
- No hidden fees or surprises

### 2. Negotiation
- Client can request modifications
- Up to 3 modification rounds allowed
- Feedback system for clear communication

### 3. Work Verification
- Two-step confirmation process
- Technician marks work complete
- Client must confirm before payment

### 4. Direct Payment
- No platform commission (subscription model)
- Client pays technician directly
- Multiple payment methods supported

### 5. Dispute Prevention
- Written agreement before work starts
- Both parties confirm completion
- Review system for accountability

---

## 🔐 Security & Validation

### Authorization Checks
- Technicians can only create devis for their bookings
- Clients can only view/manage their own devis
- Work completion requires accepted devis
- Payment requires work confirmation

### Validation Rules
- Scope of work: minimum 10 characters
- Duration: 1-720 hours
- All cost fields: numeric, minimum 0
- Client feedback: 10-500 characters when required

---

## 📱 API Routes Summary

### Client Routes
```php
GET    /client/devis                          - List all devis
GET    /client/devis/{devis}                  - View devis details
POST   /client/devis/{devis}/accept           - Accept devis
POST   /client/devis/{devis}/reject           - Reject devis
POST   /client/devis/{devis}/modify           - Request modification
POST   /client/bookings/{booking}/confirm-work - Confirm work completion
GET    /client/bookings/{booking}/direct-payment - Payment page
POST   /client/bookings/{booking}/direct-payment - Record payment
```

### Technician Routes
```php
GET    /technician/devis                      - List all devis
GET    /technician/bookings/{booking}/devis/create - Create devis form
POST   /technician/bookings/{booking}/devis   - Store devis
GET    /technician/devis/{devis}              - View devis details
GET    /technician/devis/{devis}/edit         - Edit devis form
PUT    /technician/devis/{devis}              - Update devis
POST   /technician/bookings/{booking}/complete-work - Mark work complete
```

---

## 🎨 Status Flow Diagram

```
BOOKING CREATED (pending)
        ↓
TECHNICIAN ACCEPTS (confirmed)
        ↓
DEVIS CREATED (pending)
        ↓
    ┌───────────────────────┐
    │   CLIENT REVIEWS      │
    └───────────────────────┘
            ↓
    ┌───────┴───────┬───────────┐
    ↓               ↓           ↓
ACCEPTED        MODIFIED    REJECTED
    ↓               ↓           ↓
WORK STARTS    TECH UPDATES  CANCELLED
    ↓               ↓
TECH COMPLETES  RESUBMITTED
    ↓               ↓
CLIENT CONFIRMS ────┘
    ↓
PAYMENT MADE
    ↓
REVIEW LEFT
    ↓
COMPLETED ✅
```

---

## 💡 Best Practices

### For Technicians
1. **Be Detailed**: Provide comprehensive scope of work
2. **Be Accurate**: Estimate costs and time realistically
3. **Be Clear**: Explain special conditions and terms
4. **Respond Quickly**: Address modification requests promptly
5. **Communicate**: Keep client updated during work

### For Clients
1. **Review Carefully**: Read entire devis before accepting
2. **Ask Questions**: Request modifications if unclear
3. **Be Specific**: Provide detailed feedback for modifications
4. **Inspect Work**: Verify completion before confirming
5. **Pay Promptly**: Complete payment after confirmation

### For Admins
1. **Monitor Disputes**: Track rejected devis patterns
2. **Review Feedback**: Identify problematic technicians
3. **Support Users**: Help resolve devis-related issues
4. **Track Metrics**: Monitor acceptance rates and completion times

---

## 🚨 Common Scenarios

### Scenario 1: Client Wants Lower Price
1. Client requests modification with feedback
2. Technician reviews and adjusts cost breakdown
3. Technician resubmits devis
4. Client reviews updated devis

### Scenario 2: Work Scope Changes During Job
1. Technician discusses with client
2. Technician creates new devis for additional work
3. Client accepts new devis
4. Work continues with updated agreement

### Scenario 3: Client Disputes Work Quality
1. Client does NOT confirm work completion
2. Client contacts technician to discuss issues
3. Technician addresses concerns
4. Once resolved, client confirms completion

### Scenario 4: Payment Dispute
1. Both parties confirmed work completion
2. Payment record exists in system
3. Admin can review transaction details
4. Refund system available if needed

---

## 📈 Metrics to Track

### For Platform Health
- Devis acceptance rate
- Average time to accept devis
- Modification request frequency
- Work completion confirmation rate
- Payment completion rate
- Review submission rate

### For User Experience
- Average devis response time
- Client satisfaction scores
- Technician reliability scores
- Dispute resolution time

---

## 🔧 Technical Implementation Notes

### Model Methods
```php
// Booking Model
$booking->requiresDevis()           // Always true
$booking->hasAcceptedDevis()        // Check if devis accepted
$booking->isAwaitingDevisApproval() // Check if pending/modified
$booking->canStartWork()            // Check if can begin work

// Devis Model
$devis->isPending()                 // Status is pending
$devis->isAccepted()                // Status is accepted
$devis->isRejected()                // Status is rejected
$devis->canModify()                 // Can be modified (< 3 times)
$devis->getStatusBadgeClass()       // CSS class for status
$devis->formatCostBreakdown()       // Formatted cost array
```

### Notifications (To Implement)
- DevisCreated → Client
- DevisAccepted → Technician
- DevisRejected → Technician
- ModificationRequested → Technician
- WorkCompleted → Client
- WorkConfirmed → Technician
- PaymentReceived → Both parties

---

## 🎓 Training Materials

### For New Technicians
1. How to create effective devis
2. Pricing strategies and cost estimation
3. Handling modification requests
4. Work completion procedures

### For New Clients
1. Understanding devis components
2. How to request modifications
3. Work confirmation process
4. Payment methods and procedures

---

## 📞 Support

For issues or questions about the devis system:
1. Check this documentation first
2. Review booking and devis status
3. Contact platform support if needed
4. Use feedback system for improvements

---

## 🔄 Future Enhancements

1. **Auto-reminders**: Notify clients to review pending devis
2. **Templates**: Pre-built devis templates for common services
3. **Price Comparison**: Show average prices for similar services
4. **Escrow Option**: Optional payment holding for high-value jobs
5. **Video Calls**: Integrated video for work verification
6. **Digital Signatures**: Electronic signature on devis acceptance
7. **Progress Updates**: Milestone tracking during work
8. **Photo Documentation**: Before/after photos for work verification

---

**Last Updated:** June 4, 2026  
**Version:** 1.0  
**Status:** ✅ Fully Implemented
