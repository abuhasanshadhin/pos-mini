export default {
    namespaced: true,

    state: () => ({
        categories: [],
        loading: false,
    }),

    getters: {
        categories: state => state.categories,
        loading: state => state.loading,
    },

    mutations: {
        populateCategories: (state, payload) => state.categories = payload,
        changeLoadingStatus: (state, status) => state.loading = status,
    },

    actions: {
        async getCategories(context, payload) {
            context.commit('changeLoadingStatus', true)
            await axios.post(`get_categories`, payload).then(res => {
                context.commit('populateCategories', res.data.categories)
            }).catch(e => snackbar.error(e.response.statusText))
            context.commit('changeLoadingStatus', false)
        },

        async processCategory(context, payload) {
            let isSuccess = false
            await axios.post(payload.url, payload.data).then(res => {
                isSuccess = true
                context.dispatch('getCategories')
                snackbar.success(res.data.message)
            }).catch(e => snackbar.error(e.response.data.message))
            return isSuccess
        },
    }
}
