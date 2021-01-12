export default [
    {
        path: '/',
        component: () => import(/* webpackChunkName: "dashboard" */ './views/dashboard/Index')
    },
    {
        path: '/category',
        component: () => import(/* webpackChunkName: "category" */ './views/category/CategoryList')
    },
    {
        path: '/product',
        component: () => import(/* webpackChunkName: "product" */ './views/product/ProductList')
    },
]
