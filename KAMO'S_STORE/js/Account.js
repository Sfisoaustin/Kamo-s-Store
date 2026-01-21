function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
            document.getElementById('modalOverlay').classList.add('active');
        }

        function closeModal() {
            document.querySelectorAll('.modal').forEach(modal => modal.classList.remove('active'));
            document.getElementById('modalOverlay').classList.remove('active');
        }