# Vue 3 + Vite

This template should help get you started developing with Vue 3 in Vite. The template uses Vue 3 `<script setup>` SFCs, check out the [script setup docs](https://v3.vuejs.org/api/sfc-script-setup.html#sfc-script-setup) to learn more.

Learn more about IDE Support for Vue in the [Vue Docs Scaling up Guide](https://vuejs.org/guide/scaling-up/tooling.html#ide-support).

<template>

<form class="w-50 mt-5 card p-4" @submit.prevent="submitForm">

    <label for="fullName" class="form-label">Full Name</label>

    <input
        type="text"
        class="form-control"
        id="fullName"
        placeholder="Enter your full name"
        v-model="fullname"
    >

    <div class="gender m-2">

        <label for="gender" class="form-lable me-5">Gender:</label>

        <input
            type="radio"
            class="form-check-input"
            value="Male"
            v-model="gender"
        > Male

        <input
            type="radio"
            class="form-check-input ms-3"
            value="Female"
            v-model="gender"
        > Female

    </div>

    <div class="hobbies">

        <label for="hobbies">Hobbies:</label>

        <input
            type="checkbox"
            class="form-checkbox ms-2"
            value="Reading"
            v-model="hobbies"
        > Reading

        <input
            type="checkbox"
            class="form-checkbox ms-2"
            value="Sports"
            v-model="hobbies"
        > Sports

        <input
            type="checkbox"
            class="form-checkbox ms-2"
            value="Music"
            v-model="hobbies"
        > Music

    </div>

    <div class="dis">

        <label for="desc" class="m-2">Description:</label><br>

        <textarea
            name="des"
            id="desc"
            class="mt-1 border-1 shadow-sm p-3"
            v-model="description"
        ></textarea>

    </div>

    <div>
        <button class="btn mt-2 bg-success text-light">
            Submit
        </button>
    </div>

</form>

</template>
