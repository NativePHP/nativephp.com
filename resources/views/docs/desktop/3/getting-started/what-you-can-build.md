---
title: What You Can Build
order: 2
---

Everything in these windows is built from the [elements](../edge-components/text-and-images) and [layouts](../layout/stacks) in these docs, with [layout classes](../layout/layout-classes) and no web view. The controls are the Mac's own, and the rest is rows, columns, dividers and classes.

Most windows keep the look of the Mac, and the board and the stats show that the look is yours to set. Every window works in light and dark, and follows the appearance you read these docs in.

## Settings

<x-docs.gallery-window name="settings" alt="A settings pane in the style of System Settings, with a sidebar and grouped boxes of controls" />

The sidebar is a column of rows under a search [input](../edge-components/text-inputs). Each grouped box is a [column](../layout/stacks#column) with a background and a border, and its rows, split by [dividers](../layout/stacks#divider), hold a [button group](../edge-components/choices#button-groups-and-tab-rows), a [select](../edge-components/choices#selects), [radio buttons](../edge-components/choices#radio-buttons), a [slider](../edge-components/values-and-dates#sliders) between two [icons](../edge-components/text-and-images#icons) and two [toggles](../edge-components/choices#toggles-and-checkboxes).

## Reader

<x-docs.gallery-window name="reader" alt="A reader in three columns: a list of feeds, a list of articles and the open article" />

The sources are a [list](../edge-components/lists) of [list items](../edge-components/lists#list-items), each with an icon and a count. In the middle, each article is built from a [row](../layout/stacks#row), a [circle](../edge-components/shapes-and-canvas#rects-and-circles) for the unread dot and three [texts](../edge-components/text-and-images#text), and the open article is a [lazy stack](../edge-components/lists#lazy-stacks) of an [image](../edge-components/text-and-images#images) and paragraphs under a row of [ghost buttons](../edge-components/buttons#variants-and-sizes).

## Chat

<x-docs.gallery-window name="chat" alt="A group chat with message bubbles, round avatars and a field to write a message" />

The messages are a [list](../edge-components/lists) that opens scrolled to the newest, above an [input](../edge-components/text-inputs) that takes a [round box from its classes](../edge-components/text-inputs#the-box-of-an-input) and a send [button](../edge-components/buttons). A bubble is a [text](../edge-components/text-and-images#text) with padding, a fill and round corners, and the messages you send sit at the right of their [row](../layout/stacks#row).

## Photo library

<x-docs.gallery-window name="library" alt="A photo library with filters above a grid of photos, one of them selected" />

A [button group](../edge-components/choices#button-groups-and-tab-rows) and a search [input](../edge-components/text-inputs) sit in the bar at the top, and a row of [chips](../edge-components/choices#chips) filters the [grid](../edge-components/lists#grids) of photos below it. Each cell is a [stack](../layout/stacks#stack) that lays a heart [icon](../edge-components/text-and-images#icons) over the corner of an [image](../edge-components/text-and-images#images), and a [slider](../edge-components/values-and-dates#sliders) at the bottom sets the zoom.

## Project board

<x-docs.gallery-window name="board" alt="A project board in a style of its own, with columns of cards that carry labels, progress and avatars" />

The board takes its warm page, columns with round corners, white cards and heavier type from [classes](../layout/layout-classes), and "New card" is a [pressable](../edge-components/buttons#pressable) in the board's own colors. Each card holds labels made of [text](../edge-components/text-and-images#text) with a tint and round corners, a [progress bar](../edge-components/values-and-dates#progress-bars) in the board's orange and round avatars, and each column counts its cards with a [badge](../edge-components/text-and-images#badges).

## Inspector

<x-docs.gallery-window name="inspector" alt="A design tool with a list of layers, an artboard with a selected card and an inspector" />

Beside the layers and the artboard, the inspector has a [tab row](../edge-components/choices#button-groups-and-tab-rows), number [inputs with a prefix](../edge-components/text-inputs#icons-prefixes-and-limits), a [slider](../edge-components/values-and-dates#sliders), color swatches made of [circles](../edge-components/shapes-and-canvas#rects-and-circles), a [select](../edge-components/choices#selects), a [checkbox](../edge-components/choices#toggles-and-checkboxes) and two [accordions](../edge-components/disclosure-and-paging#accordions). The artboard is a [canvas](../edge-components/shapes-and-canvas#canvas) of rects and circles with a [line](../edge-components/shapes-and-canvas#lines) that measures a gap, and its card takes its fill and corners from the inspector.

## Command palette

<x-docs.gallery-window name="palette" alt="A notes app with a command palette open over it, showing commands and notes that match a search" />

The command palette is a [modal](../edge-components/sheets-and-popovers) open over a notes app. It holds an [input with no border](../edge-components/text-inputs#the-box-of-an-input) and results grouped under small headings, and each key of a shortcut is a [text](../edge-components/text-and-images#text) with padding, a border and small corners.

## Stats

<x-docs.gallery-window name="stats" alt="A stats view in a style of its own, with tiles of figures, a bar chart of daily users and a list of top screens" />

Each tile pairs an [icon](../edge-components/text-and-images#icons) and a large figure with a [badge](../edge-components/text-and-images#badges) for the change, or with a [progress bar](../edge-components/values-and-dates#progress-bars) for the goal, and the chart is a [canvas](../edge-components/shapes-and-canvas#canvas) of rects and [lines](../edge-components/shapes-and-canvas#lines). The header keeps the system's own [activity indicator](../edge-components/values-and-dates#activity-indicators), [button group](../edge-components/choices#button-groups-and-tab-rows) and [date picker](../edge-components/values-and-dates#date-pickers) on a page with a style of its own.

## Menu bar panel

<x-docs.gallery-window name="menubar-panel" alt="A focus timer in a panel under its icon in the menu bar, with a dial of dots around the time left, buttons to pause and skip, and the sessions finished today" />

A [menu bar item](../desktop-features/menu-bar-apps#a-panel) shows this panel under its icon, in the Mac's popover material from `vibrancy('popover')`. The dial is a [canvas](../edge-components/shapes-and-canvas#canvas) of sixty [circles](../edge-components/shapes-and-canvas#rects-and-circles), with the time in `font-rounded` laid over it by a [stack](../layout/stacks#stack). The two buttons are [pressables](../edge-components/buttons#pressable) with a fill of their own. [Menu Bar Apps](../desktop-features/menu-bar-apps#recipe-a-focus-timer) has a recipe for a simpler timer.

## Menu bar menu

<x-docs.gallery-window name="menubar-menu" alt="The menu of a builds item, open under its icon in the menu bar, with headings, items with icons and shortcuts, a submenu, recent builds with a line of detail under each, and check marks" />

A [menu bar item](../desktop-features/menu-bar-apps#a-menu) may open a [menu](../desktop-features/menus) in place of a panel. This one is a menu class with a `heading()` over each group, items with an `icon()` and a `hotkey()`, a `submenu()`, a `sublabel()` under each build, two `checkbox()` items and the Quit [role](../desktop-features/menus#roles). The Mac draws it in the light or dark look of the menu bar, so it looks and works as every other menu does.
