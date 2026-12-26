# EV Charger Near Me: project plan

Rebuild from zero. Written 26 December 2026.

> **Current step:** the "chargers near me" site for Lahore, with a private call list for the team. It comes before the EV list, compare, calculator and dealer pages. Those follow once the Lahore calls show who wants the trial.

## 1. What we are building

A website that helps people in Pakistan **find a working EV charger, choose an EV, and reach a real dealer or installer**.

- **Free for drivers and buyers.** They bring the traffic.
- **Paid by dealers and installers.** They pay for customer inquiries.
- **Our difference:** every charger shows the date we last checked it. Other charger maps already exist (ChargePK, EVraah), so a map alone is not enough.

### Rules for the whole project

1. No made-up data on the live site. An empty city is better than a false charger.
2. Every charger, dealer and price shows a "last checked" date.
3. We do not collect CNIC numbers.
4. We do not start a phase until the one before it passes its finish test.

## 2. What we keep from the old site

| Item | Decision |
|---|---|
| Domain `evchargernearme.pk` | Keep. Use one brand name everywhere, not "EV PricePK" as well. |
| 110 chargers, 76 dealers | Discard. They are placeholders. |
| 32 vehicles | Use as a checklist only. Recheck every price and spec with the brand; remove the test entries. |
| Savings calculator | Rebuild with correct fuel figures. The old one assumes a petrol bike does about 25 km per litre. |
| Route planner | Leave out of version 1. The old one plans legs longer than the car's range. |
| Subsidy form | Replace with an information page linking to the official scheme. |

**Do now:** hide the chargers, dealers and route planner on the old site while we rebuild.

## 3. Version 1

### Included

| Page | What it does |
|---|---|
| Charger map | Near me, city search, filters for plug, power and open now |
| Charger page | Address, plugs, power, price, hours, last checked, directions, "Report a problem" |
| City pages | One page per city that has at least one checked charger |
| EV list and detail | Bikes, rickshaws and cars, with price and date checked |
| Compare | Two or three EVs side by side |
| Savings calculator | Petrol against electric, with assumptions shown and editable |
| Dealer list | Real dealers by city and brand |
| Inquiry form | Name, phone, city, what they need, and consent to be contacted |
| Admin panel | Manage all data, inquiries, driver reports and checks due |

English first, with the structure ready for Urdu.

### Not included yet

Route planner, mobile app, user accounts, online payments, used EV marketplace, live charger status, charger booking.

## 4. Phases

### Phase 0: Decide and test demand

- Settle the decisions in section 9.
- Talk to 10 dealers and 5 home charger installers. Ask how they find customers, what an inquiry is worth, and whether they would join a trial.

**Finish test:** at least 3 businesses agree to a trial. If none do, change the paid offer before building it.

### Phase 1: Real data

- Work through `ev-data-verification.xlsx`, starting with the 166 chargers whose registration is current.
- Collect dealers from official brand websites, then call each one.
- Check prices and specs for each EV with the brand or an authorised dealer.
- Ask NEECA whether its list may be reused, and credit it as the source. Do not copy data from other charger maps.

**Effort:** 305 chargers at about 10 minutes each is about 50 hours of calls. That is about 25 hours each for two people.

**Finish test:** 50 chargers confirmed working, 20 real dealers, and every listed EV price checked.

### Phase 2: Build version 1

Runs alongside Phase 1. Build in this order, so there is something to show early:

1. Design direction and key screens (home, charger map, charger page, EV page), approved by the owner; then project setup, database, admin login
2. Admin screens and spreadsheet import (chargers marked "Working" only)
3. Charger map, charger pages, city pages
4. EV list, detail and compare
5. Calculator
6. Dealers, inquiry form, email alert to our team
7. Search basics: unique titles and descriptions, real sitemap, structured data
8. Testing on phones and slow connections

**Finish test:** all pages work on a phone, a test inquiry reaches the admin and our inbox, automated tests pass, and no unchecked record can appear publicly.

### Phase 3: Launch

- Replace the old site and redirect old page addresses.
- Set up Google Search Console and visitor statistics.
- Publish city pages and 5 useful guides (home charging cost, plug types, charging on the M-2, and similar).
- Share in EV owner groups and ask drivers to report wrong information.

**Finish test:** Google is indexing the pages, and real inquiries are arriving.

### Phase 4: Earn money

- Pass inquiries free to trial dealers and installers for one month. Record what happened to each.
- Start charging those who got value from it.
- Add featured listings, clearly marked as sponsored.

**Finish test:** 5 paying businesses.

### Phase 5: Grow

Choose by what the first four phases show, one at a time:

| Option | Build it when |
|---|---|
| Safe route planner | Motorway chargers are checked and kept up to date |
| Used EV marketplace | Dealers or visitors ask to list vehicles |
| Mobile app | Many visitors come back every week |
| Finance and insurance referrals | A bank or insurer agrees terms |
| Software for charger owners | 3 or more owners agree to pay for a pilot |

The route planner must never suggest a leg longer than 80% of the car's range. If there is no safe route, it must say so.

## 5. Income

These prices are starting guesses to test in Phase 0, not market figures.

| Source | Test price | Example | Per month |
|---|---|---|---|
| Dealer plan | PKR 15,000 a month | 10 dealers | PKR 150,000 |
| Installer inquiries | PKR 3,000 each | 20 inquiries | PKR 60,000 |
| Featured listing | PKR 10,000 a month | 3 listings | PKR 30,000 |
| **Example total** | | | **PKR 240,000** |

This is income before salaries, hosting, marketing and tax.

## 6. Technology

| Part | Choice | Why |
|---|---|---|
| Backend and pages | Laravel, pages built on the server | The old site already uses Laravel; Google can read the pages directly |
| Interactive parts | Small JavaScript pieces for map, compare and calculator | One error cannot blank a whole page, as happened on the old dealers page |
| Admin | Our own call list screens; add Filament if we need more | Quick to use on a phone while calling |
| Database | SQLite to start, MySQL when the team grows | No setup on normal hosting |
| Map | Leaflet with a commercial map tile provider | Low cost, provider can be changed later |
| Protection | Daily backups, error alerts, form spam limits, staff-only admin | Inquiries contain personal details |

### Main data

- **Charger:** name, operator, address, city, coordinates, hours, price, NEECA number, status, last checked, checked by
- **Connector:** charger, plug type, power, quantity
- **Check:** charger, date, person, result, notes
- **Report:** charger, problem, date, resolved or not
- **Vehicle:** brand, model, type, price, battery, range, plug type, price checked date, source
- **Dealer or installer:** name, city, address, phone, brands, plan, last checked
- **Inquiry:** contact, city, need, consent, sent to, result

A charger is public only if its status is Working its exact location is saved, and it was checked in the last 90 days. The site now hides it at 90 days. A "needs recheck" reminder at 60 days comes later.

## 7. Who does what

One person can hold more than one role.

| Role | Work |
|---|---|
| Project owner | Decisions, priorities, approving each finish test |
| Designer (Claude) | Look and feel, page layouts, phone design, logo direction, accessibility |
| Developer (Claude) | Build, tests, spreadsheet import, fixes, deployment setup and instructions |
| Hosting owner (your team) | Hosting account, domain, passwords, approving each release |
| Data checker (2 during Phase 1) | Calls, spreadsheet, monthly rechecks |
| Sales | Dealer and installer trials, then paid plans |
| Content | Guides, city pages, social posts |

## 8. Risks

| Risk | What we do |
|---|---|
| A driver relies on a wrong charger | Show the last checked date, easy reporting, automatic hiding |
| Data goes out of date | Monthly recheck list in the admin panel |
| Competitors have more chargers listed | Win on accuracy, and on helping people buy |
| Dealers will not pay | Test in Phase 0; try installers, or charge per sale |
| Few visitors | City pages, guides and owner groups before paid ads |
| Personal data leaks | Collect little, limit access, delete old inquiries |

## 9. Decisions needed

| Decision | Recommendation |
|---|---|
| Brand name | "EV Charger Near Me", to match the domain |
| First cities | Lahore (54 registered chargers), Karachi (50), and Islamabad with Rawalpindi (54 together) |
| First paying customer | EV dealers, with home charger installers second |
| Who makes the calls | Two named people |
| Hosting and monthly budget | Owner to decide |

## 10. How we measure progress

| Measure | Why |
|---|---|
| Chargers checked in the last 60 days | Our main promise |
| Visitors from Google each week | Growth |
| Inquiries each week | What we sell |
| Inquiries that became sales | What dealers pay for |
| Paying businesses and monthly income | Whether this works |
