---
title: Payment methods for freelancers — Stripe, Wise, PayPal, and the rest
description: An honest comparison of the tools freelancers actually use to get paid, their real costs, and how to combine them for local and international clients.
date: 2026-04-15
author: The LeapInvoice team
---

Getting paid is where invoice tooling meets money movement, and this is the layer most
freelancers over- or under-engineer. Some run every payment through PayPal and quietly
lose 4% forever. Others build a five-provider stack because they read a blog post. Here's
what actually works.

## The tools, briefly

### Stripe

Card and local-payment processing. You send a hosted payment link or embed a checkout;
the client pays by card, Apple/Google Pay, or a supported local method (SEPA Direct
Debit, iDEAL, Bancontact, etc.); Stripe deposits to your bank account.

- **Cost:** ~1.5% + €0.25 for EEA cards; 2.9% + $0.30 for US cards; 3.25% for
  international/premium cards.
- **Payout speed:** 2–7 days depending on country.
- **Best for:** small-to-medium invoices where the friction of paying by card is worth
  the premium. Excellent for B2C, product sales, and clients who want to expense on a
  corporate card.

### Wise (Business)

Multi-currency accounts with local details in EUR, USD, GBP, AUD, CAD, and many more.
Clients wire you locally in their currency; you receive locally in yours or convert at
mid-market rates when you want.

- **Cost:** near-mid-market FX conversion (0.4–0.6% typical). Free to receive in most
  supported currencies via local details.
- **Payout speed:** near-instant for SEPA Instant and internal Wise transfers; 1–2 days
  for local receiving methods.
- **Best for:** international B2B invoices where clients can bank-transfer in their
  local currency. Cheapest way to run cross-border money.

### PayPal

The default fallback. Everyone has an account; everyone uses it grudgingly.

- **Cost:** 3.4–4.4% + fixed fee for cross-border invoices, plus FX spread on conversion
  (~3% above mid-market).
- **Payout speed:** instant to PayPal balance, 1–3 days to bank.
- **Best for:** small international invoices when the client insists, or B2C markets
  where PayPal is the trust-signal. Terrible for large B2B invoices — the fee stack eats
  real money.

### Bank transfer (SEPA / SWIFT / ACH)

Direct account-to-account.

- **Cost:** SEPA transfers within the EU are free or near-free. SWIFT wires cost €10–€40
  per transfer, sometimes with correspondent bank fees deducted mid-transit. ACH in the
  US is cheap but slow.
- **Payout speed:** SEPA Instant is seconds; standard SEPA is same or next day; SWIFT is
  1–5 days.
- **Best for:** the default for larger B2B invoices in-region. Pair with a payment link
  as an alternative, not a replacement.

### Payoneer

Similar to Wise, historically popular with marketplaces and Asian clients.

- **Cost:** competitive for USD/EUR receiving; conversion fees higher than Wise.
- **Best for:** clients or platforms that specifically prefer Payoneer (Upwork, some
  Asian corporates).

### Revolut Business

Multi-currency + card acquiring in one product. Good UX, mixed reviews on customer support
for edge cases.

- **Cost:** mid-market on the paid plans; free plan has FX limits.
- **Best for:** small operators who want banking + FX + team cards in one place.

### Local payment methods

Every country has one or two locally dominant methods:

- **iDEAL** (Netherlands)
- **Bancontact** (Belgium)
- **BLIK** (Poland)
- **MB WAY** (Portugal)
- **Swish** (Sweden)
- **SEPA Direct Debit** (EU-wide for recurring)
- **Pix** (Brazil)
- **UPI** (India)

Stripe supports most of these. If you have real volume from a specific market, wiring up
its native method converts noticeably better than pushing everyone to cards.

## Choosing by scenario

**Solo freelancer with a mix of local EU B2B and occasional international clients**

Wise Business + a Stripe payment link on every invoice. SEPA for local, cards for anything
international where the client can't easily do a wire. Skip PayPal unless a client
insists.

**Consultant with big invoices to enterprise clients**

Bank transfer only. Big-invoice card fees are ruinous — 2% of a €25,000 invoice is €500
you didn't have to give up. Provide clean IBAN/SWIFT and BIC on the invoice, use a
short reference, and follow the late-payment cadence.

**Digital product / B2C**

Stripe as the front door; add PayPal, Apple Pay, Google Pay, and 1–2 dominant local
methods per market you sell to. Track conversion by method — you might be surprised where
the money comes from.

**Cross-border, high-frequency small payments**

Wise for anything they can wire, Stripe for anything they need to card. If you're on a
platform that natively supports Payoneer or a specific local rail, use it there.

## The real cost of picking wrong

A €5,000 invoice paid by:

- **SEPA transfer** — costs you €0. You receive €5,000.
- **Wise local receive + convert** — costs you ~€25. You receive €4,975.
- **Stripe card (EU)** — costs you ~€75. You receive €4,925.
- **PayPal cross-border** — costs you ~€220. You receive €4,780.

Same money, same client, different rails. Multiply by your annual invoice count and the
choice of default rail is worth thousands per year.

## The features that quietly matter

- **Reconciliation.** Payments should carry the invoice number as a reference so you can
  match them to invoices automatically. Stripe, Wise, and modern banks all support
  metadata; PayPal is notoriously bad at this.
- **Multi-currency accounting.** Whatever you use should export cleanly into your
  bookkeeping software with correct currency and rate at receipt.
- **Fee transparency.** Fees deducted mid-transit by correspondent banks are unpredictable
  and you should invoice with terms that put those on the payer ("all transfer costs
  borne by the payer, including intermediary bank fees" — clause OUR in SWIFT terms).
- **Dispute handling.** Chargebacks on card payments happen; ACH pulls can be reversed.
  Understand the return window before you rely on the money.

## The stack most freelancers should have

- One local business bank account
- Wise Business for multi-currency receive/hold/convert
- Stripe for card payment links on invoices
- (Optional) PayPal as a fallback for clients who insist

Three or four tools, well-integrated with your invoicing software, cover almost every
scenario. Anything more is complexity you don't need — anything less and you're leaving
money or clients on the table.
