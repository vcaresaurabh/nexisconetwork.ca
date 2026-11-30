# Compliance changes — 1 December 2026

Second compliance pass after an audit of the live site (18 pages). The Google Ads account is still suspended under
Unacceptable Business Practices. That policy asks whether the business can deliver what it advertises, so this pass
removes promises that cannot be checked and adds the disclosures Google expects from an agency.

**Not deployed yet.** Until this branch is deployed, the live site still shows the old wording.

## What changed

| Area | Before | After | Files |
| --- | --- | --- | --- |
| Monthly-plan ownership | "owned by nexisconetwork.ca" (a domain, not a legal owner) | "owned by Nexisco Network Inc." | `config/business.php` (flows to Pricing, Terms, Cancellation Policy, service pages) |
| Paid ads | "Ad spend is extra" only inside a collapsed FAQ | Plan terms now state: ad spend is not included and is paid to the platform; ad accounts are in the client's name | `pages/pricing.php` |
| Paid ads management | No description of how it works | New block on Digital Marketing: client-owned accounts, ad spend separate, fee as its own invoice line, platform numbers unedited, no guaranteed results | `pages/service-detail.php` |
| Google third-party policy | No link to Google's disclosure notice | "Working with a third party (Google's guide)" in the footer of every page and in the new block | `partials/footer.php`, `pages/service-detail.php` |
| "Live dashboards" | Promised in three places | Replaced with what every client can verify: their own analytics and ad accounts plus the monthly report | `pages/home.php`, `data/faqs.php`, `data/services.php` |
| Handover | Not stated | Web: launch on the client's domain, source code emailed at handover. Ecommerce: launch on the client's domain, theme and custom code emailed | `data/services.php` |
| Client work | No way to show it | `/work` page driven by `data/work.php`. Empty today, so the page returns 404, nothing links to it and `/portfolio` still redirects to `/services` | `data/work.php`, `pages/work.php`, `index.php`, `sitemap.php`, `partials/footer.php`, `includes/helpers.php` |
| Privacy Policy, Cookie Policy | Said nothing loads from third parties | Name Google Fonts, jsDelivr, Unsplash and GoDaddy's traffic-measurement script, and what they receive | `pages/privacy.php`, `pages/cookie-policy.php` |
| Mobile | Page could slide sideways on phones (closed menu sits off-screen) | `html { overflow-x: clip }` | `src/input.css` (rebuild `app.css`) |
| Policy dates | 20 October 2026 | 1 December 2026 on the four policies whose text changed | `pages/privacy.php`, `cookie-policy.php`, `terms.php`, `cancellation-policy.php` |

Checks run: `php -l` on every changed file; `node scripts/compliance-check.mjs` passes; no sideways scrolling on any
page at 390, 768 and 1366 px; `/work` tested with a temporary entry (page, footer link, sitemap and `/portfolio`
redirect all switch on) and again with the list empty (all switch off).

## Promises the business must now keep

These lines are on the site, so they have to be true for every client:

- Ad accounts are opened in the client's name, the client can sign in, and keeps the account on cancellation.
- Ad spend is billed by the platform to the client. The management fee is a separate invoice line.
- Monthly reports show the platform's cost, clicks and impressions unchanged.
- Websites launch on the client's own domain and the source code is emailed at handover.

## Still open — owner decisions

1. **What happens to a monthly-plan website when the client cancels?** The terms say Nexisco owns it and the client is
   licensed "on completion". State plainly whether the client keeps using the site and code after cancelling.
2. **Plan scope vs price.** Enterprise lists "Custom Enterprise Platform", "Full Digital Marketing" and "Paid Ads
   Management" for $1,299/month with a one-month minimum. Either narrow the wording to what is really delivered at that
   price, or price it as "from" with a written quote. Same question for "Custom UI/UX Design" at $99/month.
3. **Undefined plan items:** "Priority Support", "Custom Analytics Dashboard", "Advanced Analytics",
   "Performance Analytics". Define each in one line or remove it.
4. **"We respond within 1 hour"** (`response_time` in `config/business.php`). Keep only if it is met on every working day.
5. **Newsletter.** The footer offers "insights straight to your inbox". Remove the strip unless a newsletter is really sent.
6. **Who delivers the work, and where.** If any work is done outside Canada or by a subcontractor, say so on the About page.
7. **Client work.** Add 1–2 real, client-approved entries to `data/work.php` (rules are in that file).
8. **Outside footprint.** No Google Business Profile, LinkedIn page or directory listing was found for the business.
   Create real ones and add them to `social_profiles` in `config/business.php`.
9. **Email address.** `support@` reads like the old IT-repair business; consider `hello@` or `info@` once the mailbox exists.

## Second round — owner's answers (1 December 2026)

| Area | Owner's answer | Change | Files |
| --- | --- | --- | --- |
| Cancelling a monthly plan | The client gets full ownership; files are emailed or accounts transferred | Ownership line now says so; Terms and Cancellation Policy add how the handover happens (once amounts already due are paid) | `config/business.php`, `pages/terms.php`, `pages/cancellation-policy.php` |
| Reply time | 24 hours on working days, not Sunday | `response_time` is now "within 24 hours on working days (Monday to Saturday)"; sentences reworded to fit | `config/business.php`, `pages/contact.php`, `api/contact.php` |
| Newsletter | Remove it | Footer strip, signup API, confirm/unsubscribe pages and routes removed; policies say no marketing email is sent | `partials/footer.php`, `index.php`, `pages/newsletter.php` (deleted), `api/newsletter.php` (deleted), `pages/opt-in-opt-out.php`, `pages/terms.php`, `pages/privacy.php` |
| Team location | The team works from the registered office | Shown on About (`team_location`) | `config/business.php`, `pages/about.php` |
| Plan scope | "Help me decide what it should be" | Every plan reworded to items a small agency can deliver and show. "Enterprise" renamed "Complete". Removed: Custom Enterprise Platform, Priority Support, Custom/Advanced/Performance analytics, Custom UI/UX at $99, Unlimited. Added plan term: exact scope is fixed in the written quote | `data/pricing.php`, `pages/pricing.php`, `data/faqs.php` |

**On the server, delete** `pages/newsletter.php` and `api/newsletter.php` after uploading; they are no longer routed.

### Decided: no lock-in, ownership after 12 payments or a buy-out

The owner asked for the option that is both compliant and normal in the market. Pay-monthly website providers usually
use a 12–24 month minimum term. This site uses the client-friendlier form of the same protection:

- A client can cancel a monthly plan at any time with 14 days' written notice. There is no cancellation penalty.
- Full ownership of the website, content and code transfers after 12 monthly payments, or earlier if the client pays
  the balance of those 12 months.
- A client who cancels earlier and chooses not to pay the balance owes nothing more; the licence to use the website
  ends at the end of the notice period.

This is stated on the Pricing page (plan terms), in the Terms of Service (section 5) and in the Cancellation Policy
(section 4). The wording lives in `site_ownership` in `config/business.php`.
