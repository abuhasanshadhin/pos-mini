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
    {
        path: '/sale',
        component: () => import(/* webpackChunkName: "sale" */ './views/sale/SaleEntry')
    },
    {
        path: '/sale-report',
        component: () => import(/* webpackChunkName: "sale-report" */ './views/sale/SaleReport')
    },
    {
        path: '/shop-settings',
        component: () => import(/* webpackChunkName: "shop-settings" */ './views/setting/ShopSettings')
    },
    {
        path: '/user',
        component: () => import(/* webpackChunkName: "user" */ './views/user/UserList')
    },
]
