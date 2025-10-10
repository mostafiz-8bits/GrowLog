<div x-data="themeToggle()" x-init="init()" class="flex items-center space-x-1">
    <template x-for="opt in ['light', 'dark', 'system']" :key="opt">
        <button
            class="btn btn-ghost btn-sm hover:bg-gray-200 dark:hover:bg-gray-800"
            :class="{'bg-gray-200 dark:bg-gray-700': theme === opt}"
            @click="setTheme(opt)"
            :title="`Switch to ${opt} mode`"
        >
            <template x-if="opt === 'light'">
                <svg class="w-4 h-4 text-gray-800 dark:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" d="M12 5V3m0 18v-2M7.05 7.05L5.636 5.636m12.728 12.728L16.95 16.95M5 12H3m18 0h-2M7.05 16.95L5.636 18.364M18.364 5.636L16.95 7.05M16 12a4 4 0 11-8 0 4 4 0 018 0Z"/>
                </svg>
            </template>
            <template x-if="opt === 'dark'">
                <svg class="w-4 h-4 text-gray-800 dark:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" d="M12 21a9 9 0 01-.5-17.986V3c-.354.966-.5 1.911-.5 3a9 9 0 009 9c.239 0 .254.018.488 0A9.004 9.004 0 0112 21Z"/>
                </svg>
            </template>
            <template x-if="opt === 'system'">
                <svg class="w-4 h-4 text-gray-800 dark:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" d="M12 15v5m-3 0h6M4 11h16M5 15h14a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v9a1 1 0 001 1Z"/>
                </svg>
            </template>
        </button>
    </template>
</div>

<script>
function themeToggle() {
    return {
        theme: localStorage.getItem('theme') || 'system',

        init() {
            this.applyTheme();
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                if (this.theme === 'system') this.applyTheme();
            });
        },

        setTheme(opt) {
            this.theme = opt;
            localStorage.setItem('theme', opt);
            this.applyTheme();
        },

        applyTheme() {
            const root = document.documentElement;
            if (this.theme === 'light') {
                root.classList.remove('dark');
            } else if (this.theme === 'dark') {
                root.classList.add('dark');
            } else {
                if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    root.classList.add('dark');
                } else {
                    root.classList.remove('dark');
                }
            }
        },
    };
}
</script>
