<template>
  <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div v-if="project" class="px-4 py-6 sm:px-0">
      <!-- Project Header -->
      <div class="flex justify-between items-start mb-6">
        <div>
          <h1 class="text-3xl font-bold text-gray-900">{{ project.name }}</h1>
          <p class="mt-2 text-gray-600">{{ project.description }}</p>
        </div>
        <div class="flex space-x-2">
          <button v-if="canManageTasks" @click="showCreateTaskModal = true"
            class="btn-primary">
            Add Task
          </button>
          <button v-if="canUpdateProject" @click="showEditModal = true"
            class="btn-secondary">
            Edit Project
          </button>
        </div>
      </div>

      <!-- Project Info -->
      <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
        <div class="px-4 py-5 sm:px-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Project Details</h3>
        </div>
        <div class="border-t border-gray-200">
          <dl>
            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
              <dt class="text-sm font-medium text-gray-500">Status</dt>
              <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                <span :class="getStatusClass(project.status)"
                  class="px-2 py-1 text-xs font-medium rounded-full">
                  {{ formatStatus(project.status) }}
                </span>
              </dd>
            </div>
            <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
              <dt class="text-sm font-medium text-gray-500">Project Manager</dt>
              <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                {{ project.manager?.name }}
              </dd>
            </div>
            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
              <dt class="text-sm font-medium text-gray-500">Timeline</dt>
              <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                {{ formatDate(project.start_date) }} - {{ formatDate(project.end_date) }}
              </dd>
            </div>
          </dl>
        </div>
      </div>

      <!-- Tasks List -->
      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Tasks</h3>
        </div>
        <div class="border-t border-gray-200">
          <ul class="divide-y divide-gray-200">
            <li v-for="task in project.tasks" :key="task.id" class="px-4 py-4">
              <div class="flex items-center justify-between">
                <div class="flex items-center">
                  <div class="ml-3">
                    <p class="text-sm font-medium text-gray-900">{{ task.title }}</p>
                    <p class="text-sm text-gray-500">{{ task.description }}</p>
                  </div>
                </div>
                <div class="flex items-center space-x-2">
                  <span :class="getTaskStatusClass(task.status)"
                    class="px-2 py-1 text-xs font-medium rounded-full">
                    {{ formatStatus(task.status) }}
                  </span>
                  <button v-if="canUpdateTask(task)" @click="editTask(task)"
                    class="text-blue-600 hover:text-blue-900">
                    Edit
                  </button>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, onMounted, computed } from 'vue';
import { useStore } from 'vuex';
import { useRoute } from 'vue-router';
import { Project, Task } from '../types';

export default defineComponent({
  name: 'ProjectDetail',
  setup() {
    const store = useStore();
    const route = useRoute();
    const projectId = parseInt(route.params.id as string);
    const project = computed(() => store.state.currentProject);
    const showCreateTaskModal = ref(false);
    const showEditModal = ref(false);

    const canManageTasks = computed(() => {
      const userRole = store.getters.userRole;
      return userRole === 'admin' || userRole === 'project_manager';
    });

    const canUpdateProject = computed(() => {
      const userRole = store.getters.userRole;
      const userId = store.getters.currentUser?.id;
      return userRole === 'admin' || 
             (userRole === 'project_manager' && project.value?.manager_id === userId);
    });

    onMounted(async () => {
      await store.dispatch('fetchProject', projectId);
    });

    const getStatusClass = (status: string) => {
      const classes = {
        planning: 'bg-yellow-100 text-yellow-800',
        in_progress: 'bg-blue-100 text-blue-800',
        completed: 'bg-green-100 text-green-800',
        on_hold: 'bg-red-100 text-red-800'
      };
      return classes[status as keyof typeof classes];
    };

    const getTaskStatusClass = (status: string) => {
      const classes = {
        todo: 'bg-gray-100 text-gray-800',
        in_progress: 'bg-blue-100 text-blue-800',
        done: 'bg-green-100 text-green-800'
      };
      return classes[status as keyof typeof classes];
    };

    const formatStatus = (status: string) => {
      return status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
    };

    const formatDate = (date: string) => {
      return new Date(date).toLocaleDateString();
    };

    const canUpdateTask = (task: Task) => {
      const userRole = store.getters.userRole;
      const userId = store.getters.currentUser?.id;
      return userRole === 'admin' || 
             userRole === 'project_manager' || 
             task.assigned_to === userId;
    };

    const editTask = (task: Task) => {
      // Implement task editing logic
    };

    return {
      project,
      showCreateTaskModal,
      showEditModal,
      canManageTasks,
      canUpdateProject,
      getStatusClass,
      getTaskStatusClass,
      formatStatus,
      formatDate,
      canUpdateTask,
      editTask
    };
  }
});
</script>
