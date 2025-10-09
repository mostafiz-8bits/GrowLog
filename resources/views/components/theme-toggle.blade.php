<div x-data="themeToggle()" x-init="init()" class="flex items-center gap-2">
    <button
        class="btn btn-sm btn-ghost"
        @click="toggleTheme()"
        :title="`Switch to ${nextTheme} mode`"
    >
        <template x-if="theme === 'light'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3v1m0 16v1m8.485-8.485h-1M4.515 12.515h-1M16.95 7.05l-.707.707M7.757 16.243l-.707.707M16.95 16.95l-.707-.707M7.757 7.757l-.707-.707M12 5a7 7 0 100 14a7 7 0 000-14z" />
            </svg>
        </template>
        <template x-if="theme === 'dark'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
            </svg>
        </template>
        <template x-if="theme === 'system'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3C6.48 3 2 7.48 2 13s4.48 10 10 10s10-4.48 10-10S17.52 3 12 3z" />
            </svg>
        </template>
    </button>
</div>

<script>
    function themeToggle() {
        return {
            theme: localStorage.getItem('theme') || 'system',
            get nextTheme() {
                return this.theme === 'light' ? 'dark' : this.theme === 'dark' ? 'system' : 'light';
            },
            init() {
                this.applyTheme(this.theme);
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                    if (this.theme === 'system') this.applyTheme('system');
                });
            },
            toggleTheme() {
                this.theme = this.nextTheme;
                localStorage.setItem('theme', this.theme);
                this.applyTheme(this.theme);
            },
            applyTheme(theme) {
                const root = document.documentElement;
                if (theme === 'system') {
                    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    root.setAttribute('data-theme', systemPrefersDark ? 'dark' : 'light');
                } else {
                    root.setAttribute('data-theme', theme);
                }
            }
        }
    }
</script>
