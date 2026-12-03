# Pioneerhouse

In Accra, Pioneerhouse runs Shift Planner Manufacturing as the daily book of the plant, from the first quote to the paid invoice.

![Dashboard of Pioneerhouse](docs/screenshots/dashboard.svg)

Shift Planner Manufacturing is the manufacturing desk Pioneerhouse runs in Accra, Ghana. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GHS. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneerhouse
- Admin at `/admin` with a dashboard that counts every book in GHS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0170`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneerhouse and are not the rows of another app
- Chat on the public site
- Ghana profile: GHS, VAT 15%, timezone Africa/Accra, locale en_GH, address 270 Oxford Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneerhouse uses Shift Planner Manufacturing to keep the day's work in Accra: the main record, the people who pay, the money in GHS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0170`

This copy is seeded for Ghana (GHS, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneerhouse only.

## Books

### Shift Planner Manufacturing

Table `b0170_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Released** (`released`, bool)
- **Due** (`due_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Shift Planner Manufacturing record 1 · Amara Boateng Pioneerhouse · Pioneerhouse · 3270.00
- Shift Planner Manufacturing record 2 · Chika Osei Pioneerhouse · Pioneerhouse · 3294.00
- Shift Planner Manufacturing record 3 · Kwame Boateng Pioneerhouse · Pioneerhouse · 3318.00
- Shift Planner Manufacturing record 4 · Amina Osei Pioneerhouse · Pioneerhouse · 3342.00

### Accounts · Shift Planner Manufacturing

Table `b0170_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **Reference** (`reference_code`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Shift Planner Manufacturing party 1 · Jelani Boateng Pioneerhouse · Pioneerhouse · 3281.00
- Shift Planner Manufacturing party 2 · Zuri Osei Pioneerhouse · Pioneerhouse · 3305.00
- Shift Planner Manufacturing party 3 · Kofi Boateng Pioneerhouse · Pioneerhouse · 3329.00
- Shift Planner Manufacturing party 4 · Ayo Osei Pioneerhouse · Pioneerhouse · 3353.00

### Money · Pioneerhouse

Table `b0170_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Shift Planner Manufacturing cash 1 · Imani Boateng Pioneerhouse · Pioneerhouse · 3292.00
- Shift Planner Manufacturing cash 2 · Thabo Osei Pioneerhouse · Pioneerhouse · 3316.00
- Shift Planner Manufacturing cash 3 · Nia Boateng Pioneerhouse · Pioneerhouse · 3340.00
- Shift Planner Manufacturing cash 4 · Sefu Osei Pioneerhouse · Pioneerhouse · 3364.00

### Crew · Accra

Table `b0170_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Shift Planner Manufacturing crew 1 · Amara Boateng Pioneerhouse · Pioneerhouse · 3303.00
- Shift Planner Manufacturing crew 2 · Chika Osei Pioneerhouse · Pioneerhouse · 3327.00
- Shift Planner Manufacturing crew 3 · Kwame Boateng Pioneerhouse · Pioneerhouse · 3351.00
- Shift Planner Manufacturing crew 4 · Amina Osei Pioneerhouse · Pioneerhouse · 3375.00

### Suppliers · Shift Planner Manufacturing

Table `b0170_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Shift Planner Manufacturing supply 1 · Jelani Boateng Pioneerhouse · Pioneerhouse · 3314.00
- Shift Planner Manufacturing supply 2 · Zuri Osei Pioneerhouse · Pioneerhouse · 3338.00
- Shift Planner Manufacturing supply 3 · Kofi Boateng Pioneerhouse · Pioneerhouse · 3362.00
- Shift Planner Manufacturing supply 4 · Ayo Osei Pioneerhouse · Pioneerhouse · 3386.00

### Diary · Pioneerhouse

Table `b0170_diary`.

- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Shift Planner Manufacturing diary 1 · Imani Boateng Pioneerhouse · Pioneerhouse · 3325.00
- Shift Planner Manufacturing diary 2 · Thabo Osei Pioneerhouse · Pioneerhouse · 3349.00
- Shift Planner Manufacturing diary 3 · Nia Boateng Pioneerhouse · Pioneerhouse · 3373.00
- Shift Planner Manufacturing diary 4 · Sefu Osei Pioneerhouse · Pioneerhouse · 3397.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneerhouse Owner | admin@example.com | password | Every book, settings, and users |
| Amara Boateng Pioneerhouse | manager@shift-planner-manufacturing.test | password | Money, crew, and suppliers |
| Chika Osei Pioneerhouse | staff@shift-planner-manufacturing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Shift Planner Manufacturing**. The first sample already there is “Shift Planner Manufacturing record 1 · Amara Boateng Pioneerhouse · Pioneerhouse”.
3. The lead checks **Money · Pioneerhouse** and marks what was paid.
4. Crew changes go on **Crew · Accra**. Supplier changes go on **Suppliers · Shift Planner Manufacturing**.
5. The day closes with a line on **Diary · Pioneerhouse**.
6. Settings is where the owner changes the logo, the Ghana tax, or the GHS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneerhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneerhouse uses it for the desk assistant: draft a reply, summarize **Diary · Pioneerhouse**, or turn a manufacturing note into a customer message in the language of Ghana.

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

Pioneerhouse uses it when a GHS document has to print in the script Accra actually uses. An invoice prefix `PION-0170`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Shift Planner Manufacturing stay readable in the local script. A post, a knowledge article, or a record title from **Shift Planner Manufacturing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneerhouse in Accra
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in GHS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ghana and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

