<template>
    <div>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-2">
                        <div class="clearfix">
                            <div class="float-left">
                                <h4 class="m-0 font-weight-bold text-primary">
                                    Shop Settings
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form @submit.prevent="saveShopSettings" method="post">
                            <div class="form-group row">
                                <label for="name" class="col-md-3"
                                    >Shop Name
                                    <span class="text-danger">*</span></label
                                >
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        v-model.trim="settings.shop_name"
                                        id="name"
                                        class="form-control"
                                        required
                                    />
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="name" class="col-md-3"
                                    >Currency
                                    <span class="text-danger">*</span></label
                                >
                                <div class="col-md-7">
                                    <v-select
                                        :options="commonCurrencies"
                                        label="name"
                                        v-model="selectedCurrency"
                                    ></v-select>
                                </div>
                                <div class="col-md-2 pl-0">
                                    <input
                                        type="text"
                                        v-model.trim="settings.currency"
                                        class="form-control text-center"
                                    />
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="discount" class="col-md-3"
                                    >Discount (%)</label
                                >
                                <div class="col-md-9">
                                    <input
                                        type="number"
                                        v-model.number="settings.discount"
                                        min="0"
                                        step="any"
                                        id="discount"
                                        class="form-control"
                                    />
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="tax" class="col-md-3"
                                    >Tax (%)</label
                                >
                                <div class="col-md-9">
                                    <input
                                        type="number"
                                        v-model.number="settings.tax"
                                        min="0"
                                        step="any"
                                        id="tax"
                                        class="form-control"
                                    />
                                </div>
                            </div>

                            <div class="text-right">
                                <button
                                    type="button"
                                    @click.prevent="resetForm"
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
                                        <i class="fa fa-save"></i> Save Changes
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import currencyList from "./common_currency";

export default {
    data() {
        return {
            commonCurrencies: [],
            selectedCurrency: null,
            settings: {
                shop_name: "",
                currency_name: "",
                currency: "",
                discount: 0,
                tax: 0,
            },
            loading: false,
            btnDisabled: false,
        };
    },
    watch: {
        selectedCurrency(currency) {
            if (currency == null) return;
            this.settings.currency_name = currency.name;
            this.settings.currency = currency.symbol_native;
        },
    },
    created() {
        if (currencyList.currencies.length) {
            this.commonCurrencies = currencyList.currencies;
        }

        this.loadSetting();
    },
    methods: {
        async loadSetting() {
            await this.$store.dispatch("setting/getSettings");
            let _settings = this.$store.getters["setting/settings"];
            this.settings.shop_name = _settings.shop_name;
            this.settings.discount = _settings.discount
                ? _settings.discount
                : 0;
            this.settings.tax = _settings.tax ? _settings.tax : 0;

            this.commonCurrencies.forEach((item) => {
                if (item.name == _settings.currency_name) {
                    this.selectedCurrency = item;
                }
            });
        },
        async saveShopSettings() {
            if (!this.settings.shop_name) {
                snackbar.error("Shop name is required", "topRight");
                return;
            }

            if (!this.settings.currency) {
                snackbar.error("Currency is required", "topRight");
                return;
            }

            this.loading = this.btnDisabled = true;

            let res = await this.$store.dispatch("setting/processSetting", {
                url: "update_settings",
                data: this.settings,
            });

            if (res) {
                this.loadSetting();
                this.loading = this.btnDisabled = false;
            }
        },
        resetForm() {
            let s = this.settings;
            s.shop_name = "";
            s.discount = s.tax = 0;
        },
    },
};
</script>

<style lang="scss" scoped>
.btn {
    padding: 4px 15px;
    border-radius: unset;
    font-size: 15px;
    letter-spacing: 1px;
}
</style>
