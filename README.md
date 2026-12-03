# Nimbuspoint

Business Backup at Nimbuspoint is how a Amsterdam desk opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Nimbuspoint](docs/screenshots/dashboard.svg)

Business Backup is the local business desk Nimbuspoint runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbuspoint
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0940`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbuspoint and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 1040 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbuspoint uses Business Backup to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0940`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbuspoint only.

## Books

### Business Backup

Table `b0940_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Finished** (`finished`, bool)
- **Desk note** (`desk_note`, text)
- **Opened** (`opened_on`, date)

Sample rows already loaded:

- Business Backup record 1 · Elena Horvat Nimbuspoint · Nimbuspoint · 3500.00
- Business Backup record 2 · Jonas Silva Nimbuspoint · Nimbuspoint · 3524.00
- Business Backup record 3 · Ines Horvat Nimbuspoint · Nimbuspoint · 3548.00
- Business Backup record 4 · Hugo Silva Nimbuspoint · Nimbuspoint · 3572.00

### Accounts · Business Backup

Table `b0940_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Owner** (`owner_name`, string)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Business Backup party 1 · Greta Horvat Nimbuspoint · Nimbuspoint · 3511.00
- Business Backup party 2 · Luca Silva Nimbuspoint · Nimbuspoint · 3535.00
- Business Backup party 3 · Freya Horvat Nimbuspoint · Nimbuspoint · 3559.00
- Business Backup party 4 · Mateo Silva Nimbuspoint · Nimbuspoint · 3583.00

### Money · Nimbuspoint

Table `b0940_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Business Backup cash 1 · Clara Horvat Nimbuspoint · Nimbuspoint · 3522.00
- Business Backup cash 2 · Soren Silva Nimbuspoint · Nimbuspoint · 3546.00
- Business Backup cash 3 · Petra Horvat Nimbuspoint · Nimbuspoint · 3570.00
- Business Backup cash 4 · Nolan Silva Nimbuspoint · Nimbuspoint · 3594.00

### Crew · Amsterdam

Table `b0940_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Business Backup crew 1 · Elena Horvat Nimbuspoint · Nimbuspoint · 3533.00
- Business Backup crew 2 · Jonas Silva Nimbuspoint · Nimbuspoint · 3557.00
- Business Backup crew 3 · Ines Horvat Nimbuspoint · Nimbuspoint · 3581.00
- Business Backup crew 4 · Hugo Silva Nimbuspoint · Nimbuspoint · 3605.00

### Suppliers · Business Backup

Table `b0940_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Business Backup supply 1 · Greta Horvat Nimbuspoint · Nimbuspoint · 3544.00
- Business Backup supply 2 · Luca Silva Nimbuspoint · Nimbuspoint · 3568.00
- Business Backup supply 3 · Freya Horvat Nimbuspoint · Nimbuspoint · 3592.00
- Business Backup supply 4 · Mateo Silva Nimbuspoint · Nimbuspoint · 3616.00

### Diary · Nimbuspoint

Table `b0940_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Business Backup diary 1 · Clara Horvat Nimbuspoint · Nimbuspoint · 3555.00
- Business Backup diary 2 · Soren Silva Nimbuspoint · Nimbuspoint · 3579.00
- Business Backup diary 3 · Petra Horvat Nimbuspoint · Nimbuspoint · 3603.00
- Business Backup diary 4 · Nolan Silva Nimbuspoint · Nimbuspoint · 3627.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbuspoint Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Nimbuspoint | manager@business-backup.test | password | Money, crew, and suppliers |
| Jonas Silva Nimbuspoint | staff@business-backup.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Backup**. The first sample already there is “Business Backup record 1 · Elena Horvat Nimbuspoint · Nimbuspoint”.
3. The lead checks **Money · Nimbuspoint** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Business Backup**.
5. The day closes with a line on **Diary · Nimbuspoint**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbuspoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbuspoint uses it for the desk assistant: draft a reply, summarize **Diary · Nimbuspoint**, or turn a local business note into a customer message in the language of Netherlands.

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

Nimbuspoint uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `NIMB-0940`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Backup stay readable in the local script. A post, a knowledge article, or a record title from **Business Backup** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbuspoint in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

