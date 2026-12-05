# Stat

Stat is used to show numbers and data in a block.

```twig {"preview":true}
<twig:Stat class="shadow">
    <twig:Stat:Item>
        <twig:Stat:Title>Total Page Views</twig:Stat:Title>
        <twig:Stat:Value>89,400</twig:Stat:Value>
        <twig:Stat:Desc>21% more than last month</twig:Stat:Desc>
    </twig:Stat:Item>
</twig:Stat>
```

## Installation

::: installation

## Usage

```twig
<twig:Stat direction="default | horizontal | vertical">
    <twig:Stat:Item>
        <twig:Stat:Figure>
            <svg><!-- ... --></svg>
        </twig:Stat:Figure>
        <twig:Stat:Title>Downloads</twig:Stat:Title>
        <twig:Stat:Value>31K</twig:Stat:Value>
        <twig:Stat:Desc>Jan 1st - Feb 1st</twig:Stat:Desc>
        <twig:Stat:Actions>
            <twig:Button size="xs">Export</twig:Button>
        </twig:Stat:Actions>
    </twig:Stat:Item>
</twig:Stat>
```

## Examples

### With Icons Or Image

```twig {"preview":true}
<twig:Stat class="shadow">
    <twig:Stat:Item>
        <twig:Stat:Figure class="text-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </twig:Stat:Figure>
        <twig:Stat:Title>Total Likes</twig:Stat:Title>
        <twig:Stat:Value class="text-primary">25.6K</twig:Stat:Value>
        <twig:Stat:Desc>21% more than last month</twig:Stat:Desc>
    </twig:Stat:Item>

    <twig:Stat:Item>
        <twig:Stat:Figure class="text-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        </twig:Stat:Figure>
        <twig:Stat:Title>Page Views</twig:Stat:Title>
        <twig:Stat:Value class="text-secondary">2.6M</twig:Stat:Value>
        <twig:Stat:Desc>21% more than last month</twig:Stat:Desc>
    </twig:Stat:Item>

    <twig:Stat:Item>
        <twig:Stat:Figure class="text-secondary">
            <div class="avatar avatar-online">
                <div class="w-16 rounded-full">
                    <img alt="Tailwind CSS stat example component" src="https://img.daisyui.com/images/profile/demo/anakeen@192.webp" />
                </div>
            </div>
        </twig:Stat:Figure>
        <twig:Stat:Value>86%</twig:Stat:Value>
        <twig:Stat:Title>Tasks done</twig:Stat:Title>
        <twig:Stat:Desc class="text-secondary">31 tasks remaining</twig:Stat:Desc>
    </twig:Stat:Item>
</twig:Stat>
```

### With Icons

```twig {"preview":true}
<twig:Stat class="shadow">
    <twig:Stat:Item>
        <twig:Stat:Figure class="text-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </twig:Stat:Figure>
        <twig:Stat:Title>Downloads</twig:Stat:Title>
        <twig:Stat:Value>31K</twig:Stat:Value>
        <twig:Stat:Desc>Jan 1st - Feb 1st</twig:Stat:Desc>
    </twig:Stat:Item>

    <twig:Stat:Item>
        <twig:Stat:Figure class="text-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
        </twig:Stat:Figure>
        <twig:Stat:Title>New Users</twig:Stat:Title>
        <twig:Stat:Value>4,200</twig:Stat:Value>
        <twig:Stat:Desc>↗︎ 400 (22%)</twig:Stat:Desc>
    </twig:Stat:Item>

    <twig:Stat:Item>
        <twig:Stat:Figure class="text-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
        </twig:Stat:Figure>
        <twig:Stat:Title>New Registers</twig:Stat:Title>
        <twig:Stat:Value>1,200</twig:Stat:Value>
        <twig:Stat:Desc>↘︎ 90 (14%)</twig:Stat:Desc>
    </twig:Stat:Item>
</twig:Stat>
```

### Centered Items

```twig {"preview":true}
<twig:Stat class="shadow">
    <twig:Stat:Item class="place-items-center">
        <twig:Stat:Title>Downloads</twig:Stat:Title>
        <twig:Stat:Value>31K</twig:Stat:Value>
        <twig:Stat:Desc>From January 1st to February 1st</twig:Stat:Desc>
    </twig:Stat:Item>

    <twig:Stat:Item class="place-items-center">
        <twig:Stat:Title>Users</twig:Stat:Title>
        <twig:Stat:Value class="text-secondary">4,200</twig:Stat:Value>
        <twig:Stat:Desc class="text-secondary">↗︎ 40 (2%)</twig:Stat:Desc>
    </twig:Stat:Item>

    <twig:Stat:Item class="place-items-center">
        <twig:Stat:Title>New Registers</twig:Stat:Title>
        <twig:Stat:Value>1,200</twig:Stat:Value>
        <twig:Stat:Desc>↘︎ 90 (14%)</twig:Stat:Desc>
    </twig:Stat:Item>
</twig:Stat>
```

### Vertical

```twig {"preview":true}
<twig:Stat direction="vertical" class="shadow">
    <twig:Stat:Item>
        <twig:Stat:Title>Downloads</twig:Stat:Title>
        <twig:Stat:Value>31K</twig:Stat:Value>
        <twig:Stat:Desc>Jan 1st - Feb 1st</twig:Stat:Desc>
    </twig:Stat:Item>

    <twig:Stat:Item>
        <twig:Stat:Title>New Users</twig:Stat:Title>
        <twig:Stat:Value>4,200</twig:Stat:Value>
        <twig:Stat:Desc>↗︎ 400 (22%)</twig:Stat:Desc>
    </twig:Stat:Item>

    <twig:Stat:Item>
        <twig:Stat:Title>New Registers</twig:Stat:Title>
        <twig:Stat:Value>1,200</twig:Stat:Value>
        <twig:Stat:Desc>↘︎ 90 (14%)</twig:Stat:Desc>
    </twig:Stat:Item>
</twig:Stat>
```

### Responsive

The stats are vertical on small screens and horizontal from the `lg` breakpoint.

```twig {"preview":true}
<twig:Stat direction="vertical" class="shadow lg:stats-horizontal">
    <twig:Stat:Item>
        <twig:Stat:Title>Downloads</twig:Stat:Title>
        <twig:Stat:Value>31K</twig:Stat:Value>
        <twig:Stat:Desc>Jan 1st - Feb 1st</twig:Stat:Desc>
    </twig:Stat:Item>

    <twig:Stat:Item>
        <twig:Stat:Title>New Users</twig:Stat:Title>
        <twig:Stat:Value>4,200</twig:Stat:Value>
        <twig:Stat:Desc>↗︎ 400 (22%)</twig:Stat:Desc>
    </twig:Stat:Item>

    <twig:Stat:Item>
        <twig:Stat:Title>New Registers</twig:Stat:Title>
        <twig:Stat:Value>1,200</twig:Stat:Value>
        <twig:Stat:Desc>↘︎ 90 (14%)</twig:Stat:Desc>
    </twig:Stat:Item>
</twig:Stat>
```

### With Custom Colors And Button

```twig {"preview":true}
<twig:Stat class="border border-base-300 bg-base-100">
    <twig:Stat:Item>
        <twig:Stat:Title>Account balance</twig:Stat:Title>
        <twig:Stat:Value>$89,400</twig:Stat:Value>
        <twig:Stat:Actions>
            <twig:Button size="xs" color="success">Add funds</twig:Button>
        </twig:Stat:Actions>
    </twig:Stat:Item>

    <twig:Stat:Item>
        <twig:Stat:Title>Current balance</twig:Stat:Title>
        <twig:Stat:Value>$89,400</twig:Stat:Value>
        <twig:Stat:Actions>
            <twig:Button size="xs">Withdrawal</twig:Button>
            <twig:Button size="xs">Deposit</twig:Button>
        </twig:Stat:Actions>
    </twig:Stat:Item>
</twig:Stat>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Stat class="shadow" dir="rtl">
        <twig:Stat:Item>
            <twig:Stat:Figure class="text-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </twig:Stat:Figure>
            <twig:Stat:Title>التنزيلات</twig:Stat:Title>
            <twig:Stat:Value>٣١ ألف</twig:Stat:Value>
            <twig:Stat:Desc>من يناير إلى فبراير</twig:Stat:Desc>
        </twig:Stat:Item>

        <twig:Stat:Item>
            <twig:Stat:Title>المستخدمون الجدد</twig:Stat:Title>
            <twig:Stat:Value>٤٬٢٠٠</twig:Stat:Value>
            <twig:Stat:Desc>زيادة بنسبة ٢٢٪</twig:Stat:Desc>
        </twig:Stat:Item>
    </twig:Stat>
    <twig:Stat class="shadow" dir="rtl">
        <twig:Stat:Item>
            <twig:Stat:Figure class="text-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </twig:Stat:Figure>
            <twig:Stat:Title>הורדות</twig:Stat:Title>
            <twig:Stat:Value>31 אלף</twig:Stat:Value>
            <twig:Stat:Desc>מינואר עד פברואר</twig:Stat:Desc>
        </twig:Stat:Item>

        <twig:Stat:Item>
            <twig:Stat:Title>משתמשים חדשים</twig:Stat:Title>
            <twig:Stat:Value>4,200 משתמשים</twig:Stat:Value>
            <twig:Stat:Desc>עלייה של 22%</twig:Stat:Desc>
        </twig:Stat:Item>
    </twig:Stat>
</div>
```

## API Reference

::: api-reference
