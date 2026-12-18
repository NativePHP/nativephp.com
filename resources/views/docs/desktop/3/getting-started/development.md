---
title: Development
order: 7
---

## Running your app

`native:run` copies your app into the platform's project, builds it and opens it:

```shell
php artisan native:run mac
```

| Option | What it does |
|---|---|
| `--watch`, `-W` | Starts hot reload once the app is open, as `native:watch` does |
| `--no-build` | Opens the app that was built last, without building it again |
| `-v` | Prints every line of the build as it happens |

Running it again quits the copy that is open and opens the new build. `native:run` makes a development build: it adds `.dev` to your app id, so `com.example.uptime` runs as `com.example.uptime.dev`, with its data apart from a released copy of your app. You never add `.dev` yourself. See [Project Structure](../getting-started/project-structure).

A development build runs as one copy at a time, as Mac apps do. If you open it while a copy is already running, the running copy comes to the front and the new one quits. When the running copy was built in another folder, such as a second checkout of your app, `native:run` brings that copy to the front and says so. Quit it to run your new build.

## Hot reload

While your app runs, start the watcher in another terminal, or pass `--watch` to `native:run`:

```shell
php artisan native:watch mac
```

The watcher copies each file you save into the running app. What happens next depends on the file:

- **A Blade view** renders again in place. Your components keep their state.
- **Any other PHP file** reloads your app's PHP. Each window stays open and mounts its component again, so the components start from fresh state.

The watcher looks at `app`, `resources`, `routes` and `config`. You may change the folders under `hot_reload` in [Configuration](../getting-started/configuration). A [bundled file](../data/bundled-files) you change in those folders is copied to its place in the app. Run `native:run` again after you change any of these:

- `.env`, `composer.json` or anything in `vendor`
- `boot()` or `phpIni()` in your app's provider. `boot()` runs once, when the app starts, and never after a reload
- The `dock`, `deeplink_scheme` or `document_types` options, which are written into the app when it is built
- The `bundle` list of your bundled files

Menus and menu bar items come back after a reload, with their callbacks. A window keeps the size and position it has, so a size you change in `routes/desktop.php` shows the next time that window opens.

## Errors, dumps and logs

When something goes wrong, see [Debugging](../getting-started/debugging) for the error screen, the Develop menu, the dump window, `dd()` and your app's logs.

## Artisan on your machine

Commands you run in your terminal, `tinker` included, run on the PHP of your machine, outside your app. The desktop facades have no app to talk to there, and a job you dispatch from there goes to your project's job connection and never reaches your app.

To work on your app's database, use `native:db`, which runs Laravel's database commands on the database of your development build:

```shell
php artisan native:db migrate
php artisan native:db fresh --seed
```

See [Databases](../data/databases).

## Reference

| Command | What it does |
|---|---|
| `native:install mac` | Installs the project for a platform and the PHP your app runs on. See [Installation](../getting-started/installation) |
| `native:run mac` | Builds your app and opens it |
| `native:watch mac` | Copies your changes into the running app |
| `native:debug` | Prints a report of your setup to paste into an issue. `--json` prints it as JSON. See [Debugging](../getting-started/debugging#the-debug-report) |
| `native:db` | Runs `migrate`, `fresh`, `seed` or `wipe` on your development build's database |
| `native:make-callback` | Writes a callback class to `app/Callbacks`. See [Responding to Events](../the-basics/responding-to-events) |
| `native:make-event` | Writes an event class that components can hear. See [Responding to Events](../the-basics/responding-to-events) |

## See also

- [Debugging](../getting-started/debugging): the error screen, dumps and the logs.
- [Project Structure](../getting-started/project-structure): where your app keeps its data.
- [Configuration](../getting-started/configuration): the `hot_reload` options and the rest.
- [Databases](../data/databases): `native:db` and your app's database.
