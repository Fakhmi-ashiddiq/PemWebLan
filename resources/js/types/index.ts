export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    position?: string;
    bio?: string;
    roles: string[];
}

export interface Project {
    id: number;
    name: string;
    description: string;
    manager_id: number;
    start_date: string;
    end_date: string;
    status: 'planning' | 'in_progress' | 'completed' | 'on_hold';
    manager?: User;
    tasks?: Task[];
}

export interface Task {
    id: number;
    title: string;
    description: string;
    project_id: number;
    assigned_to: number;
    status: 'todo' | 'in_progress' | 'done';
    priority: 1 | 2 | 3;
    due_date: string;
    assignee?: User;
    comments?: Comment[];
}

export interface Comment {
    id: number;
    content: string;
    task_id: number;
    user_id: number;
    user?: User;
    created_at: string;
}
