---
title: Databases
order: 100
---

Your app keeps its data in a SQLite database of its own, on the user's computer. Eloquent, migrations and the query builder work as you know them, and there is nothing to configure:

```php
$notes = Note::latest()->take(20)->get();
```

## Where the database lives

Inside your app, the default connection is `sqlite`, and it points at a file in your app's storage folder:

```
~/Library/Application Support/<bundle id>/database/database.sqlite
```

This holds whatever your `.env` says, since a desktop app has no database server to reach. The app creates the file when it is missing. Your project's own database, the one your `.env` names, is never touched by the app.

Every PHP of your app opens this same file: your screens, [async tasks](../background-work/async-tasks), [jobs](../background-work/jobs), [scheduled tasks](../background-work/scheduling) and [PHP child processes](../background-work/child-processes). A row one of them writes, the others read.

## Migrations

Your app runs your migrations as it launches: the first time, and again whenever you ship a new version. A development build runs them at every launch. So a user who updates your app gets your new tables before your code first touches them.

A migration that fails is logged, and the app starts without it. It is tried again at the next launch. Keep migrations quick: one that has not finished after five minutes stops the launch.

## Your development database

`php artisan native:db` runs Laravel's database commands on the database of your development build, from your terminal:

```bash
php artisan native:db migrate            # migrate
php artisan native:db fresh              # drop every table, then migrate
php artisan native:db seed               # db:seed
php artisan native:db seed DemoSeeder    # db:seed with the seeder you name
php artisan native:db wipe               # drop every table
```

Each action runs Laravel's own command, so what it does and what it prints are Laravel's. It names the file first:

```
   INFO  Using the app's development database:

  /Users/you/Library/Application Support/com.example.notes.dev/database/database.sqlite
```

The options you know from Laravel's commands work where they belong:

| Action | Options |
|---|---|
| `migrate` | `--seed`, `--seeder=`, `--step`, `--pretend`, `--force` |
| `fresh` | `--seed`, `--seeder=`, `--drop-views`, `--force` |
| `seed` | a seeder class, or `--class=`, and `--force` |
| `wipe` | `--drop-views`, `--force` |

The database exists once your app has launched in development, see [Development](../getting-started/development). Before that, the command says so and changes nothing.

While your app runs, `migrate` and `seed` work as usual, and the app sees the new rows on its next query. `fresh` and `wipe` ask first, since your screens, workers and schedule would keep running against tables that are gone. Quit the app first, or pass `--force` and restart it afterwards.

Inside your app, use Laravel's own commands, such as `Artisan::call('migrate')`. They already work on the app's database.

## One file, many writers

Since several PHPs write the one file at once, SuperNative Desktop sets up the SQLite connection for it:

| Setting | Value | What it does |
|---|---|---|
| `journal_mode` | `wal` | Readers and a writer never block each other |
| `synchronous` | `normal` | Commits are fast. A power cut may lose the last few, and the file stays whole |
| `busy_timeout` | `5000` | A write waits up to 5 seconds for another one to finish |
| `transaction_mode` | `IMMEDIATE` | A transaction takes the write lock as it begins |

A value your `config/database.php` sets for one of these keys is replaced inside the app, and your log gets a warning that says which.

A transaction holds the write lock from its first line to its commit, and every other write in your app waits for it. Keep transactions short, and commit before slow work. A write that waits longer than 5 seconds fails with "database is locked".

Next to the database, SQLite keeps a `database.sqlite-wal` and a `database.sqlite-shm` file. The newest commits can still be in the `-wal` file while the app runs, so quit the app before you copy the database.

## Things to keep in mind

- **Settings live in the same database.** `migrate:fresh` and `native:db fresh` drop the [settings](settings) table along with your own.
- **The jobs tables come with the package.** `jobs`, `job_batches` and `failed_jobs` are created at launch, when your app has none. See [Jobs](../background-work/jobs#the-jobs-tables).
- **SQLite only.** Inside your app, the connection is SQLite, whatever driver your `.env` names.

## Testing

Outside your app nothing changes. Your tests run against the database your test configuration names, as with any Laravel app.
