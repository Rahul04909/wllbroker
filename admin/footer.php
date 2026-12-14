                    <!-- Container-fluid closed -->
                    </div>
                <!-- Content section closed -->
            </section>
            <!-- Content-wrapper closed -->
        </div>

        <footer class="main-footer">
            <div class="float-right d-none d-sm-inline">
                Admin Panel Designed By <strong><a target="_blank" href="https://www.prayagcomputer.in">Rahul Dhiman / +91-8059982049</a></strong>
            </div>
            <strong> &copy;<?php echo date('Y'); ?></strong> All rights reserved.
        </footer>

        <form id="adminLogoutForm" method="POST" action="logout.php" style="display: none;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? getCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        </form>

        <script>
            function logout() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You will be logged out!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, log me out!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('adminLogoutForm').submit();
                    }
                });
            }

        </script>

        <!-- Wrapper closed -->
    </div>
    <!-- Body closed -->
</body>

</html>