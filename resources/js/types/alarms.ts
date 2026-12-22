export type Alarm = {
    id: number;
    title: string | null;
    time: string;
    weekdays: number[];
    isEnabled: boolean;
};
