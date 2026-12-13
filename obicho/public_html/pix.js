function gerarPix(){
    toastr.info("Por favor, aguarde gerando pix!");
    var valor = document.getElementById("valor_pix").value;
    $.ajax({
      url: 'api/pix/gerar',
      type: 'POST',
      data: 'valor=' + valor,   
      success: function(data) {
        
        $('.modal-premium').removeClass('open');
        $('.modal-premium').addClass('hidden');
        var json = $.parseJSON(data);
          if (json.success) {
        $('#qr').html("<img src='"+json.qrcode+"' style='width: 150px; height: 150px'>");
        $('#copia').val(json.copiaecola);
        $('#valorqr').html(valor);
        $('#valorcopia').html(valor);
          var targetId = "pixcopia";
          var targetDiv = $('#' + targetId);

          if (targetDiv.hasClass('open')) {
              targetDiv.removeClass('open');
              setTimeout(() => {
                  targetDiv.addClass('hidden');
              }, 500);
          } else {
              targetDiv.removeClass('hidden');
              setTimeout(() => {
                  targetDiv.addClass('open');
              }, 500);
          }
          myLoopp();
          } else {
            toastr.error(json.text);
          }
      }
  });


}

function efetuarSaque(){
    toastr.info("Por favor, aguarde efetuando retirada!");
    var valor = document.getElementById("valor_retirada").value;
    $.ajax({
      url: 'api/pix/retirar',
      type: 'POST',
      data: 'valor=' + valor,   
      success: function(data) {
        
        $('.modal-premium').removeClass('open');
        $('.modal-premium').addClass('hidden');
        var json = $.parseJSON(data);
          if (json.success) {
            toastr.success("Retirada efetuada com sucesso, por favor aguarde ate ela ser completada!");
            setTimeout(function() {
                window.location.reload();
            }, 3500);
          } else {
            toastr.error(json.text);
          }
      }
  });


}

function copiapix() {
    var value = $("#copia").val();
    var tempInput = document.createElement("input");
    tempInput.style = "position: absolute; left: -1000px; top: -1000px";
    tempInput.value = value;
    document.body.appendChild(tempInput);
    tempInput.select();
    document.execCommand("copy");
    document.body.removeChild(tempInput);

                toastr.success("Sucesso, pix copia e cola copiado com sucesso");
}

function ativarchave() {
    $.ajax({
        url: 'pix/check',
        type: 'GET',
        success: function(data) {
            if (data == "sucesso") {
                toastr.success("Sucesso, creditos ativados com sucesso");

                setTimeout(function() {
                    window.location.href = "/dashboard";
                }, 3500);
            } else {


                toastr.info(data);
            }
        }
    });
}

function myLoopp() {
    setTimeout(function() {
        var pago = 0;
        $.ajax({
            url: "pix/consultar",
            type: "GET",
            success: function(data) {
                if (data == "PAGO") {
                    pago = 1;
                    ativarchave();

                }
            }
        });
        if (pago == 0) {
            myLoopp();
        }
    }, 10000)
}

