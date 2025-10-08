<template>
    <h3 class="text-xl font-semibold">{{ post.title }}</h3>
    <p class="text-gray-700">{{ post.content }}</p>
    <button type="button" class=" bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600 mt-3"
        @click="updatePost(post)">Update</button>
    <button type="button" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 mt-3 ml-3"
        @click="deletePost(post.id)">Delete</button>
</template>
<script setup>
import axios from 'axios';

const props = defineProps({
    post: {
        type: Object,
        default: () => { },
    },
    fetchPosts: Function,
    updatePost: Function
})

const deletePost = async (id) => {
    try {
        const res = await axios.delete(`/api/posts/${id}`);
        if (res) {
            alert("Post deleted successfully");
            props.fetchPosts();
        }
    } catch (error) {
        console.log(error);

    }
}
</script>
