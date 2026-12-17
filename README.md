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

3. Start the server and open http://localhost:8000

   ```bash
   php -S localhost:8000
   ```

## Files

- `index.php`: home page with links to both tasks
- `config.example.php`: config template, copy it to `config.php`
- `db.php`: database connection
- `functions.php`: the actual logic
- `report.php`: Task 1 page
- `shipdates.php`: Task 2 page
- `tests/extract_ship_date_test.php`: tests for the ship date parsing

## Task 1: Comments report

The report shows every comment grouped into candy, call me / don't call me,
who referred me, signature, and miscellaneous. The bar at the top links to each
section and stays visible while scrolling.

### How it works

Each category has a list of words and phrases. A comment goes in a category
if it contains any of them as whole words, ignoring case. Comments that don't
match any category go in Miscellaneous.

### Decisions

- **A comment can be in more than one section.** Each category is checked
  on its own, as was decided by Sweetwater. So the section counts add up to more
  than the total.
- **Whole-word matching**, so "sign" doesn't match "designed" and "refer"
  doesn't match "prefer".
- **Phrases instead of single words for calls.** The word "call" alone
  matched things like "thank you for the phone call" and "I will try to call
  tomorrow", which aren't requests. Phrases like "call me" and "do not call"
  only match actual requests per my view of the data.
- **"Call me / don't call me" covers any contact preference**, not just
  phone calls. So "contact me", "Email is the best way to contact me" and
  "don't try to contact me and sell me stuff" are included, since they say
  whether or how the customer wants to be contacted.
- **Referrals include people, online sources and products.** That covers
  "told me about", "heard about", Google, YouTube, Reddit, internet searches,
  magazines, and two comments where a sales rep referred them to a product.
  The online sources were confirmed by Sweetwater, and the sales rep ones I
  thought broadly fit as well.
- **Two Spanish comments are included in the call section.** I speak Spanish,
  and both ask to be contacted via phone ("Llámame" and "comunicarse a mi móvil").
- **"sweet" isn't a candy word**, because it would match every "Sweetwater".

### Limitations

The word lists were built by reading through this data, so a few phrases
only exist to catch one specific comment. New comments worded differently
could end up in Miscellaneous. Keyword matching can't really understand
meaning, so there will always be some edge cases.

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
- Rows without a ship date keep `0000-00-00 00:00:00`. I didn't change the
  table, but in a real project I'd make the column nullable and use NULL for
  "no date", since newer MySQL versions reject zero dates in strict mode, and
  NULL is the standard way to store no value.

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
  to see my own code, so a framework like Laravel felt like more than the
  task needed.
- **No JavaScript and almost no styling.** Everything happens in PHP before
  the page is sent. The only CSS is a few lines for the report's nav bar.
- **Comments are shown exactly as stored**, escaped with `htmlspecialchars()`
  so they can't inject HTML.
