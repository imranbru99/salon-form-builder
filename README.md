# Copperloft

Copperloft keeps Salon Form Builder on one screen so a salon and wellness team in Madrid can see jobs, stock, and cash together.

![Dashboard of Copperloft](docs/screenshots/dashboard.svg)

Salon Form Builder is the salon and wellness desk Copperloft runs in Madrid, Spain. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Copperloft
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `COPP-0707`
- Three roles: owner, lead, and floor
- Sample rows that name Copperloft and are not the rows of another app
- Chat on the public site
- Spain profile: EUR, IVA 21%, timezone Europe/Madrid, locale es_ES, address 807 Calle Alcala
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Copperloft uses Salon Form Builder to keep the day's work in Madrid: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `COPP-0707`

This copy is seeded for Spain (EUR, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Copperloft only.

## Books

### Salon Form Builder

Table `b0707_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Opened** (`opened_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Salon Form Builder record 1 · Elena Vogel Copperloft · Copperloft · 3873.00
- Salon Form Builder record 2 · Jonas Novak Copperloft · Copperloft · 3897.00
- Salon Form Builder record 3 · Ines Vogel Copperloft · Copperloft · 3921.00
- Salon Form Builder record 4 · Hugo Novak Copperloft · Copperloft · 3945.00

### Accounts · Salon Form Builder

Table `b0707_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Salon Form Builder party 1 · Greta Vogel Copperloft · Copperloft · 3884.00
- Salon Form Builder party 2 · Luca Novak Copperloft · Copperloft · 3908.00
- Salon Form Builder party 3 · Freya Vogel Copperloft · Copperloft · 3932.00
- Salon Form Builder party 4 · Mateo Novak Copperloft · Copperloft · 3956.00

### Money · Copperloft

Table `b0707_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Salon Form Builder cash 1 · Clara Vogel Copperloft · Copperloft · 3895.00
- Salon Form Builder cash 2 · Soren Novak Copperloft · Copperloft · 3919.00
- Salon Form Builder cash 3 · Petra Vogel Copperloft · Copperloft · 3943.00
- Salon Form Builder cash 4 · Nolan Novak Copperloft · Copperloft · 3967.00

### Crew · Madrid

Table `b0707_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Salon Form Builder crew 1 · Elena Vogel Copperloft · Copperloft · 3906.00
- Salon Form Builder crew 2 · Jonas Novak Copperloft · Copperloft · 3930.00
- Salon Form Builder crew 3 · Ines Vogel Copperloft · Copperloft · 3954.00
- Salon Form Builder crew 4 · Hugo Novak Copperloft · Copperloft · 3978.00

### Suppliers · Salon Form Builder

Table `b0707_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Salon Form Builder supply 1 · Greta Vogel Copperloft · Copperloft · 3917.00
- Salon Form Builder supply 2 · Luca Novak Copperloft · Copperloft · 3941.00
- Salon Form Builder supply 3 · Freya Vogel Copperloft · Copperloft · 3965.00
- Salon Form Builder supply 4 · Mateo Novak Copperloft · Copperloft · 3989.00

### Diary · Copperloft

Table `b0707_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Salon Form Builder diary 1 · Clara Vogel Copperloft · Copperloft · 3928.00
- Salon Form Builder diary 2 · Soren Novak Copperloft · Copperloft · 3952.00
- Salon Form Builder diary 3 · Petra Vogel Copperloft · Copperloft · 3976.00
- Salon Form Builder diary 4 · Nolan Novak Copperloft · Copperloft · 4000.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Copperloft Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Copperloft | manager@salon-form-builder.test | password | Money, crew, and suppliers |
| Jonas Novak Copperloft | staff@salon-form-builder.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Salon Form Builder**. The first sample already there is “Salon Form Builder record 1 · Elena Vogel Copperloft · Copperloft”.
3. The lead checks **Money · Copperloft** and marks what was paid.
4. Crew changes go on **Crew · Madrid**. Supplier changes go on **Suppliers · Salon Form Builder**.
5. The day closes with a line on **Diary · Copperloft**.
6. Settings is where the owner changes the logo, the Spain tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Copperloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Copperloft uses it for the desk assistant: draft a reply, summarize **Diary · Copperloft**, or turn a salon and wellness note into a customer message in the language of Spain.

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

Copperloft uses it when a EUR document has to print in the script Madrid actually uses. An invoice prefix `COPP-0707`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Salon Form Builder stay readable in the local script. A post, a knowledge article, or a record title from **Salon Form Builder** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Copperloft in Madrid
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Spain and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

