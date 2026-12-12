---
title: Gallery
order: 5
---

Everything in these windows is built from the elements of this section and of [Layout](../layout/stacks), with [layout classes](../layout/layout-classes) and no web view. The controls are the Mac's own, and the rest is rows, columns, dividers and classes.

Most windows keep the look of the Mac, and the board and the stats show that the look is yours to set. Every window works in light and dark, and follows the appearance you read these docs in.

## Settings

<x-docs.gallery-window name="settings" alt="A settings pane in the style of System Settings, with a sidebar and grouped boxes of controls" />

The sidebar is a column of rows under a search [input](text-inputs). Each grouped box is a [column](../layout/stacks#column) with a background and a border, and its rows, split by [dividers](../layout/stacks#divider), hold a [button group](choices#button-groups-and-tab-rows), a [select](choices#selects), [radio buttons](choices#radio-buttons), a [slider](values-and-dates#sliders) between two [icons](text-and-images#icons) and two [toggles](choices#toggles-and-checkboxes).

## Reader

<x-docs.gallery-window name="reader" alt="A reader in three columns: a list of feeds, a list of articles and the open article" />

The sources are a [list](lists) of [list items](lists#list-items), each with an icon and a count. In the middle, each article is built from a [row](../layout/stacks#row), a [circle](shapes-and-canvas#rects-and-circles) for the unread dot and three [texts](text-and-images#text), and the open article is a [lazy stack](lists#lazy-stacks) of an [image](text-and-images#images) and paragraphs under a row of [ghost buttons](buttons#variants-and-sizes).

## Chat

<x-docs.gallery-window name="chat" alt="A group chat with message bubbles, round avatars and a field to write a message" />

The messages are a [list](lists) that opens scrolled to the newest, above an [input](text-inputs) that takes a [round box from its classes](text-inputs#the-box-of-an-input) and a send [button](buttons). A bubble is a [text](text-and-images#text) with padding, a fill and round corners, and the messages you send sit at the right of their [row](../layout/stacks#row).

## Photo library

<x-docs.gallery-window name="library" alt="A photo library with filters above a grid of photos, one of them selected" />

A [button group](choices#button-groups-and-tab-rows) and a search [input](text-inputs) sit in the bar at the top, and a row of [chips](choices#chips) filters the [grid](lists#grids) of photos below it. Each cell is a [stack](../layout/stacks#stack) that lays a heart [icon](text-and-images#icons) over the corner of an [image](text-and-images#images), and a [slider](values-and-dates#sliders) at the bottom sets the zoom.

## Project board

<x-docs.gallery-window name="board" alt="A project board in a style of its own, with columns of cards that carry labels, progress and avatars" />

The board takes its warm page, columns with round corners, white cards and heavier type from [classes](../layout/layout-classes), and "New card" is a [pressable](buttons#pressable) in the board's own colors. Each card holds labels made of [text](text-and-images#text) with a tint and round corners, a [progress bar](values-and-dates#progress-bars) in the board's orange and round avatars, and each column counts its cards with a [badge](text-and-images#badges).

## Inspector

<x-docs.gallery-window name="inspector" alt="A design tool with a list of layers, an artboard with a selected card and an inspector" />

Beside the layers and the artboard, the inspector has a [tab row](choices#button-groups-and-tab-rows), number [inputs with a prefix](text-inputs#icons-prefixes-and-limits), a [slider](values-and-dates#sliders), color swatches made of [circles](shapes-and-canvas#rects-and-circles), a [select](choices#selects), a [checkbox](choices#toggles-and-checkboxes) and two [accordions](disclosure-and-paging#accordions). The artboard is a [canvas](shapes-and-canvas#canvas) of rects and circles with a [line](shapes-and-canvas#lines) that measures a gap, and its card takes its fill and corners from the inspector.

## Command palette

<x-docs.gallery-window name="palette" alt="A notes app with a command palette open over it, showing commands and notes that match a search" />

The command palette is a [modal](sheets-and-popovers) open over a notes app. It holds an [input with no border](text-inputs#the-box-of-an-input) and results grouped under small headings, and each key of a shortcut is a [text](text-and-images#text) with padding, a border and small corners.

## Stats

<x-docs.gallery-window name="stats" alt="A stats view in a style of its own, with tiles of figures, a bar chart of daily users and a list of top screens" />

Each tile pairs an [icon](text-and-images#icons) and a large figure with a [badge](text-and-images#badges) for the change, or with a [progress bar](values-and-dates#progress-bars) for the goal, and the chart is a [canvas](shapes-and-canvas#canvas) of rects and [lines](shapes-and-canvas#lines). The header keeps the system's own [activity indicator](values-and-dates#activity-indicators), [button group](choices#button-groups-and-tab-rows) and [date picker](values-and-dates#date-pickers) on a page with a style of its own.
