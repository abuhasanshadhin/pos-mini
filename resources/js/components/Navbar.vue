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
                        <span
                            class="mr-2 d-none d-lg-inline text-gray-600 small"
                            >Valerie Luna</span
                        >
                        <img
                            class="img-profile rounded-circle"
                            src="https://source.unsplash.com/QAB-WJcbgJk/60x60"
                        />
                    </a>
                    <!-- Dropdown - User Information -->
                    <div
                        v-if="showUserDropdown"
                        class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                        aria-labelledby="userDropdown"
                        v-on-clickaway="() => (showUserDropdown = false)"
                    >
                        <a class="dropdown-item" href="#">
                            <i
                                class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"
                            ></i>
                            Profile
                        </a>
                        <a class="dropdown-item" href="#">
                            <i
                                class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"
                            ></i>
                            Settings
                        </a>
                        <a class="dropdown-item" href="#">
                            <i
                                class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"
                            ></i>
                            Activity Log
                        </a>
                        <div class="dropdown-divider"></div>
                        <a
                            class="dropdown-item"
                            href="javascript:"
                            @click="logout"
                        >
                            <i
                                class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"
                            ></i>
                            Logout
                        </a>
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
        logout() {},
    },
};
</script>

<style lang="sass">
</style>
