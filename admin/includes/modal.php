<?php 
$tituloModal = $tituloModal ?? "";
$textoModal = $textoModal ?? "";
?>

<div class="modal fade" id="modalCenter" tabindex="-1" aria-labelledby="modalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCenterTitle"><?= $tituloModal ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?= $textoModal ?>
      </div>

      <script>
      (() => {
        const abrirModal = () => {
          const elementoModal = document.getElementById('modalCenter');
          if (!elementoModal) {
            return;
          }

          if (!window.bootstrap || !window.bootstrap.Modal) {
            console.error('O Bootstrap Modal não está disponível.');
            return;
          }

          window.bootstrap.Modal.getOrCreateInstance(elementoModal).show();
        };

        if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', abrirModal, { once: true });
        } else {
          abrirModal();
        }
      })();
      </script>
    </div>
  </div>
</div