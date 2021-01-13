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
                                    />
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="discount" class="col-md-3"
                                    >Discount (%)
                                    <span class="text-danger">*</span></label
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
                                    >Tax (%)
                                    <span class="text-danger">*</span></label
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
export default {
    data() {
        return {
            settings: {
                shop_name: "",
                discount: 0,
                tax: 0,
            },
            loading: false,
            btnDisabled: false,
        };
    },
    created() {
        this.loadSetting();
    },
    methods: {
        async loadSetting() {
            await this.$store.dispatch("setting/getSettings");
            let _settings = this.$store.getters["setting/settings"];
            Object.keys(this.settings).map(
                (k) => (this.settings[k] = _settings[k])
            );
        },
        async saveShopSettings() {
            if (!this.settings.shop_name) {
                snackbar.error("Shop name is required", "topRight");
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
