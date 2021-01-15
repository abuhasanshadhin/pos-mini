export default {
    namespaced: true,

    state: () => ({
        sales: [],
        amounts: null,
        loading: false,
    }),

    getters: {
        sales: state => state.sales,
        amounts: state => state.amounts,
        loading: state => state.loading,
    },

    mutations: {
        populateSales: (state, payload) => state.sales = payload,
        populateAmounts: (state, payload) => state.amounts = payload,
        changeLoadingStatus: (state, status) => state.loading = status,
    },

    actions: {
        async getSales(context, payload) {
            context.commit('changeLoadingStatus', true)
            await axios.post(`get_sales`, payload).then(res => {
                context.commit('populateSales', res.data.sales)
                context.commit('populateAmounts', {
                    subtotal: res.data.subtotal,
                    total_discount: res.data.total_discount,
                    total_tax: res.data.total_tax,
                    total_grand_total: res.data.total_grand_total,
                })
            }).catch(e => snackbar.error(e.response.statusText))
            context.commit('changeLoadingStatus', false)
        },

        async processSale(context, payload) {
            let _res = { isSuccess: false, sale: null }
            await axios.post(payload.url, payload.data).then(res => {
                _res.isSuccess = true
                _res.sale = res.data.sale
                context.dispatch('getSales')
                snackbar.success(res.data.message)
            }).catch(e => snackbar.error(e.response.data.message))
            return _res
        },
    }
}
