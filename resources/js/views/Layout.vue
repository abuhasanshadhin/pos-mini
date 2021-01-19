<template>
    <div>
        <div id="wrapper">
            <!-- Sidebar -->
            <side-bar></side-bar>

            <div id="content-wrapper" class="d-flex flex-column">
                <div id="content">
                    <!-- Navbar -->
                    <nav-bar></nav-bar>

                    <div class="container-fluid">
                        <!-- Router View -->
                        <router-view></router-view>
                    </div>
                </div>

                <div v-if="$store.getters['auth/user']" class="username">
                    <i class="fa fa-user-circle"></i>
                    {{ $store.getters["auth/user"].name }}
                    <span
                        v-if="$store.getters['auth/user'].role == 1"
                        class="small"
                    >
                        (Admin)
                    </span>
                    <span
                        v-if="$store.getters['auth/user'].role == 2"
                        class="small"
                    >
                        (Cashier)
                    </span>
                </div>

                <footer class="sticky-footer bg-white">
                    <div class="container">
                        <div class="float-left">
                            <span
                                >Copyright &copy;
                                {{
                                    $store.getters["setting/settings"] != null
                                        ? $store.getters["setting/settings"]
                                              .shop_name
                                        : ""
                                }}
                                - {{ new Date().getFullYear() }}</span
                            >
                        </div>
                        <div class="float-right">
                            Developed By ❤️
                            <span class="text-primary">DevClub</span>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
</template>

<script>
import Sidebar from "../components/Sidebar";
import Navbar from "../components/Navbar";

export default {
    components: {
        SideBar: Sidebar,
        NavBar: Navbar,
    },
    data() {
        return {};
    },
    async created() {
        if (!this.$store.getters["setting/settings"]) {
            this.$store.dispatch("setting/getSettings");
        }

        if (!this.$store.getters["auth/user"]) {
            await this.$store.dispatch("auth/getCurrentUser");
        }

        let role = this.$store.getters["auth/role"];
        if (role == 2 && !this.$route.meta.public) {
            this.$router.push("/pos");
        }
    },
    methods: {},
};
</script>

<style lang="scss" scoped>
.access-denied {
    position: fixed;
    top: 0;
    height: 100%;
    width: 100%;
    background: rgba(0, 0, 0, 0.9);
    z-index: 99999;
    .message-body {
        position: relative;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 400px;
        color: #ffffff;
        h1 {
            font-size: 40px;
            color: rgb(255, 20, 20);
            text-align: center;
        }
    }
}
footer {
    font-size: 14px;
}
.username {
    position: fixed;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    color: #ffffff;
    background: #1848d8;
    padding: 5px 10px;
    z-index: 99999;
    width: 35px;
    height: 34px;
    overflow: hidden;
    border-top-left-radius: 20px;
    border-bottom-left-radius: 20px;
}
.username:hover {
    width: unset;
    height: auto;
}
</style>
