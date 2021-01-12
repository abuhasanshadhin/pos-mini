export default {
    namespaced: true,

    state: () => ({
        products: [],
        loading: false,
    }),

    getters: {
        products: state => state.products,
        loading: state => state.loading,
    },

    mutations: {
        populateProducts: (state, payload) => state.products = payload,
        changeLoadingStatus: (state, status) => state.loading = status,
    },

    actions: {
        async getProducts(context, payload) {
            context.commit('changeLoadingStatus', true)
            await axios.post(`get_products`, payload).then(res => {
                context.commit('populateProducts', res.data.products)
            }).catch(e => snackbar.error(e.response.statusText))
            context.commit('changeLoadingStatus', false)
        },

        async processProduct(context, payload) {
            let isSuccess = false
            await axios.post(payload.url, payload.data).then(res => {
                isSuccess = true
                context.dispatch('getProducts')
                snackbar.success(res.data.message)
            }).catch(e => snackbar.error(e.response.data.message))
            return isSuccess
        },
    }
}
