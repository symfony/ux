# Table

Table can be used to show a list of data in a table format.

```twig {"preview":true}
<div class="overflow-x-auto">
    <twig:Table>
        <thead>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Job</th>
                <th>Favorite Color</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>1</th>
                <td>Cy Ganderton</td>
                <td>Quality Control Specialist</td>
                <td>Blue</td>
            </tr>
            <tr>
                <th>2</th>
                <td>Henry Hagerty</td>
                <td>Desktop Support Technician</td>
                <td>Purple</td>
            </tr>
            <tr>
                <th>3</th>
                <td>Brice Swyre</td>
                <td>Tax Accountant</td>
                <td>Red</td>
            </tr>
        </tbody>
    </twig:Table>
</div>
```

## Installation

::: installation

## Usage

Wrap the table in a `<div class="overflow-x-auto">` so it scrolls horizontally on small screens.

```twig
<twig:Table
    size="xs | sm | md | lg | xl"
    zebra="false | true"
    pinRows="false | true"
    pinCols="false | true"
>
    <thead>
        <tr>
            <th>Name</th>
            <th>Job</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Cy Ganderton</td>
            <td>Quality Control Specialist</td>
        </tr>
    </tbody>
</twig:Table>
```

## Examples

### Table With Border And Background

```twig {"preview":true}
<div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
    <twig:Table>
        <thead>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Job</th>
                <th>Favorite Color</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>1</th>
                <td>Cy Ganderton</td>
                <td>Quality Control Specialist</td>
                <td>Blue</td>
            </tr>
            <tr>
                <th>2</th>
                <td>Henry Hagerty</td>
                <td>Desktop Support Technician</td>
                <td>Purple</td>
            </tr>
            <tr>
                <th>3</th>
                <td>Brice Swyre</td>
                <td>Tax Accountant</td>
                <td>Red</td>
            </tr>
        </tbody>
    </twig:Table>
</div>
```

### Table With An Active Row

```twig {"preview":true}
<div class="overflow-x-auto">
    <twig:Table>
        <thead>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Job</th>
                <th>Favorite Color</th>
            </tr>
        </thead>
        <tbody>
            <tr class="bg-base-200">
                <th>1</th>
                <td>Cy Ganderton</td>
                <td>Quality Control Specialist</td>
                <td>Blue</td>
            </tr>
            <tr>
                <th>2</th>
                <td>Henry Hagerty</td>
                <td>Desktop Support Technician</td>
                <td>Purple</td>
            </tr>
            <tr>
                <th>3</th>
                <td>Brice Swyre</td>
                <td>Tax Accountant</td>
                <td>Red</td>
            </tr>
        </tbody>
    </twig:Table>
</div>
```

### Table With A Row That Highlights On Hover

```twig {"preview":true}
<div class="overflow-x-auto">
    <twig:Table>
        <thead>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Job</th>
                <th>Favorite Color</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>1</th>
                <td>Cy Ganderton</td>
                <td>Quality Control Specialist</td>
                <td>Blue</td>
            </tr>
            <tr class="hover:bg-base-300">
                <th>2</th>
                <td>Henry Hagerty</td>
                <td>Desktop Support Technician</td>
                <td>Purple</td>
            </tr>
            <tr>
                <th>3</th>
                <td>Brice Swyre</td>
                <td>Tax Accountant</td>
                <td>Red</td>
            </tr>
        </tbody>
    </twig:Table>
</div>
```

### Zebra

```twig {"preview":true}
<div class="overflow-x-auto">
    <twig:Table zebra>
        <thead>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Job</th>
                <th>Favorite Color</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>1</th>
                <td>Cy Ganderton</td>
                <td>Quality Control Specialist</td>
                <td>Blue</td>
            </tr>
            <tr>
                <th>2</th>
                <td>Henry Hagerty</td>
                <td>Desktop Support Technician</td>
                <td>Purple</td>
            </tr>
            <tr>
                <th>3</th>
                <td>Brice Swyre</td>
                <td>Tax Accountant</td>
                <td>Red</td>
            </tr>
        </tbody>
    </twig:Table>
</div>
```

### Table With Visual Elements

```twig {"preview":true}
<div class="overflow-x-auto">
    <twig:Table>
        <thead>
            <tr>
                <th>
                    <label>
                        <input type="checkbox" class="checkbox" aria-label="Select all" />
                    </label>
                </th>
                <th>Name</th>
                <th>Job</th>
                <th>Favorite Color</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>
                    <label>
                        <input type="checkbox" class="checkbox" aria-label="Select Henry Hagerty" />
                    </label>
                </th>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="avatar">
                            <div class="mask h-12 w-12 mask-squircle">
                                <img src="https://img.daisyui.com/images/profile/demo/2@94.webp" alt="Avatar Tailwind CSS Component" />
                            </div>
                        </div>
                        <div>
                            <div class="font-bold">Henry Hagerty</div>
                            <div class="text-sm opacity-50">United States</div>
                        </div>
                    </div>
                </td>
                <td>
                    Zemlak, Daniel and Leannon
                    <br />
                    <twig:Badge variant="ghost" size="sm">Desktop Support Technician</twig:Badge>
                </td>
                <td>Purple</td>
                <th>
                    <twig:Button variant="ghost" size="xs">details</twig:Button>
                </th>
            </tr>
            <tr>
                <th>
                    <label>
                        <input type="checkbox" class="checkbox" aria-label="Select Brice Swyre" />
                    </label>
                </th>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="avatar">
                            <div class="mask h-12 w-12 mask-squircle">
                                <img src="https://img.daisyui.com/images/profile/demo/3@94.webp" alt="Avatar Tailwind CSS Component" />
                            </div>
                        </div>
                        <div>
                            <div class="font-bold">Brice Swyre</div>
                            <div class="text-sm opacity-50">China</div>
                        </div>
                    </div>
                </td>
                <td>
                    Carroll Group
                    <br />
                    <twig:Badge variant="ghost" size="sm">Tax Accountant</twig:Badge>
                </td>
                <td>Red</td>
                <th>
                    <twig:Button variant="ghost" size="xs">details</twig:Button>
                </th>
            </tr>
            <tr>
                <th>
                    <label>
                        <input type="checkbox" class="checkbox" aria-label="Select Marjy Ferencz" />
                    </label>
                </th>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="avatar">
                            <div class="mask h-12 w-12 mask-squircle">
                                <img src="https://img.daisyui.com/images/profile/demo/4@94.webp" alt="Avatar Tailwind CSS Component" />
                            </div>
                        </div>
                        <div>
                            <div class="font-bold">Marjy Ferencz</div>
                            <div class="text-sm opacity-50">Russia</div>
                        </div>
                    </div>
                </td>
                <td>
                    Rowe-Schoen
                    <br />
                    <twig:Badge variant="ghost" size="sm">Office Assistant I</twig:Badge>
                </td>
                <td>Crimson</td>
                <th>
                    <twig:Button variant="ghost" size="xs">details</twig:Button>
                </th>
            </tr>
            <tr>
                <th>
                    <label>
                        <input type="checkbox" class="checkbox" aria-label="Select Yancy Tear" />
                    </label>
                </th>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="avatar">
                            <div class="mask h-12 w-12 mask-squircle">
                                <img src="https://img.daisyui.com/images/profile/demo/5@94.webp" alt="Avatar Tailwind CSS Component" />
                            </div>
                        </div>
                        <div>
                            <div class="font-bold">Yancy Tear</div>
                            <div class="text-sm opacity-50">Brazil</div>
                        </div>
                    </div>
                </td>
                <td>
                    Wyman-Ledner
                    <br />
                    <twig:Badge variant="ghost" size="sm">Community Outreach Specialist</twig:Badge>
                </td>
                <td>Indigo</td>
                <th>
                    <twig:Button variant="ghost" size="xs">details</twig:Button>
                </th>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Job</th>
                <th>Favorite Color</th>
                <th></th>
            </tr>
        </tfoot>
    </twig:Table>
</div>
```

### Table Xs

```twig {"preview":true}
<div class="overflow-x-auto">
    <twig:Table size="xs">
        <thead>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Job</th>
                <th>company</th>
                <th>location</th>
                <th>Last Login</th>
                <th>Favorite Color</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>1</th>
                <td>Cy Ganderton</td>
                <td>Quality Control Specialist</td>
                <td>Lindgren, Schaden and Vandervort</td>
                <td>Canada</td>
                <td>12/16/2020</td>
                <td>Blue</td>
            </tr>
            <tr>
                <th>2</th>
                <td>Henry Hagerty</td>
                <td>Desktop Support Technician</td>
                <td>Zemlak, Daniel and Leannon</td>
                <td>United States</td>
                <td>12/5/2020</td>
                <td>Purple</td>
            </tr>
            <tr>
                <th>3</th>
                <td>Brice Swyre</td>
                <td>Tax Accountant</td>
                <td>Carroll Group</td>
                <td>China</td>
                <td>8/15/2020</td>
                <td>Red</td>
            </tr>
            <tr>
                <th>4</th>
                <td>Marjy Ferencz</td>
                <td>Office Assistant I</td>
                <td>Rowe-Schoen</td>
                <td>Russia</td>
                <td>3/25/2021</td>
                <td>Crimson</td>
            </tr>
            <tr>
                <th>5</th>
                <td>Yancy Tear</td>
                <td>Community Outreach Specialist</td>
                <td>Wyman-Ledner</td>
                <td>Brazil</td>
                <td>5/22/2020</td>
                <td>Indigo</td>
            </tr>
            <tr>
                <th>6</th>
                <td>Irma Vasilik</td>
                <td>Editor</td>
                <td>Wiza, Bins and Emard</td>
                <td>Venezuela</td>
                <td>12/8/2020</td>
                <td>Purple</td>
            </tr>
            <tr>
                <th>7</th>
                <td>Meghann Durtnal</td>
                <td>Staff Accountant IV</td>
                <td>Schuster-Schimmel</td>
                <td>Philippines</td>
                <td>2/17/2021</td>
                <td>Yellow</td>
            </tr>
            <tr>
                <th>8</th>
                <td>Sammy Seston</td>
                <td>Accountant I</td>
                <td>O'Hara, Welch and Keebler</td>
                <td>Indonesia</td>
                <td>5/23/2020</td>
                <td>Crimson</td>
            </tr>
            <tr>
                <th>9</th>
                <td>Lesya Tinham</td>
                <td>Safety Technician IV</td>
                <td>Turner-Kuhlman</td>
                <td>Philippines</td>
                <td>2/21/2021</td>
                <td>Maroon</td>
            </tr>
            <tr>
                <th>10</th>
                <td>Zaneta Tewkesbury</td>
                <td>VP Marketing</td>
                <td>Sauer LLC</td>
                <td>Chad</td>
                <td>6/23/2020</td>
                <td>Green</td>
            </tr>
            <tr>
                <th>11</th>
                <td>Andy Tipple</td>
                <td>Librarian</td>
                <td>Hilpert Group</td>
                <td>Poland</td>
                <td>7/9/2020</td>
                <td>Indigo</td>
            </tr>
            <tr>
                <th>12</th>
                <td>Sophi Biles</td>
                <td>Recruiting Manager</td>
                <td>Gutmann Inc</td>
                <td>Indonesia</td>
                <td>2/12/2021</td>
                <td>Maroon</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Job</th>
                <th>company</th>
                <th>location</th>
                <th>Last Login</th>
                <th>Favorite Color</th>
            </tr>
        </tfoot>
    </twig:Table>
</div>
```

### Table With Pinned Rows

The rows inside each `<thead>` stick to the top while the table scrolls.

```twig {"preview":true}
<div class="h-96 w-64 overflow-x-auto">
    <twig:Table pinRows class="bg-base-200">
        <thead>
            <tr>
                <th>A</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Ant-Man</td></tr>
            <tr><td>Aquaman</td></tr>
            <tr><td>Asterix</td></tr>
            <tr><td>The Atom</td></tr>
            <tr><td>The Avengers</td></tr>
        </tbody>
        <thead>
            <tr>
                <th>B</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Batgirl</td></tr>
            <tr><td>Batman</td></tr>
            <tr><td>Batwoman</td></tr>
            <tr><td>Black Canary</td></tr>
            <tr><td>Black Panther</td></tr>
        </tbody>
        <thead>
            <tr>
                <th>C</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Captain America</td></tr>
            <tr><td>Captain Marvel</td></tr>
            <tr><td>Catwoman</td></tr>
            <tr><td>Conan the Barbarian</td></tr>
        </tbody>
        <thead>
            <tr>
                <th>D</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Daredevil</td></tr>
            <tr><td>The Defenders</td></tr>
            <tr><td>Doc Savage</td></tr>
            <tr><td>Doctor Strange</td></tr>
        </tbody>
        <thead>
            <tr>
                <th>E</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Elektra</td></tr>
        </tbody>
        <thead>
            <tr>
                <th>F</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Fantastic Four</td></tr>
        </tbody>
        <thead>
            <tr>
                <th>G</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Ghost Rider</td></tr>
            <tr><td>Green Arrow</td></tr>
            <tr><td>Green Lantern</td></tr>
            <tr><td>Guardians of the Galaxy</td></tr>
        </tbody>
    </twig:Table>
</div>
```

### Table With Pinned Rows And Pinned Cols

The `<thead>` and `<tfoot>` rows stick to the top and the bottom, and the `<th>` columns stick to the sides, while the table scrolls.

```twig {"preview":true}
<div class="h-96 w-96 overflow-x-auto">
    <twig:Table size="xs" pinRows pinCols>
        <thead>
            <tr>
                <th></th>
                <td>Name</td>
                <td>Job</td>
                <td>company</td>
                <td>location</td>
                <td>Last Login</td>
                <td>Favorite Color</td>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>1</th>
                <td>Cy Ganderton</td>
                <td>Quality Control Specialist</td>
                <td>Lindgren, Schaden and Vandervort</td>
                <td>Canada</td>
                <td>12/16/2020</td>
                <td>Blue</td>
                <th>1</th>
            </tr>
            <tr>
                <th>2</th>
                <td>Henry Hagerty</td>
                <td>Desktop Support Technician</td>
                <td>Zemlak, Daniel and Leannon</td>
                <td>United States</td>
                <td>12/5/2020</td>
                <td>Purple</td>
                <th>2</th>
            </tr>
            <tr>
                <th>3</th>
                <td>Brice Swyre</td>
                <td>Tax Accountant</td>
                <td>Carroll Group</td>
                <td>China</td>
                <td>8/15/2020</td>
                <td>Red</td>
                <th>3</th>
            </tr>
            <tr>
                <th>4</th>
                <td>Marjy Ferencz</td>
                <td>Office Assistant I</td>
                <td>Rowe-Schoen</td>
                <td>Russia</td>
                <td>3/25/2021</td>
                <td>Crimson</td>
                <th>4</th>
            </tr>
            <tr>
                <th>5</th>
                <td>Yancy Tear</td>
                <td>Community Outreach Specialist</td>
                <td>Wyman-Ledner</td>
                <td>Brazil</td>
                <td>5/22/2020</td>
                <td>Indigo</td>
                <th>5</th>
            </tr>
            <tr>
                <th>6</th>
                <td>Irma Vasilik</td>
                <td>Editor</td>
                <td>Wiza, Bins and Emard</td>
                <td>Venezuela</td>
                <td>12/8/2020</td>
                <td>Purple</td>
                <th>6</th>
            </tr>
            <tr>
                <th>7</th>
                <td>Meghann Durtnal</td>
                <td>Staff Accountant IV</td>
                <td>Schuster-Schimmel</td>
                <td>Philippines</td>
                <td>2/17/2021</td>
                <td>Yellow</td>
                <th>7</th>
            </tr>
            <tr>
                <th>8</th>
                <td>Sammy Seston</td>
                <td>Accountant I</td>
                <td>O'Hara, Welch and Keebler</td>
                <td>Indonesia</td>
                <td>5/23/2020</td>
                <td>Crimson</td>
                <th>8</th>
            </tr>
            <tr>
                <th>9</th>
                <td>Lesya Tinham</td>
                <td>Safety Technician IV</td>
                <td>Turner-Kuhlman</td>
                <td>Philippines</td>
                <td>2/21/2021</td>
                <td>Maroon</td>
                <th>9</th>
            </tr>
            <tr>
                <th>10</th>
                <td>Zaneta Tewkesbury</td>
                <td>VP Marketing</td>
                <td>Sauer LLC</td>
                <td>Chad</td>
                <td>6/23/2020</td>
                <td>Green</td>
                <th>10</th>
            </tr>
            <tr>
                <th>11</th>
                <td>Andy Tipple</td>
                <td>Librarian</td>
                <td>Hilpert Group</td>
                <td>Poland</td>
                <td>7/9/2020</td>
                <td>Indigo</td>
                <th>11</th>
            </tr>
            <tr>
                <th>12</th>
                <td>Sophi Biles</td>
                <td>Recruiting Manager</td>
                <td>Gutmann Inc</td>
                <td>Indonesia</td>
                <td>2/12/2021</td>
                <td>Maroon</td>
                <th>12</th>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th></th>
                <td>Name</td>
                <td>Job</td>
                <td>company</td>
                <td>location</td>
                <td>Last Login</td>
                <td>Favorite Color</td>
                <th></th>
            </tr>
        </tfoot>
    </twig:Table>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="overflow-x-auto">
        <twig:Table zebra dir="rtl">
            <thead>
                <tr>
                    <th></th>
                    <th>الاسم</th>
                    <th>الوظيفة</th>
                    <th>اللون المفضل</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>1</th>
                    <td>سامي حداد</td>
                    <td>أخصائي مراقبة الجودة</td>
                    <td>أزرق</td>
                </tr>
                <tr>
                    <th>2</th>
                    <td>ليلى منصور</td>
                    <td>فنية دعم تقني</td>
                    <td>بنفسجي</td>
                </tr>
                <tr>
                    <th>3</th>
                    <td>كريم ناصر</td>
                    <td>محاسب ضرائب</td>
                    <td>أحمر</td>
                </tr>
            </tbody>
        </twig:Table>
    </div>
    <div class="overflow-x-auto">
        <twig:Table zebra dir="rtl">
            <thead>
                <tr>
                    <th></th>
                    <th>שם</th>
                    <th>תפקיד</th>
                    <th>צבע אהוב</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>1</th>
                    <td>דוד כהן</td>
                    <td>מומחה בקרת איכות</td>
                    <td>כחול</td>
                </tr>
                <tr>
                    <th>2</th>
                    <td>נועה לוי</td>
                    <td>טכנאית תמיכה</td>
                    <td>סגול</td>
                </tr>
                <tr>
                    <th>3</th>
                    <td>יוסי מזרחי</td>
                    <td>רואה חשבון</td>
                    <td>אדום</td>
                </tr>
            </tbody>
        </twig:Table>
    </div>
</div>
```

## API Reference

::: api-reference
