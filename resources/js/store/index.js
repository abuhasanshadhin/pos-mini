import Vue from 'vue'
import Vuex from 'vuex'

import category from './category'
import product from './product'
import setting from './setting'

Vue.use(Vuex)

const store = new Vuex.Store({
    modules: {
        category,
        product,
        setting,
    }
})

export default store
