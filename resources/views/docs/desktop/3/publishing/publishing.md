---
title: Publishing
order: 100
---

SuperNative Desktop builds your app for your own Mac. Building a copy you can hand to your users is coming.

## What you can build

`php artisan native:run mac` builds a development copy of your app and opens it. See [Development](../getting-started/development) for how it fits your daily work. The app it builds is in your project, under your app's name:

```
nativephp/mac/build/Build/Products/Debug/Invoicer.app
```

Each build carries what `config/native/desktop.php` says about your app:

| What | Config key | From `.env` |
|---|---|---|
| The bundle identifier, such as `com.example.invoicer` | `app_id` | `NATIVEPHP_APP_ID` |
| The version macOS shows, such as `1.2.0` | `version` | `NATIVEPHP_APP_VERSION` |
| The build number, a whole number that goes up with every release | `version_code` | `NATIVEPHP_APP_VERSION_CODE` |

The app is named after `APP_NAME`, here `Invoicer`, and carries the icon in your `public` folder. See [Your app's name and icon](../getting-started/project-structure#your-apps-name-and-icon). A development build adds `-dev` to the version, as in `1.2.0-dev`, so it never passes for a copy you released.

A development build carries your project's code, its `vendor` folder and your `.env` file. Read [Security](../digging-deeper/security) before you share one with anyone.

## What is coming

These are not built yet:

- A release build of your app, to hand to your users.
- Signing and notarizing, so your users' Macs open your app without a warning.
- Updates, so a new version reaches your users by itself.
