# List

List is a vertical layout to display information in rows.

```twig {"preview":true}
<twig:List class="w-96 rounded-box bg-base-100 shadow-md">
    <li class="p-4 pb-2 text-xs tracking-wide opacity-60">Most played songs this week</li>
    <twig:List:Row>
        <div><img class="size-10 rounded-box" alt="Tailwind CSS list item" src="https://img.daisyui.com/images/profile/demo/1@94.webp" /></div>
        <div>
            <div>Dio Lupa</div>
            <div class="text-xs font-semibold uppercase opacity-60">Remaining Reason</div>
        </div>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
        </twig:Button>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Favorite" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></g></svg>
        </twig:Button>
    </twig:List:Row>
    <twig:List:Row>
        <div><img class="size-10 rounded-box" alt="Tailwind CSS list item" src="https://img.daisyui.com/images/profile/demo/4@94.webp" /></div>
        <div>
            <div>Ellie Beilish</div>
            <div class="text-xs font-semibold uppercase opacity-60">Bears of a fever</div>
        </div>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
        </twig:Button>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Favorite" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></g></svg>
        </twig:Button>
    </twig:List:Row>
    <twig:List:Row>
        <div><img class="size-10 rounded-box" alt="Tailwind CSS list item" src="https://img.daisyui.com/images/profile/demo/3@94.webp" /></div>
        <div>
            <div>Sabrino Gardener</div>
            <div class="text-xs font-semibold uppercase opacity-60">Cappuccino</div>
        </div>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
        </twig:Button>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Favorite" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></g></svg>
        </twig:Button>
    </twig:List:Row>
</twig:List>
```

## Installation

::: installation

## Usage

By default, the second child of a `List:Row` fills the remaining space. Give `list-col-grow` to another child to make it fill the remaining space instead, or `list-col-wrap` to push it to the next line.

```twig
<twig:List>
    <twig:List:Row>
        <div><img class="size-10 rounded-box" alt="" src="/avatar.webp" /></div>
        <div>Dio Lupa</div>
        <twig:Button variant="ghost" shape="square">Play</twig:Button>
    </twig:List:Row>
</twig:List>
```

## Examples

### Third Column Grows

```twig {"preview":true}
<twig:List class="w-96 rounded-box bg-base-100 shadow-md">
    <li class="p-4 pb-2 text-xs tracking-wide opacity-60">Most played songs this week</li>
    <twig:List:Row>
        <div class="text-4xl font-thin tabular-nums opacity-30">01</div>
        <div><img class="size-10 rounded-box" alt="Tailwind CSS list item" src="https://img.daisyui.com/images/profile/demo/1@94.webp" /></div>
        <div class="list-col-grow">
            <div>Dio Lupa</div>
            <div class="text-xs font-semibold uppercase opacity-60">Remaining Reason</div>
        </div>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
        </twig:Button>
    </twig:List:Row>
    <twig:List:Row>
        <div class="text-4xl font-thin tabular-nums opacity-30">02</div>
        <div><img class="size-10 rounded-box" alt="Tailwind CSS list item" src="https://img.daisyui.com/images/profile/demo/4@94.webp" /></div>
        <div class="list-col-grow">
            <div>Ellie Beilish</div>
            <div class="text-xs font-semibold uppercase opacity-60">Bears of a fever</div>
        </div>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
        </twig:Button>
    </twig:List:Row>
    <twig:List:Row>
        <div class="text-4xl font-thin tabular-nums opacity-30">03</div>
        <div><img class="size-10 rounded-box" alt="Tailwind CSS list item" src="https://img.daisyui.com/images/profile/demo/3@94.webp" /></div>
        <div class="list-col-grow">
            <div>Sabrino Gardener</div>
            <div class="text-xs font-semibold uppercase opacity-60">Cappuccino</div>
        </div>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
        </twig:Button>
    </twig:List:Row>
</twig:List>
```

### Third Column Wraps To Next Row

```twig {"preview":true}
<twig:List class="w-96 rounded-box bg-base-100 shadow-md">
    <li class="p-4 pb-2 text-xs tracking-wide opacity-60">Most played songs this week</li>
    <twig:List:Row>
        <div><img class="size-10 rounded-box" alt="Tailwind CSS list item" src="https://img.daisyui.com/images/profile/demo/1@94.webp" /></div>
        <div>
            <div>Dio Lupa</div>
            <div class="text-xs font-semibold uppercase opacity-60">Remaining Reason</div>
        </div>
        <p class="list-col-wrap text-xs">
            "Remaining Reason" became an instant hit, praised for its haunting sound and emotional depth. A viral performance brought it widespread recognition, making it one of Dio Lupa’s most iconic tracks.
        </p>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
        </twig:Button>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Favorite" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></g></svg>
        </twig:Button>
    </twig:List:Row>
    <twig:List:Row>
        <div><img class="size-10 rounded-box" alt="Tailwind CSS list item" src="https://img.daisyui.com/images/profile/demo/4@94.webp" /></div>
        <div>
            <div>Ellie Beilish</div>
            <div class="text-xs font-semibold uppercase opacity-60">Bears of a fever</div>
        </div>
        <p class="list-col-wrap text-xs">
            "Bears of a Fever" captivated audiences with its intense energy and mysterious lyrics. Its popularity skyrocketed after fans shared it widely online, earning Ellie critical acclaim.
        </p>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
        </twig:Button>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Favorite" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></g></svg>
        </twig:Button>
    </twig:List:Row>
    <twig:List:Row>
        <div><img class="size-10 rounded-box" alt="Tailwind CSS list item" src="https://img.daisyui.com/images/profile/demo/3@94.webp" /></div>
        <div>
            <div>Sabrino Gardener</div>
            <div class="text-xs font-semibold uppercase opacity-60">Cappuccino</div>
        </div>
        <p class="list-col-wrap text-xs">
            "Cappuccino" quickly gained attention for its smooth melody and relatable themes. The song’s success propelled Sabrino into the spotlight, solidifying their status as a rising star.
        </p>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
        </twig:Button>
        <twig:Button variant="ghost" shape="square">
            <svg aria-label="Favorite" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></g></svg>
        </twig:Button>
    </twig:List:Row>
</twig:List>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:List class="w-96 rounded-box bg-base-100 shadow-md" dir="rtl">
        <li class="p-4 pb-2 text-xs tracking-wide opacity-60">الأغاني الأكثر استماعًا هذا الأسبوع</li>
        <twig:List:Row>
            <div><img class="size-10 rounded-box" alt="" src="https://img.daisyui.com/images/profile/demo/1@94.webp" /></div>
            <div>
                <div>ديو لوبا</div>
                <div class="text-xs font-semibold uppercase opacity-60">سبب باقٍ</div>
            </div>
            <twig:Button variant="ghost" shape="square">
                <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
            </twig:Button>
        </twig:List:Row>
        <twig:List:Row>
            <div><img class="size-10 rounded-box" alt="" src="https://img.daisyui.com/images/profile/demo/4@94.webp" /></div>
            <div>
                <div>إيلي بيليش</div>
                <div class="text-xs font-semibold uppercase opacity-60">دببة الحمى</div>
            </div>
            <twig:Button variant="ghost" shape="square">
                <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
            </twig:Button>
        </twig:List:Row>
    </twig:List>
    <twig:List class="w-96 rounded-box bg-base-100 shadow-md" dir="rtl">
        <li class="p-4 pb-2 text-xs tracking-wide opacity-60">השירים המושמעים ביותר השבוע</li>
        <twig:List:Row>
            <div><img class="size-10 rounded-box" alt="" src="https://img.daisyui.com/images/profile/demo/1@94.webp" /></div>
            <div>
                <div>דיו לופה</div>
                <div class="text-xs font-semibold uppercase opacity-60">סיבה שנשארה</div>
            </div>
            <twig:Button variant="ghost" shape="square">
                <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
            </twig:Button>
        </twig:List:Row>
        <twig:List:Row>
            <div><img class="size-10 rounded-box" alt="" src="https://img.daisyui.com/images/profile/demo/4@94.webp" /></div>
            <div>
                <div>אלי בייליש</div>
                <div class="text-xs font-semibold uppercase opacity-60">דובים של קדחת</div>
            </div>
            <twig:Button variant="ghost" shape="square">
                <svg aria-label="Play" class="size-[1.2em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor"><path d="M6 3L20 12 6 21 6 3z"></path></g></svg>
            </twig:Button>
        </twig:List:Row>
    </twig:List>
</div>
```

## API Reference

::: api-reference
