# Lanternyard

For healthcare in Santiago, Lanternyard uses Clinic Dashboard instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Lanternyard](docs/screenshots/dashboard.svg)

Clinic Dashboard is the healthcare desk Lanternyard runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanternyard
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0288`
- Three roles: owner, lead, and floor
- Sample rows that name Lanternyard and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 388 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanternyard uses Clinic Dashboard to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0288`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanternyard only.

## Books

### Clinic Dashboard

Table `b0288_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Note** (`clinical_note`, text)
- **Quantity** (`quantity_count`, int)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Clinic Dashboard record 1 · Mateo Fernandes Lanternyard · Lanternyard · 712.00
- Clinic Dashboard record 2 · Sofia Ibarra Lanternyard · Lanternyard · 736.00
- Clinic Dashboard record 3 · Camila Fernandes Lanternyard · Lanternyard · 760.00
- Clinic Dashboard record 4 · Andre Ibarra Lanternyard · Lanternyard · 784.00

### Accounts · Clinic Dashboard

Table `b0288_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Consent** (`consent_on_file`, bool)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Clinic Dashboard party 1 · Lucia Fernandes Lanternyard · Lanternyard · 723.00
- Clinic Dashboard party 2 · Diego Ibarra Lanternyard · Lanternyard · 747.00
- Clinic Dashboard party 3 · Valentina Fernandes Lanternyard · Lanternyard · 771.00
- Clinic Dashboard party 4 · Noah Ibarra Lanternyard · Lanternyard · 795.00

### Money · Lanternyard

Table `b0288_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)

Sample rows already loaded:

- Clinic Dashboard cash 1 · Isabella Fernandes Lanternyard · Lanternyard · 734.00
- Clinic Dashboard cash 2 · Leo Ibarra Lanternyard · Lanternyard · 758.00
- Clinic Dashboard cash 3 · Maya Fernandes Lanternyard · Lanternyard · 782.00
- Clinic Dashboard cash 4 · Owen Ibarra Lanternyard · Lanternyard · 806.00

### Crew · Santiago

Table `b0288_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Clinic Dashboard crew 1 · Mateo Fernandes Lanternyard · Lanternyard · 745.00
- Clinic Dashboard crew 2 · Sofia Ibarra Lanternyard · Lanternyard · 769.00
- Clinic Dashboard crew 3 · Camila Fernandes Lanternyard · Lanternyard · 793.00
- Clinic Dashboard crew 4 · Andre Ibarra Lanternyard · Lanternyard · 817.00

### Suppliers · Clinic Dashboard

Table `b0288_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Clinic Dashboard supply 1 · Lucia Fernandes Lanternyard · Lanternyard · 756.00
- Clinic Dashboard supply 2 · Diego Ibarra Lanternyard · Lanternyard · 780.00
- Clinic Dashboard supply 3 · Valentina Fernandes Lanternyard · Lanternyard · 804.00
- Clinic Dashboard supply 4 · Noah Ibarra Lanternyard · Lanternyard · 828.00

### Diary · Lanternyard

Table `b0288_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Clinic Dashboard diary 1 · Isabella Fernandes Lanternyard · Lanternyard · 767.00
- Clinic Dashboard diary 2 · Leo Ibarra Lanternyard · Lanternyard · 791.00
- Clinic Dashboard diary 3 · Maya Fernandes Lanternyard · Lanternyard · 815.00
- Clinic Dashboard diary 4 · Owen Ibarra Lanternyard · Lanternyard · 839.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanternyard Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Fernandes Lanternyard | manager@clinic-dashboard.test | password | Money, crew, and suppliers |
| Sofia Ibarra Lanternyard | staff@clinic-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Dashboard**. The first sample already there is “Clinic Dashboard record 1 · Mateo Fernandes Lanternyard · Lanternyard”.
3. The lead checks **Money · Lanternyard** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · Clinic Dashboard**.
5. The day closes with a line on **Diary · Lanternyard**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanternyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanternyard uses it for the desk assistant: draft a reply, summarize **Diary · Lanternyard**, or turn a healthcare note into a customer message in the language of Chile.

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

Lanternyard uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `LANT-0288`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanternyard in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

