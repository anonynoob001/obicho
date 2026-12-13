<?php $this->extends('dashboardadm', ['title' => $title]); ?>
  <style>
    .card-footer {
        margin-top: 10px;
    }
</style>

<div class="bd-example mt-10">
    <div class="accordion" id="accordionExample">
        <div class="accordion-item">
            <h5 class="accordion-header" id="headingTwo">
                <button class="btn btn-link collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Retiradas</button>
            </h5>
            <div id="collapseTwo" class="collapse collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                <div class="accordion-body">
                    <div class="table-responsive">
                        <table class="table table-hover datatableon" id="table" data-bs-toggle="data-table">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="th-content">#</div>
                                    </th>
                                    <th>
                                        <div class="th-content">Usuario</div>
                                    </th>
                                    <th>
                                        <div class="th-content">Chave</div>
                                    </th>
                                    <th>
                                        <div class="th-content">Data</div>
                                    </th>
                                    <th>
                                        <div class="th-content">Valor</div>
                                    </th>
                                    <th>
                                        <div class="th-content">Status</div>
                                    </th>
                                    <th>
                                        <div class="th-content">Ações</div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                echo $retiradas;
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function change(id) {
        $('#modalChange' + id).modal('show');
    }

    function concluir(ids) {
        Swal.fire({
            title: 'Você tem certeza?',
            text: "Que deseja concluir este saque !",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#6178ec',
            cancelButtonColor: '#151824',
            confirmButtonText: 'Concluir',
            cancelButtonText: 'Cancelar'
        }).then(result => {
            if (result.value) {
                $.ajax({
                    url: 'concluir/saque/' + ids,
                    type: 'GET',
                    success: function(data) {

                        Swal.fire(
                            'Obaa!',
                            'Saque confirmado com sucesso!',
                            'success'
                        )
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    }
                });
            } else if (result.dismiss === swal.DismissReason.cancel) {
            }
        });
    }
    function negar(ids) {
        Swal.fire({
            title: 'Você tem certeza?',
            text: "Que deseja negar este saque !",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#6178ec',
            cancelButtonColor: '#151824',
            confirmButtonText: 'Negar',
            cancelButtonText: 'Cancelar'
        }).then(result => {
            if (result.value) {
                $.ajax({
                    url: 'negar/saque/' + ids,
                    type: 'GET',
                    success: function(data) {

                        Swal.fire(
                            'Obaa!',
                            'Saque negado com sucesso!',
                            'success'
                        )
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    }
                });
            } else if (result.dismiss === swal.DismissReason.cancel) {
            }
        });
    }
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/css/dataTables.bootstrap.min.css" integrity="sha512-BMbq2It2D3J17/C7aRklzOODG1IQ3+MHw3ifzBHMBwGO/0yUqYmsStgBjI0z5EYlaDEFnvYV7gNYdD3vFLRKsA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/css/dataTables.bootstrap4.min.css" integrity="sha512-PT0RvABaDhDQugEbpNMwgYBCnGCiTZMh9yOzUsJHDgl/dMhD9yjHAwoumnUk3JydV3QTcIkNDuN40CJxik5+WQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/css/dataTables.jqueryui.min.css" integrity="sha512-x2AeaPQ8YOMtmWeicVYULhggwMf73vuodGL7GwzRyrPDjOUSABKU7Rw9c3WNFRua9/BvX/ED1IK3VTSsISF6TQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js" integrity="sha512-BkpSL20WETFylMrcirBahHfSnY++H2O1W+UnEEO4yNIl+jI2+zowyoGJpbtk6bx97fBXf++WJHSSK2MV4ghPcg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<?php if (isset($_SESSION['flashmsg'])) {
    $txt = $_SESSION['flashmsg']["text"];
    $type = $_SESSION['flashmsg']["type"];
    unset($_SESSION['flashmsg']); ?>
    <script>
        toastr.<?= $type ?>('<?= $txt ?>')
    </script>
<?php } ?>

<script>
    $(document).ready(function() {
        var table = $('.datatableon').DataTable({
            "lengthChange": false,
            "language": {
                "sEmptyTable": "Nenhum registro encontrado",
                "sInfo": "Mostrando de _START_ até _END_ de _TOTAL_ registros",
                "sInfoEmpty": "Mostrando 0 até 0 de 0 registros",
                "sInfoFiltered": "(Filtrados de _MAX_ registros)",
                "sInfoThousands": ".",
                "sLengthMenu": "_MENU_ resultados por página",
                "sLoadingRecords": "Carregando...",
                "sProcessing": "Processando...",
                "sZeroRecords": "Nenhum registro encontrado",
                "sSearch": "Pesquisar",
                "oPaginate": {
                    "sNext": "⇾",
                    "sPrevious": "⇽",
                    "sFirst": "Primeiro",
                    "sLast": "Último"
                },
                "oAria": {
                    "sSortAscending": ": Ordenar colunas de forma ascendente",
                    "sSortDescending": ": Ordenar colunas de forma descendente"
                },
                "select": {
                    "rows": {
                        "_": "Selecionado %d linhas",
                        "0": "Nenhuma linha selecionada",
                        "1": "Selecionado 1 linha"
                    }
                },
                "buttons": {
                    "copy": "Copiar para a área de transferência",
                    "copyTitle": "Cópia bem sucedida",
                    "copySuccess": {
                        "1": "Uma linha copiada com sucesso",
                        "_": "%d linhas copiadas com sucesso"
                    }
                }
            }
        });

    });
</script>