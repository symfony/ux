export const listCases = [
    { name: 'reorders siblings', before: 'abc', after: 'cab' },
    { name: 'inserts between siblings', before: 'abc', after: 'adbc' },
    { name: 'removes the first item', before: 'abc', after: 'bc' },
    { name: 'reverses a list', before: 'abcd', after: 'dcba' },
    { name: 'combines moves, removals and insertions', before: 'abcde', after: 'dfac' },
];

export function items(keys: string): string {
    return Array.from(keys, (key) => `<li id="${key}">${key}</li>`).join('');
}
