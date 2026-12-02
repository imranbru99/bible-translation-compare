# Parallelpage

Parallelpage sets two translations of one verse side by side and saves the difference you do not want to lose.

![List in Parallelpage](docs/screenshots/list.svg)

![Form in Parallelpage](docs/screenshots/form.svg)

![Pocket view of Parallelpage](docs/screenshots/pocket.svg)

Parallelpage is a Christianity desk for **Bible Translation Compare**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Parallels** and **Households**.

## December 2026

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Parallelpage, that week is not a banner. You open **Parallels** and write **Verse** while the date is still true. Parallelpage sets two translations of one verse side by side and saves the difference you do not want to lose.

## How it looks

The three pictures are this product. The list shows saved parallels rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Verse | `verse_ref` | string | written by the steward |
| First translation | `left_text` | string | written by the steward |
| Second translation | `right_name` | select | kjv, esv, niv, nrsv, nab |
| Compared | `compared_on` | date | written by the steward |
| Difference you noticed | `difference` | string | written by the steward |
| Use in teaching | `teach` | bool | written by the steward |
| Comment | `comment` | text | written by the steward |

**Verse.** On the Parallels form this is the string a steward fills for Parallelpage. A saved example from the seeder looks like: Verse 1.

**First translation.** On the Parallels form this is the string a steward fills for Parallelpage. A saved example from the seeder looks like: First translation 1.

**Second translation.** On the Parallels form this is the select a steward fills for Parallelpage. A saved example from the seeder looks like: kjv.

**Compared.** On the Parallels form this is the date a steward fills for Parallelpage. A saved example from the seeder looks like: 2026-12-02.

**Difference you noticed.** On the Parallels form this is the string a steward fills for Parallelpage. A saved example from the seeder looks like: Difference you noticed 1.

**Use in teaching.** On the Parallels form this is the bool a steward fills for Parallelpage. A saved example from the seeder looks like: yes.

**Comment.** On the Parallels form this is the text a steward fills for Parallelpage. A saved example from the seeder looks like: Notes for comment on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Verse | First translation | Second translation | Compared | Difference you noticed | Use in teaching | Comment |
| --- | --- | --- | --- | --- | --- | --- |
| Verse 1 | First translation 1 | kjv | 2026-12-02 | Difference you noticed 1 | yes | Notes for comment on record 1. |
| Verse 2 | First translation 2 | esv | 2026-12-03 | Difference you noticed 2 | no | Notes for comment on record 2. |
| Verse 3 | First translation 3 | niv | 2026-12-04 | Difference you noticed 3 | yes | Notes for comment on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Parallels can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts parallels rows and households.
3. Open **Parallels**. Edit a seeded row or create one.
4. Fill Verse, First translation, Second translation, Compared, Difference you noticed, Use in teaching, Comment.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Parallelpage does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `parallel_verses` when a household asks for its own copy.
- Remind stewards the day before a dated **First translation** falls due.
- Let two people edit the same Parallelpage row without overwriting each other’s last note.
- Keep a weekly digest that lists open parallels rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

