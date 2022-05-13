<template>
    <div>
        <div class="row">
            <div class="col-md-7">
                <div class="card shadow mb-4">
                    <div class="card-body products">
                        <div class="row">
                            <div class="col-md-6">
                                <small>Filter by category</small>
                                <v-select
                                    @search:focus="
                                        $store.dispatch(
                                            'category/getCategories'
                                        )
                                    "
                                    :options="
                                        $store.getters['category/categories']
                                    "
                                    label="name"
                                    v-model="selectedCategory"
                                ></v-select>
                                <div
                                    v-if="$store.getters['category/loading']"
                                    class="slider slider-sm"
                                >
                                    <div class="line"></div>
                                    <div class="sub-line inc"></div>
                                    <div class="sub-line dec"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <small>Search Products</small>
                                <input
                                    type="text"
                                    v-model="keywordForProductSearch"
                                    placeholder="Search Products"
                                    class="form-control"
                                />
                            </div>
                        </div>
                        <div class="product-list">
                            <div v-if="_products.length" class="row">
                                <div
                                    v-for="(product, j) in _products"
                                    :key="j"
                                    class="col-md-3"
                                >
                                    <div
                                        @click.prevent="addToCart(product)"
                                        class="product"
                                    >
                                        <img
                                            :src="
                                                product.image
                                                    ? publicPath +
                                                      '/' +
                                                      product.image
                                                    : notFoundImage
                                            "
                                            alt=""
                                        />
                                        <h5>{{ product.name }}</h5>
                                        <h6>
                                            {{
                                                $store.getters[
                                                    "setting/settings"
                                                ] != null
                                                    ? $store.getters[
                                                          "setting/settings"
                                                      ].currency
                                                    : ""
                                            }}{{ product.price }}
                                        </h6>
                                        <div
                                            v-if="itemExistCheck(product.id)"
                                            class="overlay"
                                        >
                                            <i class="fa fa-check-circle"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-center">
                                <h5 class="mt-5 font-italic">No Item found</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h4 class="text-center font-weight-bold mb-0">Cart</h4>
                        <div class="text-center small">
                            Total Item : {{ cart.length }} | Total Quantity :
                            {{ totalQty }}
                        </div>
                        <hr class="my-1" />
                        <div class="table-responsive cart-wrapper">
                            <template v-if="cart.length">
                                <table class="cart-table">
                                    <tbody>
                                        <tr v-for="(item, k) in cart" :key="k">
                                            <td>
                                                <div
                                                    @click.prevent="
                                                        removeCartItem(k)
                                                    "
                                                    class="px-1 text-danger cursor-pointer"
                                                >
                                                    <i class="fa fa-trash"></i>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <div>
                                                        <img
                                                            :src="
                                                                item.product_image
                                                                    ? publicPath +
                                                                      '/' +
                                                                      item.product_image
                                                                    : notFoundImage
                                                            "
                                                            height="40"
                                                            alt="IMG"
                                                        />
                                                    </div>
                                                    <div class="cart-product">
                                                        <h6>
                                                            {{
                                                                item.product_name
                                                            }}
                                                        </h6>
                                                        <h6>
                                                            {{
                                                                $store.getters[
                                                                    "setting/settings"
                                                                ] != null
                                                                    ? $store
                                                                          .getters[
                                                                          "setting/settings"
                                                                      ].currency
                                                                    : ""
                                                            }}{{
                                                                item.product_price
                                                            }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <button
                                                        type="button"
                                                        @click.prevent="
                                                            decreseQty(k)
                                                        "
                                                        class="btn btn-primary btn-qty"
                                                    >
                                                        <i
                                                            class="fa fa-minus"
                                                        ></i>
                                                    </button>
                                                    <div
                                                        class="mx-2 text-center"
                                                        style="min-width: 20px"
                                                    >
                                                        {{ item.product_qty }}
                                                    </div>
                                                    <button
                                                        type="button"
                                                        @click.prevent="
                                                            increseQty(k)
                                                        "
                                                        class="btn btn-primary btn-qty"
                                                    >
                                                        <i
                                                            class="fa fa-plus"
                                                        ></i>
                                                    </button>
                                                </div>
                                            </td>
                                            <td width="15%">
                                                <div
                                                    class="font-weight-bold text-right"
                                                >
                                                    {{
                                                        $store.getters[
                                                            "setting/settings"
                                                        ] != null
                                                            ? $store.getters[
                                                                  "setting/settings"
                                                              ].currency
                                                            : ""
                                                    }}{{
                                                        (
                                                            item.product_price *
                                                            item.product_qty
                                                        ).toFixed(2)
                                                    }}
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </template>
                            <template v-else>
                                <h5 class="mt-4 font-italic text-center">
                                    Cart is Empty!
                                </h5>
                                <p class="text-center font-italic">
                                    Please add some item
                                </p>
                            </template>
                        </div>
                        <table class="amount-table">
                            <tr>
                                <td>Subtotal</td>
                                <td class="text-right">
                                    <b
                                        >{{
                                            $store.getters[
                                                "setting/settings"
                                            ] != null
                                                ? $store.getters[
                                                      "setting/settings"
                                                  ].currency
                                                : ""
                                        }}{{ calculateSubTotal.toFixed(2) }}</b
                                    >
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Discount (<b>{{ getDiscountPercent }}</b> %)
                                </td>
                                <td class="text-right">
                                    <b
                                        >{{
                                            $store.getters[
                                                "setting/settings"
                                            ] != null
                                                ? $store.getters[
                                                      "setting/settings"
                                                  ].currency
                                                : ""
                                        }}{{
                                            calculateDiscountAmount.toFixed(2)
                                        }}</b
                                    >
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Tax (<b>{{ getTaxPercent }}</b> %)
                                </td>
                                <td class="text-right">
                                    <b>
                                        {{
                                            $store.getters[
                                                "setting/settings"
                                            ] != null
                                                ? $store.getters[
                                                      "setting/settings"
                                                  ].currency
                                                : ""
                                        }}{{ calculateTaxAmount.toFixed(2) }}
                                    </b>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Grand Total</td>
                                <td class="text-right">
                                    <b
                                        >{{
                                            $store.getters[
                                                "setting/settings"
                                            ] != null
                                                ? $store.getters[
                                                      "setting/settings"
                                                  ].currency
                                                : ""
                                        }}{{
                                            calculateGrandTotal.toFixed(2)
                                        }}</b
                                    >
                                </td>
                            </tr>
                        </table>
                        <div class="clearfix">
                            <button
                                @click.prevent="resetSale"
                                type="button"
                                class="btn btn-dark px-5 float-left"
                                :disabled="loading"
                            >
                                <i class="fa fa-minus-circle"></i> Cancel
                            </button>
                            <button
                                @click.prevent="saveSale"
                                type="button"
                                class="btn btn-primary px-5 float-right"
                                :disabled="loading"
                            >
                                <template v-if="loading">
                                    <i class="fa fa-spinner fa-spin"></i>
                                </template>
                                <template v-else
                                    ><i class="fa fa-money-bill-wave"></i>
                                    Pay</template
                                >
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <invoice ref="invoice" :data="currentSaleInfo"></invoice>
    </div>
</template>

<script>
import Invoice from "./Invoice";

export default {
    components: { Invoice },
    data() {
        return {
            cart: [],
            subTotal: 0,
            discountAmount: 0,
            taxAmount: 0,
            grandTotal: 0,
            selectedCategory: { name: "- Choose Category -" },
            keywordForProductSearch: null,
            publicPath: window.publicPath,
            notFoundImage: `${window.publicPath}/images/image-not-available.png`,
            currentSaleInfo: null,
            loading: false,
        };
    },
    watch: {
        selectedCategory(value) {
            if (!value) this.selectedCategory = { name: "- Choose Category -" };
        },
    },
    computed: {
        _products() {
            let products = this.$store.getters["product/products"];
            if (this.categoryId != null) {
                let filteredProducts = [];
                products.forEach((item) => {
                    if (item.category_id == this.categoryId) {
                        filteredProducts.push(item);
                    }
                });
                return filteredProducts;
            } else {
                return products;
            }
        },
        totalQty() {
            let total = 0;
            this.cart.forEach((item) => (total += parseInt(item.product_qty)));
            if (total == 0) {
                this.subTotal = 0;
                this.discountAmount = 0;
                this.taxAmount = 0;
                this.grandTotal = 0;
            }
            return total;
        },
        calculateSubTotal() {
            let total = 0;
            this.cart.forEach((item) => {
                let price = parseFloat(item.product_price);
                let qty = parseInt(item.product_qty);
                total += price * qty;
            });
            this.subTotal = total;
            return total;
        },
        calculateDiscountAmount() {
            let settings = this.$store.getters["setting/settings"];
            let discountPercent = settings != null ? settings.discount : 0;

            if (this.subTotal && discountPercent) {
                let discount = (this.subTotal * discountPercent) / 100;
                this.discountAmount = discount;
                return discount;
            } else {
                return 0;
            }
        },
        calculateTaxAmount() {
            let settings = this.$store.getters["setting/settings"];
            let taxPercent = settings != null ? settings.tax : 0;

            if (this.subTotal && taxPercent) {
                let tax = (this.subTotal * taxPercent) / 100;
                this.taxAmount = tax;
                return tax;
            } else {
                return 0;
            }
        },
        calculateGrandTotal() {
            let total = this.subTotal + this.taxAmount - this.discountAmount;
            this.grandTotal = total;
            return total;
        },
        getDiscountPercent() {
            let settings = this.$store.getters["setting/settings"];
            return settings != null ? settings.discount : 0;
        },
        getTaxPercent() {
            let settings = this.$store.getters["setting/settings"];
            return settings != null ? settings.tax : 0;
        },
    },
    created() {
        this.$store.dispatch("category/getCategories");
        this.$store.dispatch("product/getProducts");
    },
    methods: {
        async saveSale() {
            if (!this.cart.length) {
                snackbar.warning("Cart must not be empty", "topRight");
            } else {
                this.loading = true;

                let res = await this.$store.dispatch("sale/processSale", {
                    url: "add_sale",
                    data: {
                        cart: this.cart,
                        subtotal: this.subTotal,
                        discount_amount: this.discountAmount,
                        tax_amount: this.taxAmount,
                        grand_total: this.grandTotal,
                    },
                });

                if (res.isSuccess) {
                    this.$refs.invoice.isModalShow = true;
                    this.currentSaleInfo = res.sale;
                    this.resetSale();
                }

                this.loading = false;
            }
        },
        resetSale() {
            this.cart = [];
            this.subTotal = 0;
            this.discountAmount = 0;
            this.taxAmount = 0;
            this.grandTotal = 0;
            this.categoryId = null;
        },
        removeCartItem(index) {
            this.cart.splice(index, 1);
        },
        decreseQty(index) {
            let qty = this.cart[index].product_qty;
            if (qty > 1) this.cart[index].product_qty--;
        },
        increseQty(index) {
            let qty = this.cart[index].product_qty++;
        },
        addToCart(product) {
            let hasIndex = this.cart.findIndex(
                (item) => item.product_id == product.id
            );
            if (hasIndex == -1) {
                this.cart.unshift({
                    product_id: product.id,
                    product_name: product.name,
                    product_price: product.price,
                    product_image: product.image,
                    product_qty: 1,
                });
            } else {
                this.cart.splice(hasIndex, 1);
            }
        },
        itemExistCheck(id) {
            return this.cart.findIndex((item) => item.product_id == id) != -1
                ? true
                : false;
        },
        selectCategory(category) {
            if (typeof category == "string") {
                this.categoryId = null;
            } else {
                this.categoryId = category.id;
            }
        },
    },
};
</script>

<style lang="scss" scoped>
.card {
    min-height: 460px;
}
.products {
    padding-top: 3px;
}
.product-list {
    margin-top: 10px;
    height: 363px;
    overflow-y: scroll;
    overflow-x: hidden;
    padding-right: 5px;
}
.product {
    border: 1px solid rgb(196, 196, 196);
    text-align: center;
    margin-bottom: 10px;
    padding: 10px 10px 5px;
    cursor: pointer;

    img {
        width: 100%;
        height: 100px;
        object-fit: contain;
        margin-bottom: 10px;
    }

    h5 {
        font-size: 15px;
        font-weight: bold;
        color: rgb(77, 77, 77);
        line-height: 1;
        height: 17px;
        overflow: hidden;
    }

    h6 {
        font-weight: bold;
        color: #254dc1;
        line-height: 1;
    }

    position: relative;

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background: rgba(0, 0, 0, 0.63);

        i {
            color: #ffffff;
            font-size: 40px;
            position: relative;
            top: 50%;
            transform: translateY(-50%);
        }
    }
}
.cart-wrapper {
    height: 200px;
    padding-right: 8px;
}
.cart-table {
    width: 100%;

    tr {
        border-bottom: 1px solid rgb(228, 227, 227);
    }

    td {
        padding: 8px 0;
        vertical-align: middle;
    }
}
.cart-product h6 {
    line-height: 1;
    font-size: 14px;
    margin-left: 5px;
    margin-bottom: 5px;
}
.btn-qty {
    border-radius: 50%;
    padding: 1px 5px;
    font-size: 12px;
}
.amount-table {
    width: 100%;
    margin: 15px 0;

    tr {
        border-bottom: 1px solid rgb(228, 227, 227);
    }
}
.amount-input {
    width: 80px;
    text-align: center;
    display: inline-block;
    margin-left: 5px;
}
</style>
