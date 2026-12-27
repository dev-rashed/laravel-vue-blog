import Vue from "vue";
Vue.component("blog-app", require("./components/Main").default);

const app = new Vue({
    el: "#app"
});
