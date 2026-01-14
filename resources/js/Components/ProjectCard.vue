<script setup>
defineProps({
    project: Object,
});

// Helper function untuk gambar project
const getImageUrl = (path) => {
    if (!path) {
        return '/images/default-placeholder.png'; 
    }
    if (path.startsWith('http')) {
        return path;
    }
    return `/storage/${path}`;
};

// Helper function untuk ikon teknologi
const getIconUrl = (path) => {
    if (!path) return null;

    // Kalau path sudah absolute
    if (path.startsWith('http')) {
        return path;
    }

    // Kalau file ada di storage (upload lewat Filament)
    if (path.startsWith('images/')) {
        return `/storage/${path}`;
    }

    // Default: ambil dari assets (dibundel oleh Vite)
    return new URL(`../assets/icons/${path}`, import.meta.url).href;
};
</script>

<template>
    <div
        class="group bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden h-full flex flex-col transform transition-transform duration-300 ease-in-out hover:-translate-y-2"
    >
        <!-- Gambar utama -->
        <div class="relative">
            <img
                :src="getImageUrl(project.image)"
                :alt="project.title"
                class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-105"
            />
        </div>

        <!-- Konten -->
        <div class="p-6 flex flex-col flex-grow">
            <h3
                class="text-xl font-bold text-gray-900 dark:text-white mb-2 transition-colors duration-300 group-hover:text-blue-500 dark:group-hover:text-blue-400"
            >
                {{ project.title }}
            </h3>

            <p
                class="text-gray-600 dark:text-gray-400 text-base mb-4 flex-grow text-justify"
            >
                {{ project.description }}
            </p>

            <div class="mt-auto pt-4 flex justify-between items-center">
                <!-- Teknologi -->
                <div class="flex flex-wrap items-center gap-3">
                    <div
                        v-for="tech in project.technologies"
                        :key="tech.id"
                        class="relative"
                        :title="tech.name"
                    >
                        <img
                            :src="getIconUrl(tech.icon_path)"
                            :alt="tech.name"
                            class="h-6 w-6"
                        />
                    </div>
                </div>

                <!-- Aksi -->
                <div class="flex items-center gap-4">
                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        target="_blank"
                        class="hidden sm:inline-block text-center text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-5 py-2.5 transition-colors duration-300"
                    >
                        Lihat Proyek
                    </a>
                    <a
                        v-if="project.github_url"
                        :href="project.github_url"
                        target="_blank"
                        class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors duration-300"
                        title="Lihat Kode di GitHub"
                    >
                        <svg
                            class="w-6 h-6"
                            fill="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.168 6.839 9.49.5.092.682-.217.682-.482 0-.237-.009-.868-.014-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.031-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.378.203 2.398.1 2.651.64.7 1.03 1.595 1.03 2.688 0 3.848-2.338 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.001 10.001 0 0022 12c0-5.523-4.477-10-10-10z"
                                clip-rule="evenodd"
                            />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>
