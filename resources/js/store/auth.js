export default {
    namespaced: true,

    state: () => ({
        user: null,
    }),

    getters: {
        user: state => state.user,
        role: state => state.user != null ? state.user.role : null,
    },

    mutations: {
        setUser: (state, _user) => state.user = _user,
    },

    actions: {
        async processLogin(context, payload) {
            let isSuccess = false
            await axios.post(payload.url, payload.data).then(res => {
                isSuccess = true
                let _token = res.data.token
                localStorage.setItem('_token', _token)
                axios.defaults.headers.common['Authorization'] = _token
                context.commit('setUser', res.data.user)
                snackbar.success(res.data.message)
            }).catch(e => snackbar.error(e.response.data.message))

            return isSuccess
        },

        logout(context) {
            axios.defaults.headers.common['Authorization'] = ''
            localStorage.removeItem('_token')
        },

        async getCurrentUser(context) {
            await axios.get('current_user').then(res => {
                context.commit('setUser', res.data.user)
            }).catch(e => snackbar.error(e.response.statusText))
        },
    }
}
