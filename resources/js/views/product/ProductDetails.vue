<template>
    <div>
        <transition name="scale">
            <div class="custom-modal" v-if="isModalShow">
                <div class="custom-modal-body col-md-6">
                    <div class="custom-modal-header">
                        <div class="clearfix">
                            <div class="custom-modal-title">
                                Product Details
                            </div>
                            <div
                                @click="isModalShow = false"
                                class="custom-close"
                            >
                                <i class="fa fa-times"></i>
                            </div>
                        </div>
                    </div>

                    <div class="custom-modal-content">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <img
                                    :src="
                                        data.image
                                            ? publicPath + '/' + data.image
                                            : notFoundImage
                                    "
                                    alt="Product Image Preview"
                                    class="product-image-preview"
                                />
                            </div>
                            <div class="col-md-8">
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Name</th>
                                        <th>:</th>
                                        <td>{{ data.name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Category</th>
                                        <th>:</th>
                                        <td>{{ data.category_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Price</th>
                                        <th>:</th>
                                        <td>
                                            {{
                                                $store.getters[
                                                    "setting/settings"
                                                ] != null
                                                    ? $store.getters[
                                                          "setting/settings"
                                                      ].currency
                                                    : ""
                                            }}{{ data.price }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Description</th>
                                        <th>:</th>
                                        <td>{{ data.description }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="custom-modal-footer"></div>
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
            notFoundImage: `${window.publicPath}/images/image-not-available.png`,
            publicPath: window.publicPath,
        };
    },
};
</script>

<style lang="scss" scoped>
.product-image-preview {
    height: 150px;
    object-fit: contain;
    border: 2px solid #d2cfcf;
    margin-top: 20px;
}
.custom-modal-content {
    min-height: 210px;
}
</style>
