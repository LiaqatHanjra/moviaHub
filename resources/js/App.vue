<template>
    <div>
        <GlobalLoader />
        <router-view v-slot="{ Component }">
            <keep-alive include="HomePage">
                <component :is="Component" :key="$route.fullPath" />
            </keep-alive>
        </router-view>
    </div>
</template>

<script>
import GlobalLoader from './components/GlobalLoader.vue';

export default {
    name: 'App',
    components: { GlobalLoader },
};
</script>
