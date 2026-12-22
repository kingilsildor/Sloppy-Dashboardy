import type { Profile } from '@/types/profiles';

export type Todo = {
    id: number;
    title: string;
    isDone: boolean;
};

export type TodoList = {
    profile: Profile;
    todos: Todo[];
};
