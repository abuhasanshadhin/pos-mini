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
        path: '/shop-settings',
        component: () => import(/* webpackChunkName: "shop-settings" */ './views/setting/ShopSettings')
    },
]
