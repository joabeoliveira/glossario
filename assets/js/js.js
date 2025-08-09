jQuery(document).ready(function($) {
  // Seleciona o primeiro container dentro da área principal de conteúdo
  $('.main-page-wrapper > .container').first().removeClass('container');
  $('.site-content > .container').first().removeClass('container');

});

jQuery(document).ready(function($) {
    $('.enwp-search-glossario').on('input', function() {
      var searchTerm = $(this).val().trim();
      if (searchTerm.length >= 3) {
        $.ajax({
          url: searchGlossarioAjax.ajaxurl,
          method: 'POST',
          data: {
            action: 'enwp-search-glossario',
            searchTerm: searchTerm,
          },
          beforeSend: function() {
            $('#search-results').html('<p style="color:#fff!important;margin:10px 0;">Procurando...</p>');
          },
          success: function(response) {
            console.log(response);
            $('#search-results').html(response);
          },
          error: function() {
            $('#search-results').html('<p style="color:#fff!important;margin:10px 0;">Ocorreu um erro ao buscar os resultados.</p>');
          }
        });
      } else {
        $('#search-results').html('');
      }
    });

// Manipulação do formulário usando AJAX
  $('.form_gerador_glossario').on('submit', function(e) {
    e.preventDefault();

    var form = $(this);
    var modelo = $('#modelo').val();
    var idioma = $('#idioma').val();
    var estilo = $('#estilo').val();
    var tokens = $('#tokens').val();

    if (modelo === '' || idioma === '' || estilo === '' || tokens === '') {
      // Exibir um alerta informando que os campos devem ser preenchidos
      alert('Por favor, preencha todos os campos obrigatórios.');
      return;
    }

    var formData = new FormData(form[0]);
    formData.append("action", "gerador_chat_gpt");
    formData.append('modelo', $('#modelo').val());
    formData.append('idioma', $('#idioma').val());
    formData.append('estilo', $('#estilo').val());
    formData.append('tokens', $('#tokens').val());
    // Adicione um campo de segurança com um nonce para evitar ataques CSRF

    // Enviar a requisição AJAX
    $.ajax({
      type: 'POST',
      url: searchGlossarioAjax.ajaxurl,
      data: formData,
      cache: false,
      processData: false,
      contentType: false,
      beforeSend: function() {
        // Exibir um indicador de carregamento ou mensagem de aguarde
      },
      success: function(response) {
        // Manipular a resposta de sucesso
        console.log(response);
        $('.msg_status').html(response.data.message);
      },
      error: function(error) {
        // Manipular a resposta de erro
        console.log('Erro: ' + error.statusText);
        console.log('Detalhes do erro:', error.responseJSON);
        },
      complete: function() {
        // Limpar campos do formulário ou executar outras ações necessárias
      }
    });
  });

// Função para ler o arquivo CSV
  function readCSVFile(file) {
    return new Promise(function(resolve, reject) {
      var reader = new FileReader();

      reader.onload = function(e) {
        var contents = e.target.result;
        var parsedData = Papa.parse(contents, { header: true }).data;
        resolve(parsedData);
      };

      reader.onerror = function(e) {
        reject(e);
      };

      reader.readAsText(file);
    });
  }

  $('.analisar_rank_glossario').on('click', function(e) {
    e.preventDefault();
    // Adicione um campo de segurança com um nonce para evitar ataques CSRF
    // Enviar a requisição AJAX
    $.ajax({
      type: 'POST',
      url: searchGlossarioAjax.ajaxurl,
      data: {
        action: 'analise_seo_space_serp',
        searchTerm: '',
      },
      beforeSend: function() {
        // Exibir um indicador de carregamento ou mensagem de aguarde
      },
      success: function(response) {
        // Manipular a resposta de sucesso
        console.log(response);
        alert("Analise de SEO do Rank Iniciada com sucesso. O processo irá ocorrer em Background");
      },
      error: function(error) {
        // Manipular a resposta de erro
        console.log('Erro: ' + error.statusText);
        console.log('Detalhes do erro:', error.responseJSON);
      },
      complete: function() {
        // Limpar campos do formulário ou executar outras ações necessárias
      }
    });
  });


});
  