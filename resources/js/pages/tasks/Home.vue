<template>
    <div>
        <button>Add New Tasks</button>
        <Table :tasks="tasks" />
    </div>
</template>

<script setup lang="ts">
import Table from './components/Table.vue';
import { Task } from './interfaces/Task';

const { tasks } = withDefaults(defineProps<{ tasks: Task[] }>(), { tasks: () => [] });
</script>
