<script setup>
import { Head, Link } from "@inertiajs/vue3";
import { ref, onMounted, computed, watch } from "vue";
import ProjectCard from "@/Components/ProjectCard.vue";
import TechStack from "@/Components/TechStack.vue";
import ExperienceTimeline from "@/Components/ExperienceTimeline.vue";
import HeroSection from "@/Components/HeroSection.vue"; // <-- 1. Impor komponen baru
import AOS from "aos";

const props = defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    projects: Array,
    technologies: Array,
    experiences: Array,
});

// --- STATE UNTUK SISA HALAMAN ---
const theme = ref("light");

const toggleTheme = () => {
    theme.value = theme.value === "dark" ? "light" : "dark";
};

watch(theme, (newTheme) => {
    if (newTheme === "dark") {
        document.documentElement.classList.add("dark");
    } else {
        document.documentElement.classList.remove("dark");
    }
    localStorage.setItem("theme", newTheme);
});

onMounted(() => {
    AOS.init({
        duration: 800,
        once: false,
        anchorPlacement: "top-bottom",
    });

    const savedTheme = localStorage.getItem("theme");
    if (savedTheme) {
        theme.value = savedTheme;
    } else {
        theme.value =
            window.matchMedia &&
            window.matchMedia("(prefers-color-scheme: dark)").matches
                ? "dark"
                : "light";
    }
});

const isMobileMenuOpen = ref(false);

const sortedExperiences = computed(() => {
    if (!props.experiences) return [];
    return [...props.experiences].sort((a, b) => a.id - b.id);
});

// Hapus heroImageUrl karena sudah tidak digunakan
const profileImageUrl = ref("/images/profile.png");
</script>

<template>
    <Head title="randi portfolio" />
    <div
        class="bg-gray-100 dark:bg-slate-900 text-gray-800 dark:text-gray-200 min-h-screen"
    >
        <!-- Navbar -->
        <nav
            class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-sm shadow-md fixed w-full z-30 top-0"
        >
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex-shrink-0">
                        <Link
                            :href="route('home')"
                            class="text-2xl font-bold text-gray-900 dark:text-white"
                            >My Portofolio</Link
                        >
                    </div>
                    <div class="hidden sm:flex items-center space-x-8">
                        <a
                            href="#about"
                            class="font-semibold text-gray-600 hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-400 transition-colors duration-300"
                            >About Me</a
                        >
                        <a
                            href="#tech"
                            class="font-semibold text-gray-600 hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-400 transition-colors duration-300"
                            >Tech</a
                        >
                        <a
                            href="#experience"
                            class="font-semibold text-gray-600 hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-400 transition-colors duration-300"
                            >Experience</a
                        >
                        <a
                            href="#projects"
                            class="font-semibold text-gray-600 hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-400 transition-colors duration-300"
                            >My Project</a
                        >
                    </div>
                    <div class="flex items-center">
                        <!-- Tombol Dark Mode Switch -->
                        <button
                            @click="toggleTheme"
                            class="p-2 rounded-full text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors duration-300 mr-4"
                        >
                            <!-- Ikon Matahari (Light Mode) -->
                            <svg
                                v-if="theme === 'dark'"
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"
                                />
                            </svg>
                            <!-- Ikon Bulan (Dark Mode) -->
                            <svg
                                v-else
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"
                                />
                            </svg>
                        </button>

                        <div v-if="canLogin" class="hidden sm:block">
                            <Link
                                v-if="$page.props.auth.user"
                                :href="route('dashboard')"
                                class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-none transition"
                            >
                                Dashboard
                            </Link>
                            <template v-else>
                                <Link
                                    :href="route('login')"
                                    class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-none transition"
                                >
                                    Log in
                                </Link>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- 2. Panggil komponen HeroSection di sini -->
        <HeroSection />

        <!-- About Me Section -->
        <section id="about" class="py-20 sm:py-24 bg-white dark:bg-slate-800">
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-12 items-center"
            >
                <div class="md:col-span-1" data-aos="fade-right">
                    <img
                        :src="profileImageUrl"
                        alt="Foto Profil"
                        class="rounded-2xl shadow-lg w-full max-w-xs mx-auto object-cover"
                    />
                </div>
                <div class="md:col-span-2" data-aos="fade-left">
                    <h2
                        class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl text-center md:text-left"
                    >
                        About Me
                    </h2>
                    <p
                        class="mt-4 text-lg text-gray-600 dark:text-gray-400 text-justify"
                    >
                        Hello Everyone! Welcome to my portofolio website. I am
                        an undergraduate student majoring in Informatics
                        Engineering at UNIKOM. I have a strong interest in
                        learning frontend development, and I’m also currently
                        pursuing backend development with the goal of becoming a
                        full-stack developer.
                    </p>
                    <p
                        class="mt-4 text-lg text-gray-600 dark:text-gray-400 text-justify"
                    >
                        I’m excited to connect with professionals and peers in
                        the industry, and I look forward to sharing insights and
                        exploring opportunities together!
                    </p>
                </div>
            </div>
        </section>

        <!-- Panggil Komponen TechStack -->
        <div id="tech" data-aos="fade-up">
            <TechStack :technologies="technologies" />
        </div>

        <!-- Panggil Komponen Experience Timeline -->
        <div id="experience">
            <ExperienceTimeline :experiences="sortedExperiences" />
        </div>

        <!-- Projects Section -->
        <main
            id="projects"
            class="py-20 sm:py-24 bg-gray-100 dark:bg-slate-900"
        >
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center" data-aos="fade-up">
                    <h2
                        class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl"
                    >
                        My Project
                    </h2>
                    <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">
                        Here's my belated project.
                    </p>
                </div>

                <div
                    class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"
                >
                    <div
                        v-for="(project, index) in projects"
                        :key="project.id"
                        data-aos="fade-up"
                        :data-aos-delay="index * 100"
                    >
                        <ProjectCard :project="project" />
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white dark:bg-slate-800 py-8 text-center">
            <p class="text-gray-600 dark:text-gray-400">
                &copy; {{ new Date().getFullYear() }} Randi Zakaria Putra.
                Dibuat dengan Laravel & Vue.
            </p>
        </footer>
    </div>
</template>

<style>
/* Style global bisa tetap di sini */
html {
    scroll-behavior: smooth;
}
</style>
