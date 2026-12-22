export type RecipeSummary = {
    id: number;
    name: string;
    servings: number | null;
    minutes: number | null;
};

export type Recipe = RecipeSummary & {
    ingredients: string[];
    steps: string[];
};
