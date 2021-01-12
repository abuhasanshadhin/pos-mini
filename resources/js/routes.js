export default [
    {
        path: '/',
        component: () => import(/* webpackChunkName: "dashboard" */ './views/dashboard/Index')
    },
    {
        path: '/category',
        component: () => import(/* webpackChunkName: "category" */ './views/category/CategoryList')
    },
]
