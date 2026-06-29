</div> </div> <style>.alert { transition: opacity 0.5s ease, transform 0.5s ease; } .alert.alert-hiding { opacity: 0; transform: translateY(-10px); }</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      // 1. Buscamos el botón y el menú en el documento
      const botonAlternador = document.getElementById('sidebarCollapse');
      const elMenuLateral = document.getElementById('sidebarMenu');
      
      // 2. Le decimos qué hacer cuando alguien haga "click"
      botonAlternador.addEventListener('click', function() {
        // 3. Quita o pone la clase 'active' (el efecto dominó)
        elMenuLateral.classList.toggle('active');
      });

      // 4. Auto-cerrar solo mensajes descartables (no los informativos permanentes)
      setTimeout(function() {
        document.querySelectorAll('.alert:not([data-permanent])').forEach(function(alert) {
          alert.classList.add('alert-hiding');
          setTimeout(function() {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
          }, 500);
        });
      }, 5000);
    });
  </script>
</body>
</html>