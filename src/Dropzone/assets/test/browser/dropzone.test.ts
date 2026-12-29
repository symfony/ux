import { readFileSync } from 'node:fs';
import { expect, type Page, test } from '@playwright/test';

test('multiple: accumulates across picks, previews each, removes individually', async ({ page }) => {
    await page.goto('/ux-dropzone/multiple');

    const input = page.locator('input[type="file"]');
    const items = page.locator('.dropzone-preview-list-item');
    const filenames = page.locator('.dropzone-preview-list-item .dropzone-preview-filename');

    // First pick
    await input.setInputFiles([{ name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') }]);
    await expect(items).toHaveCount(1);

    // Second pick: a native <input> would replace its selection; the controller accumulates.
    await input.setInputFiles([{ name: 'b.txt', mimeType: 'text/plain', buffer: Buffer.from('bbb') }]);
    await expect(items).toHaveCount(2);
    await expect(filenames).toHaveText(['a.txt', 'b.txt']);

    // Remove the first file.
    await page.locator('.dropzone-preview-list-remove').first().click();
    await expect(items).toHaveCount(1);
    await expect(filenames).toHaveText(['b.txt']);

    // Submit: the server must receive exactly the remaining file (proves input.files was written).
    await page.locator('#upload-submit').click();
    await expect(page.locator('#upload-success')).toContainText('b.txt');
    await expect(page.locator('#upload-success')).not.toContainText('a.txt');
});

test('single: submits the file a pre-add listener resolves', async ({ page }) => {
    await page.goto('/ux-dropzone/single');
    await page.locator('.dropzone-container').evaluate((container) => {
        container.addEventListener('dropzone:pre-add', (event: any) => {
            event.detail.waitUntil(
                new Promise((resolve) => setTimeout(resolve, 100)).then(() =>
                    event.detail.files.map(
                        (file: File) =>
                            new File([file], `renamed-${file.name}`, {
                                type: file.type,
                                lastModified: file.lastModified,
                            })
                    )
                )
            );
        });
    });

    await page
        .locator('input[type="file"]')
        .setInputFiles([{ name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') }]);
    await expect(page.locator('.dropzone-container')).toHaveAttribute('data-state', 'processing');
    await expect(page.locator('.dropzone-preview-filename')).toHaveText('renamed-a.txt');
    await expect(page.locator('.dropzone-container')).toHaveAttribute('data-state', 'filled');

    await page.locator('#upload-submit').click();
    await expect(page.locator('#upload-success')).toContainText('Uploaded: renamed-a.txt');
});

test('multiple: submits the files a pre-add listener resolves', async ({ page }) => {
    await page.goto('/ux-dropzone/multiple');
    await page.locator('.dropzone-container').evaluate((container) => {
        container.addEventListener('dropzone:pre-add', (event: any) => {
            event.detail.waitUntil(
                Promise.resolve(
                    event.detail.files.map(
                        (file: File) =>
                            new File([file], `renamed-${file.name}`, {
                                type: file.type,
                                lastModified: file.lastModified,
                            })
                    )
                )
            );
        });
    });

    const input = page.locator('input[type="file"]');
    const filenames = page.locator('.dropzone-preview-list-item .dropzone-preview-filename');

    await input.setInputFiles([{ name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') }]);
    await expect(filenames).toHaveText(['renamed-a.txt']);
    await input.setInputFiles([{ name: 'b.txt', mimeType: 'text/plain', buffer: Buffer.from('bbb') }]);
    await expect(filenames).toHaveText(['renamed-a.txt', 'renamed-b.txt']);

    await page.locator('#upload-submit').click();
    await expect(page.locator('#upload-success li')).toHaveText(['renamed-a.txt', 'renamed-b.txt']);
});

test('single: toggles the parts with the hidden attribute and exposes the state', async ({ page }) => {
    await page.goto('/ux-dropzone/single');

    const container = page.locator('.dropzone-container');
    const placeholder = page.locator('.dropzone-placeholder');
    const preview = page.locator('.dropzone-preview');

    await expect(container).toHaveAttribute('data-state', 'empty');
    await expect(placeholder).toBeVisible();
    await expect(preview).toBeHidden();

    await page
        .locator('input[type="file"]')
        .setInputFiles([{ name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') }]);
    await expect(container).toHaveAttribute('data-state', 'filled');
    await expect(placeholder).toBeHidden();
    await expect(preview).toBeVisible();
    await expect(preview).not.toHaveAttribute('style');

    const dataTransfer = await page.evaluateHandle(() => {
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(new File(['b'], 'b.txt'));

        return dataTransfer;
    });
    await container.dispatchEvent('dragenter', { dataTransfer });
    await expect(container).toHaveAttribute('data-state', 'dragging');
    await expect(placeholder).toBeVisible();
    await expect(preview).toBeHidden();

    await container.dispatchEvent('drop');
    await expect(container).toHaveAttribute('data-state', 'filled');
    await expect(preview).toBeVisible();

    await page.locator('.dropzone-preview-button').click();
    await expect(container).toHaveAttribute('data-state', 'empty');
    await expect(placeholder).toBeVisible();
    await expect(preview).toBeHidden();
});

test('multiple: exposes the state', async ({ page }) => {
    await page.goto('/ux-dropzone/multiple');

    const container = page.locator('.dropzone-container');
    await expect(container).toHaveAttribute('data-state', 'empty');

    await page
        .locator('input[type="file"]')
        .setInputFiles([{ name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') }]);
    await expect(container).toHaveAttribute('data-state', 'filled');
    await expect(page.locator('.dropzone-preview')).toBeHidden();

    await page.locator('.dropzone-preview-list-remove').click();
    await expect(container).toHaveAttribute('data-state', 'empty');
});

test('the stylesheet hides the parts with the hidden attribute', async ({ page }) => {
    await page.setContent(`
        <style>${readFileSync(new URL('../../dist/style.min.css', import.meta.url), 'utf8')}</style>
        <style>.dropzone-container .dropzone-preview { display: flex; } .dropzone-container .dropzone-input { display: block; }</style>
        <div class="dropzone-container">
            <input type="file" class="dropzone-input" hidden>
            <div class="dropzone-placeholder" hidden>Placeholder</div>
            <div class="dropzone-preview" hidden>
                <div class="dropzone-preview-image" hidden></div>
            </div>
            <ul class="dropzone-preview-list">
                <li class="dropzone-preview-list-item"><div class="dropzone-preview-image" hidden></div></li>
            </ul>
        </div>
    `);

    for (const selector of [
        '.dropzone-input',
        '.dropzone-placeholder',
        '.dropzone-preview',
        '.dropzone-preview-image',
    ]) {
        for (const element of await page.locator(selector).all()) {
            await expect(element).toBeHidden();
        }
    }
});

// Playwright cannot drop files on a page: replay what the browser does, a drop event, then the files and "change" in the same task
const dropFiles = (page: Page, files: Array<{ name: string; type: string }>) =>
    page.locator('input[type="file"]').evaluate((input: HTMLInputElement, files) => {
        input.dispatchEvent(new DragEvent('drop', { bubbles: true }));
        const dataTransfer = new DataTransfer();
        for (const file of files) {
            dataTransfer.items.add(new File([file.name], file.name, { type: file.type }));
        }
        input.files = dataTransfer.files;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }, files);

test('multiple: rejects the dropped files that do not match accept or go over max files', async ({ page }) => {
    await page.goto('/ux-dropzone/multiple');
    await page.locator('.dropzone-container').evaluate((container) => {
        container.querySelector('input')?.setAttribute('accept', '.txt');
        container.setAttribute('data-symfony--ux-dropzone--dropzone-max-files-value', '2');
        (window as any).rejections = [];
        container.addEventListener('dropzone:reject', (event: any) => {
            (window as any).rejections.push({
                reason: event.detail.reason,
                files: event.detail.files.map((file: File) => file.name),
            });
        });
    });

    await dropFiles(page, [
        { name: 'a.txt', type: 'text/plain' },
        { name: 'b.png', type: 'image/png' },
        { name: 'c.txt', type: 'text/plain' },
        { name: 'd.txt', type: 'text/plain' },
    ]);

    await expect(page.locator('.dropzone-preview-list-item .dropzone-preview-filename')).toHaveText(['a.txt', 'c.txt']);
    expect(await page.evaluate(() => (window as any).rejections)).toStrictEqual([
        { reason: 'accept', files: ['b.png'] },
        { reason: 'max_files', files: ['d.txt'] },
    ]);

    await page.locator('#upload-submit').click();
    await expect(page.locator('#upload-success li')).toHaveText(['a.txt', 'c.txt']);
});

test('multiple: does not filter the picked files by accept', async ({ page }) => {
    await page.goto('/ux-dropzone/multiple');
    await page.locator('input[type="file"]').evaluate((input) => input.setAttribute('accept', 'text/csv'));

    await page
        .locator('input[type="file"]')
        .setInputFiles([{ name: 'data.csv', mimeType: 'application/vnd.ms-excel', buffer: Buffer.from('a,b') }]);

    await expect(page.locator('.dropzone-preview-list-item .dropzone-preview-filename')).toHaveText(['data.csv']);
});

test('single: keeps the previous file when a dropped file does not match accept', async ({ page }) => {
    await page.goto('/ux-dropzone/single');
    await page.locator('input[type="file"]').evaluate((input) => input.setAttribute('accept', 'image/*'));
    await page
        .locator('input[type="file"]')
        .setInputFiles([{ name: 'photo.png', mimeType: 'image/png', buffer: Buffer.from('png') }]);

    await dropFiles(page, [{ name: 'a.txt', type: 'text/plain' }]);

    await expect(page.locator('.dropzone-preview-filename')).toHaveText('photo.png');
    await page.locator('#upload-submit').click();
    await expect(page.locator('#upload-success')).toContainText('Uploaded: photo.png');
});

for (const mode of ['single', 'multiple']) {
    test(`${mode}: clears when the form is reset`, async ({ page }) => {
        await page.goto(`/ux-dropzone/${mode}`);
        await page.locator('.dropzone-container').evaluate((container) => {
            (window as any).cleared = false;
            container.addEventListener('dropzone:clear', () => ((window as any).cleared = true));
        });
        await page
            .locator('input[type="file"]')
            .setInputFiles([{ name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') }]);
        await expect(page.locator('.dropzone-container')).toHaveAttribute('data-state', 'filled');

        await page.locator('form').evaluate((form: HTMLFormElement) => form.reset());

        await expect(page.locator('.dropzone-container')).toHaveAttribute('data-state', 'empty');
        await expect(page.locator('.dropzone-placeholder')).toBeVisible();
        expect(await page.evaluate(() => (window as any).cleared)).toBe(true);
        expect(
            await page.locator('input[type="file"]').evaluate((input: HTMLInputElement) => input.files?.length)
        ).toBe(0);
    });
}

test('multiple: dispatches dropzone:clear when the last file is removed', async ({ page }) => {
    await page.goto('/ux-dropzone/multiple');
    await page.locator('.dropzone-container').evaluate((container) => {
        (window as any).cleared = false;
        container.addEventListener('dropzone:clear', () => ((window as any).cleared = true));
    });
    await page
        .locator('input[type="file"]')
        .setInputFiles([{ name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') }]);

    await page.locator('.dropzone-preview-list-remove').click();

    await expect(page.locator('.dropzone-container')).toHaveAttribute('data-state', 'empty');
    expect(await page.evaluate(() => (window as any).cleared)).toBe(true);
});

test('multiple: previews the images with one object URL each, revoked when the file is removed', async ({ page }) => {
    await page.addInitScript(() => {
        const created: string[] = [];
        const revoked: string[] = [];
        const createObjectURL = URL.createObjectURL.bind(URL);
        const revokeObjectURL = URL.revokeObjectURL.bind(URL);
        URL.createObjectURL = (object) => {
            const url = createObjectURL(object);
            created.push(url);

            return url;
        };
        URL.revokeObjectURL = (url) => {
            revoked.push(url);
            revokeObjectURL(url);
        };
        (window as any).objectUrls = { created, revoked };
    });
    await page.goto('/ux-dropzone/multiple');
    const png = Buffer.from(
        'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==',
        'base64'
    );
    const input = page.locator('input[type="file"]');
    const images = page.locator('.dropzone-preview-list-item .dropzone-preview-image');

    await input.setInputFiles([{ name: 'a.png', mimeType: 'image/png', buffer: png }]);
    await input.setInputFiles([{ name: 'b.png', mimeType: 'image/png', buffer: png }]);
    await expect(images).toHaveCount(2);
    await expect(images.nth(1)).toBeVisible();

    const { created, revoked } = await page.evaluate(() => (window as any).objectUrls);
    expect(created).toHaveLength(2);
    expect(revoked).toStrictEqual([]);
    expect(
        await images.evaluateAll((elements) => elements.map((element) => element.style.backgroundImage))
    ).toStrictEqual(created.map((url: string) => `url("${url}")`));
    expect(await page.evaluate((url) => fetch(url).then((response) => response.ok), created[1])).toBe(true);

    await page.locator('.dropzone-preview-list-remove').first().click();

    await expect(images).toHaveCount(1);
    expect(await page.evaluate(() => (window as any).objectUrls.revoked)).toStrictEqual([created[0]]);
});

test('multiple: holds the submission until the pre-add listeners are done', async ({ page }) => {
    await page.goto('/ux-dropzone/multiple');
    await page.locator('.dropzone-container').evaluate((container) => {
        container.addEventListener('dropzone:pre-add', (event: any) => {
            event.detail.waitUntil(
                new Promise((resolve) => setTimeout(resolve, 500)).then(() =>
                    event.detail.files.map(
                        (file: File) =>
                            new File([file], `renamed-${file.name}`, {
                                type: file.type,
                                lastModified: file.lastModified,
                            })
                    )
                )
            );
        });
    });

    await page
        .locator('input[type="file"]')
        .setInputFiles([{ name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') }]);
    await expect(page.locator('.dropzone-container')).toHaveAttribute('data-state', 'processing');
    await page.locator('#upload-submit').click();

    await expect(page.locator('#upload-success')).toContainText('renamed-a.txt');
    await expect(page.locator('#upload-success')).toContainText('Uploaded 1 file(s)');
});

test('multiple: holds a submission that Turbo sends', async ({ page }) => {
    await page.goto('/ux-dropzone/multiple');
    await page.waitForFunction(() => 'Turbo' in window);
    await page.locator('form').evaluate((form) => {
        form.removeAttribute('data-turbo');
        (window as any).turboSubmissions = [];
        document.addEventListener('turbo:submit-start', (event: any) => {
            const body = event.detail.formSubmission.fetchRequest.body as FormData;
            (window as any).turboSubmissions.push(
                Array.from(body.values())
                    .filter((value) => value instanceof File)
                    .map((file) => (file as File).name)
            );
        });
    });
    await page.locator('.dropzone-container').evaluate((container) => {
        container.addEventListener('dropzone:pre-add', (event: any) => {
            event.detail.waitUntil(
                new Promise((resolve) => setTimeout(resolve, 500)).then(() =>
                    event.detail.files.map(
                        (file: File) =>
                            new File([file], `renamed-${file.name}`, {
                                type: file.type,
                                lastModified: file.lastModified,
                            })
                    )
                )
            );
        });
    });

    await page
        .locator('input[type="file"]')
        .setInputFiles([{ name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') }]);
    await page.locator('#upload-submit').click();

    await expect.poll(() => page.evaluate(() => (window as any).turboSubmissions)).toStrictEqual([['renamed-a.txt']]);
});

test('single: submits the file a pre-submit listener resolves', async ({ page }) => {
    await page.goto('/ux-dropzone/single');
    await page.locator('.dropzone-container').evaluate((container) => {
        container.addEventListener('dropzone:pre-submit', (event: any) => {
            event.detail.waitUntil(
                new Promise((resolve) => setTimeout(resolve, 300)).then(() =>
                    event.detail.files.map(
                        (file: File) =>
                            new File([file], `cropped-${file.name}`, {
                                type: file.type,
                                lastModified: file.lastModified,
                            })
                    )
                )
            );
        });
    });
    await page
        .locator('input[type="file"]')
        .setInputFiles([{ name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') }]);

    await page.locator('#upload-submit').click();

    await expect(page.locator('#upload-success')).toContainText('Uploaded: cropped-a.txt');
});

test('multiple: announces the files left out', async ({ page }) => {
    await page.goto('/ux-dropzone/multiple');
    await page.locator('.dropzone-container').evaluate((container) => {
        container.setAttribute('data-symfony--ux-dropzone--dropzone-max-files-value', '1');
    });
    const feedback = page.getByRole('status');

    await page.locator('input[type="file"]').setInputFiles([
        { name: 'a.txt', mimeType: 'text/plain', buffer: Buffer.from('aaa') },
        { name: 'b.txt', mimeType: 'text/plain', buffer: Buffer.from('bbb') },
    ]);

    await expect(feedback).toHaveText('Too many files, not added: b.txt');
    await expect(feedback).toBeVisible();
});

for (const mode of ['single', 'multiple']) {
    test(`${mode}: shows the keyboard focus of its input`, async ({ page }) => {
        await page.goto(`/ux-dropzone/${mode}`);
        const container = page.locator('.dropzone-container');
        await expect(container).toHaveCSS('outline-style', 'none');

        await page.locator('.dropzone-input').focus();

        await expect(container).toHaveCSS('outline-style', 'solid');
    });
}
