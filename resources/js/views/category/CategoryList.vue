<template>
    <div>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-2">
                        <div class="clearfix">
                            <div class="float-left">
                                <h4 class="m-0 font-weight-bold text-primary">
                                    Category List
                                </h4>
                            </div>
                            <div class="float-right">
                                <button
                                    @click.prevent="showAddModal"
                                    type="button"
                                    class="btn btn-sm btn-primary"
                                >
                                    <i class="fa fa-plus"></i> Add New
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <data-table
                            :headers="headers"
                            :loading="$store.getters['category/loading']"
                            :resources="$store.getters['category/categories']"
                            class="text-center"
                        >
                            <template v-slot:[`sl`]="{ i, start }">{{
                                i + start + 1
                            }}</template>
                            <template v-slot:[`action`]="{ item }">
                                <button
                                    @click.prevent="showEditModal(item)"
                                    type="button"
                                    class="btn-action text-info"
                                    title="Edit"
                                >
                                    <i class="fa fa-edit"></i>
                                </button>
                                <button
                                    @click="showDeleteConfirm(item.id)"
                                    class="btn-action text-danger"
                                    title="Delete"
                                >
                                    <i class="fa fa-trash"></i>
                                </button>
                            </template>
                        </data-table>
                    </div>
                </div>
            </div>
        </div>

        <category-modal ref="addModal"></category-modal>

        <category-modal ref="editModal" :data="categoryInfo"></category-modal>

        <delete-confirm
            ref="deleteConfirm"
            @confirm="deleteCategory"
        ></delete-confirm>
    </div>
</template>

<script>
import CategoryModal from "./Category";
import DataTable from "../../components/DataTable";
import DeleteConfirm from "../../components/Confirm";

export default {
    components: {
        CategoryModal,
        DataTable,
        DeleteConfirm,
    },
    data() {
        return {
            posts: [],
            headers: [
                { text: "SL", key: "sl" },
                { text: "Name", key: "name", search: true },
                { text: "Action", key: "action" },
            ],
            categoryInfo: null,
            deleteId: null,
        };
    },
    created() {
        this.$store.dispatch("category/getCategories");
    },
    methods: {
        showEditModal(category) {
            this.categoryInfo = category;
            this.$refs.editModal.isModalShow = true;
        },
        showAddModal() {
            this.$refs.addModal.isModalShow = true;
        },
        showDeleteConfirm(id) {
            this.deleteId = id;
            this.$refs.deleteConfirm.show = true;
        },
        async deleteCategory() {
            this.$refs.deleteConfirm.show = false;
            let res = await this.$store.dispatch("category/processCategory", {
                url: "delete_category",
                data: { id: this.deleteId },
            });
            if (res) this.deleteId = null;
        },
    },
};
</script>

<style lang="scss" scoped>
</style>
