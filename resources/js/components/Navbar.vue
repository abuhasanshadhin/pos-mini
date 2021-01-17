<template>
    <div>
        <nav
            class="navbar navbar-expand navbar-light bg-white topbar mb-4 sticky-top shadow"
        >
            <!-- Topbar Navbar -->
            <h4 class="font-weight-bold text-uppercase text-primary ml-auto">
                {{
                    $store.getters["setting/settings"] != null
                        ? $store.getters["setting/settings"].shop_name
                        : ""
                }}
            </h4>
            <ul class="navbar-nav ml-auto">
                <div class="topbar-divider d-none d-sm-block"></div>

                <!-- Nav Item - User Information -->
                <li class="nav-item dropdown no-arrow">
                    <a
                        class="nav-link dropdown-toggle"
                        href="javascript:"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        :aria-expanded="showUserDropdown"
                        @click="showUserDropdown = !showUserDropdown"
                    >
                        <i class="fa fa-user-circle fa-2x"></i>
                    </a>
                    <!-- Dropdown - User Information -->
                    <div
                        v-if="showUserDropdown"
                        class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                        aria-labelledby="userDropdown"
                        v-on-clickaway="() => (showUserDropdown = false)"
                    >
                        <router-link to="account-edit" class="dropdown-item">
                            <i
                                class="fas fa-user-circle fa-sm fa-fw mr-2 text-gray-400"
                            ></i>
                            Account
                        </router-link>
                        <div class="dropdown-divider"></div>
                        <button
                            @click.prevent="logout"
                            type="button"
                            class="dropdown-item"
                        >
                            <i
                                class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"
                            ></i>
                            Logout
                        </button>
                    </div>
                </li>
            </ul>
        </nav>
    </div>
</template>

<script>
import { directive as onClickAway } from "vue-clickaway";

export default {
    directives: {
        onClickaway: onClickAway,
    },
    data() {
        return {
            showUserDropdown: false,
        };
    },
    watch: {
        showUserDropdown: function (val) {
            if (val) this.showAlertDropdown = this.showMessageDropdown = false;
        },
    },
    methods: {
        logout() {
            this.$store.dispatch("auth/logout");
            this.$router.push("/");
        },
    },
};
</script>

<style lang="sass">
</style>
