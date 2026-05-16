<script>
import LoginForm from './components/LoginForm.vue';
import JsonTable from './components/JsonTable.vue';

export default{
name:'components',
components:{ LoginForm , JsonTable}
}
</script>

<template>
  <LoginForm />
  <JsonTable />
</template>
