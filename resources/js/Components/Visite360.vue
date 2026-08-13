<template>
    <div>
        <div v-if="!afficherVisite" class="text-center">
            <button @click="afficherVisite = true"
                class="bg-purple-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-purple-700 transition flex items-center gap-2 mx-auto">
                🎥 Lancer la visite virtuelle 360°
            </button>
        </div>

        <div v-else>
            <div ref="panoramaContainer" class="w-full h-96 rounded-lg overflow-hidden bg-black"></div>
            <button @click="afficherVisite = false"
                class="mt-2 text-sm text-gray-600 hover:underline">
                ✕ Fermer la visite virtuelle
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, watch, nextTick, onBeforeUnmount } from 'vue';
import 'pannellum/build/pannellum.css';
import 'pannellum';

const props = defineProps({
    images: {
        type: Array,
        default: () => []
    }
});

const afficherVisite = ref(false);
const panoramaContainer = ref(null);
let viewerInstance = null;

watch(afficherVisite, async (val) => {
    if (val && props.images.length > 0) {
        await nextTick();
        initPanorama();
    } else if (!val && viewerInstance) {
        viewerInstance.destroy();
        viewerInstance = null;
    }
});

const initPanorama = () => {
    if (!window.pannellum || !panoramaContainer.value) return;

    viewerInstance = window.pannellum.viewer(panoramaContainer.value, {
        default: {
            firstScene: 'scene0',
            sceneFadeDuration: 1000,
        },
        scenes: Object.fromEntries(
            props.images.map((img, index) => [
                `scene${index}`,
                {
                    type: 'equirectangular',
                    panorama: img,
                    autoLoad: true,
                    title: `Vue ${index + 1}`
                }
            ])
        )
    });
};

onBeforeUnmount(() => {
    if (viewerInstance) {
        viewerInstance.destroy();
    }
});
</script>