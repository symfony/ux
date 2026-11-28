# Footer

Footer can contain logo, copyright notice, and links to other pages.

```twig {"preview":true}
<twig:Footer class="p-10 sm:footer-horizontal bg-neutral text-neutral-content">
    <nav>
        <twig:Footer:Title>Services</twig:Footer:Title>
        <a href="#" class="link link-hover">Branding</a>
        <a href="#" class="link link-hover">Design</a>
        <a href="#" class="link link-hover">Marketing</a>
        <a href="#" class="link link-hover">Advertisement</a>
    </nav>
    <nav>
        <twig:Footer:Title>Company</twig:Footer:Title>
        <a href="#" class="link link-hover">About us</a>
        <a href="#" class="link link-hover">Contact</a>
        <a href="#" class="link link-hover">Jobs</a>
        <a href="#" class="link link-hover">Press kit</a>
    </nav>
    <nav>
        <twig:Footer:Title>Legal</twig:Footer:Title>
        <a href="#" class="link link-hover">Terms of use</a>
        <a href="#" class="link link-hover">Privacy policy</a>
        <a href="#" class="link link-hover">Cookie policy</a>
    </nav>
</twig:Footer>
```

## Installation

::: installation

## Usage

The footer columns are vertical by default. Add a responsive class such as `sm:footer-horizontal` to put them next to each other from a breakpoint, as in the examples.

```twig
<twig:Footer
    direction="default | vertical | horizontal"
    placement="default | center"
>
    <nav>
        <twig:Footer:Title>Company</twig:Footer:Title>
        <a href="/about" class="link link-hover">About us</a>
    </nav>
</twig:Footer>
```

## Examples

### Footer With A Logo Section

```twig {"preview":true}
<twig:Footer class="p-10 sm:footer-horizontal bg-base-200 text-base-content">
    <aside>
        <svg width="50" height="50" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" class="fill-current" aria-hidden="true"><path d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path></svg>
        <p>
            ACME Industries Ltd.
            <br />
            Providing reliable tech since 1992
        </p>
    </aside>
    <nav>
        <twig:Footer:Title>Services</twig:Footer:Title>
        <a href="#" class="link link-hover">Branding</a>
        <a href="#" class="link link-hover">Design</a>
        <a href="#" class="link link-hover">Marketing</a>
        <a href="#" class="link link-hover">Advertisement</a>
    </nav>
    <nav>
        <twig:Footer:Title>Company</twig:Footer:Title>
        <a href="#" class="link link-hover">About us</a>
        <a href="#" class="link link-hover">Contact</a>
        <a href="#" class="link link-hover">Jobs</a>
        <a href="#" class="link link-hover">Press kit</a>
    </nav>
    <nav>
        <twig:Footer:Title>Legal</twig:Footer:Title>
        <a href="#" class="link link-hover">Terms of use</a>
        <a href="#" class="link link-hover">Privacy policy</a>
        <a href="#" class="link link-hover">Cookie policy</a>
    </nav>
</twig:Footer>
```

### Footer With A Form

```twig {"preview":true}
<twig:Footer class="p-10 sm:footer-horizontal bg-base-200 text-base-content">
    <nav>
        <twig:Footer:Title>Services</twig:Footer:Title>
        <a href="#" class="link link-hover">Branding</a>
        <a href="#" class="link link-hover">Design</a>
        <a href="#" class="link link-hover">Marketing</a>
        <a href="#" class="link link-hover">Advertisement</a>
    </nav>
    <nav>
        <twig:Footer:Title>Company</twig:Footer:Title>
        <a href="#" class="link link-hover">About us</a>
        <a href="#" class="link link-hover">Contact</a>
        <a href="#" class="link link-hover">Jobs</a>
        <a href="#" class="link link-hover">Press kit</a>
    </nav>
    <nav>
        <twig:Footer:Title>Legal</twig:Footer:Title>
        <a href="#" class="link link-hover">Terms of use</a>
        <a href="#" class="link link-hover">Privacy policy</a>
        <a href="#" class="link link-hover">Cookie policy</a>
    </nav>
    <form>
        <twig:Footer:Title>Newsletter</twig:Footer:Title>
        <twig:Fieldset class="w-80">
            <twig:Label for="footer-newsletter-email">Enter your email address</twig:Label>
            <div class="join">
                <input type="email" id="footer-newsletter-email" placeholder="username@site.com" class="input join-item" />
                <twig:Button type="submit" color="primary" class="join-item">Subscribe</twig:Button>
            </div>
        </twig:Fieldset>
    </form>
</twig:Footer>
```

### Footer With Logo And Social Icons

```twig {"preview":true}
<twig:Footer class="p-10 sm:footer-horizontal bg-neutral text-neutral-content">
    <aside>
        <svg width="50" height="50" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" class="fill-current" aria-hidden="true"><path d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path></svg>
        <p>
            ACME Industries Ltd.
            <br />
            Providing reliable tech since 1992
        </p>
    </aside>
    <nav>
        <twig:Footer:Title>Social</twig:Footer:Title>
        <div class="grid grid-flow-col gap-4">
            <a href="#" aria-label="Twitter">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path></svg>
            </a>
            <a href="#" aria-label="YouTube">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"></path></svg>
            </a>
            <a href="#" aria-label="Facebook">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path></svg>
            </a>
        </div>
    </nav>
</twig:Footer>
```

### Footer With Copyright Text

```twig {"preview":true}
<twig:Footer placement="center" class="p-4 sm:footer-horizontal bg-base-300 text-base-content">
    <aside>
        <p>Copyright © 2026 - All right reserved by ACME Industries Ltd</p>
    </aside>
</twig:Footer>
```

### Footer With Copyright Text And Social Icons

```twig {"preview":true}
<twig:Footer class="items-center p-4 sm:footer-horizontal bg-neutral text-neutral-content">
    <aside class="grid-flow-col items-center">
        <svg width="36" height="36" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" class="fill-current" aria-hidden="true"><path d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path></svg>
        <p>Copyright © 2026 - All right reserved</p>
    </aside>
    <nav class="grid-flow-col gap-4 md:place-self-center md:justify-self-end">
        <a href="#" aria-label="Twitter">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path></svg>
        </a>
        <a href="#" aria-label="YouTube">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"></path></svg>
        </a>
        <a href="#" aria-label="Facebook">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path></svg>
        </a>
    </nav>
</twig:Footer>
```

### Footer With Links And Social Icons

```twig {"preview":true}
<twig:Footer class="p-10 sm:footer-horizontal bg-base-300 text-base-content">
    <nav>
        <twig:Footer:Title>Services</twig:Footer:Title>
        <a href="#" class="link link-hover">Branding</a>
        <a href="#" class="link link-hover">Design</a>
        <a href="#" class="link link-hover">Marketing</a>
        <a href="#" class="link link-hover">Advertisement</a>
    </nav>
    <nav>
        <twig:Footer:Title>Company</twig:Footer:Title>
        <a href="#" class="link link-hover">About us</a>
        <a href="#" class="link link-hover">Contact</a>
        <a href="#" class="link link-hover">Jobs</a>
        <a href="#" class="link link-hover">Press kit</a>
    </nav>
    <nav>
        <twig:Footer:Title>Social</twig:Footer:Title>
        <div class="grid grid-flow-col gap-4">
            <a href="#" aria-label="Twitter">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path></svg>
            </a>
            <a href="#" aria-label="YouTube">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"></path></svg>
            </a>
            <a href="#" aria-label="Facebook">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path></svg>
            </a>
        </div>
    </nav>
</twig:Footer>
```

### Footer With 2 Rows

```twig {"preview":true}
<twig:Footer class="p-10 sm:footer-horizontal grid-rows-2 bg-neutral text-neutral-content">
    <nav>
        <twig:Footer:Title>Services</twig:Footer:Title>
        <a href="#" class="link link-hover">Branding</a>
        <a href="#" class="link link-hover">Design</a>
        <a href="#" class="link link-hover">Marketing</a>
        <a href="#" class="link link-hover">Advertisement</a>
    </nav>
    <nav>
        <twig:Footer:Title>Company</twig:Footer:Title>
        <a href="#" class="link link-hover">About us</a>
        <a href="#" class="link link-hover">Contact</a>
        <a href="#" class="link link-hover">Jobs</a>
        <a href="#" class="link link-hover">Press kit</a>
    </nav>
    <nav>
        <twig:Footer:Title>Legal</twig:Footer:Title>
        <a href="#" class="link link-hover">Terms of use</a>
        <a href="#" class="link link-hover">Privacy policy</a>
        <a href="#" class="link link-hover">Cookie policy</a>
    </nav>
    <nav>
        <twig:Footer:Title>Social</twig:Footer:Title>
        <a href="#" class="link link-hover">Twitter</a>
        <a href="#" class="link link-hover">Instagram</a>
        <a href="#" class="link link-hover">Facebook</a>
        <a href="#" class="link link-hover">GitHub</a>
    </nav>
    <nav>
        <twig:Footer:Title>Explore</twig:Footer:Title>
        <a href="#" class="link link-hover">Features</a>
        <a href="#" class="link link-hover">Enterprise</a>
        <a href="#" class="link link-hover">Security</a>
        <a href="#" class="link link-hover">Pricing</a>
    </nav>
    <nav>
        <twig:Footer:Title>Apps</twig:Footer:Title>
        <a href="#" class="link link-hover">Mac</a>
        <a href="#" class="link link-hover">Windows</a>
        <a href="#" class="link link-hover">iPhone</a>
        <a href="#" class="link link-hover">Android</a>
    </nav>
</twig:Footer>
```

### Centered Footer With Logo And Social Icons

```twig {"preview":true}
<twig:Footer direction="horizontal" placement="center" class="bg-primary p-10 text-primary-content">
    <aside>
        <svg width="50" height="50" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" class="inline-block fill-current" aria-hidden="true"><path d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path></svg>
        <p class="font-bold">
            ACME Industries Ltd.
            <br />
            Providing reliable tech since 1992
        </p>
        <p>Copyright © 2026 - All right reserved</p>
    </aside>
    <nav>
        <div class="grid grid-flow-col gap-4">
            <a href="#" aria-label="Twitter">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path></svg>
            </a>
            <a href="#" aria-label="YouTube">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"></path></svg>
            </a>
            <a href="#" aria-label="Facebook">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path></svg>
            </a>
        </div>
    </nav>
</twig:Footer>
```

### Centered Footer With Social Icons

```twig {"preview":true}
<twig:Footer direction="horizontal" placement="center" class="rounded bg-base-200 p-10 text-base-content">
    <nav class="grid grid-flow-col gap-4">
        <a href="#" class="link link-hover">About us</a>
        <a href="#" class="link link-hover">Contact</a>
        <a href="#" class="link link-hover">Jobs</a>
        <a href="#" class="link link-hover">Press kit</a>
    </nav>
    <nav>
        <div class="grid grid-flow-col gap-4">
            <a href="#" aria-label="Twitter">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path></svg>
            </a>
            <a href="#" aria-label="YouTube">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"></path></svg>
            </a>
            <a href="#" aria-label="Facebook">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path></svg>
            </a>
        </div>
    </nav>
    <aside>
        <p>Copyright © 2026 - All right reserved by ACME Industries Ltd</p>
    </aside>
</twig:Footer>
```

### Two Footer

Two footers stacked: the second one has a top border.

```twig {"preview":true}
<div class="w-full">
    <twig:Footer class="p-10 sm:footer-horizontal bg-base-200 text-base-content">
        <nav>
            <twig:Footer:Title>Services</twig:Footer:Title>
            <a href="#" class="link link-hover">Branding</a>
            <a href="#" class="link link-hover">Design</a>
            <a href="#" class="link link-hover">Marketing</a>
            <a href="#" class="link link-hover">Advertisement</a>
        </nav>
        <nav>
            <twig:Footer:Title>Company</twig:Footer:Title>
            <a href="#" class="link link-hover">About us</a>
            <a href="#" class="link link-hover">Contact</a>
            <a href="#" class="link link-hover">Jobs</a>
            <a href="#" class="link link-hover">Press kit</a>
        </nav>
        <nav>
            <twig:Footer:Title>Legal</twig:Footer:Title>
            <a href="#" class="link link-hover">Terms of use</a>
            <a href="#" class="link link-hover">Privacy policy</a>
            <a href="#" class="link link-hover">Cookie policy</a>
        </nav>
    </twig:Footer>
    <twig:Footer class="border-t border-base-300 bg-base-200 px-10 py-4 text-base-content">
        <aside class="grid-flow-col items-center">
            <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" class="fill-current" aria-hidden="true"><path d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path></svg>
            <p>
                ACME Industries Ltd.
                <br />
                Providing reliable tech since 1992
            </p>
        </aside>
        <nav class="md:place-self-center md:justify-self-end">
            <div class="grid grid-flow-col gap-4">
                <a href="#" aria-label="Twitter">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path></svg>
                </a>
                <a href="#" aria-label="YouTube">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"></path></svg>
                </a>
                <a href="#" aria-label="Facebook">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path></svg>
                </a>
            </div>
        </nav>
    </twig:Footer>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Footer class="p-10 sm:footer-horizontal rounded bg-neutral text-neutral-content" dir="rtl">
        <aside>
            <svg width="50" height="50" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" class="fill-current" aria-hidden="true"><path d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path></svg>
            <p>
                شركة أكمي للصناعات
                <br />
                نقدم تقنية موثوقة منذ عام 1992
            </p>
        </aside>
        <nav>
            <twig:Footer:Title>الخدمات</twig:Footer:Title>
            <a href="#" class="link link-hover">العلامة التجارية</a>
            <a href="#" class="link link-hover">التصميم</a>
            <a href="#" class="link link-hover">التسويق</a>
        </nav>
        <nav>
            <twig:Footer:Title>الشركة</twig:Footer:Title>
            <a href="#" class="link link-hover">من نحن</a>
            <a href="#" class="link link-hover">اتصل بنا</a>
            <a href="#" class="link link-hover">الوظائف</a>
        </nav>
    </twig:Footer>
    <twig:Footer class="p-10 sm:footer-horizontal rounded bg-neutral text-neutral-content" dir="rtl">
        <aside>
            <svg width="50" height="50" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" class="fill-current" aria-hidden="true"><path d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path></svg>
            <p>
                תעשיות אקמי בע״מ
                <br />
                מספקים טכנולוגיה אמינה מאז 1992
            </p>
        </aside>
        <nav>
            <twig:Footer:Title>שירותים</twig:Footer:Title>
            <a href="#" class="link link-hover">מיתוג</a>
            <a href="#" class="link link-hover">עיצוב</a>
            <a href="#" class="link link-hover">שיווק</a>
        </nav>
        <nav>
            <twig:Footer:Title>החברה</twig:Footer:Title>
            <a href="#" class="link link-hover">אודותינו</a>
            <a href="#" class="link link-hover">צרו קשר</a>
            <a href="#" class="link link-hover">משרות</a>
        </nav>
    </twig:Footer>
</div>
```

## API Reference

::: api-reference
