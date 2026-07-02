<template>
  <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Profile Information</h3>
          <p class="mt-1 max-w-2xl text-sm text-gray-500">Personal details and application settings.</p>
        </div>
        <div class="border-t border-gray-200">
          <dl>
            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
              <dt class="text-sm font-medium text-gray-500">Full name</dt>
              <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ user?.name }}</dd>
            </div>
            <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
              <dt class="text-sm font-medium text-gray-500">Email address</dt>
              <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ user?.email }}</dd>
            </div>
            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
              <dt class="text-sm font-medium text-gray-500">Position</dt>
              <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ user?.position || 'Not set' }}</dd>
            </div>
            <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
              <dt class="text-sm font-medium text-gray-500">Role</dt>
              <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ formatRole(userRole) }}</dd>
            </div>
          </dl>
        </div>
      </div>

      <!-- Change Password Section -->
      <div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Change Password</h3>
        </div>
        <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
          <form @submit.prevent="changePassword" class="space-y-4">
            <div>
              <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
              <input v-model="passwordForm.current_password" type="password" id="current_password" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" />
            </div>
            <div>
              <label for="new_password" class="block text-sm font-medium text-gray-700">New Password</label>
              <input v-model="passwordForm.new_password" type="password" id="new_password" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" />
            </div>
            <div>
              <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
              <input v-model="passwordForm.new_password_confirmation" type="password" id="new_password_confirmation" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" />
            </div>
            <div>
              <button type="submit" class="btn-primary">Change Password</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, computed } from 'vue';
import { useStore } from 'vuex';
import axios from 'axios';

export default defineComponent({
  name: 'Profile',
  setup() {
    const store = useStore();
    const user = computed(() => store.getters.currentUser);
    const userRole = computed(() => store.getters.userRole);

    const passwordForm = ref({
      current_password: '',
      new_password: '',
      new_password_confirmation: ''
    });

    const formatRole = (role: string) => {
      return role?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
    };

    const changePassword = async () => {
      try {
        await axios.post('/api/auth/change-password', passwordForm.value);
        passwordForm.value = {
          current_password: '',
          new_password: '',
          new_password_confirmation: ''
        };
        alert('Password changed successfully');
      } catch (error) {
        console.error('Failed to change password:', error);
        alert('Failed to change password');
      }
    };

    return {
      user,
      userRole,
      passwordForm,
      formatRole,
      changePassword
    };
  }
});
</script>
