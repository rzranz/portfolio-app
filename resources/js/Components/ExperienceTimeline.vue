<script setup>
defineProps({
    experiences: Array,
});

const formatDate = (dateString) => {
    if (!dateString) return 'Sekarang';
    const options = { year: 'numeric', month: 'long' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
};
</script>

<template>
    <div class="bg-white dark:bg-slate-800 py-20 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center" data-aos="fade-up">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">Career & Experience</h2>
                <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">Here's my career & experience</p>
            </div>

            <div class="mt-16 relative border-l-2 border-gray-200 dark:border-gray-700">
                <!-- PERBAIKAN: Setiap entri sekarang dibungkus dalam kartu -->
                <div v-for="(exp, index) in experiences" :key="exp.id" class="mb-10 ml-6" data-aos="fade-up" :data-aos-delay="index * 100">
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-blue-100 rounded-full -left-3 ring-8 ring-white dark:ring-gray-900 dark:bg-blue-900">
                        <svg class="w-3 h-3 text-blue-800 dark:text-blue-300" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                    </span>
                    
                    <!-- Card Wrapper -->
                    <div class="bg-gray-50 dark:bg-slate-800/50 p-4 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                        <h3 class="flex items-center mb-1 text-lg font-semibold text-gray-900 dark:text-white">
                            {{ exp.title }} 
                            <span class="text-sm font-medium ml-3 px-2.5 py-0.5 rounded bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">{{ exp.company }}</span>
                        </h3>
                        <time class="block mb-2 text-sm font-normal leading-none text-gray-400 dark:text-gray-500">{{ formatDate(exp.start_date) }} - {{ formatDate(exp.end_date) }}</time>
                        <p class="text-base font-normal text-gray-500 dark:text-gray-400 text-justify">{{ exp.description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
