# Timepicker

Use the timepicker component to select the time of the day in terms of hours and minutes with the native browser time field, alone or combined with other controls.

```twig {"preview":true}
<form class="max-w-[8rem] mx-auto">
    <twig:Label for="time" class="mb-2">Select time:</twig:Label>
    <twig:Timepicker id="time" min="09:00" max="18:00" value="00:00" required />
</form>
```

## Installation

::: installation

## Usage

```twig
<twig:Timepicker id="time" name="time" min="09:00" max="18:00" value="09:30" required />

<div class="flex">
    <twig:Timepicker variant="attached" id="start" name="start" />
    <span class="inline-flex items-center px-3 border border-s-0 border-default-medium">...</span>
</div>
```

## Examples

### Timepicker with Icon

Use this example to select a time via an input field where you can add an icon to the input group.

```twig {"preview":true}
<form class="max-w-[8.5rem] mx-auto">
    <twig:Label for="time-icon" class="mb-2">Select time:</twig:Label>
    <div class="flex">
        <twig:Timepicker variant="attached" id="time-icon" min="09:00" max="18:00" value="00:00" required />
        <span class="inline-flex items-center px-3 text-sm text-heading bg-neutral-secondary-medium border rounded-s-0 border-s-0 border-default-medium rounded-e-md">
            <twig:ux:icon name="flowbite:clock-outline" class="w-4 h-4 text-body" aria-hidden="true" />
        </span>
    </div>
</form>
```

### Timepicker with Dropdown

Use this example to show a timepicker together with a dropdown menu where you can add options such as selecting the timezone or the duration of an event in minutes or hours.

```twig {"preview":true}
<div style="min-height: 300px">
    <form class="max-w-[13rem] mx-auto">
        <twig:Label for="time-dropdown" class="mb-2">Select time:</twig:Label>
        <div class="flex">
            <twig:Timepicker variant="attached" id="time-dropdown" min="09:00" max="18:00" value="00:00" required />
            <twig:Dropdown id="duration" class="contents">
                <twig:Dropdown:Trigger>
                    <twig:Button variant="secondary" class="border-s-0 shrink-0 z-10" {{ ...dropdown_trigger_attrs }}>
                        Duration
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 -me-0.5 ms-1.5" aria-hidden="true" />
                    </twig:Button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="w-40 min-w-0">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item as="button">30 minutes</twig:Dropdown:Item>
                        <twig:Dropdown:Item as="button">1 hour</twig:Dropdown:Item>
                        <twig:Dropdown:Item as="button">2 hours</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
        </div>
    </form>
</div>
```

### Timepicker with Select

Use this example to show a select input next to the timepicker to select an option like a timezone.

```twig {"preview":true}
<div class="flex justify-center">
    <form>
        <twig:Label for="time-select" class="mb-2">Select time:</twig:Label>
        <div class="flex">
            <twig:Timepicker variant="attached" id="time-select" min="09:00" max="18:00" value="00:00" required />
            <twig:Select id="timezones" name="timezone" class="rounded-none border-s-0 rounded-e-lg p-2.5 w-auto" required>
                <option value="America/New_York" selected>EST - GMT-5 (New York)</option>
                <option value="America/Los_Angeles">PST - GMT-8 (Los Angeles)</option>
                <option value="Europe/London">GMT - GMT+0 (London)</option>
                <option value="Europe/Paris">CET - GMT+1 (Paris)</option>
                <option value="Asia/Tokyo">JST - GMT+9 (Tokyo)</option>
                <option value="Australia/Sydney">AEDT - GMT+11 (Sydney)</option>
                <option value="Canada/Mountain">MST - GMT-7 (Canada)</option>
                <option value="Canada/Central">CST - GMT-6 (Canada)</option>
                <option value="Canada/Eastern">EST - GMT-5 (Canada)</option>
                <option value="Europe/Berlin">CET - GMT+1 (Berlin)</option>
                <option value="Asia/Dubai">GST - GMT+4 (Dubai)</option>
                <option value="Asia/Singapore">SGT - GMT+8 (Singapore)</option>
            </twig:Select>
        </div>
    </form>
</div>
```

### Timepicker Range Selector

Use this example to select a time interval using two input field often used for the duration of an event.

```twig {"preview":true}
<form class="max-w-[16rem] mx-auto grid grid-cols-2 gap-4">
    <div>
        <twig:Label for="start-time" class="mb-2">Start time:</twig:Label>
        <twig:Timepicker id="start-time" min="09:00" max="18:00" value="00:00" required />
    </div>
    <div>
        <twig:Label for="end-time" class="mb-2">End time:</twig:Label>
        <twig:Timepicker id="end-time" min="09:00" max="18:00" value="00:00" required />
    </div>
</form>
```

### Timerange with Dropdown

This example can be used to show the timerange picker inside a dropdown only when clicking on a button.

```twig {"preview":true}
<div class="flex justify-center items-center" style="min-height: 260px">
    <twig:Dropdown id="timepicker">
        <twig:Dropdown:Trigger>
            <twig:Button {{ ...dropdown_trigger_attrs }}>
                Choose time
                <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
            </twig:Button>
        </twig:Dropdown:Trigger>
        <twig:Dropdown:Content class="bg-neutral-primary-soft border-0 shadow-sm w-auto p-3 divide-y-0">
            <div class="max-w-[16rem] mx-auto grid grid-cols-2 gap-4 mb-2">
                <div>
                    <twig:Label for="start-time-2" class="mb-2">Start time:</twig:Label>
                    <twig:Timepicker id="start-time-2" min="09:00" max="18:00" value="00:00" required />
                </div>
                <div>
                    <twig:Label for="end-time-2" class="mb-2">End time:</twig:Label>
                    <twig:Timepicker id="end-time-2" min="09:00" max="18:00" value="00:00" required />
                </div>
            </div>
            <button type="button" class="text-fg-brand text-sm hover:underline p-0">Save time</button>
        </twig:Dropdown:Content>
    </twig:Dropdown>
</div>
```

### Timerange Picker with Toggle

Use this example to show or hide the timepicker when clicking on an trigger element.

```twig {"preview":true}
<div class="flex items-center justify-center" style="min-height: 190px">
    <twig:Collapse id="time-range-container" class="w-[16rem]">
        <twig:Collapse:Trigger>
            <button type="button" {{ html_attr(collapse_trigger_attrs) }} class="text-fg-brand text-base font-medium hover:underline p-0 inline-flex items-center mb-2">
                Select time
                <twig:ux:icon name="flowbite:angle-down-outline" class="w-5 h-5 ms-1.5" aria-hidden="true" />
            </button>
        </twig:Collapse:Trigger>
        <twig:Collapse:Content>
            <div class="max-w-[16rem] mx-auto grid grid-cols-2 gap-4 mb-2">
                <div>
                    <twig:Label for="start-time-3" class="mb-2">Start time:</twig:Label>
                    <twig:Timepicker id="start-time-3" min="09:00" max="18:00" value="00:00" required />
                </div>
                <div>
                    <twig:Label for="end-time-3" class="mb-2">End time:</twig:Label>
                    <twig:Timepicker id="end-time-3" min="09:00" max="18:00" value="00:00" required />
                </div>
            </div>
        </twig:Collapse:Content>
    </twig:Collapse>
</div>
```

### Inline Timepicker Buttons

This is an advanced example that you can use to show the details of an event and select a date of the event based on the datepicker and select the time using a predefined set of time intervals based on radio elements.

```twig {"preview":true}
{% set slots = {
    '10-am': '10:00 AM',
    '10-30-am': '10:30 AM',
    '11-am': '11:00 AM',
    '11-30-am': '11:30 AM',
    '12-am': '12:00 AM',
    '12-30-pm': '12:30 PM',
    '1-pm': '01:00 PM',
    '1-30-pm': '01:30 PM',
    '2-pm': '02:00 PM',
    '2-30-pm': '02:30 PM',
    '3-pm': '03:00 PM',
    '3-30-pm': '03:30 PM',
} %}
<h2 class="text-xl text-heading font-semibold mb-2">Digital Transformation</h2>
<div class="flex items-center space-x-4 mb-3">
    <div class="flex items-center">
        <twig:ux:icon name="flowbite:calendar-month-outline" class="w-5 h-5 text-body me-1" aria-hidden="true" />
        <span class="text-heading text-base font-medium">30.06.2024</span>
    </div>
    <div class="flex items-center">
        <twig:ux:icon name="flowbite:map-pin-alt-outline" class="w-5 h-5 text-body me-1" aria-hidden="true" />
        <span class="text-heading text-base font-medium">California, USA</span>
    </div>
</div>
<div class="flex items-start space-x-2 mb-5">
    <div>
        <div class="text-base font-normal text-body mb-2">Participants</div>
        <div class="flex -space-x-2">
            <img class="w-8 h-8 border border-buffer rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="">
            <img class="w-8 h-8 border border-buffer rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-2.jpg" alt="">
            <img class="w-8 h-8 border border-buffer rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="">
            <a class="flex items-center justify-center w-8 h-8 text-xs font-medium text-white bg-dark border border-buffer rounded-full hover:bg-dark-strong" href="#">+99</a>
        </div>
    </div>
    <div>
        <div class="text-base font-normal text-body mb-3">Duration</div>
        <span class="text-heading text-base font-medium block">30 min</span>
    </div>
    <div>
        <div class="text-base font-normal text-body mb-3">Meeting Type</div>
        <span class="text-heading text-base font-medium block">Web conference</span>
    </div>
</div>
<div class="pt-5 border-t border-default flex sm:flex-row flex-col sm:space-x-5">
    <twig:Datepicker id="timepicker-inline-datepicker" inline buttons autoSelectToday class="mx-auto sm:mx-0" />
    <div class="sm:ms-7 sm:ps-5 sm:border-s border-default w-full sm:max-w-[15rem] mt-5 sm:mt-0">
        <h3 class="text-heading text-base font-medium mb-3 text-center">Wednesday 30 June 2024</h3>
        <twig:Collapse id="timetable" open>
            <twig:Collapse:Trigger>
                <twig:Button variant="secondary" class="w-full" {{ ...collapse_trigger_attrs }}>
                    <twig:ux:icon name="flowbite:clock-outline" class="w-4 h-4 me-1.5 -ms-0.5" aria-hidden="true" />
                    Pick a time
                </twig:Button>
            </twig:Collapse:Trigger>
            <label class="sr-only">Pick a time</label>
            <twig:Collapse:Content as="ul" class="grid w-full grid-cols-2 gap-2 mt-5">
                {% for slotId, label in slots %}
                    <li>
                        <input type="radio" id="inline-{{ slotId }}" value="{{ label }}" class="hidden peer" name="timetable-inline"{% if '12-am' == slotId %} checked{% endif %}>
                        <label for="inline-{{ slotId }}" class="inline-flex items-center justify-center w-full p-2 text-sm font-medium text-center bg-neutral-primary border rounded-base cursor-pointer text-fg-brand border-brand peer-checked:border-brand peer-checked:bg-brand hover:text-white peer-checked:text-white hover:bg-brand-strong">
                            {{ label }}
                        </label>
                    </li>
                {% endfor %}
            </twig:Collapse:Content>
        </twig:Collapse>
    </div>
</div>
```

### Modal with Timepicker

Use this example to select a date and time inside of a modal component based on the datepicker and select a time interval using radio elements with predefined time values for event time scheduling.

```twig {"preview":true}
{% set slots = {
    '10-am': '10:00 AM',
    '10-30-am': '10:30 AM',
    '11-am': '11:00 AM',
    '11-30-am': '11:30 AM',
    '12-am': '12:00 AM',
    '12-30-pm': '12:30 PM',
    '1-pm': '01:00 PM',
    '1-30-pm': '01:30 PM',
    '2-pm': '02:00 PM',
    '2-30-pm': '02:30 PM',
    '3-pm': '03:00 PM',
    '3-30-pm': '03:30 PM',
} %}
<div class="flex justify-center" style="min-height: 880px">
    <twig:Modal id="timepicker-modal">
        <twig:Modal:Trigger>
            <twig:Button variant="secondary" {{ ...modal_trigger_attrs }}>
                <twig:ux:icon name="flowbite:clock-outline" class="w-4 h-4 me-1.5 -ms-0.5" aria-hidden="true" />
                Schedule appointment
            </twig:Button>
        </twig:Modal:Trigger>
        <twig:Modal:Content class="w-full max-w-[23rem] p-0 md:p-0">
            <twig:Modal:Header class="p-4 md:p-4">
                <twig:Modal:Title class="text-base">Schedule an appointment</twig:Modal:Title>
            </twig:Modal:Header>
            <twig:Modal:Body class="p-4 pt-0 md:p-4 md:pt-0 space-y-0 md:space-y-0">
                <twig:Datepicker id="timepicker-modal-datepicker" inline autoSelectToday class="mx-auto sm:mx-0 flex justify-center my-5 [&>div>div]:shadow-none [&>div>div]:bg-neutral-secondary-soft [&_div>button]:bg-neutral-secondary-soft" />
                <label class="text-sm font-medium text-heading mb-2 block">Pick your time</label>
                <ul class="grid w-full grid-cols-3 gap-2 mb-5">
                    {% for slotId, label in slots %}
                        <li>
                            <input type="radio" id="modal-{{ slotId }}" value="{{ label }}" class="hidden peer" name="timetable-modal"{% if '12-am' == slotId %} checked{% endif %}>
                            <label for="modal-{{ slotId }}" class="inline-flex items-center justify-center w-full p-2 text-sm font-medium text-center bg-neutral-primary-soft border rounded-base cursor-pointer text-fg-brand border-brand peer-checked:border-brand peer-checked:bg-brand hover:text-white peer-checked:text-white hover:bg-brand-strong">
                                {{ label }}
                            </label>
                        </li>
                    {% endfor %}
                </ul>
                <div class="grid grid-cols-2 gap-2">
                    <twig:Button type="button">Save</twig:Button>
                    <twig:Modal:Close>
                        <twig:Button variant="secondary" type="button" {{ ...modal_close_attrs }}>Discard</twig:Button>
                    </twig:Modal:Close>
                </div>
            </twig:Modal:Body>
        </twig:Modal:Content>
    </twig:Modal>
</div>
```

### Drawer with Timepicker

Use this example to show multiple time interval selections inside of a drawer component to schedule time based on multiple entries (ie. days of the week) using the native browser time selection input element.

```twig {"preview":true}
{% set days = {monday: 'Mon', tuesday: 'Tue', wednesday: 'Wed', thursday: 'Thu', friday: 'Fri'} %}
<div style="min-height: 880px">
    <twig:Drawer id="timepicker">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Set time schedule</twig:Button>
            </twig:Drawer:Trigger>
        </div>
        <twig:Drawer:Content class="w-96 border-e-0">
            <twig:Drawer:Header>
                <twig:Drawer:Title>
                    <twig:ux:icon name="flowbite:clock-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    Time schedule
                </twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <form>
                <div class="rounded-lg border border-default-medium bg-neutral-secondary-medium p-4 mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-heading text-base font-medium">Business hours</span>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" value="" class="sr-only peer">
                            <div class="relative w-9 h-5 bg-neutral-quaternary peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-brand-soft dark:peer-focus:ring-brand-soft rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-buffer after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-brand"></div>
                            <span class="sr-only select-none">Business hours</span>
                        </label>
                    </div>
                    <p class="text-sm text-body font-normal">Enable or disable business working hours for all weekly working days</p>
                </div>
                <div class="pb-6 mb-6 border-b border-default">
                    <twig:Label for="timezone" class="mb-2.5">Select a timezone</twig:Label>
                    <twig:Select id="timezone">
                        <option selected value>Choose a timezone</option>
                        <option value="America/New_York">EST (Eastern Standard Time) - GMT-5 (New York)</option>
                        <option value="America/Los_Angeles">PST (Pacific Standard Time) - GMT-8 (Los Angeles)</option>
                        <option value="Europe/London">GMT (Greenwich Mean Time) - GMT+0 (London)</option>
                        <option value="Europe/Paris">CET (Central European Time) - GMT+1 (Paris)</option>
                        <option value="Asia/Tokyo">JST (Japan Standard Time) - GMT+9 (Tokyo)</option>
                        <option value="Australia/Sydney">AEDT (Australian Eastern Daylight Time) - GMT+11 (Sydney)</option>
                        <option value="Canada/Mountain">MST (Mountain Standard Time) - GMT-7 (Canada)</option>
                        <option value="Canada/Central">CST (Central Standard Time) - GMT-6 (Canada)</option>
                        <option value="Canada/Eastern">EST (Eastern Standard Time) - GMT-5 (Canada)</option>
                        <option value="Europe/Berlin">CET (Central European Time) - GMT+1 (Berlin)</option>
                        <option value="Asia/Dubai">GST (Gulf Standard Time) - GMT+4 (Dubai)</option>
                        <option value="Asia/Singapore">SGT (Singapore Standard Time) - GMT+8 (Singapore)</option>
                    </twig:Select>
                </div>
                {% for day, label in days %}
                    <div class="mb-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center min-w-[4rem]">
                                <twig:Checkbox id="{{ day }}" name="days" value="{{ day }}" checked="{{ day in ['monday', 'wednesday'] }}" />
                                <twig:Label for="{{ day }}" class="ms-2">{{ label }}</twig:Label>
                            </div>
                            <div class="w-full max-w-[7rem]">
                                <twig:Label for="start-time-{{ day }}" class="sr-only">Start time:</twig:Label>
                                <twig:Timepicker id="start-time-{{ day }}" name="start-time-{{ day }}" min="09:00" max="18:00" value="00:00" required />
                            </div>
                            <div class="w-full max-w-[7rem]">
                                <twig:Label for="end-time-{{ day }}" class="sr-only">End time:</twig:Label>
                                <twig:Timepicker id="end-time-{{ day }}" name="end-time-{{ day }}" min="09:00" max="18:00" value="00:00" required />
                            </div>
                            <div>
                                <button type="button" class="inline-flex items-center p-1.5 text-sm font-medium text-center rounded-base focus:outline-none text-body hover:bg-neutral-tertiary hover:text-heading">
                                    <twig:ux:icon name="flowbite:trash-bin-outline" class="w-5 h-5" aria-hidden="true" />
                                    <span class="sr-only">Delete</span>
                                </button>
                            </div>
                        </div>
                    </div>
                {% endfor %}
                <twig:Button variant="secondary" type="button" class="w-full">
                    <twig:ux:icon name="flowbite:plus-outline" class="w-4 h-4 me-1" aria-hidden="true" />
                    Add interval
                </twig:Button>
                <div class="grid grid-cols-2 gap-4 bottom-4 left-0 w-full md:px-4 md:absolute">
                    <twig:Drawer:Close>
                        <twig:Button variant="secondary" type="button" {{ ...drawer_close_attrs }}>Close</twig:Button>
                    </twig:Drawer:Close>
                    <twig:Button type="submit">Save all</twig:Button>
                </div>
            </form>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <form dir="rtl" class="max-w-[16rem] mx-auto grid grid-cols-2 gap-4">
        <div>
            <twig:Label for="start-time-ar" class="mb-2">وقت البدء:</twig:Label>
            <twig:Timepicker id="start-time-ar" min="09:00" max="18:00" value="09:00" required />
        </div>
        <div>
            <twig:Label for="end-time-ar" class="mb-2">وقت الانتهاء:</twig:Label>
            <twig:Timepicker id="end-time-ar" min="09:00" max="18:00" value="18:00" required />
        </div>
    </form>
    <form dir="rtl" class="max-w-[16rem] mx-auto grid grid-cols-2 gap-4">
        <div>
            <twig:Label for="start-time-he" class="mb-2">שעת התחלה:</twig:Label>
            <twig:Timepicker id="start-time-he" min="09:00" max="18:00" value="09:00" required />
        </div>
        <div>
            <twig:Label for="end-time-he" class="mb-2">שעת סיום:</twig:Label>
            <twig:Timepicker id="end-time-he" min="09:00" max="18:00" value="18:00" required />
        </div>
    </form>
</div>
```

## API Reference

::: api-reference
