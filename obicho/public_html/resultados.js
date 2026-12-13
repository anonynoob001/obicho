  $('.content-results').on('click', '.item-nav-result', function () {
    const grupoIdentSearch = $(this).data('group-ident');
    const dateSearch = $('#dateResult').data('date');
    searchResults(dateSearch, grupoIdentSearch);
  });

  $('.date-result').on('click', '.btn-date-result', function () {
    const time = Number($('#dateResult').data('time'));
    if (time === 1) {
      // valores de hoje
      $('#dateResult').data('time', 0);
      $('#dateResult').text(formatoOntem2);
      $('#dateResult').data('date', formatoOntem1);
      $(this).hide();
      $('.btn-result-next').show();
    } else {
      // valores de ontem
      $('#dateResult').text(formato2);
      $('#dateResult').data('date', formato1);
      $('#dateResult').data('time', 1);
      $(this).hide();
      $('.btn-result-back').show();
    }
    const grupoIdentSearch = $('.nav-results-desktop')
      .find('.active')
      .data('group-ident');
    const dateSearch = $('#dateResult').data('date');
    searchResults(dateSearch, grupoIdentSearch);
  });

  function searchResults(date, groupLotteryIdent) {
    $('.table-results, .area-results-mobile').html(`
    <div class="loading-div">
      <i class="fas fa-spinner fa-pulse"></i>
    </div>`);
    axios
      .get(`api/game/results/${date}/${groupLotteryIdent}`)
      .then(response => {
        let data = response.data;
        let htmlResults = ``;
        let htmlResultsMobile = ``;
        if (data.length > 0) {
          for (let i = 0; i < data.length; i++) {
            htmlResults += `<div class="row-table-results">
                  <span class="item-table-results">${data[i].campo_loteria_descricao}</span>
                  <span class="item-table-results">${data[i].campo_resultado_primeira_colocacao} - ${data[i].campo_resultado_primeiro_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_segunda_colocacao} - ${data[i].campo_resultado_segundo_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_terceira_colocacao} - ${data[i].campo_resultado_terceiro_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_quarta_colocacao} - ${data[i].campo_resultado_quarto_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_quinta_colocacao} - ${data[i].campo_resultado_quinto_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_sexta_colocacao} - ${data[i].campo_resultado_sexto_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_setima_colocacao} - ${data[i].campo_resultado_setimo_grupo}</span>
                </div>`;
            htmlResultsMobile += `<div class="item-results-mobile">
                <div class="results-img">
                  <h1 class="lot-ident">${data[i].campo_loteria_descricao}</h1>
                  <img src="./assets/images/animals/img-bicho-${data[i].campo_resultado_primeiro_grupo}.jpg" alt="">
                </div>
                <div class="results-mobile-guesses">
                  <div class="row-results">
                    <span class="active">1°</span>
                    <span>${data[i].campo_resultado_primeira_colocacao} - ${data[i].campo_resultado_primeiro_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>2°</span>
                    <span>${data[i].campo_resultado_segunda_colocacao} - ${data[i].campo_resultado_segundo_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>3°</span>
                    <span>${data[i].campo_resultado_terceira_colocacao} - ${data[i].campo_resultado_terceiro_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>4°</span>
                    <span>${data[i].campo_resultado_quarta_colocacao} - ${data[i].campo_resultado_quarto_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>5°</span>
                    <span>${data[i].campo_resultado_quinta_colocacao} - ${data[i].campo_resultado_quinto_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>6°</span>
                    <span>${data[i].campo_resultado_sexta_colocacao} - ${data[i].campo_resultado_sexto_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>7°</span>
                    <span>${data[i].campo_resultado_setima_colocacao} - ${data[i].campo_resultado_setimo_grupo}</span>
                  </div>
                </div>
              </div>`;
          }
          // HEADER
          $('.table-head-results').show(200);
          // BODY RESULTS
          $('.table-results').html(`
            <div class="table-head-results" style="">
              <div class="row-table-results">
                <span class="item-table-results">HORÁRIO</span>
                <span class="item-table-results">
                  <h1>1°</h1>
                </span>
                <span class="item-table-results">
                  <h1>2°</h1>
                </span>
                <span class="item-table-results">
                  <h1>3°</h1>
                </span>
                <span class="item-table-results">
                  <h1>4°</h1>
                </span>
                <span class="item-table-results">
                  <h1>5°</h1>
                </span>
                <span class="item-table-results">
                  <h1>6°</h1>
                </span>
                <span class="item-table-results">
                  <h1>7°</h1>
                </span>
              </div>
            </div>
            <div class="table-body-results">${htmlResults}</div>`);
          $('.area-results-mobile').html(htmlResultsMobile);
          // REMOVE LOADING
          $('.table-results').children('.empty-result').remove();
          $('.table-results').children('.loading-div').remove();
        } else {
          let selectedLot = $('.item-nav-result.active').eq(0).text();
          $('.table-results').children('.loading-div').remove();
          $('.table-results').html(`
          <div class="empty-result">
            <h1>Ainda não temos resultados para <strong>${selectedLot}</strong> 😥 <br> Mas estamos sempre atualizando, fique atento!</h1>
          </div>`);
          $('.area-results-mobile').html(`
          <div class="empty-result">
            <h1>Ainda não temos resultados para <strong>${selectedLot}</strong> 😥 <br> Mas estamos sempre atualizando, fique atento!</h1>
          </div>`);
        }
      })
      .catch(error => {
        alert('Ocorreu algum erro ao buscar resultados!');
      });
  }

  $(document).on('click', '.item-nav-result', function () {
    $('.item-nav-result').removeClass('active');
    $(this).addClass('active');
  });