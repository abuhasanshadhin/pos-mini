import Vue from 'vue'
import Vuex from 'vuex'

import category from './category'
import product from './product'

Vue.use(Vuex)

const store = new Vuex.Store({
    modules: {
        category,
        product,
    }
})

export default store
