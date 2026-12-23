---
title: Agent Access
order: 9
---

Agent Access lets your coding agent, such as Claude Code, Cursor or Codex, read your app while it runs: its dumps, the error screen each window shows, its windows, its logs and its database. It works through [Laravel Boost](https://laravel.com/docs/boost), which gives your agent a debugging skill for desktop apps and Boost's MCP server.

## Turning it on

In a development build with `APP_DEBUG` on, choose **Agent Access** from the [Develop menu](../getting-started/debugging#the-develop-menu). The window lists what is left to set up: installing Boost, setting it up for your agents with the debugging skill, and keeping that skill up to date. Each step has a button that asks before it runs its command in your project. Setting up Boost also adds `supernative/desktop` to your `boost.json`, so Boost installs the debugging skill with the rest. Once Boost is set up, the window also offers to add NativePHP's docs server to each of your agents, so they can search these docs while they work. Choose **Add Docs Search** to add it.

<x-docs.gallery-window name="agent-access" alt="The Agent Access window, with the Let agents read this app switch on and when an agent last asked, the Setup steps for Laravel Boost, the agents it is set up for and the desktop debugging skill, each marked done, and what agents can read: dumps, errors and windows, the logs, the database and the release build" />

The welcome screen of a new app opens the same window from its **Set up Agent Access** row, and shows a check on that row once every step is done. In a build without Agent Access, the row says how to start one.

Once the setup changes, restart your agent, as it loads its skills and MCP servers when a session starts.

If you would like to choose the agents yourself, run Boost's installer in a terminal, and choose `supernative/desktop` when it asks which third-party guidelines and skills to install:

```shell
php artisan boost:install
```

To stop your agent reading the running app, turn off **Let agents read this app** in the window. Your agent can still read the logs and the database, since those are files on your Mac.

## What your agent can read

The debugging skill teaches your agent these commands, which it runs from your project's folder while your app runs from `native:run`:

| Command | What it reads |
|---|---|
| `native:errors` | The error screen of each window that shows one, in Markdown |
| `native:dumps` | The latest dumps, newest first, with the file and line that called `dump()` |
| `native:logs` | The end of Laravel's log, or the last error with `--errors` |
| `native:state` | The windows, the PHP children, the async task workers, the job workers and the scheduled runs |
| `native:apps` | The development builds that run on your Mac |

You may run them yourself too. To watch dumps as they come in, run `php artisan native:dumps --follow` in a second terminal.

Without `--app`, a command reads your project's development build. To read another app, pass `--app=` with an id that `native:apps` lists:

```shell
php artisan native:errors --app=com.example.notes.dev
```

Your app keeps its data in a separate SQLite file, not in your project's database. Boost's `database-schema` and `database-query` tools read it through the `nativephp` connection, which only reads.

## The release build

A build from `native:build` is your app's release build. It has your app's own id, where the development build adds `.dev` to it, so the two keep their data and their logs apart. When this Mac has a release build of your app, the window's **Release build** line says so, and your agent can read it too: `native:logs --release` reads its logs, and the `nativephp_release` connection reads its database. Both only read.

## What it never does

None of the commands changes your app or runs code in it. A build from `native:build` has no Develop menu and no Agent Access.

Dumps, logs and data can hold sensitive values. They leave your Mac only when your agent reads them and sends them to its model.
