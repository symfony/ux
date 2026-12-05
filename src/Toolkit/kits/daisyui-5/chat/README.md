# Chat

Chat bubbles are used to show one line of conversation and all its data, including the author image, author name, time, etc.

```twig {"preview":true}
<div class="w-full">
    <twig:Chat placement="start">
        <twig:Chat:Bubble>
            It's over Anakin,
            <br />
            I have the high ground.
        </twig:Chat:Bubble>
    </twig:Chat>
    <twig:Chat placement="end">
        <twig:Chat:Bubble>You underestimate my power!</twig:Chat:Bubble>
    </twig:Chat>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Chat placement="start | end">
    <twig:Chat:Image class="avatar">
        <div class="w-10 rounded-full">
            <img alt="Obi-Wan Kenobi" src="/images/kenobi.webp" />
        </div>
    </twig:Chat:Image>
    <twig:Chat:Header>
        Obi-Wan Kenobi
        <time class="text-xs opacity-50">12:45</time>
    </twig:Chat:Header>
    <twig:Chat:Bubble color="default | neutral | primary | secondary | accent | info | success | warning | error">
        You were the Chosen One!
    </twig:Chat:Bubble>
    <twig:Chat:Footer class="opacity-50">Delivered</twig:Chat:Footer>
</twig:Chat>
```

## Examples

### Chat With Image

```twig {"preview":true}
<div class="w-full">
    <twig:Chat placement="start">
        <twig:Chat:Image class="avatar">
            <div class="w-10 rounded-full">
                <img alt="Obi-Wan Kenobi" src="https://img.daisyui.com/images/profile/demo/kenobee@192.webp" />
            </div>
        </twig:Chat:Image>
        <twig:Chat:Bubble>It was said that you would, destroy the Sith, not join them.</twig:Chat:Bubble>
    </twig:Chat>
    <twig:Chat placement="start">
        <twig:Chat:Image class="avatar">
            <div class="w-10 rounded-full">
                <img alt="Obi-Wan Kenobi" src="https://img.daisyui.com/images/profile/demo/kenobee@192.webp" />
            </div>
        </twig:Chat:Image>
        <twig:Chat:Bubble>It was you who would bring balance to the Force</twig:Chat:Bubble>
    </twig:Chat>
    <twig:Chat placement="start">
        <twig:Chat:Image class="avatar">
            <div class="w-10 rounded-full">
                <img alt="Obi-Wan Kenobi" src="https://img.daisyui.com/images/profile/demo/kenobee@192.webp" />
            </div>
        </twig:Chat:Image>
        <twig:Chat:Bubble>Not leave it in Darkness</twig:Chat:Bubble>
    </twig:Chat>
</div>
```

### Chat With Image, Header And Footer

```twig {"preview":true}
<div class="w-full">
    <twig:Chat placement="start">
        <twig:Chat:Image class="avatar">
            <div class="w-10 rounded-full">
                <img alt="Obi-Wan Kenobi" src="https://img.daisyui.com/images/profile/demo/kenobee@192.webp" />
            </div>
        </twig:Chat:Image>
        <twig:Chat:Header>
            Obi-Wan Kenobi
            <time class="text-xs opacity-50">12:45</time>
        </twig:Chat:Header>
        <twig:Chat:Bubble>You were the Chosen One!</twig:Chat:Bubble>
        <twig:Chat:Footer class="opacity-50">Delivered</twig:Chat:Footer>
    </twig:Chat>
    <twig:Chat placement="end">
        <twig:Chat:Image class="avatar">
            <div class="w-10 rounded-full">
                <img alt="Anakin" src="https://img.daisyui.com/images/profile/demo/anakeen@192.webp" />
            </div>
        </twig:Chat:Image>
        <twig:Chat:Header>
            Anakin
            <time class="text-xs opacity-50">12:46</time>
        </twig:Chat:Header>
        <twig:Chat:Bubble>I hate you!</twig:Chat:Bubble>
        <twig:Chat:Footer class="opacity-50">Seen at 12:46</twig:Chat:Footer>
    </twig:Chat>
</div>
```

### Chat With Header And Footer

```twig {"preview":true}
<div class="w-full">
    <twig:Chat placement="start">
        <twig:Chat:Header>
            Obi-Wan Kenobi
            <time class="text-xs opacity-50">2 hours ago</time>
        </twig:Chat:Header>
        <twig:Chat:Bubble>You were the Chosen One!</twig:Chat:Bubble>
        <twig:Chat:Footer class="opacity-50">Seen</twig:Chat:Footer>
    </twig:Chat>
    <twig:Chat placement="start">
        <twig:Chat:Header>
            Obi-Wan Kenobi
            <time class="text-xs opacity-50">2 hour ago</time>
        </twig:Chat:Header>
        <twig:Chat:Bubble>I loved you.</twig:Chat:Bubble>
        <twig:Chat:Footer class="opacity-50">Delivered</twig:Chat:Footer>
    </twig:Chat>
</div>
```

### Chat Bubble With Colors

```twig {"preview":true}
<div class="w-full">
    <twig:Chat placement="start">
        <twig:Chat:Bubble color="primary">What kind of nonsense is this</twig:Chat:Bubble>
    </twig:Chat>
    <twig:Chat placement="start">
        <twig:Chat:Bubble color="secondary">Put me on the Council and not make me a Master!??</twig:Chat:Bubble>
    </twig:Chat>
    <twig:Chat placement="start">
        <twig:Chat:Bubble color="accent">That's never been done in the history of the Jedi.</twig:Chat:Bubble>
    </twig:Chat>
    <twig:Chat placement="start">
        <twig:Chat:Bubble color="neutral">It's insulting!</twig:Chat:Bubble>
    </twig:Chat>
    <twig:Chat placement="end">
        <twig:Chat:Bubble color="info">Calm down, Anakin.</twig:Chat:Bubble>
    </twig:Chat>
    <twig:Chat placement="end">
        <twig:Chat:Bubble color="success">You have been given a great honor.</twig:Chat:Bubble>
    </twig:Chat>
    <twig:Chat placement="end">
        <twig:Chat:Bubble color="warning">To be on the Council at your age.</twig:Chat:Bubble>
    </twig:Chat>
    <twig:Chat placement="end">
        <twig:Chat:Bubble color="error">It's never happened before.</twig:Chat:Bubble>
    </twig:Chat>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <div dir="rtl">
        <twig:Chat placement="start">
            <twig:Chat:Header>
                أوبي وان كينوبي
                <time class="text-xs opacity-50">12:45</time>
            </twig:Chat:Header>
            <twig:Chat:Bubble>انتهى الأمر يا أناكين، أنا في الموقع الأعلى.</twig:Chat:Bubble>
            <twig:Chat:Footer class="opacity-50">تم التسليم</twig:Chat:Footer>
        </twig:Chat>
        <twig:Chat placement="end">
            <twig:Chat:Header>
                أناكين
                <time class="text-xs opacity-50">12:46</time>
            </twig:Chat:Header>
            <twig:Chat:Bubble color="primary">أنت تستهين بقوتي!</twig:Chat:Bubble>
            <twig:Chat:Footer class="opacity-50">شوهدت</twig:Chat:Footer>
        </twig:Chat>
    </div>
    <div dir="rtl">
        <twig:Chat placement="start">
            <twig:Chat:Header>
                אובי-ואן קנובי
                <time class="text-xs opacity-50">12:45</time>
            </twig:Chat:Header>
            <twig:Chat:Bubble>זה נגמר, אנקין. אני על הקרקע הגבוהה.</twig:Chat:Bubble>
            <twig:Chat:Footer class="opacity-50">נמסרה</twig:Chat:Footer>
        </twig:Chat>
        <twig:Chat placement="end">
            <twig:Chat:Header>
                אנקין
                <time class="text-xs opacity-50">12:46</time>
            </twig:Chat:Header>
            <twig:Chat:Bubble color="primary">אתה מזלזל בכוח שלי!</twig:Chat:Bubble>
            <twig:Chat:Footer class="opacity-50">נקראה</twig:Chat:Footer>
        </twig:Chat>
    </div>
</div>
```

## API Reference

::: api-reference
