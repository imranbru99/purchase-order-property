# Silvertable

Mexico City is where Silvertable put Purchase Order Property. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Silvertable](docs/screenshots/dashboard.svg)

Purchase Order Property is the real estate desk Silvertable runs in Mexico City, Mexico. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MXN. Tax is seeded as IVA at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silvertable
- Admin at `/admin` with a dashboard that counts every book in MXN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0422`
- Three roles: owner, lead, and floor
- Sample rows that name Silvertable and are not the rows of another app
- Chat on the public site
- Mexico profile: MXN, IVA 16%, timezone America/Mexico_City, locale es_MX, address 522 Avenida Reforma
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silvertable uses Purchase Order Property to keep the day's work in Mexico City: the main record, the people who pay, the money in MXN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0422`

This copy is seeded for Mexico (MXN, IVA 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silvertable only.

## Books

### Purchase Order Property

Table `b0422_record`.

- **Purchase order number** (`po_number`, string)
- **Vendor** (`vendor_name`, string)
- **Needed by** (`needed_by`, date)
- **Due** (`due_on`, date)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Purchase Order Property record 1 · Mateo Costa Silvertable · Silvertable · 3258.00
- Purchase Order Property record 2 · Sofia Almeida Silvertable · Silvertable · 3282.00
- Purchase Order Property record 3 · Camila Costa Silvertable · Silvertable · 3306.00
- Purchase Order Property record 4 · Andre Almeida Silvertable · Silvertable · 3330.00

### Accounts · Purchase Order Property

Table `b0422_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Purchase Order Property party 1 · Lucia Costa Silvertable · Silvertable · 3269.00
- Purchase Order Property party 2 · Diego Almeida Silvertable · Silvertable · 3293.00
- Purchase Order Property party 3 · Valentina Costa Silvertable · Silvertable · 3317.00
- Purchase Order Property party 4 · Noah Almeida Silvertable · Silvertable · 3341.00

### Money · Silvertable

Table `b0422_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Purchase Order Property cash 1 · Isabella Costa Silvertable · Silvertable · 3280.00
- Purchase Order Property cash 2 · Leo Almeida Silvertable · Silvertable · 3304.00
- Purchase Order Property cash 3 · Maya Costa Silvertable · Silvertable · 3328.00
- Purchase Order Property cash 4 · Owen Almeida Silvertable · Silvertable · 3352.00

### Crew · Mexico City

Table `b0422_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Purchase Order Property crew 1 · Mateo Costa Silvertable · Silvertable · 3291.00
- Purchase Order Property crew 2 · Sofia Almeida Silvertable · Silvertable · 3315.00
- Purchase Order Property crew 3 · Camila Costa Silvertable · Silvertable · 3339.00
- Purchase Order Property crew 4 · Andre Almeida Silvertable · Silvertable · 3363.00

### Suppliers · Purchase Order Property

Table `b0422_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Purchase Order Property supply 1 · Lucia Costa Silvertable · Silvertable · 3302.00
- Purchase Order Property supply 2 · Diego Almeida Silvertable · Silvertable · 3326.00
- Purchase Order Property supply 3 · Valentina Costa Silvertable · Silvertable · 3350.00
- Purchase Order Property supply 4 · Noah Almeida Silvertable · Silvertable · 3374.00

### Diary · Silvertable

Table `b0422_diary`.

- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Purchase Order Property diary 1 · Isabella Costa Silvertable · Silvertable · 3313.00
- Purchase Order Property diary 2 · Leo Almeida Silvertable · Silvertable · 3337.00
- Purchase Order Property diary 3 · Maya Costa Silvertable · Silvertable · 3361.00
- Purchase Order Property diary 4 · Owen Almeida Silvertable · Silvertable · 3385.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silvertable Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Costa Silvertable | manager@purchase-order-property.test | password | Money, crew, and suppliers |
| Sofia Almeida Silvertable | staff@purchase-order-property.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Purchase Order Property**. The first sample already there is “Purchase Order Property record 1 · Mateo Costa Silvertable · Silvertable”.
3. The lead checks **Money · Silvertable** and marks what was paid.
4. Crew changes go on **Crew · Mexico City**. Supplier changes go on **Suppliers · Purchase Order Property**.
5. The day closes with a line on **Diary · Silvertable**.
6. Settings is where the owner changes the logo, the Mexico tax, or the MXN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silvertable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silvertable uses it for the desk assistant: draft a reply, summarize **Diary · Silvertable**, or turn a real estate note into a customer message in the language of Mexico.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Silvertable uses it when a MXN document has to print in the script Mexico City actually uses. An invoice prefix `SILV-0422`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Purchase Order Property stay readable in the local script. A post, a knowledge article, or a record title from **Purchase Order Property** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silvertable in Mexico City
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in MXN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Mexico and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

