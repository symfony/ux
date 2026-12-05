# Timeline

Timeline component shows a list of events in chronological order.

```twig {"preview":true}
<twig:Timeline>
    <li>
        <twig:Timeline:Start>1984</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>First Macintosh computer</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>1998</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>2001</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPod</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>2007</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>2015</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>Apple Watch</twig:Timeline:End>
    </li>
</twig:Timeline>
```

## Installation

::: installation

## Usage

Each event is an `<li>`. An `<hr>` at the start or the end of an event draws a line that connects it to the previous or the next event.

```twig
<twig:Timeline
    direction="default | vertical | horizontal"
    snapIcon="false | true"
    compact="false | true"
>
    <li>
        <twig:Timeline:Start box="false | true">1984</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg>...</svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box="false | true">First Macintosh computer</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>1998</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg>...</svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iMac</twig:Timeline:End>
    </li>
</twig:Timeline>
```

## Examples

### Timeline With Bottom Side Only

```twig {"preview":true}
<twig:Timeline>
    <li>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>First Macintosh computer</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPod</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>Apple Watch</twig:Timeline:End>
    </li>
</twig:Timeline>
```

### Timeline With Top Side Only

```twig {"preview":true}
<twig:Timeline>
    <li>
        <twig:Timeline:Start box>First Macintosh computer</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>iMac</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>iPod</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>iPhone</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>Apple Watch</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
    </li>
</twig:Timeline>
```

### Timeline With Different Sides

```twig {"preview":true}
<twig:Timeline>
    <li>
        <twig:Timeline:Start box>First Macintosh computer</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>iPod</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>Apple Watch</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
    </li>
</twig:Timeline>
```

### Timeline With Colorful Lines

```twig {"preview":true}
<twig:Timeline>
    <li>
        <twig:Timeline:Start box>First Macintosh computer</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="text-primary h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr class="bg-primary" />
    </li>
    <li>
        <hr class="bg-primary" />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="text-primary h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr class="bg-primary" />
    </li>
    <li>
        <hr class="bg-primary" />
        <twig:Timeline:Start box>iPod</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="text-primary h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>Apple Watch</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
    </li>
</twig:Timeline>
```

### Timeline Without Icons

```twig {"preview":true}
<twig:Timeline>
    <li>
        <twig:Timeline:Start box>First Macintosh computer</twig:Timeline:Start>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>iPod</twig:Timeline:Start>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>Apple Watch</twig:Timeline:Start>
    </li>
</twig:Timeline>
```

### Vertical Timeline With Text On Both Sides And Icon

```twig {"preview":true}
<twig:Timeline direction="vertical">
    <li>
        <twig:Timeline:Start>1984</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>First Macintosh computer</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>1998</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>2001</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPod</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>2007</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>2015</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>Apple Watch</twig:Timeline:End>
    </li>
</twig:Timeline>
```

### Vertical Timeline With Right Side Only

```twig {"preview":true}
<twig:Timeline direction="vertical">
    <li>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>First Macintosh computer</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPod</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>Apple Watch</twig:Timeline:End>
    </li>
</twig:Timeline>
```

### Vertical Timeline With Left Side Only

```twig {"preview":true}
<twig:Timeline direction="vertical">
    <li>
        <twig:Timeline:Start box>First Macintosh computer</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>iMac</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>iPod</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>iPhone</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>Apple Watch</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
    </li>
</twig:Timeline>
```

### Vertical Timeline With Different Sides

```twig {"preview":true}
<twig:Timeline direction="vertical">
    <li>
        <twig:Timeline:Start box>First Macintosh computer</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>iPod</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>Apple Watch</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
    </li>
</twig:Timeline>
```

### Vertical Timeline With Colorful Lines

```twig {"preview":true}
<twig:Timeline direction="vertical">
    <li>
        <twig:Timeline:Start box>First Macintosh computer</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="text-primary h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr class="bg-primary" />
    </li>
    <li>
        <hr class="bg-primary" />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="text-primary h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr class="bg-primary" />
    </li>
    <li>
        <hr class="bg-primary" />
        <twig:Timeline:Start box>iPod</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="text-primary h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>Apple Watch</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
    </li>
</twig:Timeline>
```

### Vertical Timeline Without Icons

```twig {"preview":true}
<twig:Timeline direction="vertical">
    <li>
        <twig:Timeline:Start box>First Macintosh computer</twig:Timeline:Start>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>iPod</twig:Timeline:Start>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start box>Apple Watch</twig:Timeline:Start>
    </li>
</twig:Timeline>
```

### Responsive

This timeline is vertical on small screens and horizontal from the `lg` breakpoint.

```twig {"preview":true}
<twig:Timeline direction="vertical" class="lg:timeline-horizontal">
    <li>
        <twig:Timeline:Start>1984</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>First Macintosh computer</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>1998</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iMac</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>2001</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPod</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>2007</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>iPhone</twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Start>2015</twig:Timeline:Start>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End box>Apple Watch</twig:Timeline:End>
    </li>
</twig:Timeline>
```

### Timeline With Icon Snapped To The Start

The icons snap to the start of each event. Below the `md` breakpoint, all the events are on one side, with the `timeline-compact` class.

```twig {"preview":true}
<twig:Timeline direction="vertical" snapIcon class="max-md:timeline-compact">
    <li>
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:Start class="mb-10 md:text-end">
            <time class="font-mono italic">1984</time>
            <div class="text-lg font-black">First Macintosh computer</div>
            The Apple Macintosh, later rebranded as the Macintosh 128K, is the original Apple Macintosh personal computer. It played a pivotal role in establishing desktop publishing as a general office function. The motherboard, a 9 in (23 cm) CRT monitor, and a floppy drive were housed in a beige case with integrated carrying handle; it came with a keyboard and single-button mouse.
        </twig:Timeline:Start>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End class="md:mb-10">
            <time class="font-mono italic">1998</time>
            <div class="text-lg font-black">iMac</div>
            iMac is a family of all-in-one Mac desktop computers designed and built by Apple Inc. It has been the primary part of Apple's consumer desktop offerings since its debut in August 1998, and has evolved through seven distinct forms
        </twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:Start class="mb-10 md:text-end">
            <time class="font-mono italic">2001</time>
            <div class="text-lg font-black">iPod</div>
            The iPod is a discontinued series of portable media players and multi-purpose mobile devices designed and marketed by Apple Inc. The first version was released on October 23, 2001, about 8+1⁄2 months after the Macintosh version of iTunes was released. Apple sold an estimated 450 million iPod products as of 2022. Apple discontinued the iPod product line on May 10, 2022. At over 20 years, the iPod brand is the oldest to be discontinued by Apple
        </twig:Timeline:Start>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:End class="md:mb-10">
            <time class="font-mono italic">2007</time>
            <div class="text-lg font-black">iPhone</div>
            iPhone is a line of smartphones produced by Apple Inc. that use Apple's own iOS mobile operating system. The first-generation iPhone was announced by then-Apple CEO Steve Jobs on January 9, 2007. Since then, Apple has annually released new iPhone models and iOS updates. As of November 1, 2018, more than 2.2 billion iPhones had been sold. As of 2022, the iPhone accounts for 15.6% of global smartphone market share
        </twig:Timeline:End>
        <hr />
    </li>
    <li>
        <hr />
        <twig:Timeline:Middle>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
        </twig:Timeline:Middle>
        <twig:Timeline:Start class="mb-10 md:text-end">
            <time class="font-mono italic">2015</time>
            <div class="text-lg font-black">Apple Watch</div>
            The Apple Watch is a line of smartwatches produced by Apple Inc. It incorporates fitness tracking, health-oriented capabilities, and wireless telecommunication, and integrates with iOS and other Apple products and services
        </twig:Timeline:Start>
    </li>
</twig:Timeline>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Timeline dir="rtl">
        <li>
            <twig:Timeline:Start>1984</twig:Timeline:Start>
            <twig:Timeline:Middle>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
            </twig:Timeline:Middle>
            <twig:Timeline:End box>أول حاسوب ماكنتوش</twig:Timeline:End>
            <hr />
        </li>
        <li>
            <hr />
            <twig:Timeline:Start>1998</twig:Timeline:Start>
            <twig:Timeline:Middle>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
            </twig:Timeline:Middle>
            <twig:Timeline:End box>آي ماك</twig:Timeline:End>
            <hr />
        </li>
        <li>
            <hr />
            <twig:Timeline:Start>2001</twig:Timeline:Start>
            <twig:Timeline:Middle>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
            </twig:Timeline:Middle>
            <twig:Timeline:End box>آي بود</twig:Timeline:End>
            <hr />
        </li>
        <li>
            <hr />
            <twig:Timeline:Start>2007</twig:Timeline:Start>
            <twig:Timeline:Middle>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
            </twig:Timeline:Middle>
            <twig:Timeline:End box>آيفون</twig:Timeline:End>
            <hr />
        </li>
        <li>
            <hr />
            <twig:Timeline:Start>2015</twig:Timeline:Start>
            <twig:Timeline:Middle>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
            </twig:Timeline:Middle>
            <twig:Timeline:End box>ساعة آبل</twig:Timeline:End>
        </li>
    </twig:Timeline>
    <twig:Timeline dir="rtl">
        <li>
            <twig:Timeline:Start>1984</twig:Timeline:Start>
            <twig:Timeline:Middle>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
            </twig:Timeline:Middle>
            <twig:Timeline:End box>מחשב המקינטוש הראשון</twig:Timeline:End>
            <hr />
        </li>
        <li>
            <hr />
            <twig:Timeline:Start>1998</twig:Timeline:Start>
            <twig:Timeline:Middle>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
            </twig:Timeline:Middle>
            <twig:Timeline:End box>איימק</twig:Timeline:End>
            <hr />
        </li>
        <li>
            <hr />
            <twig:Timeline:Start>2001</twig:Timeline:Start>
            <twig:Timeline:Middle>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
            </twig:Timeline:Middle>
            <twig:Timeline:End box>אייפוד</twig:Timeline:End>
            <hr />
        </li>
        <li>
            <hr />
            <twig:Timeline:Start>2007</twig:Timeline:Start>
            <twig:Timeline:Middle>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
            </twig:Timeline:Middle>
            <twig:Timeline:End box>אייפון</twig:Timeline:End>
            <hr />
        </li>
        <li>
            <hr />
            <twig:Timeline:Start>2015</twig:Timeline:Start>
            <twig:Timeline:Middle>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
            </twig:Timeline:Middle>
            <twig:Timeline:End box>שעון אפל</twig:Timeline:End>
        </li>
    </twig:Timeline>
</div>
```

## API Reference

::: api-reference
