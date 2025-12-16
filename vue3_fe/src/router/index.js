//import vue router
import { createRouter, createWebHistory } from "vue-router";

//define a routes
const routes = [
  {
    path: "/",
    name: "home",
    component: () => import(/* webpackChunkName: "home" */ "../views/home.vue"),
  },
  {
    path: "/movies",
    name: "movies.index",
    component: () =>
      import(/* webpackChunkName: "index" */ "../views/movies/index.vue"),
  },
  {
    path: "/show",
    name: "movies.show",
    component: () =>
      import(/* webpackChunkName: "index" */ "../views/movies/show.vue"),
  },
  {
    path: "/create",
    name: "movies.create",
    component: () =>
      import(/* webpackChunkName: "create" */ "../views/movies/create.vue"),
  },
  {
    path: "/edit/:id",
    name: "movies.edit",
    component: () =>
      import(/* webpackChunkName: "edit" */ "../views/movies/edit.vue"),
  },
];

//create router
const router = createRouter({
  history: createWebHistory(),
  routes, // <-- routes,
});

export default router;
