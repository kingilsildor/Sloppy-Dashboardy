export type NewsSource = 'nos' | 'nu' | 'tweakers' | 'bbc';

export type NewsItem = {
    title: string;
    summary: string;
    link: string;
    source: NewsSource;
    publishedAt: string;
};
