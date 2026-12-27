<template>
    <div class="container py-4">
        <h1 class="text-center mb-4">Laravel Vue Blog</h1>

        <div v-if="error" class="alert alert-danger">{{ error }}</div>

        <form class="card card-body mb-4" @submit.prevent="save">
            <h2 class="h5">{{ editing ? "Edit post" : "New post" }}</h2>
            <input v-model="form.title" class="form-control mb-2" placeholder="Title" required />
            <textarea v-model="form.body" class="form-control mb-2" rows="4" placeholder="Body" required></textarea>
            <div>
                <button class="btn btn-primary" type="submit">{{ editing ? "Update" : "Publish" }}</button>
                <button v-if="editing" class="btn btn-secondary" type="button" @click="reset">Cancel</button>
            </div>
        </form>

        <p v-if="loading">Loading posts…</p>
        <article v-for="post in posts" :key="post.id" class="card card-body mb-3">
            <h2 class="h4">{{ post.title }}</h2>
            <p class="text-muted">{{ post.published_at }}</p>
            <p>{{ post.body }}</p>
            <div>
                <button class="btn btn-sm btn-outline-primary" @click="edit(post)">Edit</button>
                <button class="btn btn-sm btn-outline-danger" @click="remove(post)">Delete</button>
            </div>
        </article>
        <p v-if="!loading && !posts.length">No published posts yet. Run <code>php artisan migrate --seed</code>.</p>
    </div>
</template>

<script>
import axios from "axios";

export default {
    data() {
        return {
            posts: [],
            loading: true,
            error: "",
            editing: null,
            form: { title: "", body: "" },
        };
    },
    mounted() {
        this.load();
    },
    methods: {
        async load() {
            this.loading = true;
            try {
                const { data } = await axios.get("/api/posts");
                this.posts = data.data || data;
            } catch (e) {
                this.error = "Could not load posts from /api/posts.";
            } finally {
                this.loading = false;
            }
        },
        async save() {
            try {
                if (this.editing) {
                    await axios.put(`/api/posts/${this.editing}`, this.form);
                } else {
                    await axios.post("/api/posts", this.form);
                }
                this.reset();
                this.load();
            } catch (e) {
                this.error = "Could not save the post. Check the title and body.";
            }
        },
        edit(post) {
            this.editing = post.id;
            this.form = { title: post.title, body: post.body };
        },
        async remove(post) {
            if (!window.confirm(`Delete "${post.title}"?`)) return;
            await axios.delete(`/api/posts/${post.id}`);
            this.load();
        },
        reset() {
            this.editing = null;
            this.form = { title: "", body: "" };
            this.error = "";
        },
    },
};
</script>
