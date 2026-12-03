# Metroforge

Metroforge keeps Manufacturing Integration on one screen so a manufacturing team in Osaka can see jobs, stock, and cash together.

![Dashboard of Metroforge](docs/screenshots/dashboard.svg)

Manufacturing Integration is the manufacturing desk Metroforge runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Metroforge
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `METR-0219`
- Three roles: owner, lead, and floor
- Sample rows that name Metroforge and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 319 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Metroforge uses Manufacturing Integration to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `METR-0219`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Metroforge only.

## Books

### Manufacturing Integration

Table `b0219_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Due** (`due_on`, date)
- **Amount** (`money_amount`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Manufacturing Integration record 1 · Hana Wong Metroforge · Metroforge · 4201.00
- Manufacturing Integration record 2 · Kenji Chen Metroforge · Metroforge · 4225.00
- Manufacturing Integration record 3 · Mei Wong Metroforge · Metroforge · 4249.00
- Manufacturing Integration record 4 · Sora Chen Metroforge · Metroforge · 4273.00

### Accounts · Manufacturing Integration

Table `b0219_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Manufacturing Integration party 1 · Minh Wong Metroforge · Metroforge · 4212.00
- Manufacturing Integration party 2 · Aya Chen Metroforge · Metroforge · 4236.00
- Manufacturing Integration party 3 · Wei Wong Metroforge · Metroforge · 4260.00
- Manufacturing Integration party 4 · Haruto Chen Metroforge · Metroforge · 4284.00

### Money · Metroforge

Table `b0219_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Manufacturing Integration cash 1 · Linh Wong Metroforge · Metroforge · 4223.00
- Manufacturing Integration cash 2 · Jiwoo Chen Metroforge · Metroforge · 4247.00
- Manufacturing Integration cash 3 · An Wong Metroforge · Metroforge · 4271.00
- Manufacturing Integration cash 4 · Riku Chen Metroforge · Metroforge · 4295.00

### Crew · Osaka

Table `b0219_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Manufacturing Integration crew 1 · Hana Wong Metroforge · Metroforge · 4234.00
- Manufacturing Integration crew 2 · Kenji Chen Metroforge · Metroforge · 4258.00
- Manufacturing Integration crew 3 · Mei Wong Metroforge · Metroforge · 4282.00
- Manufacturing Integration crew 4 · Sora Chen Metroforge · Metroforge · 4306.00

### Suppliers · Manufacturing Integration

Table `b0219_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Manufacturing Integration supply 1 · Minh Wong Metroforge · Metroforge · 4245.00
- Manufacturing Integration supply 2 · Aya Chen Metroforge · Metroforge · 4269.00
- Manufacturing Integration supply 3 · Wei Wong Metroforge · Metroforge · 4293.00
- Manufacturing Integration supply 4 · Haruto Chen Metroforge · Metroforge · 4317.00

### Diary · Metroforge

Table `b0219_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Manufacturing Integration diary 1 · Linh Wong Metroforge · Metroforge · 4256.00
- Manufacturing Integration diary 2 · Jiwoo Chen Metroforge · Metroforge · 4280.00
- Manufacturing Integration diary 3 · An Wong Metroforge · Metroforge · 4304.00
- Manufacturing Integration diary 4 · Riku Chen Metroforge · Metroforge · 4328.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Metroforge Owner | admin@example.com | password | Every book, settings, and users |
| Hana Wong Metroforge | manager@manufacturing-integration.test | password | Money, crew, and suppliers |
| Kenji Chen Metroforge | staff@manufacturing-integration.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Manufacturing Integration**. The first sample already there is “Manufacturing Integration record 1 · Hana Wong Metroforge · Metroforge”.
3. The lead checks **Money · Metroforge** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Manufacturing Integration**.
5. The day closes with a line on **Diary · Metroforge**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Metroforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Metroforge uses it for the desk assistant: draft a reply, summarize **Diary · Metroforge**, or turn a manufacturing note into a customer message in the language of Japan.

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

Metroforge uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `METR-0219`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Manufacturing Integration stay readable in the local script. A post, a knowledge article, or a record title from **Manufacturing Integration** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Metroforge in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in JPY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Japan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

