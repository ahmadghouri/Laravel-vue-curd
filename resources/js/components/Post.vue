<template>
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-3xl font-bold mb-5 ">Post</h1>

        <form class="mb-6 bg-white p-4 shadow-md rounded-md" @submit.prevent="submitForm">
            <div class="mb-4">
                <input type="text" v-model="fromData.title" placeholder="title"
                    class="w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>

            <div class="mb-4">
                <textarea v-model="fromData.content" placeholder="content"
                    class="w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-300"></textarea>
            </div>
            <button type="submit" class=" bg-indigo-500 text-white px-4 py-2 rounded-md hover:bg-indigo-600">{{
                editingPostId ? 'Update' : 'Create' }}</button>
            <button type="button" v-if="editingPostId"
                class=" bg-red-500 text-white px-4 py-2 ml-3 rounded-md hover:bg-red-600"
                @click="cancelUpdate">Cancal</button>
        </form>

        <div v-for="post in posts" :key="post.id" class="mb-4 bg-white p-4 shadow-md rounded-md">
            <ShowPost :post="post" :fetchPosts="fetchPosts" :updatePost="updatePost" />
        </div>


        <!-- Pagination -->
        <div v-if="links?.length" class="flex justify-center items-center space-x-2 my-6">
            <button v-for="(link, index) in links" :key="index" @click="link.url && fetchPosts(link.url)"
                :disabled="!link.url" class="px-4 py-2 rounded-md" :class="[
                    link.active ? 'bg-indigo-500 text-white hover:bg-indigo-600' : '',
                    !link.active && link.url ? 'bg-gray-500 text-white hover:bg-gray-600' : '',
                    !link.url ? 'bg-gray-300 text-gray-700 cursor-not-allowed' : ''
                ]" v-html="link.label">
            </button>
        </div>


    </div>
</template>

<script setup>
import axios from 'axios';
import { onMounted, ref } from 'vue';
import ShowPost from './ShowPost.vue';
const posts = ref([]);
const links = ref([]);
const editingPostId = ref(null);



const fromData = ref({
    title: '',
    content: ''
})
const fetchPosts = async (url = '/api/posts') => {
    try {
        const relativeUrl = url.replace(window.location.origin, '');
        const res = await axios.get(relativeUrl);
        const data = res.data;
        posts.value = data.data;
        links.value = data.links;
    } catch (error) {
        console.log(error);
    }
}

// const fetchPosts = async () => {
//     const res = await axios.get('/api/posts');
//     let data = res.data
//     posts.value = data.data;
//     links.value = data.links;
// }
const submitForm = async () => {
    try {
        // update post
        if (editingPostId.value) {
            const res = await axios.put(`/api/posts/${editingPostId.value}`, {
                title: fromData.value.title,
                content: fromData.value.content
            })
            editingPostId.value = null;
            fromData.value.title = "";
            fromData.value.content = "";
            if (res.status === 200) {
                alert('post updated');
                fetchPosts();
            }
            console.log(res.data);

        }
        else {
            // create post
            const res = await axios.post('/api/posts', fromData.value);
            if (res.status === 201) {
                alert('post created');
            }
            fetchPosts();
            fromData.value.title = '';
            fromData.value.content = '';
        }
    } catch (error) {
        console.log(error);

    }
}

const updatePost = async (post) => {
    fromData.value.title = post.title,
        fromData.value.content = post.content,
        editingPostId.value = post.id
}
const cancelUpdate = () => {
    fromData.value.title = "",
        fromData.value.content = "",
        editingPostId.value = null
}
onMounted(fetchPosts)
// onMounted(async () => {
//     const res = await axios.get('/api/posts');
//     console.log(res.data.data);

//     posts.value = res.data.data;

// })



</script>
