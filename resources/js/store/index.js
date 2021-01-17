import Vue from 'vue'
import Vuex from 'vuex'

import category from './category'
import product from './product'
import setting from './setting'
import user from './user'
import sale from './sale'
import auth from './auth'

Vue.use(Vuex)

const store = new Vuex.Store({
    state: () => ({
        dashboardData: null,
        dashboardDataLoading: false,
    }),

    getters: {
        dashboardData: state => state.dashboardData,
        dashboardDataLoading: state => state.dashboardDataLoading,
    },

    mutations: {
        setDashboardData: (state, payload) => state.dashboardData = payload,
        setDashboardDataLoading: (state, payload) => state.dashboardDataLoading = payload,
    },

    actions: {
        async getDashboardData(context, payload) {
            context.commit('setDashboardDataLoading', true)
            await axios.get(`get_dashboard_data`, payload).then(res => {
                context.commit('setDashboardData', res.data.dashboard_data)
            }).catch(e => snackbar.error(e.response.statusText))
            context.commit('setDashboardDataLoading', false)
        },
    },

    modules: {
        category,
        product,
        setting,
        user,
        sale,
        auth,
    }
})

export default store
