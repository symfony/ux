# OTP

OTP (One-Time Password) component for inputting verification codes. It's usually 4 to 6 digits long and is used for two-factor authentication (2FA) or passwordless login.

```twig {"preview":true}
<twig:Otp aria-label="Verification code" />
```

## Installation

::: installation

## Usage

The OTP is one text input drawn over a row of boxes. `length` sets the number of boxes, and the `maxlength` and `pattern` of the input. Every other attribute, such as `name`, `value` or `disabled`, goes to the input; only `class` goes to the `<label>` around it. Give the input an accessible name with `aria-label` or `aria-labelledby`.

```twig
<twig:Otp
    color="default | neutral | primary | secondary | accent | info | success | warning | error"
    size="xs | sm | md | lg | xl"
    joined="false | true"
    length="4"
    name="code"
    aria-label="Verification code"
/>
```

## Examples

### With 6 Digits

```twig {"preview":true}
<twig:Otp length="6" aria-label="Verification code" />
```

### Joined

Connects the character boxes together.

```twig {"preview":true}
<twig:Otp joined aria-label="Verification code" />
```

### Sizes

```twig {"preview":true}
<div class="flex flex-col items-center gap-4">
    <twig:Otp size="xs" aria-label="Xsmall" />
    <twig:Otp size="sm" aria-label="Small" />
    <twig:Otp aria-label="Medium" />
    <twig:Otp size="lg" aria-label="Large" />
    <twig:Otp size="xl" aria-label="Xlarge" />
</div>
```

### Colors

```twig {"preview":true}
<div class="flex flex-col items-center gap-4">
    <twig:Otp color="neutral" aria-label="Neutral" />
    <twig:Otp color="primary" aria-label="Primary" />
    <twig:Otp color="secondary" aria-label="Secondary" />
    <twig:Otp color="accent" aria-label="Accent" />
    <twig:Otp color="info" aria-label="Info" />
    <twig:Otp color="success" aria-label="Success" />
    <twig:Otp color="warning" aria-label="Warning" />
    <twig:Otp color="error" aria-label="Error" />
</div>
```

### Disabled

```twig {"preview":true}
<twig:Otp disabled aria-label="Verification code" />
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Fieldset dir="rtl">
        <twig:Fieldset:Legend id="otp-legend-ar">رمز التحقق</twig:Fieldset:Legend>
        <twig:Otp aria-labelledby="otp-legend-ar" />
        <twig:Label as="p">أدخل الرمز المرسل إلى هاتفك.</twig:Label>
    </twig:Fieldset>
    <twig:Fieldset dir="rtl">
        <twig:Fieldset:Legend id="otp-legend-he">קוד אימות</twig:Fieldset:Legend>
        <twig:Otp aria-labelledby="otp-legend-he" />
        <twig:Label as="p">הזינו את הקוד שנשלח לטלפון שלכם.</twig:Label>
    </twig:Fieldset>
</div>
```

## API Reference

::: api-reference
