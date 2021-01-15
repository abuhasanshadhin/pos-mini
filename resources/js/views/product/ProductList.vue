<template>
    <div>
        <div class="card shadow mb-4">
            <div class="card-header py-2">
                <div class="clearfix">
                    <div class="float-left">
                        <h4 class="m-0 font-weight-bold text-primary">
                            Product List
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
                    :loading="$store.getters['product/loading']"
                    :resources="$store.getters['product/products']"
                    class="text-center"
                >
                    <template v-slot:[`sl`]="{ i, start }">{{
                        i + start + 1
                    }}</template>
                    <template v-slot:[`price`]="{ item }">
                        {{
                            $store.getters["setting/settings"] != null
                                ? $store.getters["setting/settings"].currency
                                : ""
                        }}{{ item.price }}</template
                    >
                    <template v-slot:[`image`]="{ item }">
                        <template v-if="item.image">
                            <img
                                :src="`${publicPath}/${item.image}`"
                                height="60"
                                alt="Image"
                            />
                        </template>
                        <template v-else> --- </template>
                    </template>
                    <template v-slot:[`action`]="{ item }">
                        <button
                            @click.prevent="showProductDetails(item)"
                            type="button"
                            class="btn-action text-dark"
                            title="Product Details"
                        >
                            <i class="fa fa-eye"></i>
                        </button>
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

        <product-modal ref="addModal"></product-modal>

        <product-modal ref="editModal" :data="productInfo"></product-modal>

        <product-details
            ref="productDetails"
            :data="productInfo"
        ></product-details>

        <delete-confirm
            ref="deleteConfirm"
            @confirm="deleteProduct"
        ></delete-confirm>
    </div>
</template>

<script>
import ProductModal from "./Product";
import DataTable from "../../components/DataTable";
import DeleteConfirm from "../../components/Confirm";
import ProductDetails from "./ProductDetails";

export default {
    components: {
        ProductModal,
        DataTable,
        DeleteConfirm,
        ProductDetails,
    },
    data() {
        return {
            headers: [
                { text: "SL", key: "sl" },
                { text: "Image", key: "image", search: true },
                { text: "Name", key: "name", search: true },
                { text: "Price", key: "price", search: true },
                { text: "Category", key: "category_name", search: true },
                { text: "Action", key: "action" },
            ],
            productInfo: null,
            deleteId: null,
            publicPath: window.publicPath,
        };
    },
    created() {
        this.$store.dispatch("product/getProducts");
    },
    methods: {
        showProductDetails(product) {
            this.productInfo = product;
            this.$refs.productDetails.isModalShow = true;
        },
        showEditModal(product) {
            this.productInfo = product;
            this.$refs.editModal.isModalShow = true;
        },
        showAddModal() {
            this.$refs.addModal.isModalShow = true;
        },
        showDeleteConfirm(id) {
            this.deleteId = id;
            this.$refs.deleteConfirm.show = true;
        },
        async deleteProduct() {
            this.$refs.deleteConfirm.show = false;
            let res = await this.$store.dispatch("product/processProduct", {
                url: "delete_product",
                data: { id: this.deleteId },
            });
            if (res) this.deleteId = null;
        },
    },
};
</script>

<style lang="scss" scoped>
</style>
