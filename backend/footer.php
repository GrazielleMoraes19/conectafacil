            </div>
        </div>
    </div>

    <script>
        // Data atual
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('current-date').textContent = new Date().toLocaleDateString('pt-BR', options);

        // Mobile menu
        if (window.innerWidth <= 768) {
            document.getElementById('menu-btn').style.display = 'inline-block';
        }
    </script>
</body>
</html>