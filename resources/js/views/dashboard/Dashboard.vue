<template>
    <div>
        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div
                                    class="text-xs font-weight-bold text-primary text-uppercase mb-1"
                                >
                                    Sales
                                </div>
                                <div
                                    class="h5 mb-0 font-weight-bold text-gray-800"
                                >
                                    {{
                                        $store.getters["dashboardData"] != null
                                            ? $store.getters["dashboardData"]
                                                  .total_sale
                                            : 0
                                    }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i
                                    class="fa fa-shopping-cart fa-2x text-gray-300"
                                ></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div
                                    class="text-xs font-weight-bold text-success text-uppercase mb-1"
                                >
                                    Earnings
                                </div>
                                <div
                                    class="h5 mb-0 font-weight-bold text-gray-800"
                                >
                                    {{
                                        $store.getters["setting/settings"] !=
                                        null
                                            ? $store.getters["setting/settings"]
                                                  .currency
                                            : ""
                                    }}{{
                                        $store.getters["dashboardData"] != null
                                            ? $store.getters["dashboardData"]
                                                  .total_earning
                                            : 0
                                    }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i
                                    class="fas fa-dollar-sign fa-2x text-gray-300"
                                ></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div
                                    class="text-xs font-weight-bold text-info text-uppercase mb-1"
                                >
                                    Products
                                </div>
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <div
                                            class="h5 mb-0 mr-3 font-weight-bold text-gray-800"
                                        >
                                            {{
                                                $store.getters[
                                                    "dashboardData"
                                                ] != null
                                                    ? $store.getters[
                                                          "dashboardData"
                                                      ].total_product
                                                    : 0
                                            }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i
                                    class="fab fa-product-hunt fa-2x text-gray-300"
                                ></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div
                                    class="text-xs font-weight-bold text-warning text-uppercase mb-1"
                                >
                                    Users
                                </div>
                                <div
                                    class="h5 mb-0 font-weight-bold text-gray-800"
                                >
                                    {{
                                        $store.getters["dashboardData"] != null
                                            ? $store.getters["dashboardData"]
                                                  .total_user
                                            : 0
                                    }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="card shadow mb-4">
                    <!-- Card Header -->
                    <div
                        class="card-header py-3 d-flex flex-row align-items-center justify-content-between"
                    >
                        <h6 class="m-0 font-weight-bold text-primary">
                            Earnings Overview
                        </h6>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body" style="min-height: 287px">
                        <GChart type="LineChart" :data="earningOverview" />
                    </div>
                </div>
            </div>

            <div class="col-xl-5 col-lg-5">
                <div class="card shadow mb-4">
                    <!-- Card Header -->
                    <div
                        class="card-header py-3 d-flex flex-row align-items-center justify-content-between"
                    >
                        <h6 class="m-0 font-weight-bold text-primary">
                            Recent Transaction
                        </h6>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body" style="min-height: 287px">
                        <div
                            v-if="recentTransaction.length"
                            class="table-responsive"
                        >
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Invoice No</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(rt, i) in recentTransaction"
                                        :key="i"
                                    >
                                        <td>{{ rt.invoice_number }}</td>
                                        <td>
                                            {{
                                                new Date(rt.created_at)
                                                    .toISOString()
                                                    .slice(0, 10)
                                            }}
                                        </td>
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
                                                }}{{ rt.grand_total }}</b
                                            >
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div v-else class="text-center font-italic mt-5">
                            No data found
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { GChart } from "vue-google-charts";

export default {
    components: {
        GChart,
    },
    data() {
        return {
            earningOverview: [["Day", "Sales"]],
        };
    },
    computed: {
        recentTransaction() {
            let dashboardData = this.$store.getters["dashboardData"];
            return dashboardData != null
                ? dashboardData.recent_transaction
                : [];
        },
    },
    async created() {
        this.isAuthenticated();

        for (let i = 0; i < 7; i++) {
            this.earningOverview.push(["-", 0]);
        }

        await this.$store.dispatch("getDashboardData");

        let dd = this.$store.getters["dashboardData"];

        if (dd != null) {
            let _lastData = dd.last_seven_days_sale;
            let header = [["Day", "Sales"]];
            this.earningOverview = header.concat(_lastData);
        }
    },
    methods: {
        isAuthenticated() {
            axios
                .get("check_auth")
                .then(() => null)
                .catch((e) => {
                    snackbar.error(e.response.data.message);
                    localStorage.removeItem("_token");
                });
        },
    },
};
</script>

<style>
</style>
