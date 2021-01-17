<template>
    <div class="bg-gradient-primary">
        <ul
            :class="{ toggled: showSidebar }"
            class="navbar-nav sidebar sidebar-dark accordion"
        >
            <a
                class="sidebar-brand d-flex align-items-center justify-content-center"
                href="index.html"
            >
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">
                    P O S <small>mini</small>
                </div>
            </a>

            <hr class="sidebar-divider my-0 mb-2" />

            <li
                v-for="(menuItem, ind) in menuItems"
                :key="ind"
                class="nav-item"
            >
                <template v-if="menuItem.children">
                    <div
                        @click="activateMenuItem(menuItem)"
                        class="nav-link cursor-pointer"
                        :class="{ collapsed: !menuItem.childrenShow }"
                        data-toggle="collapse"
                    >
                        <i :class="menuItem.icon"></i>
                        <span>{{ menuItem.text }}</span>
                    </div>
                    <div
                        v-if="menuItem.childrenShow"
                        v-on-clickaway="() => (menuItem.childrenShow = false)"
                        class="collapse show"
                    >
                        <div class="bg-white py-2 collapse-inner rounded">
                            <template v-if="canAccess(menuItem.public)">
                                <router-link
                                    v-for="(child, cInd) in menuItem.children"
                                    :key="cInd"
                                    :to="child.link"
                                    class="collapse-item"
                                >
                                    {{ child.text }}
                                </router-link>
                            </template>
                        </div>
                    </div>
                </template>
                <template v-else>
                    <router-link
                        v-if="canAccess(menuItem.public)"
                        :to="menuItem.link"
                        class="nav-link"
                    >
                        <i :class="menuItem.icon"></i>
                        <span>{{ menuItem.text }}</span>
                    </router-link>
                </template>
            </li>

            <hr class="sidebar-divider" />

            <div class="text-center d-none d-md-inline">
                <button
                    @click="
                        menuItems.map((item) => (item.childrenShow = false));
                        showSidebar = !showSidebar;
                    "
                    class="rounded-circle border-0"
                    id="sidebarToggle"
                ></button>
            </div>
        </ul>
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
            showSidebar: false,
            menuItems: [
                {
                    text: "Dashboard",
                    link: "/pos",
                    icon: "fas fa-home",
                    public: true,
                },
                {
                    text: "Sale",
                    link: "/sale",
                    icon: "fa fa-sitemap",
                    public: true,
                },
                {
                    text: "Sale Report",
                    link: "/sale-report",
                    icon: "fa fa-list",
                    public: false,
                },
                {
                    text: "Category",
                    link: "/category",
                    icon: "fa fa-list",
                    public: false,
                },
                {
                    text: "Product",
                    link: "/product",
                    icon: "fa fa-list",
                    public: true,
                },
                {
                    text: "Settings",
                    link: "/shop-settings",
                    icon: "fa fa-cog",
                    public: false,
                },
                {
                    text: "User",
                    link: "/user",
                    icon: "fa fa-users",
                    public: false,
                },
                // {
                //     text: "Appointment",
                //     icon: "fa fa-edit",
                //     childrenShow: false,
                //     children: [
                //         {
                //             text: "Appointment List",
                //             link: "/appointment",
                //         },
                //         {
                //             text: "Appointment Report",
                //             link: "/appointment/report",
                //         },
                //     ],
                // },
            ],
        };
    },
    methods: {
        activateMenuItem(menuItem) {
            if (menuItem.childrenShow) {
                menuItem.childrenShow = !menuItem.childrenShow;
            } else {
                this.menuItems.map((item) => (item.childrenShow = false));
                menuItem.childrenShow = !menuItem.childrenShow;
            }
        },
        canAccess(a) {
            let role = this.$store.getters["auth/role"];
            if (role == 1) return true;
            if (role == 2 && a) return true;
            return false;
        },
    },
};
</script>

<style>
.cursor-pointer {
    cursor: pointer;
    user-select: none;
}
.bg-gradient-primary {
    background-color: #0e2f90;
    background-image: linear-gradient(180deg, #002491 10%, #032994 100%);
}
</style>
