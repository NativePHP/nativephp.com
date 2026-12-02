---
title: Clipboard
order: 600
---

The `Clipboard` facade reads and writes the system clipboard: plain text, HTML and images.

```php
use SuperNative\Desktop\Facades\Clipboard;

Clipboard::text('https://example.com/invite/abc');

$pasted = Clipboard::text();
```

## Using it

### Text

`text()` reads the plain text, and answers an empty string when the clipboard holds none. `text($text)` copies it and returns what it was given.

### HTML

`html($html)` copies the HTML together with a plain text version of it. Paste into Mail or Pages and the formatting comes along. Paste into Terminal or a search field and the words arrive:

```php
Clipboard::html('<p>Order <b>#1042</b> shipped</p><p>Arrives Friday</p>');

Clipboard::text();   // "Order #1042 shipped\nArrives Friday"
```

The plain text keeps the lines of paragraphs, list items and headings, and puts a tab between the cells of a table row, so a pasted table keeps its columns in a spreadsheet. `html()` with no argument reads the HTML on the clipboard, or an empty string.

### Images

`image()` reads the image on the clipboard as a PNG data URL, or answers `null` when there is no image. `image($image)` copies an image from a full path, a path in the user's home folder, or a data URL:

```php
Clipboard::image(storage_path('charts/revenue.png'));
Clipboard::image('~/Desktop/chart.png');
Clipboard::image('data:image/png;base64,iVBORw0...');
```

A relative path, a missing file or a file that holds no image throws a `ClipboardImageException`, and nothing is copied. Use `storage_path()`, `resource_path()` or `public_path()` to build a full path:

```php
use SuperNative\Desktop\Clipboard\Exceptions\ClipboardImageException;

try {
    Clipboard::image($path);
} catch (ClipboardImageException $e) {
    $this->error = $e->getMessage();
}
```

### Clearing it

Every copy replaces what the clipboard held, so `text()` after `image()` leaves the text and no image. `clear()` empties it:

```php
Clipboard::clear();
```

`Clipboard` is `Conditionable`, so `when()` and `unless()` work:

```php
Clipboard::when($asHtml, fn ($clipboard) => $clipboard->html($summary));
```

### From a job, a task or a child process

The clipboard works the same from a job, an async task and a child process as in a screen. Each call goes straight to the system clipboard, and a `ClipboardImageException` is thrown in the PHP that made the call.

## Recipe: pasting a screenshot into a note

A paste button stores the image on the clipboard as an attachment of the open note:

```php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SuperNative\Desktop\Facades\Clipboard;

public function pasteImage(): void
{
    $image = Clipboard::image();

    if ($image === null) {
        $this->error = 'There is no image on the clipboard.';

        return;
    }

    $path = 'attachments/'.Str::uuid().'.png';

    Storage::put($path, base64_decode(Str::after($image, 'base64,')));

    $this->note->attachments()->create(['path' => $path]);
}
```

## Testing

`Clipboard::fake()` swaps the clipboard for one held in memory, so a test never touches the clipboard of your Mac:

```php
use SuperNative\Desktop\Facades\Clipboard;

it('copies the invite link', function () {
    $clipboard = Clipboard::fake();

    $screen->copyInviteLink();

    Clipboard::assertCopied('https://example.com/invite/abc');
    expect($clipboard->copiedText)->toHaveCount(1);
});

it('pastes what another app copied', function () {
    Clipboard::fake()->withText('pasted from elsewhere');

    $screen->paste();

    expect($screen->body)->toBe('pasted from elsewhere');
});
```

`withText()`, `withHtml()` and `withImage()` put something on the clipboard as though another app copied it. `$copiedText`, `$copiedHtml` and `$copiedImages` list what your code copied, and `$clearCount` counts the calls to `clear()`. The assertions are `assertCopied()`, `assertCopiedHtml()`, `assertCopiedImage()`, `assertCleared()` and `assertNothingCopied()`. See [Fakes](../testing/fakes).
