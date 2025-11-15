@once
    @push('scripts')
        <script>
            (function () {
                const csrfTag = document.querySelector('meta[name="csrf-token"]');
                if (!csrfTag) {
                    return;
                }

                const csrfToken = csrfTag.getAttribute('content');

                function bindFavoriteButtons(context = document) {
                    context.querySelectorAll('.js-toggle-favorite').forEach((button) => {
                        if (button.dataset.bound === 'true') {
                            return;
                        }

                        button.dataset.bound = 'true';

                        button.addEventListener('click', async (event) => {
                            event.preventDefault();
                            const newsId = button.getAttribute('data-news-id');
                            if (!newsId) return;

                            button.classList.add('pointer-events-none', 'opacity-70');

                            try {
                                const response = await fetch(`{{ url('/dashboard/news') }}/${newsId}/favorite`, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken,
                                    },
                                    body: JSON.stringify({}),
                                });

                                if (!response.ok) {
                                    throw new Error(await response.text());
                                }

                                const payload = await response.json();
                                if (payload.favorited) {
                                    button.classList.add('text-yellow-500', 'border-yellow-400', 'bg-yellow-50');
                                    button.setAttribute('aria-pressed', 'true');
                                } else {
                                    button.classList.remove('text-yellow-500', 'border-yellow-400', 'bg-yellow-50');
                                    button.setAttribute('aria-pressed', 'false');
                                }
                            } catch (error) {
                                console.error('Unable to toggle favorite', error);
                                alert('{{ __('Unable to update favorites at the moment. Please try again later.') }}');
                            } finally {
                                button.classList.remove('pointer-events-none', 'opacity-70');
                            }
                        });
                    });
                }

                function bindShareButtons(context = document) {
                    context.querySelectorAll('.js-share-news').forEach((button) => {
                        if (button.dataset.bound === 'true') {
                            return;
                        }

                        button.dataset.bound = 'true';

                        button.addEventListener('click', async () => {
                            const shareUrl = button.getAttribute('data-share-url');
                            const shareTitle = button.getAttribute('data-share-title');

                            if (!shareUrl) return;

                            if (navigator.share) {
                                try {
                                    await navigator.share({
                                        title: shareTitle,
                                        url: shareUrl,
                                    });
                                } catch (err) {
                                    console.debug('Share cancelled or unsupported', err);
                                }
                            } else if (navigator.clipboard) {
                                try {
                                    await navigator.clipboard.writeText(shareUrl);
                                    button.classList.add('text-green-600');
                                    setTimeout(() => button.classList.remove('text-green-600'), 1500);
                                } catch (err) {
                                    console.error('Clipboard write failed', err);
                                }
                            }
                        });
                    });
                }

                document.addEventListener('DOMContentLoaded', () => {
                    bindFavoriteButtons();
                    bindShareButtons();
                });

                document.addEventListener('turbo:load', () => {
                    bindFavoriteButtons();
                    bindShareButtons();
                });
            })();
        </script>
    @endpush
@endonce

