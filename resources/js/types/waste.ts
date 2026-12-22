export type WasteAddress = {
    postcode: string;
    houseNumber: number;
    addition: string | null;
};

export type WasteDay = {
    date: string;
    daysFromToday: number;
    types: { type: string; name: string }[];
};

export type WasteCalendar = {
    hasAddress: boolean;
    isUnavailable: boolean;
    days: WasteDay[];
};
