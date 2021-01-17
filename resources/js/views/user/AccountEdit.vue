<template>
    <div>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-2">
                        <div class="clearfix">
                            <div class="float-left">
                                <h4 class="m-0 font-weight-bold text-primary">
                                    Edit Account
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form @submit.prevent="saveAccount" method="post">
                            <div class="form-group row">
                                <label for="name" class="col-md-3"
                                    >Name
                                    <span class="text-danger">*</span></label
                                >
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        v-model.trim="user.name"
                                        id="name"
                                        class="form-control"
                                        required
                                    />
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="username" class="col-md-3"
                                    >Username
                                    <span class="text-danger">*</span></label
                                >
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        v-model.trim="user.username"
                                        id="username"
                                        class="form-control"
                                        required
                                    />
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="email" class="col-md-3"
                                    >Email</label
                                >
                                <div class="col-md-9">
                                    <input
                                        type="email"
                                        v-model.trim="user.email"
                                        id="email"
                                        class="form-control"
                                    />
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password" class="col-md-3"
                                    >Password</label
                                >
                                <div class="col-md-9">
                                    <input
                                        type="password"
                                        v-model.trim="user.password"
                                        id="password"
                                        class="form-control"
                                    />
                                </div>
                            </div>

                            <div class="text-right">
                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                    :disabled="loading"
                                >
                                    <i
                                        v-if="loading"
                                        class="fa fa-spin fa-spinner"
                                    ></i>
                                    <span v-else>
                                        <i class="fa fa-save"></i> Save Changes
                                    </span>
                                </button>
                            </div>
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
                id: null,
                name: "",
                username: "",
                email: "",
                password: "",
            },
            loading: false,
        };
    },
    async created() {
        if (!this.$store.getters["auth/user"]) {
            await this.$store.dispatch("auth/getCurrentUser");
        }
        let user = this.$store.getters["auth/user"];
        Object.keys(this.user).map((k) => (this.user[k] = user[k]));
    },
    methods: {
        async saveAccount() {
            if (!this.user.name) {
                snackbar.error("Name is required", "toRight");
            } else if (!this.user.username) {
                snackbar.error("Username is required", "toRight");
            } else {
                this.loading = true;
                await this.$store.dispatch("user/processUser", {
                    url: "update_user",
                    data: this.user,
                    user: true,
                });
                this.loading = false;
                this.user.password = "";
            }
        },
    },
};
</script>

<style lang="scss" scoped>
.btn {
    padding: 4px 15px;
    border-radius: unset;
    font-size: 15px;
    letter-spacing: 1px;
}
</style>
