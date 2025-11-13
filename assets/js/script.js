function validarFormulario(form) {
  const nome = form.nome.value.trim();
  let preco = form.preco.value.trim();
  const categoria = form.categoria.value.trim();

  if (!nome || !categoria) {
    Swal.fire({ icon: 'error', title: 'Preencha todos os campos!' });
    return false;
  }
  preco = preco.replace(',', '.');
  if (isNaN(preco)) {
    Swal.fire({ icon: 'error', title: 'Preço inválido!' });
    return false;
  }
  form.preco.value = preco;
  return true;
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.js-delete').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      Swal.fire({
        title: 'Tem certeza?',
        text: 'Essa ação não pode ser desfeita!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#20B2A6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sim, excluir'
      }).then(result => {
        if (result.isConfirmed) {
          fetch('index.php?page=delete', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + id
          })
          .then(r => r.json())
          .then(d => {
            if (d.success) {
              Swal.fire({ icon: 'success', title: 'Excluído!', timer: 1200, showConfirmButton: false })
                .then(() => location.reload());
            } else {
              Swal.fire({ icon: 'error', title: 'Erro ao excluir!' });
            }
          });
        }
      });
    });
  });
});
