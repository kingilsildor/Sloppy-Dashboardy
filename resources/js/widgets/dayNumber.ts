const DAY = 86_400_000;

export const getDayNumber = (moment: Date): number =>
    Date.UTC(moment.getFullYear(), moment.getMonth(), moment.getDate()) / DAY;
