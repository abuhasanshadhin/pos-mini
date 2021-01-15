import Vue from 'vue'
import Vuex from 'vuex'

import category from './category'
import product from './product'
import setting from './setting'
import user from './user'
import sale from './sale'

Vue.use(Vuex)

const store = new Vuex.Store({
    modules: {
        category,
        product,
        setting,
        user,
        sale,
    }
})

export default store
