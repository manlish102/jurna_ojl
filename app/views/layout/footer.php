    </div>
    
    <!-- Hanya tampilkan footer jika user sudah login -->
    <?php if (isset($_SESSION['user_id'])): ?>
    <footer class="bg-light text-center py-3 mt-5">
        <div class="container">
            <p>&copy; 2023 Jurnal Harian OJL Pembelajaran Mendalam</p>
        </div>
    </footer>
    <?php endif; ?>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <script>
        // Animasi sederhana untuk form
        document.addEventListener('DOMContentLoaded', function() {
            const formElements = document.querySelectorAll('.form-control');
            formElements.forEach(element => {
                element.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                element.addEventListener('blur', function() {
                    if (this.value === '') {
                        this.parentElement.classList.remove('focused');
                    }
                });
            });
        });
    </script>
</body>
</html>