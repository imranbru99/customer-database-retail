# Grovelane

Customer Database Retail is the operating desk Grovelane uses in Johannesburg for retail work: customers, stock, money, and the people on the shop.

![Dashboard of Grovelane](docs/screenshots/dashboard.svg)

Customer Database Retail is the retail desk Grovelane runs in Johannesburg, South Africa. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ZAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Grovelane
- Admin at `/admin` with a dashboard that counts every book in ZAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GROV-0033`
- Three roles: owner, lead, and floor
- Sample rows that name Grovelane and are not the rows of another app
- Chat on the public site
- South Africa profile: ZAR, VAT 15%, timezone Africa/Johannesburg, locale en_ZA, address 133 Rivonia Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Grovelane uses Customer Database Retail to keep the day's work in Johannesburg: the main record, the people who pay, the money in ZAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GROV-0033`

This copy is seeded for South Africa (ZAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Grovelane only.

## Books

### Customer Database Retail

Table `b0033_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Sold on** (`sold_on`, date)
- **Taxable** (`taxable_item`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Customer Database Retail record 1 · Amara Diallo · Grovelane · 667.00
- Customer Database Retail record 2 · Chika Bello · Grovelane · 691.00
- Customer Database Retail record 3 · Kwame Diallo · Grovelane · 715.00
- Customer Database Retail record 4 · Amina Bello · Grovelane · 739.00

### Accounts · Customer Database Retail

Table `b0033_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **City** (`city_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Customer Database Retail party 1 · Jelani Diallo · Grovelane · 678.00
- Customer Database Retail party 2 · Zuri Bello · Grovelane · 702.00
- Customer Database Retail party 3 · Kofi Diallo · Grovelane · 726.00
- Customer Database Retail party 4 · Ayo Bello · Grovelane · 750.00

### Money · Grovelane

Table `b0033_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Customer Database Retail cash 1 · Imani Diallo · Grovelane · 689.00
- Customer Database Retail cash 2 · Thabo Bello · Grovelane · 713.00
- Customer Database Retail cash 3 · Nia Diallo · Grovelane · 737.00
- Customer Database Retail cash 4 · Sefu Bello · Grovelane · 761.00

### Crew · Johannesburg

Table `b0033_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Customer Database Retail crew 1 · Amara Diallo Grovelane · Grovelane · 700.00
- Customer Database Retail crew 2 · Chika Bello Grovelane · Grovelane · 724.00
- Customer Database Retail crew 3 · Kwame Diallo Grovelane · Grovelane · 748.00
- Customer Database Retail crew 4 · Amina Bello Grovelane · Grovelane · 772.00

### Suppliers · Customer Database Retail

Table `b0033_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Customer Database Retail supply 1 · Jelani Diallo Grovelane · Grovelane · 711.00
- Customer Database Retail supply 2 · Zuri Bello Grovelane · Grovelane · 735.00
- Customer Database Retail supply 3 · Kofi Diallo Grovelane · Grovelane · 759.00
- Customer Database Retail supply 4 · Ayo Bello Grovelane · Grovelane · 783.00

### Diary · Grovelane

Table `b0033_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Customer Database Retail diary 1 · Imani Diallo Grovelane · Grovelane · 722.00
- Customer Database Retail diary 2 · Thabo Bello Grovelane · Grovelane · 746.00
- Customer Database Retail diary 3 · Nia Diallo Grovelane · Grovelane · 770.00
- Customer Database Retail diary 4 · Sefu Bello Grovelane · Grovelane · 794.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Grovelane Owner | admin@example.com | password | Every book, settings, and users |
| Amara Diallo Grovelane | manager@customer-database-retail.test | password | Money, crew, and suppliers |
| Chika Bello Grovelane | staff@customer-database-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Customer Database Retail**. The first sample already there is “Customer Database Retail record 1 · Amara Diallo · Grovelane”.
3. The lead checks **Money · Grovelane** and marks what was paid.
4. Crew changes go on **Crew · Johannesburg**. Supplier changes go on **Suppliers · Customer Database Retail**.
5. The day closes with a line on **Diary · Grovelane**.
6. Settings is where the owner changes the logo, the South Africa tax, or the ZAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Grovelane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Grovelane uses it for the desk assistant: draft a reply, summarize **Diary · Grovelane**, or turn a retail note into a customer message in the language of South Africa.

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

Grovelane uses it when a ZAR document has to print in the script Johannesburg actually uses. An invoice prefix `GROV-0033`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Customer Database Retail stay readable in the local script. A post, a knowledge article, or a record title from **Customer Database Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Grovelane in Johannesburg
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in ZAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Africa and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

