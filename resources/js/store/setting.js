export default {
    namespaced: true,

    state: () => ({
        settings: null,
        loading: false,
    }),

    getters: {
        settings: state => state.settings,
        loading: state => state.loading,
    },

    mutations: {
        populateSettings: (state, payload) => state.settings = payload,
        changeLoadingStatus: (state, status) => state.loading = status,
    },

    actions: {
        async getSettings(context, payload) {
            context.commit('changeLoadingStatus', true)
            await axios.get(`get_settings`, payload).then(res => {
                context.commit('populateSettings', res.data.settings)
            }).catch(e => snackbar.error(e.response.statusText))
            context.commit('changeLoadingStatus', false)
        },

        async processSetting(context, payload) {
            let isSuccess = false
            await axios.post(payload.url, payload.data).then(res => {
                isSuccess = true
                context.dispatch('getSettings')
                snackbar.success(res.data.message)
            }).catch(e => snackbar.error(e.response.data.message))
            return isSuccess
        },
    }
}
