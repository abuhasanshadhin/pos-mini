async function guard(to, from, next) {
    let token = localStorage.getItem('_token')

    // if (token) {
    //     await axios.get('check_auth')
    //         .then(() => null)
    //         .catch(e => {
    //             snackbar.error(e.response.data.message)
    //             localStorage.removeItem('_token')
    //         })
    // }

    if (!token) {
        next('/')
    } else {
        next()
    }
}

export default [
    {
        path: '/',
        component: () => import(/* webpackChunkName: "login" */ './views/auth/Login')
    },
    {
        path: '/pos',
        beforeEnter: guard,
        component: () => import(/* webpackChunkName: "layout" */ './views/Layout'),
        children: [
            {
                path: '/',
                component: () => import(/* webpackChunkName: "dashboard" */ './views/dashboard/Dashboard'),
                meta: { public: true },
            },
            {
                path: '/category',
                beforeEnter: guard,
                component: () => import(/* webpackChunkName: "category" */ './views/category/CategoryList'),
                meta: { public: false },
            },
            {
                path: '/product',
                beforeEnter: guard,
                component: () => import(/* webpackChunkName: "product" */ './views/product/ProductList'),
                meta: { public: true },
            },
            {
                path: '/sale',
                beforeEnter: guard,
                component: () => import(/* webpackChunkName: "sale" */ './views/sale/SaleEntry'),
                meta: { public: true },
            },
            {
                path: '/sale-report',
                beforeEnter: guard,
                component: () => import(/* webpackChunkName: "sale-report" */ './views/sale/SaleReport'),
                meta: { public: false },
            },
            {
                path: '/shop-settings',
                beforeEnter: guard,
                component: () => import(/* webpackChunkName: "shop-settings" */ './views/setting/ShopSettings'),
                meta: { public: false },
            },
            {
                path: '/user',
                beforeEnter: guard,
                component: () => import(/* webpackChunkName: "user" */ './views/user/UserList'),
                meta: { public: false },
            },
            {
                path: '/account-edit',
                beforeEnter: guard,
                component: () => import(/* webpackChunkName: "account-edit" */ './views/user/AccountEdit'),
                meta: { public: true },
            },
        ]
    },
    {
        path: '*',
        redirect: '/pos',
    }
]
