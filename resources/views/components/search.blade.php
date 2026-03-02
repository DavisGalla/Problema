<div class="flex justify-center mb-8">
    <div class="relative w-full max-w-md">
        <input type="text" id="competition-search-input" placeholder="Search competitions..." autocomplete="off"
            class="w-full p-3 pl-10 bg-white dark:bg-slate-900/40 backdrop-blur border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-500 dark:placeholder-slate-400 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400 dark:text-slate-400 absolute left-3 top-3.5"
            viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                clip-rule="evenodd" />
        </svg>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        function filterCompetitions() {
            const searchInput = document.getElementById('competition-search-input');
            if (!searchInput) return;
            
            const searchTerm = searchInput.value.toLowerCase();
            const competitionItems = document.querySelectorAll('.competition-item');
            let hasVisibleItems = false;

            competitionItems.forEach(item => {
                const name = item.getAttribute('data-name')?.toLowerCase() || '';
                const sport = item.getAttribute('data-sport')?.toLowerCase() || '';
                const address = item.getAttribute('data-address')?.toLowerCase() || '';
                const about = item.getAttribute('data-about')?.toLowerCase() || '';
                
                const matches = name.includes(searchTerm) || 
                              sport.includes(searchTerm) || 
                              address.includes(searchTerm) || 
                              about.includes(searchTerm);

                item.style.display = (searchTerm === '' || matches) ? 'block' : 'none';
                if (searchTerm === '' || matches) hasVisibleItems = true;
            });

            const emptyState = document.querySelector('.no-competitions-message');
            if (emptyState) {
                emptyState.style.display = hasVisibleItems ? 'none' : 'block';
            }
        }

        const searchInput = document.getElementById('competition-search-input');
        if (searchInput) {
            let debounceTimer;
            searchInput.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(filterCompetitions, 300);
            });
            filterCompetitions();
        }
    });
</script>