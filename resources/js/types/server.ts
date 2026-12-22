export type ServerDisk = {
    name: string;
    usedGigabytes: number;
    totalGigabytes: number;
};

export type ServerStats = {
    isExample: boolean;
    disks: ServerDisk[];
};
