        </div>

        <div class="button-container">
            <a href="<?= \yii\helpers\Url::to(['default/index']) ?>" class="back-button">← Создать новую сказку</a>
        </div>
    </div>

    <script>
        // Hide loading message once content starts arriving
        setTimeout(function() {
            const loading = document.querySelector('.loading');
            if (loading) {
                loading.style.display = 'none';
            }
        }, 2000);

        // Smooth scroll animation
        window.addEventListener('DOMContentLoaded', function() {
            const content = document.getElementById('story-content');
            const observer = new MutationObserver(function() {
                window.scrollTo({
                    top: document.body.scrollHeight,
                    behavior: 'smooth'
                });
            });
            observer.observe(content, { childList: true, subtree: true });
        });
    </script>
</body>
</html>
