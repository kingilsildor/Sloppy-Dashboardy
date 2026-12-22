export type TransitPlace = {
    name: string;
    latitude: number;
    longitude: number;
};

export type TransitMode = 'bus' | 'tram' | 'metro' | 'train' | 'ferry';

export type TransitDeparture = {
    at: string;
    delayMinutes: number;
    isCancelled: boolean;
};

export type TransitLine = {
    mode: TransitMode;
    line: string;
    headsign: string;
    stop: string;
    departures: TransitDeparture[];
};

export type TransitJourney = {
    departsAt: string;
    arrivesAt: string;
    legs: { mode: TransitMode; line: string }[];
};

export type TransitOverview = {
    lines: TransitLine[];
    journeys: TransitJourney[] | null;
};
