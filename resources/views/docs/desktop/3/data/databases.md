---
title: Databases
order: 100
---

Your app keeps its data in a SQLite database on the user's computer. Eloquent, migrations and the query builder work as you know them, and there is nothing to configure:

```php
$notes = Note::latest()->take(20)->get();
```

## Where the database lives

Inside your app, the default connection is `sqlite`, and it points at a file in your app's storage folder:

```
~/Library/Application Support/<bundle id>/database/database.sqlite
```

This is so whatever your `.env` says, and the app never touches your project's database. Every PHP of your app opens this same file: your components, [async tasks](../background-work/async-tasks), [jobs](../background-work/jobs), [scheduled tasks](../background-work/scheduling) and [PHP child processes](../background-work/child-processes).

## Migrations

Your app runs your migrations as it launches: the first time, and again whenever you ship a new version. A development build runs them at every launch.

A migration that fails is logged, the app starts without it, and it is tried again at the next launch. Keep migrations quick: one that has not finished after five minutes stops the launch.

## Seeding data with migrations

Your app may need some data to start with, such as a few categories. Insert it in a migration:

```shell
php artisan make:migration seed_categories
```

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Work', 'color' => '#3B82F6'],
            ['name' => 'Personal', 'color' => '#10B981'],
        ]);
    }
};
```

Laravel runs each migration once, so your user's changes to these categories are kept. If you would like to add data in a new version of your app, ship another migration.

You may keep a larger set in a file in `resources`, and insert it in chunks:

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    public function up(): void
    {
        $cities = File::json(resource_path('data/cities.json'));

        DB::transaction(function () use ($cities) {
            foreach (array_chunk($cities, 1000) as $chunk) {
                DB::table('cities')->insert($chunk);
            }
        });
    }
};
```

The transaction leaves no rows behind when an insert fails, so the next launch can try the migration again.

Sample data that only you need belongs in a seeder, which you run with `native:db seed`.

## Your development database

`php artisan native:db` runs Laravel's database commands on the database of your development build, from your terminal:

```shell
php artisan native:db migrate            # migrate
php artisan native:db fresh              # drop every table, then migrate
php artisan native:db seed               # db:seed
php artisan native:db seed DemoSeeder    # db:seed with the seeder you name
php artisan native:db wipe               # drop every table
```

Each action runs the Laravel command of the same name, and takes its options:

| Action | Options |
|---|---|
| `migrate` | `--seed`, `--seeder=`, `--step`, `--pretend`, `--force` |
| `fresh` | `--seed`, `--seeder=`, `--drop-views`, `--force` |
| `seed` | a seeder class, or `--class=`, and `--force` |
| `wipe` | `--drop-views`, `--force` |

The database exists once your app has launched in development, see [Development](../getting-started/development). While your app runs, `migrate` and `seed` work as usual. `fresh` and `wipe` ask first, as your app would keep running against tables that are gone. Quit the app first, or pass `--force` and restart it afterwards.

Inside your app, use Laravel's commands, such as `Artisan::call('migrate')`.

## One file, many writers

Since several PHPs write the one file at once, the SQLite connection is set up for it:

| Setting | Value | What it does |
|---|---|---|
| `journal_mode` | `wal` | Readers and a writer never block each other |
| `synchronous` | `normal` | Commits are fast. A power cut may lose the last few, and the file stays whole |
| `busy_timeout` | `5000` | A write waits up to 5 seconds for another one to finish |
| `transaction_mode` | `IMMEDIATE` | A transaction takes the write lock as it begins |

A value your `config/database.php` sets for one of these keys is replaced inside the app, with a warning in your log.

A transaction holds the write lock until its commit, and every other write in your app waits for it, so keep transactions short. A write that waits longer than 5 seconds fails with "database is locked". The newest commits can sit in the `database.sqlite-wal` file beside the database while the app runs, so quit the app before you copy the database.

## Things to keep in mind

- **Settings live in the same database.** `migrate:fresh` and `native:db fresh` drop the [settings](settings) table along with your tables.
- **The jobs tables come with the package.** `jobs`, `job_batches` and `failed_jobs` are created at launch, when your app has none. See [Jobs](../background-work/jobs#the-jobs-tables).

## Testing

Outside your app nothing changes. Your tests run against the database your test configuration names, as with any Laravel app.
