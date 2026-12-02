# Rankdesk

Rankdesk forces every open task into a rank so only one item can sit at the top.

![List of Priority Task Tracker records in Rankdesk](docs/screenshots/list.svg)

![New Rank form in Rankdesk](docs/screenshots/form.svg)

![Pocket view of Rankdesk](docs/screenshots/pocket.svg)

Rankdesk is the Priority Task Tracker for a person in Austin. The only working list in the admin is **Rank**. Records live in `ranked_tasks`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Rankdesk when they need task written down before the day moves on. Rankdesk forces every open task into a rank so only one item can sit at the top. The city on the home page is Austin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Rank, and add a row. Each row is one priority task tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Rankdesk screens, not a shared mock. The list shows saved rows. The form shows a new rank entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Rank, Impact, Blocked.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Rank | `rank` | int | free value |
| Impact | `impact` | select | now, soon, later |
| Blocked | `blocked` | bool | free value |
| Why this rank | `why` | text | free value |

- **Task** (`task`) is the string a person fills when they are working in Rankdesk. On the Rank screen it is not optional decoration. Example: Task 1.
- **Rank** (`rank`) is the int a person fills when they are working in Rankdesk. On the Rank screen it is not optional decoration. Example: 3.
- **Impact** (`impact`) is the select a person fills when they are working in Rankdesk. On the Rank screen it is not optional decoration. Example: now.
- **Blocked** (`blocked`) is the bool a person fills when they are working in Rankdesk. On the Rank screen it is not optional decoration. Example: yes.
- **Why this rank** (`why`) is the text a person fills when they are working in Rankdesk. On the Rank screen it is not optional decoration. Example: Notes for why this rank on record 1..

## Sample entries

| Task | Rank | Impact | Blocked | Why this rank |
| --- | --- | --- | --- | --- |
| Task 1 | 3 | now | yes | Notes for why this rank on record 1. |
| Task 2 | 7 | soon | no | Notes for why this rank on record 2. |
| Task 3 | 11 | later | yes | Notes for why this rank on record 3. |

Read the first row as a real entry a person in Austin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many rank rows exist.
3. Open **Rank**.
4. Create a row. Start with **Task**.
5. Fill Rank, Impact, Blocked, Why this rank.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Rankdesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on priority task tracker.

## Later

- Export the `ranked_tasks` table when a person asks for their own copy.
- Remind Austin users the day before a dated **Rank** falls due.
- Let two people share one Rankdesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open rank rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

