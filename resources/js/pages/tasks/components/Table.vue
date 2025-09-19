<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { Task } from '../interfaces/Task';

const createForm = useForm({
    title:"",
    description:"",
});

const editForm = useForm({
   title:"",
    description:"",
    id:0, 
})

async function deleteUser(id: number) {
    try {
        await router.delete(`task/delete/${id}`, {
            onSuccess: () => {
                router.reload();
            },
        });
    } catch (e) {
        console.error('cannot delete task ', e);
    }
}

const { tasks } = withDefaults(defineProps<{ tasks: Task[] }>(), { tasks: () => [] });
</script>

<template>
    <div class="flex flex-col">
        <div class="-m-1.5 overflow-x-auto">
            <div class="inline-block min-w-full p-1.5 align-middle">
                <div class="overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Id</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Title</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Description</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Edit</th>
                                <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase">Delete</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200" v-for="task in tasks" :key="task.id">
                            <tr class="hover:bg-gray-100">
                                <td class="px-6 py-4 text-sm font-medium whitespace-nowrap text-gray-800">{{ task.id }}</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-800">{{ task.title }}</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-800">{{ task.description }}</td>
                                <td class="px-6 py-4 text-end text-sm font-medium whitespace-nowrap">
                                    <button @click="deleteUser(task.id)"
                                        type="button"
                                        class="inline-flex items-center gap-x-2 rounded-lg border border-transparent text-sm font-semibold text-blue-600 hover:text-blue-800 focus:text-blue-800 focus:outline-hidden disabled:pointer-events-none disabled:opacity-50"
                                    >
                                        Delete
                                    </button>
                                </td>
                                <td class="px-6 py-4 text-end text-sm font-medium whitespace-nowrap">
                                    <button
                                        type="button"
                                        class="focus:text-rede-800 inline-flex items-center gap-x-2 rounded-lg border border-transparent text-sm font-semibold text-red-600 hover:text-red-800 focus:outline-hidden disabled:pointer-events-none disabled:opacity-50"
                                    >
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>
