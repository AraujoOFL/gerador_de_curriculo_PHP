$(function(){
  // adicionar experiência
  $('#addExp').on('click', function(){
    const template = `
      <div class="exp-item mb-2 border rounded p-2 shadow-sm">
        <div class="row g-2">
          <div class="col-md-6">
            <input name="exp_empresa[]" class="form-control" placeholder="Empresa">
          </div>
          <div class="col-md-4">
            <input name="exp_cargo[]" class="form-control" placeholder="Cargo">
          </div>
          <div class="col-md-2">
            <input name="exp_periodo[]" class="form-control" placeholder="Período">
          </div>
          <div class="col-12 mt-2">
            <input name="exp_desc[]" class="form-control" placeholder="Descrição curta">
          </div>
          <div class="col-12 mt-2 text-end">
            <button type="button" class="btn btn-sm btn-outline-danger remove-exp">Remover</button>
          </div>
        </div>
      </div>`;
    $('#experiencias').append(template);
  });

  // remover experiência
  $('#experiencias').on('click', '.remove-exp', function(){
    $(this).closest('.exp-item').remove();
  });

  // adicionar referência
  $('#addRef').on('click', function(){
    const template = `
      <div class="ref-item mb-2 border rounded p-2 shadow-lg">
        <div class="row g-2">
          <div class="col-md-6">
            <input name="ref_nome[]" class="form-control" placeholder="Nome da referência">
          </div>
          <div class="col-md-6">
            <input name="ref_contato[]" class="form-control" placeholder="Contato (tel/email)">
          </div>
          <div class="col-12 mt-2 text-end">
            <button type="button" class="btn btn-sm btn-outline-danger remove-ref">Remover</button>
          </div>
        </div>
      </div>`;
    $('#referencias').append(template);
  });

  // remover referência
  $('#referencias').on('click', '.remove-ref', function(){
    $(this).closest('.ref-item').remove();
  });

  // proteção: evitar múltiplos cliques no botão submit
  $('#cvForm').on('submit', function(){
    $(this).find('button[type="submit"]').prop('disabled', true).text('Gerando...');
  });
});
