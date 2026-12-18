# Book Management System

A small web application that lets a librarian or administrator keep a record of books: add, view, search, update and delete them. Built by **Group (number)** for the Team Collaboration with Git and GitHub laboratory activity (ITEW4).

## Features

- Add, list, edit and delete books (delete asks for confirmation)
- Search by title or author and filter by category
- Add and list categories (stored in their own table)
- Input validation, CSRF protection, escaped output and PDO prepared statements
- Runs with one command using Docker Compose

## Tech Stack

PHP 8.2 (Apache) · MySQL 8.0 · phpMyAdmin · Docker and Docker Compose · Git and GitHub

## Team Members and Roles

| Member | GitHub username | Role | Main work |
|---|---|---|---|
| Dagon, John Winloyd S. | @TheGon67 | Project Lead / Repo Maintainer, Database Engineer, DevOps / Docker Engineer, QA / Documentation | Repository setup, Docker, database, List Books, Categories, Home page, testing, README |
| Dalde, Leanne Janelle B. | @(username) | Backend Developer A | Validation helper, Add Book |
| Alvarez, Kian Clark P. | @(username) | Backend Developer B | Delete Book, Edit Book |
| Cabaluna, Richardson C. | @(username) | Frontend / UI Developer | Layout, CSS, JavaScript, Search and Filter |

The full task plan is in [`PLAN.md`](PLAN.md).

## Setup (run it with Docker)

Requirements: Git and Docker Desktop (running).

```bash
git clone https://github.com/TheGon67/BookManagementCCS112.git
cd BookManagementCCS112
cp .env.example .env
docker compose up -d --build
```

| Service | URL |
|---|---|
| Application | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 (server `db`, user and password from `.env`) |

Stop the project: `docker compose down`
Reset the database: `docker compose down -v`, then `docker compose up -d --build`

## Environment Variables

Copy `.env.example` to `.env` and change the passwords. **Never commit `.env`.**

| Variable | Meaning |
|---|---|
| `DB_NAME` | Database name |
| `DB_USER` / `DB_PASSWORD` | Application database user |
| `DB_ROOT_PASSWORD` | MySQL root password |

The application connects to the database host `db` (the Docker service name), not `localhost`.

## Project Structure

```
BookManagementCCS112/
├── docker-compose.yml
├── Dockerfile
├── .env.example
├── .gitignore
├── .gitattributes
├── README.md
├── PLAN.md
├── image.png ... image-5.png   (screenshots)
├── database/
│   └── init.sql
└── src/
    ├── index.php
    ├── config/db.php
    ├── includes/
    │   ├── helpers.php
    │   ├── header.php
    │   ├── footer.php
    │   └── validation.php
    ├── books/
    │   ├── list.php
    │   ├── add.php
    │   ├── edit.php
    │   └── delete.php
    ├── categories/
    │   ├── index.php
    │   └── add.php
    └── assets/
        ├── css/style.css
        └── js/script.js
```

## Screenshots

| Page | Screenshot |
|---|---|
| Home | <img src="image.png" width="400" alt="Home page"> |
| Book list with search | <img src="image-1.png" width="400" alt="Book list"> |
| Add book | <img src="image-2.png" width="400" alt="Add book"> |
| Categories | <img src="image-3.png" width="400" alt="Categories"> |

## Git Workflow

- Feature branches (`feature/<name>`, `fix/<name>`); nobody pushes directly to `main`
- Every Pull Request needs 1 approval from another member
- Review rotation: Cabaluna reviews Dagon, Dagon reviews Dalde, Dalde reviews Alvarez, Alvarez reviews Cabaluna
- Tasks tracked with GitHub Issues and a Projects board (To Do, In Progress, In Review, Done)

## Merge Conflict Log

**What happened:** Dagon (`feature/homepage-title`) and Alvarez (`fix/homepage-heading`) both edited the `<h1>` line in `src/index.php`. Dagon's Pull Request was merged first, so Alvarez's Pull Request showed a conflict.

**Dagon's change:** `<h1>Library Book Management System</h1>`

**Alvarez's change:** `<h1>Welcome to the Book Management System</h1>`

**Conflict screenshot:**

<img src="image-4.png" width="600" alt="Merge conflict in src/index.php">

**Resolution screenshot:**

<img src="image-5.png" width="600" alt="Conflict resolved in src/index.php">

**How we resolved it:** Alvarez pulled the latest `main` into the branch, kept one combined heading, `<h1>Welcome to the Library Book Management System</h1>`, removed the conflict markers, and pushed the fix. The Pull Request was then approved by Dagon and merged into `main`.