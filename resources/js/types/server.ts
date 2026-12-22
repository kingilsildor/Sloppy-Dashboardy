export type ServerDisk = {
    name: string;
    usedGigabytes: number;
    totalGigabytes: number;
};

export type ServerCores = {
    total: number;
    used: number;
    simulations: number;
};

export type ServerStats = {
    isExample: boolean;
    disks: ServerDisk[];
    cores: ServerCores;
};
