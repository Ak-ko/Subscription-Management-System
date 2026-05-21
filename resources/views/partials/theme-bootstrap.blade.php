<script>
    (function() {
        const preference = localStorage.getItem('theme.preference') ??
            @json(auth()->user()?->prefer_theme?->value) ??
            localStorage.getItem('flux.appearance') ??
            'system';

        if (preference === 'system') {
            localStorage.removeItem('flux.appearance');
        } else {
            localStorage.setItem('flux.appearance', preference);
        }
    })();
</script>
