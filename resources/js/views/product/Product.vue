<template>
    <div>
        <transition name="scale">
            <div class="custom-modal" v-if="isModalShow">
                <div class="custom-modal-body col-md-6">
                    <div class="custom-modal-header">
                        <div class="clearfix">
                            <div class="custom-modal-title">
                                <template v-if="editId">Edit Product</template>
                                <template v-else>Add New Product</template>
                            </div>
                            <div
                                @click="isModalShow = false"
                                class="custom-close"
                            >
                                <i class="fa fa-times"></i>
                            </div>
                        </div>
                    </div>

                    <form @submit.prevent="saveProduct" method="post">
                        <div class="custom-modal-content">
                            <div class="row">
                                <div class="col-md-4 text-center">
                                    <img
                                        :src="
                                            imagePreview
                                                ? imagePreview
                                                : notFoundImage
                                        "
                                        alt="Product Image Preview"
                                        class="product-image-preview"
                                    />
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="category"
                                            >Category
                                            <span class="text-danger"
                                                >*</span
                                            ></label
                                        >
                                        <div class="row">
                                            <div class="col-md-10 pr-0">
                                                <v-select
                                                    @search:focus="
                                                        $store.dispatch(
                                                            'category/getCategories',
                                                            { status: true }
                                                        )
                                                    "
                                                    :options="
                                                        $store.getters[
                                                            'category/categories'
                                                        ]
                                                    "
                                                    label="name"
                                                    v-model="selectedCategory"
                                                ></v-select>
                                                <div
                                                    v-if="
                                                        $store.getters[
                                                            'category/loading'
                                                        ]
                                                    "
                                                    class="slider slider-sm"
                                                >
                                                    <div class="line"></div>
                                                    <div
                                                        class="sub-line inc"
                                                    ></div>
                                                    <div
                                                        class="sub-line dec"
                                                    ></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-right">
                                                <button
                                                    @click.prevent="
                                                        showCategoryAddModal
                                                    "
                                                    type="button"
                                                    class="btn btn-sm btn-primary"
                                                >
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="name"
                                            >Name
                                            <span class="text-danger"
                                                >*</span
                                            ></label
                                        >
                                        <input
                                            type="text"
                                            v-model.trim="productName"
                                            id="name"
                                            class="form-control"
                                            required
                                        />
                                    </div>
                                    <div class="form-group">
                                        <label for="price"
                                            >Price (<b>{{
                                                $store.getters[
                                                    "setting/settings"
                                                ] != null
                                                    ? $store.getters[
                                                          "setting/settings"
                                                      ].currency
                                                    : ""
                                            }}</b
                                            >)
                                            <span class="text-danger"
                                                >*</span
                                            ></label
                                        >
                                        <input
                                            type="text"
                                            v-model.number="productPrice"
                                            id="price"
                                            class="form-control"
                                            required
                                        />
                                    </div>
                                    <div class="form-group">
                                        <label for="description"
                                            >Description</label
                                        >
                                        <textarea
                                            v-model.trim="productDescription"
                                            id="description"
                                            class="form-control"
                                        ></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="image">Image</label>
                                        <input
                                            @change="onImageChange"
                                            type="file"
                                            ref="productImage"
                                            class="form-control"
                                        />
                                    </div>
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

        <category-modal ref="categoryAddModal"></category-modal>
    </div>
</template>

<script>
import categoryModal from "../category/Category";

export default {
    props: ["data"],
    components: {
        categoryModal,
    },
    data() {
        return {
            isModalShow: false,
            selectedCategory: null,
            productName: "",
            productPrice: 0,
            productDescription: "",
            productImage: null,
            loading: false,
            btnDisabled: false,
            editId: null,
            imagePreview: null,
            notFoundImage: `${window.publicPath}/images/image-not-available.png`,
        };
    },
    watch: {
        async data(product) {
            if (product == null) return;
            this.$store.dispatch("category/getCategories");
            this.selectedCategory = {
                id: product.category_id,
                name: product.category_name,
            };
            this.productName = product.name;
            this.productPrice = product.price;
            this.productDescription = product.description;
            this.imagePreview = product.image
                ? window.publicPath + "/" + product.image
                : null;
            this.editId = product.id;
        },
    },
    methods: {
        onImageChange() {
            if (event.target.files.length == 0) return;
            let file = event.target.files[0];
            this.imagePreview = URL.createObjectURL(file);
            this.productImage = file;
        },
        showCategoryAddModal() {
            this.$refs.categoryAddModal.isModalShow = true;
        },
        resetForm() {
            this.selectedCategory = null;
            this.productName = "";
            this.productPrice = 0;
            this.productImage = null;
            this.imagePreview = null;
            this.$refs.productImage.value = "";
            this.editId = null;
        },
        async saveProduct() {
            if (!this.selectedCategory) {
                snackbar.warning("The category field is required", "topRight");
            } else if (!this.productName) {
                snackbar.warning("The name field is required", "topRight");
            } else if (!this.productPrice) {
                snackbar.warning("The price field is required", "topRight");
            } else {
                this.btnDisabled = this.loading = true;

                let product = {
                    category_id: this.selectedCategory.id,
                    name: this.productName,
                    price: this.productPrice,
                    description: this.productDescription,
                };

                let fd = new FormData();

                Object.keys(product).map((k) => {
                    if (product[k] == null) {
                        fd.append(k, "");
                    } else {
                        fd.append(k, product[k]);
                    }
                });

                if (this.productImage) {
                    fd.append("image", this.productImage);
                }

                if (this.editId == null) {
                    let res = await this.$store.dispatch(
                        "product/processProduct",
                        {
                            url: "add_product",
                            data: fd,
                        }
                    );
                    if (res) {
                        this.resetForm();
                        this.isModalShow = false;
                    }
                } else {
                    fd.append("id", this.editId);
                    let res = await this.$store.dispatch(
                        "product/processProduct",
                        {
                            url: "update_product",
                            data: fd,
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

<style lang="scss" scoped>
.product-image-preview {
    height: 150px;
    object-fit: contain;
    border: 2px solid #d2cfcf;
    margin-top: 100px;
}
</style>
