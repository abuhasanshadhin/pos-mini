<template>
    <div>
        <transition name="scale">
            <div class="custom-modal" v-if="isModalShow">
                <div class="custom-modal-body py-2 col-md-4">
                    <div @click="isModalShow = false" class="custom-close">
                        <i class="fa fa-times"></i>
                    </div>
                    <div id="printInvoice">
                        <h3
                            class="font-weight-bold text-center mt-3 in-heading"
                        >
                            INVOICE
                        </h3>
                        <div class="text-center">
                            <div class="font-weight-bold invoice-no">
                                {{ data != null ? data.invoice_number : "" }}
                            </div>
                            <div class="date">
                                {{ data != null ? data.created_date : "" }}
                            </div>
                        </div>
                        <table class="table mt-3 border-bottom">
                            <thead>
                                <tr>
                                    <th class="text-left">Product</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Unit Price</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="data && data.sale_details">
                                    <tr
                                        v-for="(item, i) in data.sale_details"
                                        :key="i"
                                    >
                                        <td>{{ item.product_name }}</td>
                                        <td class="text-center">
                                            {{ item.quantity }}
                                        </td>
                                        <td class="text-center">
                                            {{
                                                $store.getters[
                                                    "setting/settings"
                                                ] != null
                                                    ? $store.getters[
                                                          "setting/settings"
                                                      ].currency
                                                    : ""
                                            }}{{ item.product_price }}
                                        </td>
                                        <td class="text-right">
                                            {{
                                                $store.getters[
                                                    "setting/settings"
                                                ] != null
                                                    ? $store.getters[
                                                          "setting/settings"
                                                      ].currency
                                                    : ""
                                            }}{{
                                                parseFloat(item.product_price) *
                                                parseInt(item.quantity)
                                            }}
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <table class="table table-borderless text-right">
                            <tr>
                                <th class="amount-head">Subtotal</th>
                                <td>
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
                                            data != null ? data.subtotal : 0
                                        }}</b
                                    >
                                </td>
                            </tr>
                            <tr>
                                <th class="amount-head">Discount</th>
                                <td>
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
                                            data != null
                                                ? data.discount_amount
                                                : 0
                                        }}</b
                                    >
                                </td>
                            </tr>
                            <tr>
                                <th class="amount-head">Tax</th>
                                <td>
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
                                            data != null ? data.tax_amount : 0
                                        }}</b
                                    >
                                </td>
                            </tr>
                            <tr>
                                <th class="amount-head">Grand Total</th>
                                <td>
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
                                            data != null ? data.grand_total : 0
                                        }}</b
                                    >
                                </td>
                            </tr>
                        </table>
                        <div class="print-footer d-none">
                            <div class="text-center">
                                Copyright &copy;
                                {{
                                    $store.getters["setting/settings"] != null
                                        ? $store.getters["setting/settings"]
                                              .shop_name
                                        : ""
                                }}
                                - {{ new Date().getFullYear() }}
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 mb-2">
                        <button
                            @click.prevent="printInvoice"
                            type="button"
                            class="btn btn-primary btn-block"
                        >
                            <i class="fa fa-print"></i> Print Invoice
                        </button>
                    </div>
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
        };
    },
    methods: {
        printInvoice() {
            this.printById("printInvoice", () => (this.isModalShow = false));
        },
        printById(id, callback) {
            var mywindow = window.open("", "PRINT");

            mywindow.document.write(`
            <style>
                .in-heading { margin: 20px 0 10px; font-size: 30px; }
                .font-weight-bold { font-weight: bold; }
                .text-left { text-align: left; }
                .text-center { text-align: center; }
                .text-right { text-align: right; }
                .table { width: 100%; margin-bottom: 1rem; font-size: 18px; }
                .table th, .table td { vertical-align: middle; border-top: 1px solid #e3e6f0; padding: 6px 0 3px; }
                .border-bottom { border-bottom: 1px solid #e3e6f0; }
                .table-borderless th, .table-borderless td { border: 0; }
                .invoice-no { margin-bottom: 5px; font-size: 20px; }
                .date { margin-bottom: 15px; font-size: 20px; }
                .amount-head { width: 65%; font-size: 20px; }
                @media print {
                    div.print-footer {
                        position: fixed;
                        bottom: 0;
                        left: 50%;
                        transform: translateX(-50%);
                    }
                }
            </style>
        `);

            mywindow.document.write('</head><body onload="loadHandler()">');
            mywindow.document.write(document.getElementById(id).innerHTML);
            mywindow.document.write("</body></html>");

            var is_chrome = Boolean(window.chrome);
            if (is_chrome) {
                mywindow.document.execCommand("print");
                mywindow.close();

                if (typeof callback == "function") callback();
            } else {
                mywindow.document.close(); // necessary for IE >= 10
                mywindow.focus(); // necessary for IE >= 10*/

                mywindow.print();
                mywindow.close();

                if (typeof callback == "function") callback();
            }

            return true;
        },
    },
};
</script>

<style scoped>
.custom-close {
    position: absolute;
    top: 0;
    right: 10px;
}
.amount-head {
    width: 65%;
}
</style>
