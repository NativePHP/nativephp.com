---
title: Validation
order: 11
---

A screen validates its own state with Laravel's validator. Add the `ValidatesInput` trait, return your rules from `rules()`, and call `$this->validate()`. The rules check the screen's public properties. When one fails, the messages go into an error bag, the screen renders again, and each input shows the error of its field.

```php
namespace App\NativeComponents;

use App\Models\Contact;
use SuperNative\Core\Edge\Concerns\ValidatesInput;
use SuperNative\Core\Edge\NativeComponent;

class NewContact extends NativeComponent
{
    use ValidatesInput;

    public string $name = '';

    public string $email = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|max:100',
            'email' => 'required|email',
        ];
    }

    public function save(): void
    {
        $this->validate();

        // Only reached when every rule passes.
        Contact::create(['name' => $this->name, 'email' => $this->email]);

        $this->navigate('/contacts');
    }
}
```

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:input native:model="name" label="Name" />
    <native:input native:model.blur="email" type="email" label="Email" />

    <native:button @press="save">Save</native:button>
</native:column>
```
@endverbatim

If you have validated a Livewire component, this will look familiar.

## Showing errors

An element bound with `native:model` shows the first error of its property in red, in place of its description. That works for `input`, `textarea` and the other text inputs, `checkbox`, `radio-group`, `select` and `date-picker`. When the field has another name than the property, name it with `error-for`:

@verbatim
```blade
<native:input native:model="contactEmail" error-for="email" label="Email" />
```
@endverbatim

The view also gets the error bag as `$errors`, so Blade's `@@error` directive works, with `$message` set to the field's first message. The bag reaches the partials the screen includes too:

@verbatim
```blade
@error('terms')
    <native:text class="text-sm text-red-600">{{ $message }}</native:text>
@enderror
```
@endverbatim

## Defining rules

Return the rules from `rules()`, keyed by property name. Any rule Laravel has works here, rule objects included:

```php
use Illuminate\Validation\Rule;

protected function rules(): array
{
    return [
        'email' => ['required', 'email', Rule::unique('contacts')],
        'age' => 'nullable|integer|min:18',
    ];
}
```

Rules that need no logic may be a `$rules` property instead:

```php
protected array $rules = [
    'email' => 'required|email',
];
```

Every public property of the screen is part of the data, so a rule such as `same:password` or `required_if:plan,pro` may name another property.

### Messages and attribute names

`messages()` replaces the message of a field and rule, and `validationAttributes()` changes how a field is named in the default messages:

```php
protected function messages(): array
{
    return [
        'email.unique' => 'A contact with this email already exists.',
    ];
}

protected function validationAttributes(): array
{
    return [
        'email' => 'email address',
    ];
}
```

## validate() and validateOnly()

`validate()` checks every rule. When they pass, it clears the errors of those fields and returns the validated data. When one fails, it replaces the error bag and throws a `ValidationException`, so nothing after the call runs.

`validateOnly()` checks one field, and changes only that field's errors. Call it from an [`updated` hook](lifecycle-hooks#updating-and-updated) to tell the user about a field as they leave it:

```php
public function updatedEmail(): void
{
    $this->validateOnly('email');
}
```

Pair it with `native:model.blur` or `.debounce`, so the field is not checked on every keystroke. A wildcard rule such as `items.*.name` applies to `validateOnly('items.0.name')`.

Both methods take rules, messages and attribute names of their own, which replace the ones of the screen for that call:

```php
$this->validate(
    ['code' => 'required|digits:6'],
    ['code.digits' => 'Enter the 6-digit code from the email.'],
);
```

## Managing errors yourself

The trait has the methods you need to manage the bag yourself:

- `addError($field, $message)` adds a message, for a check that is not a rule.
- `resetValidation()` clears every message, and `resetValidation('email')` or `resetValidation(['email', 'name'])` clears those fields.
- `getErrorBag()` returns the `MessageBag`.

```php
public function redeem(): void
{
    $this->validate();

    if (! Coupon::isValid($this->code)) {
        $this->addError('code', 'This code has expired.');

        return;
    }

    // ...
}
```

A `ValidationException` you throw yourself, such as with `ValidationException::withMessages()`, fills the bag the same way.

## Where validation errors are kept

A failed validation is kept in the bag, and the screen renders again, when it happens in:

- an action, such as one called by `@press` or `@change`;
- a `native:model` update, and the `updated` hooks it runs;
- an `#[On]` handler, a `#[Poll]` method, or a parent's method that a nested component's event calls.

Anywhere else, such as in `mount()`, a `ValidationException` shows the error screen like any other exception. Check the data yourself there, and use `addError()`.

Each component keeps the errors of its own handlers. A [nested component](nested-components) that validates needs the trait itself, and its view shows its own errors. A handler on a component without the trait sends a failed validation to the error screen.
