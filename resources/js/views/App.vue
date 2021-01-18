<template>
    <div>
        <router-view></router-view>

        <div v-if="!isOnLine" class="access-denied">
            <div class="message-body">
                <h1>No internet</h1>
                <ul>
                    <li>Checking the network cables, modem, and router</li>
                    <li>Reconnecting to Wi-Fi</li>
                </ul>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            isOnLine: true,
        };
    },
    created() {
        setInterval(() => {
            // this.isOnLine = navigator.onLine;
        }, 1);
    },
    methods: {},
};
</script>

<style lang="scss" scoped>
.access-denied {
    position: fixed;
    top: 0;
    height: 100%;
    width: 100%;
    background: rgba(0, 0, 0, 0.9);
    z-index: 99999;
    .message-body {
        position: relative;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 400px;
        color: #ffffff;
        h1 {
            font-size: 40px;
            color: rgb(255, 20, 20);
            text-align: center;
        }
    }
}
</style>
