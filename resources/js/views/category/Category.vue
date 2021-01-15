<template>
    <div>
        <transition name="scale">
            <div class="custom-modal" v-if="isModalShow">
                <div class="custom-modal-body col-md-4">
                    <div class="custom-modal-header">
                        <div class="clearfix">
                            <div class="custom-modal-title">
                                <template v-if="editId">Edit Category</template>
                                <template v-else>Add New Category</template>
                            </div>
                            <div
                                @click="isModalShow = false"
                                class="custom-close"
                            >
                                <i class="fa fa-times"></i>
                            </div>
                        </div>
                    </div>

                    <form @submit.prevent="saveCategory" method="post">
                        <div class="custom-modal-content">
                            <div class="form-group">
                                <label for="name"
                                    >Name
                                    <span class="text-danger">*</span></label
                                >
                                <input
                                    type="text"
                                    v-model.trim="categoryName"
                                    id="name"
                                    class="form-control"
                                    required
                                />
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
            categoryName: "",
            loading: false,
            btnDisabled: false,
            editId: null,
        };
    },
    watch: {
        data(cat) {
            if (cat == null) return;
            this.categoryName = cat.name;
            this.editId = cat.id;
        },
    },
    methods: {
        resetForm() {
            this.categoryName = "";
            this.editId = null;
        },
        async saveCategory() {
            if (!this.categoryName) {
                snackbar.warning("Category name is required", "topRight");
            } else {
                this.btnDisabled = this.loading = true;
                if (this.editId == null) {
                    let res = await this.$store.dispatch(
                        "category/processCategory",
                        {
                            url: "add_category",
                            data: { name: this.categoryName },
                        }
                    );
                    if (res) {
                        this.resetForm();
                        this.isModalShow = false;
                    }
                } else {
                    let res = await this.$store.dispatch(
                        "category/processCategory",
                        {
                            url: "update_category",
                            data: { name: this.categoryName, id: this.editId },
                        }
                    );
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
