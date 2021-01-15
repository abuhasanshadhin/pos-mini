<template>
    <div>
        <transition name="scale">
            <div class="custom-modal" v-if="isModalShow">
                <div class="custom-modal-body col-md-4">
                    <div class="custom-modal-header">
                        <div class="clearfix">
                            <div class="custom-modal-title">
                                <template v-if="editId">Edit User</template>
                                <template v-else>Add New User</template>
                            </div>
                            <div
                                @click="isModalShow = false"
                                class="custom-close"
                            >
                                <i class="fa fa-times"></i>
                            </div>
                        </div>
                    </div>

                    <form @submit.prevent="saveUser" method="post">
                        <div class="custom-modal-content">
                            <div class="form-group row">
                                <label for="name" class="col-md-3"
                                    >Name
                                    <span class="text-danger">*</span></label
                                >
                                <div class="col-md-9">
                                    <input
                                        v-model.trim="user.name"
                                        type="text"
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
                                        v-model.trim="user.username"
                                        type="text"
                                        id="username"
                                        class="form-control"
                                        required
                                    />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="useremailname" class="col-md-3"
                                    >Email</label
                                >
                                <div class="col-md-9">
                                    <input
                                        v-model.trim="user.email"
                                        type="email"
                                        id="email"
                                        class="form-control"
                                    />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="password" class="col-md-3"
                                    >Password
                                    <span class="text-danger">*</span></label
                                >
                                <div class="col-md-9">
                                    <input
                                        v-model.trim="user.password"
                                        type="password"
                                        id="password"
                                        class="form-control"
                                    />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="role" class="col-md-3"
                                    >Role
                                    <span class="text-danger">*</span></label
                                >
                                <div class="col-md-9">
                                    <select
                                        v-model="user.role"
                                        class="form-control"
                                        id="role"
                                        required
                                    >
                                        <option value="2">Cashier</option>
                                        <option value="1">Admin</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="custom-modal-footer">
                            <button
                                type="button"
                                @click.prevent="resetForm"
                                v-if="!editId"
                                class="btn btn-dark"
                                :disabled="btnDisabled"
                            >
                                <i class="fa fa-undo"></i> Reset
                            </button>
                            <button
                                type="submit"
                                class="btn btn-primary"
                                :disabled="btnDisabled"
                            >
                                <i
                                    v-if="loading"
                                    class="fa fa-spin fa-spinner"
                                ></i>
                                <span v-else>
                                    <i class="fa fa-save"></i> Save
                                    <template v-if="editId">Changes</template>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
export default {
    props: ["data"],
    data() {
        return {
            isModalShow: false,
            user: {
                name: "",
                username: "",
                email: "",
                password: "",
                role: "",
            },
            loading: false,
            btnDisabled: false,
            editId: null,
        };
    },
    watch: {
        data(user) {
            if (user == null) return;
            Object.keys(this.user).map((k) => {
                if (k != "password") this.user[k] = user[k];
            });
            this.editId = user.id;
        },
    },
    methods: {
        resetForm() {
            Object.keys(this.user).map((k) => (this.user[k] = ""));
            this.editId = null;
        },
        async saveUser() {
            if (!this.user.name) {
                snackbar.error("Name is required", "toRight");
            } else if (!this.user.username) {
                snackbar.error("Username is required", "toRight");
            } else if (!this.user.password && !this.editId) {
                snackbar.error("Password is required", "toRight");
            } else if (!this.user.role) {
                snackbar.error("Role is required", "toRight");
            } else {
                this.btnDisabled = this.loading = true;
                if (this.editId == null) {
                    let res = await this.$store.dispatch("user/processUser", {
                        url: "add_user",
                        data: this.user,
                    });
                    if (res) {
                        this.resetForm();
                        this.isModalShow = false;
                    }
                } else {
                    let res = await this.$store.dispatch("user/processUser", {
                        url: "update_user",
                        data: { ...this.user, id: this.editId },
                    });
                    if (res) {
                        this.resetForm();
                        this.isModalShow = false;
                    }
                }
                this.btnDisabled = this.loading = false;
            }
        },
    },
};
</script>

<style scoped>
</style>
