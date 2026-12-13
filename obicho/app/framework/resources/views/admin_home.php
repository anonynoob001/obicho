<?php $this->extends('dashboardadm', ['title' => $title]); ?>
<style>
    .card-footer {
        margin-top: 10px;
    }
</style>
<div class="content-inner pb-0 container-fluid" id="page_layout">


    <div id="lara" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="config" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Atualizar Lara</h4>

                    <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <form method="post" action="configurarlara">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="message-text" class="control-label">APP_USR - MP:</label>
                            <input type="text" class="form-control" name="appusr" id="appusr" value="<?= $_ENV['APP_USR'] ?>" placeholder="APP_USR"></input>
                        </div>
                        <div class="form-group">
                            <label for="message-text" class="control-label">TOKEN - ASSAS:</label>
                            <input type="text" class="form-control" name="assastoken" id="assastoken" value="<?= $_ENV['ASSAS_TOKEN'] ?>" placeholder="TOKEN"></input>
                        </div>
                        <center>

                            <div class="row">
                                <div class="col-lg-1"></div>
                                <div class="form-check custom-checkbox mb-3 checkbox-success col-lg-5">
                                    <input type="checkbox" class="form-check-input" <?php if ($_ENV['API_PIX'] == "MP") { echo "checked"; } ?> name="mp">
                                    <label class="form-check-label" for="troca">Usar MP</label>
                                </div>
                                <div class="form-check custom-checkbox mb-3 checkbox-success col-lg-5">
                                    <input type="checkbox" class="form-check-input" <?php if ($_ENV['API_PIX'] == "ASSAS") { echo "checked"; } ?> name="assas">
                                    <label class="form-check-label" for="troca">Usar Assas</label>
                                </div>
                            </div>
                        </center>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Atualizar Lara</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="changeBonus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addPct" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Change Bonus</h4>

                    <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <form method="post" action="mudarbonus">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="message-text" class="control-label">Porcentagem de bonus:</label>
                            <input class="form-control" type="text" name="bonus">
                        </div>
                        <div class="form-group">
                            <label for="message-text" class="control-label">Bonus ativo:</label>
                            <input class="form-control" type="number" name="ativo">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Mudar Bonus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
        <div id="checkAposta" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addPct" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Verificar Aposta</h4>

                    <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal" aria-hidden="true">×</button>
                </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="message-text" class="control-label">ID do JOGO:</label>
                            <input class="form-control" type="text" name="jogoident" id="jogoident">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button onclick="checkAposta()" data-bs-dismiss="modal" class="btn btn-primary waves-effect waves-light">Consultar Aposta</button>
                    </div>
            </div>
        </div>
    </div>
    <div id="responsive-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addPct" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Configurações</h4>

                    <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <center>
                        <p>Opções de configuração!</p>
                    </center>
                </div>
                <div class="modal-footer text-center">
                    <center>
                        <button type="submit" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#changeBonus" class="btn btn-dark btn-sm">Bonus <i class="fa fa-gear"></i></button>
                        <button type="submit" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#lara" class="btn btn-dark btn-sm">Lara <i class="fa fa-gear"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="apostaModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addPct" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Aposta</h4>

                    <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body" id="apostaModalContent">
                </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">





      <!--Nav End-->
      <style>
        .card-footer {
            margin-top: 10px;
        }
    </style>
    <div class="content-inner pb-0 container-fluid" id="page_layout">


        <div id="lara" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="config" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Atualizar Lara</h4>

                        <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <form method="post" action="configurarlara">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="message-text" class="control-label">APP_USR - MP:</label>
                                <input type="text" class="form-control" name="appusr" id="appusr" value="APP_USR-8465812952100799-010416-ff2fd72bb7c400da67641d6c283a926c-1454568353" placeholder="APP_USR">
                            </div>
                            <div class="form-group">
                                <label for="message-text" class="control-label">TOKEN - ASSAS:</label>
                                <input type="text" class="form-control" name="assastoken" id="assastoken" value="SEUTOKENAQUI" placeholder="TOKEN">
                            </div>
                            <center>

                                <div class="row">
                                    <div class="col-lg-1"></div>
                                    <div class="form-check custom-checkbox mb-3 checkbox-success col-lg-5">
                                        <input type="checkbox" class="form-check-input" checked="" name="mp">
                                        <label class="form-check-label" for="troca">Usar MP</label>
                                    </div>
                                    <div class="form-check custom-checkbox mb-3 checkbox-success col-lg-5">
                                        <input type="checkbox" class="form-check-input" name="assas">
                                        <label class="form-check-label" for="troca">Usar Assas</label>
                                    </div>
                                </div>
                            </center>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary waves-effect waves-light">Atualizar Lara</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="changeBonus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addPct" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Change Bonus</h4>

                        <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <form method="post" action="mudarbonus">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="message-text" class="control-label">Porcentagem de bonus:</label>
                                <input class="form-control" type="text" name="bonus" placeholder="50">
                            </div>
                            <div class="form-group">
                                <label for="message-text" class="control-label">Bonus ativo:</label>
                                <input class="form-control" type="number" name="ativo" placeholder="1 = ativo, 0 = desativado">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary waves-effect waves-light">Mudar Bonus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="enviarMensagem" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="enviarMensagem" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Enviar Mensagem</h4>

                        <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <form method="post" action="enviarmsg">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="message-text" class="control-label">Tipo:</label>
                                <input class="form-control" type="text" name="type" placeholder="error,info,success,warning">
                            </div>
                            <div class="form-group">
                                <label for="message-text" class="control-label">Titulo:</label>
                                <input class="form-control" type="text" name="titulomsg" placeholder="titulo">
                            </div>
                            <div class="form-group">
                                <label for="message-text" class="control-label">Mensagem:</label>
                                <input class="form-control" type="text" name="msg" placeholder="mensagem">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary waves-effect waves-light">Enviar Mensagem</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div id="responsive-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addPct" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Configurações</h4>

                        <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <p>Opções de configuração!</p>
                        </center>
                    </div>
                    <div class="modal-footer text-center">
                        <center>
                            <button type="submit" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#changeBonus" class="btn btn-dark btn-sm">Bonus <i class="fa fa-gear" aria-hidden="true"></i></button>
                            <button type="submit" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#lara" class="btn btn-dark btn-sm">Lara <i class="fa fa-gear" aria-hidden="true"></i></button>
                        </center></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" style="margin-left: 0.5%">
            <div class="col-xl-12 pb-3">

<div class="card mb-3">

<div class="card-body">
<div class="mb-3 fw-semibold d-flex align-items-center">
<div class="flex-fill">Apostas Perigosas</div>

</div>

<?php 
$iii = 0;
foreach ($perigos as $perigo){ 
if (checkStatus($perigo->jogoident)){
    $aposta = getAposta($perigo->jogoident);
    $iii++;

    ?>
<div class="d-flex align-items-center">
<div>
<div class="w-40px h-40px fs-20px my-n1 rounded-pill d-flex align-items-center justify-content-center bg-theme-subtle text-theme">
<i class="fa-light fa-diamond-exclamation"></i>
</div>
</div>
<div class="flex-1 px-3">
<h6 class="mb-0 fw-semibold"><?=$perigo->modalidade?> - LOTERIA: <?=$aposta->campo_jogo_loteria?></h6>
<div class="text-muted small">Palpite: <?=$aposta->campo_jogo_palpite?> - VALOR: R$ <?=$perigo->valor?></div>
</div>
<div class="fs-20px">
<a href="cancelar/jogo/<?=$perigo->jogoident?>" class="text-body text-opacity-30"><i class="fa-solid fa-ban"></i></a>
</div>
</div>

<?php
        if ($iii !== count($perigos)){
            ?>

<hr class="opacity-1">
            <?php
        }
    }
 }?>


</div>

</div>

</div>
            <!--begin::Col-->
            <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">

                <!--begin::Card widget 4-->


                <div class="card mb-2">

                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-fill fw-semibold d-flex align-items-center"><i class="fa-brands fa-pix text-body text-opacity-25 my-n1 fs-4 me-2" style="
                            " aria-hidden="true"></i>Total de depositos</div>

                        </div>

                        <div class="d-flex align-items-center h3 mb-3">
                            <div>R$ <?=number_format($depositosvalorTotal, 2, ",", ".")?></div>

                        </div>

                        <div>
                            <div class="small fw-bold mb-2 text-body">Detalhes</div>
                            <div class="row">
                                <div class="col-5">
                                    <div>Pendentes</div>
                                    <div class="small text-body text-opacity-50"><?=$depositosaguardando?> sessoes</div>
                                </div>
                                <div class="col-4">R$ <?=number_format($depositosvalorTotalAguardando, 2, ",", ".")?></div>
                                <div class="col-3"> <?=number_format(calcularPorcentagem(($depositosaguardando + $depositosconcluidos), $depositosaguardando), 0)?>%</div>
                            </div>
                            <hr class="opacity-1 my-2">
                            <div class="row">
                                <div class="col-5">
                                    <div>Pago</div>
                                    <div class="small text-body text-opacity-50"><?=$depositosconcluidos?> sessoes</div>
                                </div>
                                <div class="col-4">R$ <?=number_format($depositosvalorTotalConcluido, 2, ",", ".")?></div>
                                <div class="col-3"> <?=number_format(calcularPorcentagem(($depositosaguardando + $depositosconcluidos), $depositosconcluidos), 0)?>%</div>
                            </div>
                            <hr class="opacity-1 my-2">
                            <div class="row">
                                <div class="col-5">
                                    <div>Hoje</div>
                                    <div class="small text-body text-opacity-50"><?=$depositosdiarios?> sessoes</div>
                                </div>
                                <div class="col-4">R$ <?=number_format($depositosvalorTotalDiario, 2, ",", ".")?></div>
                                <div class="col-3"><?=number_format(calcularPorcentagem(($depositosaguardando + $depositosconcluidos), $depositosdiarios), 0)?>%</div>
                            </div>
                        </div>
                    </div>

                </div>

                <!--end::Card widget 4--> 

                <!--begin::Card widget 5-->

                <div class="card card-flush h-md-50 mb-xl-10 mb-2">
                    <!--begin::Header-->
                    <div class="card-header">
                        <!--begin::Title-->
                        <div class="card-title d-flex flex-column">   
                            <!--begin::Info--> 
                            <div class="d-flex align-items-center">
                                <!--begin::Amount-->
                                <span class="fs-2hx  fw-semibold text-primary-500 me-1 align-self-start">R$</span>
                                <span class="fs-4 fw-bold text-primary-900 me-2 lh-1 ls-n2"><?=number_format(($depositosvalorTotal - $retiradasvalorTotalConcluido - $saldoUsers), 2, ",", ".")?></span>
                                <!--end::Amount-->

                                <!--begin::Badge-->

                                <!--end::Badge-->                
                            </div>
                            <!--end::Info--> 

                            <!--begin::Subtitle-->
                            <span class="text-primary-500 pt-1 fw-semibold fs-6">Saldo da banca</span>             
                            <!--end::Subtitle--> 
                        </div>
                        <!--end::Title-->         
                    </div>
                    <!--end::Header-->

                    <!--begin::Card body-->
                    <div class="card-body d-flex align-items-end pt-0">
                        <!--begin::Progress-->
                        <div class="d-flex align-items-center flex-column mt-3 w-100">
                            <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                <span class="fw-bolder fs-6 text-primary-900">Objetivo - 10.000,00</span>
                                <span class="fw-bold fs-6 text-primary-500"><?=number_format(calcularPorcentagem(10000, ($depositosvalorTotal - $retiradasvalorTotalConcluido - $saldoUsers)), 0)?>%</span>
                            </div>

                            <div class="h-8px mx-3 w-100 bg-light-success rounded">
                                <div class="bg-success rounded h-8px" role="progressbar" style="width: 62%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <!--end::Progress-->
                    </div>
                    <!--end::Card body-->
                </div><div class="card card-flush h-md-50 mb-xl-10">
                    <!--begin::Header-->
                    <div class="card-header">
                        <!--begin::Title-->
                        <div class="card-title d-flex flex-column">   
                            <!--begin::Info--> 
                            <div class="d-flex align-items-center">
                                <!--begin::Amount-->

                                <span class="fs-4 fw-bold text-primary-900 me-2 lh-1 ls-n2">Acessos</span>
                                <!--end::Amount-->

                                <!--begin::Badge-->

                                <!--end::Badge-->                
                            </div>
                            <!--end::Info--> 

                            <!--begin::Subtitle-->
                            <span class="text-primary-500 pt-1 fw-semibold fs-6">Total de acessos <?=$acessos?></span>             
                            <!--end::Subtitle--> 
                        </div>
                        <!--end::Title-->         
                    </div>
                    <!--end::Header-->

                    <!--begin::Card body-->
                    <div class="card-body d-flex align-items-end pt-0">
                        <!--begin::Progress-->
                        <div class="d-flex align-items-center flex-column mt-3 w-100">
                            <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                <span class="fw-bolder fs-6 text-primary-900">Hoje <?=$acessosdiarios?></span>
                                <span class="fw-bold fs-6 text-primary-500"><?=number_format(calcularPorcentagem(($acessos), $acessosdiarios), 0)?>%</span>
                            </div>

                            <div class="h-8px mx-3 w-100 bg-light-success rounded">
                                <div class="bg-success rounded h-8px" role="progressbar" style="width: <?=number_format(calcularPorcentagem(($acessos), $acessosdiarios), 0)?>%;" aria-valuenow="<?=number_format(calcularPorcentagem(($acessos), $acessosdiarios), 0)?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <!--end::Progress-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card widget 5-->    </div>
                <!--end::Col-->

                <!--begin::Col-->
                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
                    <!--begin::Card widget 6-->
                    <div class="card mb-2">

                        <div class="card-body">

                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-fill fw-semibold d-flex align-items-center"><i class="fa-brands fa-pix text-body text-opacity-25 my-n1 fs-4 me-2" style="
                                " aria-hidden="true"></i>Total de saques</div>

                            </div>

                            <div class="d-flex align-items-center h3 mb-3">
                                <div>R$ <?=number_format($retiradasvalorTotal, 2, ",", ".")?></div>

                            </div>

                            <div>
                                <div class="small fw-bold mb-2 text-body">Detalhes</div>
                                <div class="row">
                                    <div class="col-5">
                                        <div>Pendentes</div>
                                        <div class="small text-body text-opacity-50"><?=$retiradasaguardando?> sessoes</div>
                                    </div>
                                    <div class="col-4">R$ <?=number_format($retiradasvalorTotal, 2, ",", ".")?></div>
                                    <div class="col-3"><?=number_format(calcularPorcentagem(($retiradasaguardando + $retiradasconcluidas), $retiradasaguardando ), 0)?>%</div>
                                </div>
                                <hr class="opacity-1 my-2">
                                <div class="row">
                                    <div class="col-5">
                                        <div>Pago</div>
                                        <div class="small text-body text-opacity-50"><?=$retiradasconcluidas?> sessoes</div>
                                    </div>
                                    <div class="col-4">R$ <?=number_format($retiradasvalorTotalConcluido, 2, ",", ".")?></div>
                                    <div class="col-3"><?=number_format(calcularPorcentagem(($retiradasaguardando + $retiradasconcluidas), $retiradasconcluidas), 0)?>%</div>
                                </div>
                                <hr class="opacity-1 my-2">
                                <div class="row">
                                    <div class="col-5">
                                        <div>Hoje</div>
                                        <div class="small text-body text-opacity-50"><?=$retiradasdiarias?> sessao</div>
                                    </div>
                                    <div class="col-4">R$ <?=number_format($retiradasvalorTotalDiario, 2, ",", ".")?></div>
                                    <div class="col-3"><?=number_format(calcularPorcentagem(($retiradasaguardando + $retiradasconcluidas), $retiradasdiarias), 0)?>%</div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!--end::Card widget 6--> 


                    <!--begin::Card widget 7-->
                    <div class="card mb-2">

                        <div class="card-body">

                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-fill fw-semibold d-flex align-items-center"><i class="fa fa-play text-body text-opacity-25 my-n1 fs-4 me-2" style="
                                " aria-hidden="true"></i>Total de apostas</div>

                            </div>

                            <div class="d-flex align-items-center h3 mb-3">
                                <div>R$ <?=number_format(($jogodobichovalorJogado + $roletavalorJogado + $dadosvalorJogado), 2, ",", ".")?></div>

                            </div>

                            <div>
                                <div class="small fw-bold mb-2 text-body">Detalhes</div>
                                <div class="row">
                                    <div class="col-5">
                                        <div>Jogo do bicho</div>
                                        <div class="small text-body text-opacity-50"><?=$jogodobicho?> sessoes</div>
                                    </div>
                                    <div class="col-4">R$ <?=number_format($jogodobichovalorJogado, 2, ",", ".")?></div>
                                    <div class="col-3"><?=number_format(calcularPorcentagem(($jogodobicho + $dados + $roleta), $jogodobicho), 0)?>%</div>
                                </div>
                                <hr class="opacity-1 my-2">
                                <div class="row">
                                    <div class="col-5">
                                        <div>Roleta</div>
                                        <div class="small text-body text-opacity-50"><?=$roleta?> sessao</div>
                                    </div>
                                    <div class="col-4">R$ <?=number_format($roletavalorJogado, 2, ",", ".")?></div>
                                    <div class="col-3"><?=number_format(calcularPorcentagem(($jogodobicho + $dados + $roleta), $roleta), 0)?>%</div>
                                </div>
                                <hr class="opacity-1 my-2">
                                <div class="row">
                                    <div class="col-5">
                                        <div>Dados</div>
                                        <div class="small text-body text-opacity-50"><?=$dados?> sessoes</div>
                                    </div>
                                    <div class="col-4">R$ <?=number_format($dadosvalorJogado, 2, ",", ".")?></div>
                                    <div class="col-3"><?=number_format(calcularPorcentagem(($jogodobicho + $dados + $roleta), $dados), 0)?>%</div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!--end::Card widget 7-->    </div>
                    <!--end::Col-->

                    <!--begin::Col-->
                    <div class="col-lg-12 col-xl-12 col-xxl-6 mb-5 mb-xl-0">
                        <!--begin::Chart widget 3-->
                        <div class="card card-flush overflow-hidden h-md-100">
                           <div class="table-responsive">
                            <table class="table table-hover datatableon" id="table" data-bs-toggle="data-table">
                                <thead>
                                    <tr>
                                        <th class="border-top-0">#</th>
                                        <th class="border-top-0">Usuario</th>
                                        <th class="border-top-0">Email</th>
                                        <th class="border-top-0">Cargo</th>
                                        <th class="border-top-0">Creditos</th>
                                        <th class="border-top-0"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($users as $row) {
                                        if ($row->is_admin == 1) {
                                            $cargo = "Admin";
                                        } else {
                                            $cargo = "Membro";
                                        }
                                        echo '<tr>
                                        <td><i class="fa fa-user fa-2x"></i></td>
                                        <td>' . htmlentities($row->usuario) . '</td>
                                        <td><a href="#">' . htmlentities($row->email) . '</a></td>
                                        <td>' . htmlentities($cargo) . '</td>
                                        <td>' . htmlentities($row->credits) . ' R$</td>
                                        <td>
                                        <a onclick="change(' . $row->id . ')" class="text-info"><i class="fa fa-edit mr-1"></i></a>
                                        <a href="excluir/usuario/' . $row->id . '" class="text-info"><i class="fa fa-trash"></i></a>
                                        <a href="bloquear/usuario/' . $row->id . '" class="text-info"><i class="fa-light fa-user-lock"></i></a>
                                        </td>
                                        </tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        

                        
                        
                        
                    </div>
                    <!--end::Chart widget 3-->    </div>
                    <!--end::Col--> 
                </div>
                <!-- Footer Section Start -->
            </div>


            <?php
            foreach ($users as $row) {
                if ($row->is_admin == 1) {
                    $cargo = "Admin";
                } else {
                    $cargo = "Membro";
                }
                echo '
                <div class="modal fade" id="modalChange' . $row->id . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><i class="feather icon-edit mr-1"></i>Editar usuario</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
                </div>
                <form method="post" action="mudar/' . $row->id . '">
                <div class="modal-body text-left">
                <div class="form-group">
                <label>Nome do Usuario</label>
                <input type="text" class="form-control" name="user' . $row->id . '" placeholder="Usuario" value="' . $row->usuario . '">
                </div>
                <div class="form-group">
                <label>Email do Usuario</label>
                <input type="text" class="form-control" name="email' . $row->id . '" placeholder="Email" value="' . $row->email . '">
                </div>
                <div class="form-group">
                <label>Cargo do usuario</label>
                <input type="text" class="form-control" name="cargo' . $row->id . '" placeholder="Cargo" value="' . $cargo . '">
                </div>
                <div class="form-group">
                <label>Creditos</label>
                <input type="number" class="form-control" name="creditos' . $row->id . '" placeholder="Creditos" value="' . $row->credits . '">
                </div>
                </div>
                <div class="modal-footer">
                <button type="button" class="btn waves-effect waves-light btn-dark" data-bs-dismiss="modal">Fechar</button>
                <button type="submit" class="btn waves-effect waves-light btn-primary">Salvar</button>
                </div>
                </form>
                </div>
                </div>
                </div>
                ';
            }
            ?>
            <script>
                function checkAposta() {
                    var id = $('#jogoident').val();
                     $.ajax({
                                url: 'check/aposta/' + id,
                                type: 'GET',
                                success: function(data) {

                                   document.getElementById('apostaModalContent').innerHTML = data;
                                }
                    });
                    $('#apostaModal').modal('show');
                }
                function change(id) {
                    $('#modalChange' + id).modal('show');
                }

                function lixo(ids) {
                    Swal.fire({
                        title: 'Você tem certeza?',
                        text: "Que deseja excluir o usuario!",
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#6178ec',
                        cancelButtonColor: '#151824',
                        confirmButtonText: 'Deletar',
                        cancelButtonText: 'Cancelar'
                    }).then(result => {
                        if (result.value) {
                            $.ajax({
                                url: 'lixo/' + ids,
                                type: 'GET',
                                success: function(data) {

                                    Swal.fire(
                                        'Obaa!',
                                        'Usuario deletado com sucesso!',
                                        'success'
                                        )
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 1000);
                                }
                            });
                        } else if (result.dismiss === swal.DismissReason.cancel) {
                            Swal.fire(
                                'Opss!',
                                'Usuario não excluido!',
                                'error'
                                )
                        }
                    });
                }
            </script>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

            <?php if (isset($_SESSION['flashmsg'])) {
                $txt = $_SESSION['flashmsg']["text"];
                $type = $_SESSION['flashmsg']["type"];
                unset($_SESSION['flashmsg']); ?>
                <script>toastr.<?=$type?>('<?=$txt?>')</script>
            <?php } ?>
