# Order Comments Report

Sweetwater web programmer test, written in plain PHP.
The original instructions are in [ASSIGNMENT.md](ASSIGNMENT.md).

## Setup

You need PHP 8+ and MySQL 8+.

1. Create the database and import the data:

   ```bash
   mysql -u root -e "CREATE DATABASE sweetwater CHARACTER SET utf8mb4;"
   mysql -u root sweetwater --init-command="SET SESSION sql_mode=''" < sweetwater_test.sql
   ```

   Newer MySQL versions rejected the `0000-00-00` dates in the SQL file because
   of strict mode, so the import turns strict mode off for that one session.

2. Copy the config file and add your database credentials:

   ```bash
   cp config.example.php config.php
   ```

   `config.php` is in `.gitignore` so credentials don't get committed.

3. Start the server and open http://localhost:8000/shipdates.php

   ```bash
   php -S localhost:8000
   ```

## Files

- `index.php`: home page (just a placeholder for now)
- `config.example.php`: config template, copy it to `config.php`
- `db.php`: database connection
- `functions.php`: the actual logic
- `shipdates.php`: Task 2 page
- `tests/extract_ship_date_test.php`: tests for the ship date parsing

## Task 2: Expected ship dates

The page shows every order, its comment, and its current ship date. Clicking
**Populate ship dates** finds the date in each comment, saves it, and shows
how many rows were updated, had no date, or had a date that couldn't be read.

### Decisions

- **It runs on a button click, not on page load.** Just viewing a page
  shouldn't change data.
- **Only the date right after "Expected Ship Date:" is used.** Some comments
  have other dates in them ("Pick up 9/5/18", "9/11/2018") that aren't ship
  dates.
- **The label can be anywhere in the comment.** A couple of comments have it
  at the end of a sentence instead of on its own line, and some gift orders
  have more text after the date.
- **Regex finds the date, `checkdate()` validates it.** Without the check,
  PHP would turn an impossible date like 02/30/18 into March 2 without any
  error.
- **Updates use a prepared statement**, so values never go straight into the
  SQL (no SQL injection), and the query is only prepared once.
- **All updates run in one transaction.** If something fails halfway, nothing
  is saved.
- **It's safe to run more than once.** It just writes the same dates again.
  Refreshing after clicking re-runs it, which is harmless.
- **"Unreadable" is counted separately from "no date".** The data doesn't have
  any, but if a bad date shows up it gets reported instead of skipped quietly.

### Assumptions

- Dates are month/day/year.
- Two-digit years are 20YY.
- A four-digit year doesn't match the format and is treated as no date.
- The time is saved as 00:00:00 since the comments only have dates.

### Testing

```bash
php tests/extract_ship_date_test.php
```

The tests use real comments from the data plus a few made-up edge cases.
I also removed the `checkdate()` call once to make sure the impossible-date
test actually failed, then put it back.

On the page I got 319 updated, 76 with no date, and 0 unreadable, which
matches a count run directly in MySQL. To reset the data, run the import
command again.

## Other decisions

- **Plain PHP, no framework.** The project is small and the assignment asks 
  to see my own code, so a framework like Laravel felt a bit more than the 
  task needed.
- **No JavaScript and almost no styling.** Everything happens in PHP before
  the page is sent.
- **Comments are shown exactly as stored**, escaped with `htmlspecialchars()`
  so they can't inject HTML.
