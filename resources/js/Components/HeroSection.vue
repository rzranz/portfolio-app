<script setup>
import { ref, onMounted, onBeforeUnmount } from "vue";

// --- STATE UNTUK HERO SECTION (Sudah diperbarui dengan data Anda) ---
const name = "Randi Zakaria Putra";
const titles = ["Tech Enthusiast", "Web Developer", "Full-Stack Engineer"];
const socialLinks = [
    {
        name: "LinkedIn",
        icon: "fab fa-linkedin",
        url: "https://www.linkedin.com/in/randizakariaputra",
    },
    { name: "GitHub", icon: "fab fa-github", url: "https://github.com/rzranz" },
    {
        name: "Instagram",
        icon: "fab fa-instagram",
        url: "https://www.instagram.com/rdzaputra_",
    },
    {
        name: "Portfolio",
        icon: "fas fa-camera",
        url: "https://www.instagram.com/rannportoo_",
    },
];
const emailAddress = "randizakariaputra22@gmail.com";

const currentTitle = ref("");
let titleIndex = 0;
let charIndex = 0;
let isDeleting = false;
let typeInterval;

function typeWriter() {
    const fullTitle = titles[titleIndex];
    let speed = isDeleting ? 75 : 150;

    if (isDeleting) {
        charIndex--;
    } else {
        charIndex++;
    }

    currentTitle.value = fullTitle.substring(0, charIndex);

    if (!isDeleting && charIndex === fullTitle.length) {
        speed = 2000; // Jeda setelah selesai mengetik
        isDeleting = true;
    } else if (isDeleting && charIndex === 0) {
        isDeleting = false;
        titleIndex = (titleIndex + 1) % titles.length;
        speed = 500; // Jeda sebelum mengetik kata baru
    }

    clearTimeout(typeInterval);
    typeInterval = setTimeout(typeWriter, speed);
}

onMounted(() => {
    // Inisialisasi Typewriter
    typeWriter();
});

onBeforeUnmount(() => {
    // Membersihkan interval saat komponen dihancurkan
    clearTimeout(typeInterval);
});
</script>

<template>
    <div
        class="relative min-h-screen w-full flex items-center justify-center text-center px-4 bg-white dark:bg-slate-900 transition-colors duration-300"
    >
        <div class="relative z-20 max-w-4xl mx-auto" data-aos="fade-in">
            <h1
                class="text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-6xl md:text-7xl"
            >
                {{ name }}
            </h1>

            <p
                class="mt-4 text-2xl sm:text-3xl font-semibold text-blue-600 dark:text-blue-300 min-h-[40px] flex items-center justify-center"
            >
                <span class="typewriter-text">{{ currentTitle }}</span>
                <span class="typing-cursor">|</span>
            </p>

            <div class="mt-8 flex justify-center space-x-6">
                <a
                    v-for="link in socialLinks"
                    :key="link.name"
                    :href="link.url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-slate-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 transition-colors duration-300 text-3xl transform hover:scale-110"
                    :aria-label="link.name"
                >
                    <i :class="link.icon"></i>
                </a>
            </div>

            <div class="mt-12">
                <a
                    :href="`mailto:${emailAddress}`"
                    class="relative inline-flex items-center justify-center p-0.5 mb-2 overflow-hidden text-lg font-medium text-slate-900 dark:text-white rounded-lg group bg-gradient-to-br from-purple-600 to-blue-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 animate-pulse-slow"
                >
                    <span
                        class="relative px-8 py-3 transition-all ease-in duration-75 bg-white dark:bg-slate-900 text-slate-900 dark:text-white rounded-md group-hover:bg-opacity-0"
                    >
                        Contact Me
                    </span>
                </a>
            </div>
        </div>
    </div>
</template>

<style lang="scss" scoped>
/* Style ini hanya untuk konten di dalam Hero Section */
.typing-cursor {
    display: inline-block;
    animation: blink-caret 0.75s step-end infinite;
    margin-left: 2px;
}
@keyframes blink-caret {
    from,
    to {
        border-color: transparent;
    }
    50% {
        border-color: currentColor;
    }
}
@keyframes pulse-slow {
    0%,
    100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(109, 40, 217, 0.7);
    }
    50% {
        transform: scale(1.02);
        box-shadow: 0 0 0 10px rgba(109, 40, 217, 0);
    }
}
.animate-pulse-slow {
    animation: pulse-slow 3s infinite ease-in-out;
}
</style>
