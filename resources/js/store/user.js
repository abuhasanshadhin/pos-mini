export default {
    namespaced: true,

    state: () => ({
        users: [],
        loading: false,
    }),

    getters: {
        users: state => state.users,
        loading: state => state.loading,
    },

    mutations: {
        populateUsers: (state, payload) => state.users = payload,
        changeLoadingStatus: (state, status) => state.loading = status,
    },

    actions: {
        async getUsers(context, payload) {
            context.commit('changeLoadingStatus', true)
            await axios.post(`get_users`, payload).then(res => {
                context.commit('populateUsers', res.data.users)
            }).catch(e => snackbar.error(e.response.statusText))
            context.commit('changeLoadingStatus', false)
        },

        async processUser(context, payload) {
            let isSuccess = false
            await axios.post(payload.url, payload.data).then(res => {
                isSuccess = true
                if (!payload.user) context.dispatch('getUsers')
                snackbar.success(res.data.message)
            }).catch(e => snackbar.error(e.response.data.message))
            return isSuccess
        },
    }
}
