import { createStore } from 'vuex';
import { User, Project, Task } from '../types';
import axios from 'axios';

interface State {
    user: User | null;
    token: string | null;
    projects: Project[];
    currentProject: Project | null;
    tasks: Task[];
}

export default createStore({
    state: {
        user: null,
        token: localStorage.getItem('token'),
        projects: [],
        currentProject: null,
        tasks: [],
        loading: false,
        error: null,
    } as State,

    mutations: {
        setUser(state, user: User) {
            state.user = user;
        },
        setToken(state, token: string) {
            state.token = token;
            localStorage.setItem('token', token);
        },
        clearAuth(state) {
            state.user = null;
            state.token = null;
            localStorage.removeItem('token');
        },
        setProjects(state, projects: Project[]) {
            state.projects = projects;
        },
        setCurrentProject(state, project: Project) {
            state.currentProject = project;
        },
        setTasks(state, tasks: Task[]) {
            state.tasks = tasks;
        },
    },

    actions: {
        async login({ commit }, credentials: { email: string; password: string }) {
            try {
                const response = await axios.post('/api/auth/login', credentials);
                const { access_token, user } = response.data;
                commit('setToken', access_token);
                commit('setUser', user);
                axios.defaults.headers.common['Authorization'] = `Bearer ${access_token}`;
                return user;
            } catch (error) {
                throw error;
            }
        },

        async logout({ commit }) {
            try {
                await axios.post('/api/auth/logout');
                commit('clearAuth');
                delete axios.defaults.headers.common['Authorization'];
            } catch (error) {
                commit('clearAuth');
                throw error;
            }
        },

        async fetchProjects({ commit }) {
            try {
                const response = await axios.get('/api/projects');
                commit('setProjects', response.data);
                return response.data;
            } catch (error) {
                throw error;
            }
        },

        async fetchProject({ commit }, id: number) {
            try {
                const response = await axios.get(`/api/projects/${id}`);
                commit('setCurrentProject', response.data);
                return response.data;
            } catch (error) {
                throw error;
            }
        },

        async fetchProjectTasks({ commit }, projectId: number) {
            try {
                const response = await axios.get(`/api/projects/${projectId}/tasks`);
                commit('setTasks', response.data);
                return response.data;
            } catch (error) {
                throw error;
            }
        },

        async createProject({ commit, dispatch }, projectData: Partial<Project>) {
            try {
                const response = await axios.post('/api/projects', projectData);
                await dispatch('fetchProjects');
                return response.data;
            } catch (error) {
                throw error;
            }
        },

        async updateProject({ commit, dispatch }, { id, data }: { id: number; data: Partial<Project> }) {
            try {
                const response = await axios.put(`/api/projects/${id}`, data);
                await dispatch('fetchProject', id);
                return response.data;
            } catch (error) {
                throw error;
            }
        },

        async createTask({ commit, dispatch }, { projectId, taskData }: { projectId: number; taskData: Partial<Task> }) {
            try {
                const response = await axios.post(`/api/projects/${projectId}/tasks`, taskData);
                await dispatch('fetchProject', projectId);
                return response.data;
            } catch (error) {
                throw error;
            }
        },

        async updateTask({ commit, dispatch }, { projectId, taskId, data }: { projectId: number; taskId: number; data: Partial<Task> }) {
            try {
                const response = await axios.put(`/api/projects/${projectId}/tasks/${taskId}`, data);
                await dispatch('fetchProject', projectId);
                return response.data;
            } catch (error) {
                throw error;
            }
        },

        async updateTaskStatus({ commit, dispatch }, { projectId, taskId, status }: { projectId: number; taskId: number; status: string }) {
            try {
                const response = await axios.post(`/api/projects/${projectId}/tasks/${taskId}/status`, { status });
                await dispatch('fetchProject', projectId);
                return response.data;
            } catch (error) {
                throw error;
            }
        },
    },

    getters: {
        isAuthenticated: (state) => !!state.token,
        currentUser: (state) => state.user,
        userRole: (state) => state.user?.roles[0] || null,
    },
});
