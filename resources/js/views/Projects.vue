<template>
  <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Projects</h1>
        <button v-if="canCreateProject" @click="showCreateModal = true"
          class="btn-primary">
          Create Project
        </button>
      </div>

      <!-- Projects Grid -->
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div v-for="project in projects" :key="project.id"
          class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-6">
            <div class="flex items-center justify-between">
              <h3 class="text-lg font-medium text-gray-900">
                {{ project.name }}
              </h3>
              <span :class="getStatusClass(project.status)"
                class="px-2 py-1 text-xs font-medium rounded-full">
                {{ formatStatus(project.status) }}
              </span>
            </div>
            <p class="mt-2 text-sm text-gray-600">
              {{ project.description }}
            </p>
            <div class="mt-4">
              <div class="text-sm text-gray-500">
                Manager: {{ project.manager?.name }}
              </div>
              <div class="text-sm text-gray-500">
                Timeline: {{ formatDate(project.start_date) }} - {{ formatDate(project.end_date) }}
              </div>
            </div>
            <div class="mt-4 flex justify-end space-x-2">
              <router-link :to="'/projects/' + project.id"
                class="btn-secondary text-sm">
                View Details
              </router-link>
            </div>
          </div>
        </div>
      </div>

      <!-- Create Project Modal -->
      <div v-if="showCreateModal" class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
          <div class="fixed inset-0 transition-opacity" @click="showCreateModal = false">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
          </div>

          <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form @submit.prevent="createProject">
              <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="mb-4">
                  <label class="block text-gray-700 text-sm font-bold mb-2">
                    Project Name
                  </label>
                  <input v-model="newProject.name" type="text" required
                    class="form-input" />
                </div>
                <div class="mb-4">
                  <label class="block text-gray-700 text-sm font-bold mb-2">
                    Description
                  </label>
                  <textarea v-model="newProject.description" required
                    class="form-input"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                      Start Date
                    </label>
                    <input v-model="newProject.start_date" type="date" required
                      class="form-input" />
                  </div>
                  <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                      End Date
                    </label>
                    <input v-model="newProject.end_date" type="date" required
                      class="form-input" />
                  </div>
                </div>
              </div>
              <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="submit"
                  class="btn-primary sm:ml-3">
                  Create
                </button>
                <button type="button" @click="showCreateModal = false"
                  class="btn-secondary">
                  Cancel
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, onMounted, computed } from 'vue';
import { useStore } from 'vuex';
import { Project } from '../types';

export default defineComponent({
  name: 'Projects',
  setup() {
    const store = useStore();
    const projects = computed(() => store.state.projects);
    const showCreateModal = ref(false);
    const newProject = ref({
      name: '',
      description: '',
      start_date: '',
      end_date: '',
      status: 'planning'
    });

    const canCreateProject = computed(() => {
      const userRole = store.getters.userRole;
      return userRole === 'admin' || userRole === 'project_manager';
    });

    onMounted(async () => {
      await store.dispatch('fetchProjects');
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

    const formatStatus = (status: string) => {
      return status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
    };

    const formatDate = (date: string) => {
      return new Date(date).toLocaleDateString();
    };

    const createProject = async () => {
      try {
        await store.dispatch('createProject', newProject.value);
        showCreateModal.value = false;
        newProject.value = {
          name: '',
          description: '',
          start_date: '',
          end_date: '',
          status: 'planning'
        };
      } catch (error) {
        console.error('Failed to create project:', error);
      }
    };

    return {
      projects,
      showCreateModal,
      newProject,
      canCreateProject,
      getStatusClass,
      formatStatus,
      formatDate,
      createProject
    };
  }
});
</script>
