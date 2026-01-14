<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const stars = ref([]);
const mouse = ref({ x: 0, y: 0 });

function handleMouseMove(e) {
  mouse.value.x = (e.clientX / window.innerWidth - 0.5) * 2;
  mouse.value.y = (e.clientY / window.innerHeight - 0.5) * 2;
}

onMounted(() => {
  stars.value = Array.from({ length: 160 }, () => ({
    x: Math.random() * 100,
    y: Math.random() * 100,
    size: Math.random() * 2.5 + 0.8,
    depth: Math.random() * 30 + 10,
    opacity: Math.random() * 0.6 + 0.4,
  }));

  window.addEventListener('mousemove', handleMouseMove);
});

onUnmounted(() => {
  window.removeEventListener('mousemove', handleMouseMove);
});
</script>

<template>
  <div class="fixed inset-0 z-0 pointer-events-none">
    <!-- Background gradient -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#050b1a] via-[#020617] to-black" />

    <!-- Stars -->
    <div
      v-for="(star, i) in stars"
      :key="i"
      class="absolute rounded-full bg-white"
      :style="{
        width: star.size + 'px',
        height: star.size + 'px',
        opacity: star.opacity,
        left: `calc(${star.x}% + ${mouse.x * star.depth}px)`,
        top: `calc(${star.y}% + ${mouse.y * star.depth}px)`,
        transform: 'translateZ(0)',
      }"
    />
  </div>
</template>
