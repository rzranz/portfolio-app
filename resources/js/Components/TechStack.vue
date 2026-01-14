<script setup>
defineProps({
    technologies: Array,
});

const getIconUrl = (filename) => {
    // Pastikan path ini benar: resources/js/assets/icons/
    return new URL(`../assets/icons/${filename}`, import.meta.url).href;
};
</script>

<template>
    <!-- Bagian Tech Stack -->
    <div class="bg-white dark:bg-slate-800 py-20 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">Tech & Software</h2>
                <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">Here's Tech Stack & Software that im used</p>
            </div>
            
            <!-- Menggunakan flexbox untuk memposisikan ikon di tengah -->
            <div v-if="technologies && technologies.length > 0" class="mt-16 flex flex-wrap justify-center items-center gap-x-8 gap-y-12">
                <div v-for="tech in technologies" :key="tech.id" class="group relative flex flex-col items-center justify-center text-center">
                    
                    <!-- Tooltip untuk menampilkan nama saat hover -->
                    <span class="absolute -top-10 scale-0 rounded bg-gray-900 dark:bg-black p-2 text-xs text-white group-hover:scale-100 transition-transform duration-200 ease-in-out">
                        {{ tech.name }}
                    </span>
                    
                    <!-- Menggunakan <img> untuk memuat file SVG -->
                    <img 
                        :src="getIconUrl(tech.icon_path)" 
                        :alt="tech.name" 
                        class="h-16 w-16 transition-transform duration-300 group-hover:scale-110 group-hover:drop-shadow-lg" 
                    />
                </div>
            </div>
             <div v-else class="text-center mt-12">
                <p class="text-gray-500">Data teknologi belum tersedia.</p>
            </div>
        </div>
    </div>
</template>
