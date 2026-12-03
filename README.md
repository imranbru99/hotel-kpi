# Goldenmill

Open Goldenmill when the hotel in Stockholm needs Hotel KPI handled beside payroll, vendors, and the week's cash.

![Dashboard of Goldenmill](docs/screenshots/dashboard.svg)

Hotel KPI is the hospitality desk Goldenmill runs in Stockholm, Sweden. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SEK. Tax is seeded as Moms at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Goldenmill
- Admin at `/admin` with a dashboard that counts every book in SEK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GOLD-0573`
- Three roles: owner, lead, and floor
- Sample rows that name Goldenmill and are not the rows of another app
- Chat on the public site
- Sweden profile: SEK, Moms 25%, timezone Europe/Stockholm, locale sv_SE, address 673 Drottninggatan
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Goldenmill uses Hotel KPI to keep the day's work in Stockholm: the main record, the people who pay, the money in SEK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Moms, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GOLD-0573`

This copy is seeded for Sweden (SEK, Moms 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Goldenmill only.

## Books

### Hotel KPI

Table `b0573_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Priority** (`priority_band`, select)
- **Amount** (`money_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Hotel KPI record 1 · Elena Keller Goldenmill · Goldenmill · 1327.00
- Hotel KPI record 2 · Jonas Lind Goldenmill · Goldenmill · 1351.00
- Hotel KPI record 3 · Ines Keller Goldenmill · Goldenmill · 1375.00
- Hotel KPI record 4 · Hugo Lind Goldenmill · Goldenmill · 1399.00

### Accounts · Hotel KPI

Table `b0573_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Due** (`due_on`, date)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Hotel KPI party 1 · Greta Keller Goldenmill · Goldenmill · 1338.00
- Hotel KPI party 2 · Luca Lind Goldenmill · Goldenmill · 1362.00
- Hotel KPI party 3 · Freya Keller Goldenmill · Goldenmill · 1386.00
- Hotel KPI party 4 · Mateo Lind Goldenmill · Goldenmill · 1410.00

### Money · Goldenmill

Table `b0573_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Hotel KPI cash 1 · Clara Keller Goldenmill · Goldenmill · 1349.00
- Hotel KPI cash 2 · Soren Lind Goldenmill · Goldenmill · 1373.00
- Hotel KPI cash 3 · Petra Keller Goldenmill · Goldenmill · 1397.00
- Hotel KPI cash 4 · Nolan Lind Goldenmill · Goldenmill · 1421.00

### Crew · Stockholm

Table `b0573_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Hotel KPI crew 1 · Elena Keller Goldenmill · Goldenmill · 1360.00
- Hotel KPI crew 2 · Jonas Lind Goldenmill · Goldenmill · 1384.00
- Hotel KPI crew 3 · Ines Keller Goldenmill · Goldenmill · 1408.00
- Hotel KPI crew 4 · Hugo Lind Goldenmill · Goldenmill · 1432.00

### Suppliers · Hotel KPI

Table `b0573_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Hotel KPI supply 1 · Greta Keller Goldenmill · Goldenmill · 1371.00
- Hotel KPI supply 2 · Luca Lind Goldenmill · Goldenmill · 1395.00
- Hotel KPI supply 3 · Freya Keller Goldenmill · Goldenmill · 1419.00
- Hotel KPI supply 4 · Mateo Lind Goldenmill · Goldenmill · 1443.00

### Diary · Goldenmill

Table `b0573_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Hotel KPI diary 1 · Clara Keller Goldenmill · Goldenmill · 1382.00
- Hotel KPI diary 2 · Soren Lind Goldenmill · Goldenmill · 1406.00
- Hotel KPI diary 3 · Petra Keller Goldenmill · Goldenmill · 1430.00
- Hotel KPI diary 4 · Nolan Lind Goldenmill · Goldenmill · 1454.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Goldenmill Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Goldenmill | manager@hotel-kpi.test | password | Money, crew, and suppliers |
| Jonas Lind Goldenmill | staff@hotel-kpi.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Hotel KPI**. The first sample already there is “Hotel KPI record 1 · Elena Keller Goldenmill · Goldenmill”.
3. The lead checks **Money · Goldenmill** and marks what was paid.
4. Crew changes go on **Crew · Stockholm**. Supplier changes go on **Suppliers · Hotel KPI**.
5. The day closes with a line on **Diary · Goldenmill**.
6. Settings is where the owner changes the logo, the Sweden tax, or the SEK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Goldenmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Goldenmill uses it for the desk assistant: draft a reply, summarize **Diary · Goldenmill**, or turn a hospitality note into a customer message in the language of Sweden.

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

Goldenmill uses it when a SEK document has to print in the script Stockholm actually uses. An invoice prefix `GOLD-0573`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Hotel KPI stay readable in the local script. A post, a knowledge article, or a record title from **Hotel KPI** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Goldenmill in Stockholm
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in SEK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sweden and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

