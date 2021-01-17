<template>
    <div>
        <div class="card shadow mb-4">
            <div class="card-header py-2">
                <div class="clearfix">
                    <div class="float-left">
                        <h4 class="m-0 font-weight-bold text-primary">
                            Sale Report
                        </h4>
                    </div>
                    <div class="float-right">
                        <export-excel
                            v-if="$store.getters['sale/sales'].length"
                            class="btn btn-sm btn-info"
                            :title="[
                                $store.getters['setting/settings'] != null
                                    ? $store.getters['setting/settings']
                                          .shop_name
                                    : '',
                                `Sale Report (${_from_date} to ${_to_date})`,
                            ]"
                            :data="$store.getters['sale/sales']"
                            :fields="json_fields"
                            worksheet="Sales"
                            :name="`sales_${_from_date}_to_${_to_date}.xls`"
                        >
                            <i class="fas fa-download fa-sm"></i>
                            Export Data
                        </export-excel>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form @submit.prevent="filterSales" method="post">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-md-3 text-right">Sold By</div>
                                <div class="col-md-9">
                                    <v-select
                                        @search:focus="
                                            $store.dispatch('user/getUsers')
                                        "
                                        :options="$store.getters['user/users']"
                                        label="name"
                                        v-model="selectedUser"
                                    ></v-select>
                                    <div
                                        v-if="$store.getters['user/loading']"
                                        class="slider slider-sm"
                                    >
                                        <div class="line"></div>
                                        <div class="sub-line inc"></div>
                                        <div class="sub-line dec"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex">
                                <div class="mr-2">From</div>
                                <div>
                                    <date-picker
                                        v-model.trim="from_date"
                                        :disabled-date="disabledAfterToday"
                                        :editable="false"
                                    ></date-picker>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex">
                                <div class="mr-2">To</div>
                                <div>
                                    <date-picker
                                        v-model.trim="to_date"
                                        :disabled-date="disabledDate"
                                        :editable="false"
                                    ></date-picker>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button
                                type="submit"
                                class="btn btn-primary btn-sm"
                            >
                                <i
                                    v-if="$store.getters['sale/loading']"
                                    class="fa fa-spinner fa-spin"
                                    :disabled="$store.getters['sale/loading']"
                                ></i>
                                <template v-else>Filter</template>
                            </button>
                            <button
                                @click.prevent="resetForm"
                                type="button"
                                class="btn btn-dark btn-sm"
                                :disabled="$store.getters['sale/loading']"
                            >
                                Reset
                            </button>
                        </div>
                    </div>
                </form>
                <div
                    v-if="$store.getters['sale/sales'].length"
                    class="table-responsive mt-3"
                >
                    <table class="table table-bordered text-center">
                        <thead>
                            <th>Invoice No</th>
                            <th>Date</th>
                            <th>Item(s)</th>
                            <th>Qty(s)</th>
                            <th>Subtotal</th>
                            <th>Discount</th>
                            <th>Tax</th>
                            <th>Grand Total</th>
                            <th>Sold By</th>
                            <th>Action</th>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(item, i) in $store.getters[
                                    'sale/sales'
                                ]"
                                :key="i"
                            >
                                <td>{{ item.invoice_number }}</td>
                                <td>{{ item.created_short_date }}</td>
                                <td>{{ item.total_item }}</td>
                                <td>{{ item.total_qty }}</td>
                                <td class="text-right">
                                    {{
                                        $store.getters["setting/settings"] !=
                                        null
                                            ? $store.getters["setting/settings"]
                                                  .currency
                                            : ""
                                    }}{{ item.subtotal }}
                                </td>
                                <td class="text-right">
                                    {{
                                        $store.getters["setting/settings"] !=
                                        null
                                            ? $store.getters["setting/settings"]
                                                  .currency
                                            : ""
                                    }}{{ item.discount_amount }}
                                </td>
                                <td class="text-right">
                                    {{
                                        $store.getters["setting/settings"] !=
                                        null
                                            ? $store.getters["setting/settings"]
                                                  .currency
                                            : ""
                                    }}{{ item.tax_amount }}
                                </td>
                                <td class="text-right">
                                    {{
                                        $store.getters["setting/settings"] !=
                                        null
                                            ? $store.getters["setting/settings"]
                                                  .currency
                                            : ""
                                    }}{{ item.grand_total }}
                                </td>
                                <td>
                                    {{
                                        item.sold_by != null
                                            ? item.sold_by.name
                                            : ""
                                    }}
                                </td>
                                <td>
                                    <button
                                        @click.prevent="showInvoice(item)"
                                        type="button"
                                        class="btn-action text-info"
                                        title="INVOICE"
                                    >
                                        <i class="fa fa-file"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-right">Total =</th>
                                <th class="text-right">
                                    {{
                                        $store.getters["setting/settings"] !=
                                        null
                                            ? $store.getters["setting/settings"]
                                                  .currency
                                            : ""
                                    }}{{
                                        $store.getters["sale/amounts"] != null
                                            ? $store.getters["sale/amounts"]
                                                  .subtotal
                                            : 0
                                    }}
                                </th>
                                <th class="text-right">
                                    {{
                                        $store.getters["setting/settings"] !=
                                        null
                                            ? $store.getters["setting/settings"]
                                                  .currency
                                            : ""
                                    }}{{
                                        $store.getters["sale/amounts"] != null
                                            ? $store.getters["sale/amounts"]
                                                  .total_discount
                                            : 0
                                    }}
                                </th>
                                <th class="text-right">
                                    {{
                                        $store.getters["setting/settings"] !=
                                        null
                                            ? $store.getters["setting/settings"]
                                                  .currency
                                            : ""
                                    }}{{
                                        $store.getters["sale/amounts"] != null
                                            ? $store.getters["sale/amounts"]
                                                  .total_tax
                                            : 0
                                    }}
                                </th>
                                <th class="text-right">
                                    {{
                                        $store.getters["setting/settings"] !=
                                        null
                                            ? $store.getters["setting/settings"]
                                                  .currency
                                            : ""
                                    }}{{
                                        $store.getters["sale/amounts"] != null
                                            ? $store.getters["sale/amounts"]
                                                  .total_grand_total
                                            : 0
                                    }}
                                </th>
                                <th colspan="2"></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="my-4 text-center font-italic">
                    Sales data not found
                </div>
            </div>
        </div>

        <invoice ref="invoice" :data="saleInfo"></invoice>
    </div>
</template>

<script>
import moment from "moment";
import Invoice from "./Invoice";

export default {
    components: { Invoice },
    data() {
        return {
            selectedUser: {
                id: null,
                name: "Select User",
            },
            from_date: new Date(),
            to_date: new Date(),
            saleInfo: null,
            json_fields: {
                "Invoice No": "invoice_number",
                Date: "created_short_date",
                "Total Item": "total_item",
                "Total Qty": "total_qty",
                Subtotal: "subtotal",
                Discount: "discount_amount",
                Tax: "tax_amount",
                "Grand Total": "grand_total",
                "Sold By": "sold_by.name",
            },
        };
    },
    computed: {
        _from_date() {
            return moment(this.from_date).format("YYYY-MM-DD");
        },
        _to_date() {
            return moment(this.to_date).format("YYYY-MM-DD");
        },
    },
    created() {
        this.filterSales();
    },
    methods: {
        filterSales() {
            let filter = {};

            if (this.selectedUser.id != null) {
                filter.created_by = this.selectedUser.id;
            }

            if (this.from_date) {
                filter.from_date = moment(this.from_date).format("YYYY-MM-DD");
            }

            if (this.to_date) {
                filter.to_date = moment(this.to_date).format("YYYY-MM-DD");
            }

            this.$store.dispatch("sale/getSales", { ...filter });
        },
        resetForm() {
            this.selectedUser = {
                id: null,
                name: "Select User",
            };
            this.from_date = new Date();
            this.to_date = new Date();
            this.filterSales();
        },
        showInvoice(sale) {
            this.saleInfo = sale;
            this.$refs.invoice.isModalShow = true;
        },
        disabledAfterToday(date) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            return date > today;
        },
        disabledDate(date) {
            let fromDate = this.from_date;
            fromDate.setHours(0, 0, 0, 0);
            return date < fromDate || this.disabledAfterToday(date);
        },
    },
};
</script>

<style lang="scss" scoped>
</style>
