export function element(html: string): Element {
    const container = document.createElement('div');
    container.innerHTML = html;
    return container.firstElementChild!;
}
