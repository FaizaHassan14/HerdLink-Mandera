# HerdLink Mandera

Livestock management for pastoralist herders in Mandera County, Kenya.
Keep track of herders, animals and grazing routes — all in one place.

DBT 1305 · Week 13 Team Project · Marked out of 20 · Due Monday 30 November 2026

## What it does

- **Home** — live counts from the database (herders, animals, grazing routes, total herd value).
- **Animals CRUD** — list, add, edit and delete animals, with a herd value calculator and live search.
- **Herders CRUD** — list, add, edit and delete herders, with the number of animals each one owns.
- **Grazing Routes CRUD** — list, add, edit and delete grazing routes, with live search.
- **About** and **Contact** — about the project, and a contact form with live and server-side validation.

Every database query is a prepared statement. Every form field is checked
again on the server, with the message shown beside the field.

## How to run it

1. Copy this folder to `C:\xampp\htdocs\herdlink`
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`
4. Click **Import**, choose `database/schema.sql`, and click **Go**.
   This creates the `herdlink` database with three tables: `herders`,
   `animals` (linked to `herders` by a foreign key) and `grazing_routes`.
5. Click **Import** again, choose `database/seed.sql`, and click **Go**.
   This loads 6 herders, 14 animals and 6 grazing routes.
6. Open `http://localhost/herdlink/index.php` in your browser.
7. Try it: add an animal on the Animals page, edit it, then delete it.
   Submit a form with a wrong value (for example, a bad phone number or
   a tag number that is already used) and the server's message appears
   beside the field.

No login is needed — the rubric says a login earns nothing.

## Who built what

| Member | GitHub username | Pages / feature owned |
|---|---|---|
| Faiza Hassan Aden | FaizaHassan14 | Animals CRUD — `animals.php` (list, add, edit, delete animals) |
| Samra Hussein | Samii89823 | Herders CRUD — `herders.php` (list, add, edit, delete herders) and Grazing Routes CRUD — `routes.php` (list, add, edit, delete grazing routes) |
| Team (shared) | — | `index.php`, `about.php`, `contact.php`, `includes/header.php`, `includes/footer.php`, `includes/db.php`, `css/style.css`, `js/main.js`, `database/schema.sql`, `database/seed.sql` |

> your real names and GitHub usernames before the check on Monday 30 November.
> Each member must have at least five commits from their own account
> across Weeks 10–13, and must be able to explain their own feature.

## Files

```text
herdlink/
├── index.php            Home page, live stats from the database
├── about.php            About HerdLink Mandera
├── animals.php          Animals CRUD (Faiza Hassan Aden)
├── contact.php          Contact form (no database needed)
├── includes/
│   ├── header.php       Shared header (every page)
│   ├── footer.php       Shared footer (every page)
│   └── db.php           Database connection, written once
├── css/
│   └── style.css        The only stylesheet
├── js/
│   └── main.js          Live search, live validation, herd value
│                        calculator, show/hide, delete confirm
├── database/
│   ├── schema.sql       Creates herdlink: herders, animals, grazing_routes
│   └── seed.sql         6 herders, 14 animals, 6 grazing routes
└── README.md            This file
```

## Tech

Plain PHP, JavaScript and MySQL only. No frameworks, no Bootstrap JavaScript,
no site builders.
