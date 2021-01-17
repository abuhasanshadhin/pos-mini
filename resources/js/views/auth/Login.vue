<template>
    <div class="bg-login bg-gradient-primary">
        <div class="container pt-5">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="p-5 bg-light">
                        <div class="text-center mb-4">
                            <h1 class="h4 text-gray-900">
                                P O S <small>MINI</small>
                            </h1>
                            <hr />
                        </div>
                        <form @submit.prevent="login" class="user">
                            <div class="form-group">
                                <input
                                    v-model.trim="user.username"
                                    type="text"
                                    class="form-control form-control-user"
                                    placeholder="Username"
                                    autofocus
                                    required
                                />
                            </div>
                            <div class="form-group">
                                <input
                                    v-model.trim="user.password"
                                    type="text"
                                    class="form-control form-control-user"
                                    placeholder="Password"
                                    required
                                />
                            </div>
                            <div class="form-group">
                                <div
                                    class="custom-control custom-checkbox small"
                                >
                                    <input
                                        v-model="remember"
                                        type="checkbox"
                                        class="custom-control-input"
                                        id="customCheck"
                                    />
                                    <label
                                        class="custom-control-label"
                                        for="customCheck"
                                        >Remember Me</label
                                    >
                                </div>
                            </div>
                            <button
                                type="submit"
                                class="btn btn-primary btn-user btn-block"
                                :disabled="loading"
                            >
                                <i
                                    v-if="loading"
                                    class="fa fa-spinner fa-spin"
                                ></i>
                                <template v-else>Login</template>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            user: {
                username: "",
                password: "",
            },
            remember: false,
            loading: false,
        };
    },
    mounted() {
        let token = localStorage.getItem("_token");
        if (token) this.$router.push("/pos");
        let cookie = this.getCookie();
        if (cookie != null) {
            Object.keys(cookie).map((k) => {
                if (k == "pm_username") this.user.username = atob(cookie[k]);
                if (k == "pm_password") this.user.password = atob(cookie[k]);
            });
        }
    },
    methods: {
        async login() {
            if (!this.user.username) {
                snackbar.warning("Username is required", "topRight");
            } else if (!this.user.password) {
                snackbar.warning("Password is required", "topRight");
            } else {
                this.loading = true;
                let res = await this.$store.dispatch("auth/processLogin", {
                    url: "login",
                    data: this.user,
                });
                if (res) {
                    if (this.remember) this.setCookie(this.user, 6);
                    else this.deleteCookie(["username", "password"]);
                    this.$router.push("/pos");
                }
                this.loading = false;
            }
        },

        setCookie(obj, days) {
            let _days = days ? days : 0;
            let tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + _days);
            let expires = tomorrow.toUTCString();
            Object.keys(obj).map((k) => {
                let key = `pm_${k}`;
                let val = btoa(obj[k]);
                document.cookie = `${key}=${val}; expires=${expires}`;
            });
        },

        getCookie() {
            if (document.cookie) {
                let items = document.cookie.split("; ");
                let cookies = {};
                if (items.length) {
                    items.forEach((item) => {
                        let index = item.indexOf("=");
                        let key = item.slice(0, index);
                        let value = item.slice(index + 1);
                        cookies[key] = value;
                    });
                }
                return cookies;
            }
            return null;
        },

        deleteCookie(keys) {
            if (!keys || !keys.length) return;
            keys.forEach((key) => {
                document.cookie = `pm_${key}=; expires=Thu, 01 Jan 1970 00:00:00 UTC;`;
            });
        },
    },
};
</script>

<style lang="scss" scoped>
.bg-login {
    min-height: 100vh;
    user-select: none;
}
</style>
