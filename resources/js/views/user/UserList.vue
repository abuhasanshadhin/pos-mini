<template>
    <div>
        <div class="card shadow mb-4">
            <div class="card-header py-2">
                <div class="clearfix">
                    <div class="float-left">
                        <h4 class="m-0 font-weight-bold text-primary">
                            User List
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
                    :loading="$store.getters['user/loading']"
                    :resources="$store.getters['user/users']"
                    class="text-center"
                >
                    <template v-slot:[`sl`]="{ i, start }">{{
                        i + start + 1
                    }}</template>
                    <template v-slot:[`role`]="{ item }">
                        <template v-if="item.role == 1"> Admin </template>
                        <template v-if="item.role == 2"> Cashier </template>
                    </template>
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

        <user-modal ref="addModal"></user-modal>

        <user-modal ref="editModal" :data="userInfo"></user-modal>

        <delete-confirm
            ref="deleteConfirm"
            @confirm="deleteUser"
        ></delete-confirm>
    </div>
</template>

<script>
import UserModal from "./User";
import DataTable from "../../components/DataTable";
import DeleteConfirm from "../../components/Confirm";

export default {
    components: {
        UserModal,
        DataTable,
        DeleteConfirm,
    },
    data() {
        return {
            headers: [
                { text: "SL", key: "sl" },
                { text: "Name", key: "name", search: true },
                { text: "Username", key: "username", search: true },
                { text: "E-Mail", key: "email", search: true },
                { text: "Role", key: "role", search: true },
                { text: "Action", key: "action" },
            ],
            userInfo: null,
            deleteId: null,
        };
    },
    created() {
        this.$store.dispatch("user/getUsers");
    },
    methods: {
        showEditModal(user) {
            this.userInfo = user;
            this.$refs.editModal.isModalShow = true;
        },
        showAddModal() {
            this.$refs.addModal.isModalShow = true;
        },
        showDeleteConfirm(id) {
            this.deleteId = id;
            this.$refs.deleteConfirm.show = true;
        },
        async deleteUser() {
            this.$refs.deleteConfirm.show = false;
            let res = await this.$store.dispatch("user/processUser", {
                url: "delete_user",
                data: { id: this.deleteId },
            });
            if (res) this.deleteId = null;
        },
    },
};
</script>

<style lang="scss" scoped>
</style>
