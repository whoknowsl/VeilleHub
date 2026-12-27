# VeilleHub

Web application to manage the daily technology-watch presentations of a class: **topics**, **learners** and **presentations**, with a **statistics** page.

Every morning at 9:15 a learner presents a lesson. VeilleHub replaces the whiteboard and the scattered messages with one database and a simple back-office for trainers.

Project built for the YouCode Safi brief "VeilleHub: design and development of data management for a web application".

## Features

**Topics**
- List of topics with the name of the trainer who proposes them (JOIN)
- Add and edit a topic with server-side validation
- Delete a topic; a clear message explains why it is refused when it has already been presented

**Learners**
- List, add, edit and delete a learner
- Clear message when the email is invalid or already used

**Presentations**
- List with the learner's name and the topic title, from the most recent to the oldest (2 JOIN)
- Schedule a presentation (learner, topic, date); message if the learner already presented this topic
- Grade a presentation (grade out of 20 + feedback) and delete it

**Statistics (home page)**
- Number of learners, topics, presentations and overall average grade
- Average grade per topic, Top 3 learners, number of presentations per category
- Topics never presented and learners without any presentation

## Tech stack

| Area | Tool |
|---|---|
| Back-end | PHP 8, procedural (no classes) |
| Database | MySQL 8 in a Docker container (`veillehub-db`) |
| Data access | PDO, exception mode, utf8mb4, prepared statements |
| Front-end | HTML and CSS provided by the starter kit |
| Local server | PHP built-in server (`php -S`) |
| Workflow | Git / GitHub, at least one commit per day |

## Project structure

```
VeilleHub/
├── config/
│   └── database.php        # the only place where PDO connects to MySQL
├── veillehub-db/
│   ├── schema.sql          # database and 4 tables with all constraints
│   ├── seed.sql            # test data
│   └── veillehub.sql       # final export of the database
├── veillehub-front/
│   ├── index.php           # statistics page
│   ├── sujets/             # index, create, edit, delete
│   ├── apprenants/         # index, create, edit, delete
│   ├── presentations/      # index, create, edit (grade), delete
│   └── assets/style.css
└── README.md
```

## Database

Four tables. A trainer proposes several topics (1:N). A learner presents several topics and a topic is presented by several learners (N:N), through the `presentations` table.

![ERD](docs/erd.png)

| Table | Main columns |
|---|---|
| `trainers` | id, full_name, email (unique) |
| `subjects` | id, title, category, difficulty, description, created_at, trainer_id |
| `learners` | id, full_name, email (unique), class_name (default `A1`) |
| `presentations` | id, learner_id, subject_id, presentation_date, grade, feedback |

Rules enforced by SQL constraints:

- `NOT NULL` on all required fields, `UNIQUE` on the emails
- `category` limited to: front-end, back-end, database, tools, soft skills
- `difficulty` limited to 1, 2 or 3 (`CHECK`)
- `grade` between 0 and 20, and empty (`NULL`) until the presentation is graded (`CHECK`)
- `created_at` defaults to the current date, `class_name` defaults to `A1`
- A learner never presents the same subject twice: `UNIQUE (learner_id, subject_id)`
- Deleting a learner deletes their presentations: `ON DELETE CASCADE`
- A subject that was already presented cannot be deleted: `ON DELETE RESTRICT`
- A trainer who still has subjects cannot be deleted: `ON DELETE RESTRICT`

## Installation

### Requirements

- PHP 8 or later with the `pdo_mysql` extension enabled
- Docker

Check PHP and the extension:

```bash
php -v
php -m | grep -i pdo      # pdo_mysql must be listed
```

If `pdo_mysql` is missing, remove the `;` before `extension=pdo_mysql` in your `php.ini` (find it with `php --ini`).

### 1. Clone the repository

```bash
git clone <repository-url>
cd VeilleHub
```

### 2. Start MySQL in Docker

```bash
docker run --name veillehub-db -e MYSQL_ROOT_PASSWORD=root -p 3307:3306 -d mysql:8.0
docker ps                  # wait about 20 seconds on the first start
```

The next days, restart the existing container with `docker start veillehub-db`.

### 3. Create the database and load the data

```bash
docker exec -i veillehub-db mysql -uroot -proot < veillehub-db/schema.sql
docker exec -i veillehub-db mysql -uroot -proot < veillehub-db/seed.sql
```

The seed inserts 3 trainers, 10 topics, 12 learners and 15 presentations (3 of them not graded), with 2 topics never presented and 1 learner without a presentation.

To replay everything from zero, run the two commands again: `schema.sql` drops and recreates the `veillehub` database.

### 4. Check the connection settings

Open `config/database.php` and make sure the values match your container:

```php
$host = '127.0.0.1';
$port = 3307;
$db   = 'veillehub';
$user = 'root';
$pass = 'root';
```

### 5. Start the application

The server must be started from the `veillehub-front` folder:

```bash
cd veillehub-front
php -S localhost:8000
```

Open http://localhost:8000.

## Useful commands

```bash
# Open the MySQL client
docker exec -it veillehub-db mysql -uroot -proot veillehub

# Export the database
docker exec veillehub-db mysqldump -uroot -proot --databases veillehub > veillehub-db/veillehub.sql

# Check a PHP file for syntax errors
php -l veillehub-front/sujets/create.php
```

## Pages

| URL | Page |
|---|---|
| `/index.php` | Statistics |
| `/sujets/index.php` | Topics list |
| `/apprenants/index.php` | Learners list |
| `/presentations/index.php` | Presentations list |

## Code quality and security

- One centralized PDO connection in `config/database.php` (exception mode, utf8mb4); a clear message is shown if the connection fails
- Every query that contains user data uses `prepare` + `execute`: no variable is concatenated in the SQL
- Every displayed value goes through `htmlspecialchars()`
- Forms are validated on the server side, with clear error messages, and the typed values are kept when there is an error
- Constraint errors (email already used, subject already presented or deleted) show a clear message, never the raw PDO error
- After a successful form, the application redirects to the list with `header('Location: ...')`

## Screenshots

| Statistics | Topics |
|---|---|
| ![Statistics](docs/screenshot-statistics.png) | ![Topics](docs/screenshot-topics.png) |

| Learners | Presentations |
|---|---|
| ![Learners](docs/screenshot-learners.png) | ![Presentations](docs/screenshot-presentations.png) |

## Git workflow

Small commits with clear messages, at least one per day, for example:

```
feat: add schema.sql and seed.sql
feat: connect PHP to MySQL with PDO
feat: topics CRUD with validation
fix: refuse deletion of presented topics with a clear message
```

## Author

Youssef Oudada, YouCode Safi, CODANOVA A1 2026/2027