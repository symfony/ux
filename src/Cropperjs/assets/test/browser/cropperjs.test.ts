import { expect, test } from '@playwright/test';

test('Can display and interact with Cropper.js', async ({ page }) => {
    await page.goto('/ux-cropperjs/crop');

    // Wait for the cropper to be initialized
    const cropperContainer = page.locator('.cropperjs');
    await expect(cropperContainer).toBeVisible();

    // Check that the canvas is created by Cropper.js
    const cropperCanvas = page.locator('.cropper-canvas');
    await expect(cropperCanvas).toBeVisible();

    // Check that the crop box is visible
    const cropBox = page.locator('.cropper-crop-box');
    await expect(cropBox).toBeVisible();

    const actionE = page.locator('[data-cropper-action="e"].cropper-line');
    const actionEBox = await cropBox.boundingBox();
    if (actionEBox) {
        // Drag the east handle to resize the crop box
        await actionE.hover({ force: true });
        await page.mouse.down();
        await page.mouse.move(actionEBox.x + actionEBox.width - 200, actionEBox.y + actionEBox.height / 2);
        await page.mouse.up();
    }

    // Submit the form to crop the image
    await page.click('#crop-submit');

    // Wait for the cropped image to be displayed
    await expect(page.locator('#crop-success')).toBeVisible();
    await expect(page.locator('#cropped-result')).toBeVisible();

    // Verify the cropped image is a valid base64 image
    const croppedImage = page.locator('#cropped-result');
    expect(await croppedImage.getAttribute('src')).toContain('data:image/jpeg;base64,');
    const croppedImageWidth = await croppedImage.evaluate((img: HTMLImageElement) => img.naturalWidth);
    const croppedImageHeight = await croppedImage.evaluate((img: HTMLImageElement) => img.naturalHeight);
    expect(croppedImageWidth).toBeGreaterThanOrEqual(540); // Chrome
    expect(croppedImageWidth).toBeLessThanOrEqual(541); // Firefox
    expect(croppedImageHeight).toEqual(461);
});

test('Can display Cropper.js with aspect ratio constraint', async ({ page }) => {
    await page.goto('/ux-cropperjs/crop-with-aspect-ratio');

    // Wait for the cropper to be initialized
    const cropperContainer = page.locator('.cropperjs');
    await expect(cropperContainer).toBeVisible();

    // Check that the canvas and crop box are visible
    await expect(page.locator('.cropper-canvas')).toBeVisible();
    await expect(page.locator('.cropper-crop-box')).toBeVisible();

    // Submit the form to crop the image
    await page.click('#crop-submit');

    // Wait for the cropped image to be displayed
    await expect(page.locator('#crop-success')).toBeVisible();
    await expect(page.locator('#cropped-result')).toBeVisible();

    // Verify the cropped image is a valid base64 image, and has the correct aspect ratio (16:9)
    const croppedImage = page.locator('#cropped-result');
    expect(await croppedImage.getAttribute('src')).toContain('data:image/jpeg;base64,');
    expect(await croppedImage.evaluate((img: HTMLImageElement) => img.naturalWidth / img.naturalHeight)).toBeCloseTo(
        16 / 9,
        1
    );
});

function readAverageColorsOfSquares(image: CanvasImageSource) {
    const canvas = document.createElement('canvas');
    canvas.width = 240;
    canvas.height = 160;
    const context = canvas.getContext('2d');
    context.drawImage(image, 0, 0);
    const { data } = context.getImageData(0, 0, 240, 160);
    const squares = Array.from({ length: 24 }, () => [0, 0, 0]);
    data.forEach((value, index) => {
        const pixel = Math.floor(index / 4);
        const square = squares[Math.floor(pixel / 240 / 40) * 6 + Math.floor((pixel % 240) / 40)];
        if (index % 4 < 3) {
            square[index % 4] += value / 1600;
        }
    });

    return squares.flat();
}

for (const { name, path } of [
    { name: 'an image', path: '/ux-cropperjs/crop' },
    { name: 'a photo with an EXIF orientation', path: '/ux-cropperjs/crop-with-exif-orientation' },
]) {
    for (const { transformation, rotate, scaleX } of [
        { transformation: 'as it is', rotate: 0, scaleX: 1 },
        { transformation: 'rotated', rotate: 90, scaleX: 1 },
        { transformation: 'mirrored', rotate: 0, scaleX: -1 },
        { transformation: 'mirrored and tilted', rotate: 20, scaleX: -1 },
    ]) {
        test(`Can crop ${name} ${transformation}`, async ({ page }) => {
            await page.goto(path);
            await expect(page.locator('.cropper-crop-box')).toBeVisible();

            const selection = await page.locator('.cropperjs-image').evaluateHandle(
                (image: any, { rotate, scaleX }) => {
                    image.cropper.rotate(rotate).scaleX(scaleX);
                    image.cropper.setData({ x: 120, y: 160, width: 240, height: 160 });

                    return image.cropper.getCroppedCanvas({ fillColor: '#fff' });
                },
                { rotate, scaleX }
            );
            const selectionColors = await selection.evaluate(readAverageColorsOfSquares);
            await page.click('#crop-submit');

            const result = page.locator('#cropped-result');
            await expect(result).toHaveJSProperty('naturalWidth', 240);
            await expect(result).toHaveJSProperty('naturalHeight', 160);
            const resultColors = await result.evaluate(readAverageColorsOfSquares);
            const differences = resultColors.map((color, index) => Math.abs(color - selectionColors[index]));
            expect(Math.max(...differences)).toBeLessThan(20);
        });
    }
}
