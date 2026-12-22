export type MediaKind = 'movie' | 'series' | 'anime';

export type PlexItem = {
    id: number;
    kind: MediaKind;
    title: string;
    year: number;
    season: number | null;
    episode: number | null;
    addedOn: string;
};

export type PlexOverview = {
    isExample: boolean;
    items: PlexItem[];
};
