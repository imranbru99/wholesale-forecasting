# Civicdock

In Busan, Civicdock runs Wholesale Forecasting as the daily book of the warehouse, from the first quote to the paid invoice.

![Dashboard of Civicdock](docs/screenshots/dashboard.svg)

Wholesale Forecasting is the wholesale desk Civicdock runs in Busan, South Korea. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KRW. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Civicdock
- Admin at `/admin` with a dashboard that counts every book in KRW
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CIVI-0818`
- Three roles: owner, lead, and floor
- Sample rows that name Civicdock and are not the rows of another app
- Chat on the public site
- South Korea profile: KRW, VAT 10%, timezone Asia/Seoul, locale ko_KR, address 918 Haeundae Beach Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Civicdock uses Wholesale Forecasting to keep the day's work in Busan: the main record, the people who pay, the money in KRW, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CIVI-0818`

This copy is seeded for South Korea (KRW, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Civicdock only.

## Books

### Wholesale Forecasting

Table `b0818_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Channel** (`channel_name`, string)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Wholesale Forecasting record 1 · Hana Kim Civicdock · Civicdock · 1182.00
- Wholesale Forecasting record 2 · Kenji Park Civicdock · Civicdock · 1206.00
- Wholesale Forecasting record 3 · Mei Kim Civicdock · Civicdock · 1230.00
- Wholesale Forecasting record 4 · Sora Park Civicdock · Civicdock · 1254.00

### Accounts · Wholesale Forecasting

Table `b0818_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Wholesale Forecasting party 1 · Minh Kim Civicdock · Civicdock · 1193.00
- Wholesale Forecasting party 2 · Aya Park Civicdock · Civicdock · 1217.00
- Wholesale Forecasting party 3 · Wei Kim Civicdock · Civicdock · 1241.00
- Wholesale Forecasting party 4 · Haruto Park Civicdock · Civicdock · 1265.00

### Money · Civicdock

Table `b0818_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Wholesale Forecasting cash 1 · Linh Kim Civicdock · Civicdock · 1204.00
- Wholesale Forecasting cash 2 · Jiwoo Park Civicdock · Civicdock · 1228.00
- Wholesale Forecasting cash 3 · An Kim Civicdock · Civicdock · 1252.00
- Wholesale Forecasting cash 4 · Riku Park Civicdock · Civicdock · 1276.00

### Crew · Busan

Table `b0818_crew`.

- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Wholesale Forecasting crew 1 · Hana Kim Civicdock · Civicdock · 1215.00
- Wholesale Forecasting crew 2 · Kenji Park Civicdock · Civicdock · 1239.00
- Wholesale Forecasting crew 3 · Mei Kim Civicdock · Civicdock · 1263.00
- Wholesale Forecasting crew 4 · Sora Park Civicdock · Civicdock · 1287.00

### Suppliers · Wholesale Forecasting

Table `b0818_supply`.

- **Tax number** (`tax_number`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Wholesale Forecasting supply 1 · Minh Kim Civicdock · Civicdock · 1226.00
- Wholesale Forecasting supply 2 · Aya Park Civicdock · Civicdock · 1250.00
- Wholesale Forecasting supply 3 · Wei Kim Civicdock · Civicdock · 1274.00
- Wholesale Forecasting supply 4 · Haruto Park Civicdock · Civicdock · 1298.00

### Diary · Civicdock

Table `b0818_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Wholesale Forecasting diary 1 · Linh Kim Civicdock · Civicdock · 1237.00
- Wholesale Forecasting diary 2 · Jiwoo Park Civicdock · Civicdock · 1261.00
- Wholesale Forecasting diary 3 · An Kim Civicdock · Civicdock · 1285.00
- Wholesale Forecasting diary 4 · Riku Park Civicdock · Civicdock · 1309.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Civicdock Owner | admin@example.com | password | Every book, settings, and users |
| Hana Kim Civicdock | manager@wholesale-forecasting.test | password | Money, crew, and suppliers |
| Kenji Park Civicdock | staff@wholesale-forecasting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Forecasting**. The first sample already there is “Wholesale Forecasting record 1 · Hana Kim Civicdock · Civicdock”.
3. The lead checks **Money · Civicdock** and marks what was paid.
4. Crew changes go on **Crew · Busan**. Supplier changes go on **Suppliers · Wholesale Forecasting**.
5. The day closes with a line on **Diary · Civicdock**.
6. Settings is where the owner changes the logo, the South Korea tax, or the KRW label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Civicdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Civicdock uses it for the desk assistant: draft a reply, summarize **Diary · Civicdock**, or turn a wholesale note into a customer message in the language of South Korea.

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

Civicdock uses it when a KRW document has to print in the script Busan actually uses. An invoice prefix `CIVI-0818`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Forecasting stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Forecasting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Civicdock in Busan
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in KRW
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Korea and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

