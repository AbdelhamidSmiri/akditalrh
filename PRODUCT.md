# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Directeur de projet / Agent** (heaviest mobile user). Requests flight tickets and hotel stays for staff and tracks them. On the phone, creating a request and checking its status happen about equally often.
- **Agence** (the travel agency). Works through the queue of flight requests: opens a request, issues the ticket (uploads it, marks it *émis*) or cancels it. Mostly desktop.
- **Admin** (moyens généraux team, TOTP MFA required). Sees everything: all flight and hotel requests, the vehicle fleet (vehicles, collaborator requests, contract calendar, fuel cards, Tag Jawaz, price referentials), company apartments (availability, assignments, history) and settings (users, roles, sites, cities, hotels). Mostly desktop, with dense data.
- **Hotels** (outside party). Accept or refuse a booking from an emailed link, which opens a bare page.

## Product Purpose

MGR ("moyens généraux") is Akdital's internal tool for staff travel and logistics across the group's clinics. Success means a request goes from creation to issued ticket or confirmed hotel without phone calls or spreadsheets, and every role always knows the current state of each request.

## Operating Context

- Internal, authenticated, French-only UI. Akdital is a Moroccan private hospital group with sites in many cities.
- Directeurs use it on their phones between sites. The Agence and Admin use desktop browsers during office hours.
- Request lifecycle:
  - Flights: *En cours* → *Validé / émis* (the Agence uploads the ticket) or *Annulé*.
  - Hotels: *En cours* → *acceptée* / *refusée* (the hotel decides from the email link).
- Stored status strings are inconsistent (`Validé`, `acceptée`, damaged values like `Valid??`). `StatusHelper` normalizes them.

## Capabilities and Constraints

- CakePHP 2.x on PHP 8, MySQL, `.ctp` views. Shared hosting (o2switch/cPanel): no Node runtime on the server. Assets are built locally and the compiled output is committed.
- Do not change business logic, auth, MFA, ACL, sessions, the DB schema, CSRF (Security component) or redirects, except the approved change: Directeur / Agent now land on the Dashboard after login.
- Menus and actions are role-aware. Use the existing role checks (`AuthComponent::user('Role.role')`, `isAdmin()`, `isAgence()`), and never show an entry the role cannot access.
- No CDN in production. Bundle every library locally, keep page weight low, and keep the CSP strict.
- The PWA service worker caches static assets only, never authenticated pages or data.

## Brand Commitments

- Akdital logo: a ring with three water drops, plus the wordmark "AKDITAL" and the tagline "Des soins et des liens".
- Brand colours from the logo: navy `#1E2C5A` (wordmark), blue `#3780CB` (tagline), drop gradient `#4FB5EA` → `#2056A8`.
- Logo files: `app/webroot/img/svg/logo.svg` (white, for the sidebar) and the full-colour logo supplied by the user.
- Craft bar named by the user (sets the level, not the look): Linear (clarity), Revolut/Wise (mobile cards, bottom sheets), Booking/Airbnb (trip and hotel cards), Stripe Dashboard (KPIs and tables).

## Evidence on Hand

- Real data in the local DB: users, flight and hotel requests, hotels, vehicles, apartments. Test accounts exist for Admin, Agence and Directeur.
- No user research or usage metrics. Do not invent any.

## Product Principles

1. Two real experiences: dense and keyboard-friendly on desktop, native-feeling on the phone (tab bar, cards, sheets), with one source of truth for data and permissions.
2. Status is the product: every request shows its state the same way on every screen.
3. Never break a working flow. The redesign changes presentation only.
4. Lightweight and self-hosted: fast on shared hosting and on hospital wifi.

## Accessibility & Inclusion

WCAG AA contrast, touch targets of at least 44px, visible focus, real labels, pinch-zoom allowed, `prefers-reduced-motion` respected.
