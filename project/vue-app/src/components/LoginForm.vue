
<script setup>
import {ref} from 'vue';



const fullname = ref('')
const gender = ref('')

const submitForm = async () => {

    const formData = new FormData()

    formData.append('fullname', fullname.value)
    formData.append('gender', gender.value)

    const response = await fetch(
        'http://localhost/project/backend/insert.php',
        {
            method: 'POST',
            body: formData
        }
    )

    const data = await response.text()

    alert(data)
}



</script>

<template>

<form @submit.prevent="submitForm" class="">
    <input type="text" placeholder="Enter Name" v-model="fullname" style="margin: 1em; border-radius: 10px;
    padding: .5em; box-shadow: 1px 1px 1px 1px 1px  blue; border: none; outline: blue 1px solid;">

    <br><br>

    <input type="radio" value="Male" v-model="gender"> Male

    <input type="radio" value="Female" v-model="gender"> Female
    
    <button type="submit">
        Submit
    </button>
</form>

</template>