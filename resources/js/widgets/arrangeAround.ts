import type { Layout } from 'grid-layout-plus';

type Item = Layout[number];

const overlaps = (a: Item, b: Item) =>
    a.x < b.x + b.w && a.x + a.w > b.x && a.y < b.y + b.h && a.y + a.h > b.y;

const isFree = (item: Item, placed: Layout) =>
    !placed.some((other) => overlaps(item, other));

const findFreeSpot = (
    item: Item,
    placed: Layout,
    columns: number,
    rows: number,
): Item | null => {
    for (let y = 0; y + item.h <= rows; y++) {
        for (let x = 0; x + item.w <= columns; x++) {
            const candidate = { ...item, x, y };

            if (isFree(candidate, placed)) {
                return candidate;
            }
        }
    }

    return null;
};

const placeAll = (
    items: Layout,
    placed: Layout,
    columns: number,
    rows: number,
): Layout | null => {
    const result = [...placed];

    for (const item of items) {
        const spot = findFreeSpot(item, result, columns, rows);

        if (!spot) {
            return null;
        }

        result.push(spot);
    }

    return result;
};

export function arrangeAround(
    dropped: Item,
    previous: Layout,
    columns: number,
    rows: number,
): Layout | null {
    const pinned = {
        ...dropped,
        x: Math.max(0, Math.min(dropped.x, columns - dropped.w)),
        y: Math.max(0, Math.min(dropped.y, rows - dropped.h)),
    };
    const others = previous
        .filter(({ i }) => i !== pinned.i)
        .toSorted((a, b) => a.y - b.y || a.x - b.x);
    const unaffected = others.filter((item) => !overlaps(item, pinned));
    const displaced = others.filter((item) => overlaps(item, pinned));

    return (
        placeAll(displaced, [pinned, ...unaffected], columns, rows) ??
        placeAll(others, [pinned], columns, rows)
    );
}
