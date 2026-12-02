# Simpleanalytics

Simpleanalytics stores one number you look at every Monday, with a label and a note.

![List of Analytics Simple records in Simpleanalytics](docs/screenshots/list.svg)

![New Analytics form in Simpleanalytics](docs/screenshots/form.svg)

![Pocket view of Simpleanalytics](docs/screenshots/pocket.svg)

Simpleanalytics is the Analytics Simple for a person in Dhaka. The only working list in the admin is **Analytics**. Records live in `analytic_snaps`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Simpleanalytics when they need label written down before the day moves on. Simpleanalytics stores one number you look at every Monday, with a label and a note. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Analytics, and add a row. Each row is one analytics simple entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Simpleanalytics screens, not a shared mock. The list shows saved rows. The form shows a new analytics entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Label, Week, Number, Note.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Label | `label` | string | free value |
| Week | `week_of` | date | free value |
| Number | `number` | decimal | free value |
| Note | `note` | text | free value |

- **Label** (`label`) is the string a person fills when they are working in Simpleanalytics. On the Analytics screen it is not optional decoration. Example: Label 1.
- **Week** (`week_of`) is the date a person fills when they are working in Simpleanalytics. On the Analytics screen it is not optional decoration. Example: 2026-12-02.
- **Number** (`number`) is the decimal a person fills when they are working in Simpleanalytics. On the Analytics screen it is not optional decoration. Example: 18.50.
- **Note** (`note`) is the text a person fills when they are working in Simpleanalytics. On the Analytics screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Label | Week | Number | Note |
| --- | --- | --- | --- |
| Label 1 | 2026-12-02 | 18.50 | Notes for note on record 1. |
| Label 2 | 2026-12-03 | 36.50 | Notes for note on record 2. |
| Label 3 | 2026-12-04 | 54.50 | Notes for note on record 3. |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many analytics rows exist.
3. Open **Analytics**.
4. Create a row. Start with **Label**.
5. Fill Week, Number, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Simpleanalytics does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on analytics simple.

## Road ahead

- Export the `analytic_snaps` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **Week** falls due.
- Let two people share one Simpleanalytics login without overwriting each other's last edit.
- Add a quiet weekly email that lists open analytics rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

