<?php $this->extends('dashboardadm', ['title' => $title]); ?>
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $title ?></h3>
        </div>

    </div>
    <div class="row">
        <!-- Start col -->
        <div class="col-lg-12">
            <div class="card m-b-30">
                <div class="card-body">
                    <div class="row justify-content-center">
                        <div class="col-lg-4">
                            <div class="thankyou-content text-center my-5">
                                <form method="POST" action="">
                                <i class="fa fa-lock fa-10x"></i><br><br>
                                <?php if (isset($_SESSION['flashmsg'])) { $txt = $_SESSION['flashmsg']["text"]; $type = $_SESSION['flashmsg']["type"]; unset($_SESSION['flashmsg']);?> 
                                    <div class="alert alert-bottom alert-danger alert-dismissible fade show " role="alert">
                                    <span> <?=$txt?>!</span>
                                    <button type="button" class="btn-close btn-close-white" data-dismiss="alert" aria-label="Close"></button>
                                </div>
                                    <?php } ?>
                                <input class="form-control" type="password" name="codigo" placeholder="<?=$code?>">
                                <h3 class="text-info">Aguardando codigo...</h3>
                                <p class="my-4">Abra o app GoogleAuthenticator e veja o codigo informado.</p>
                                <div class="button-list">
                                    <button type="submit" class="btn btn-info font-16"><i class="fa fa-check" aria-hidden="true"></i> Verificar Codigo</button>
                                  </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End col -->
    </div>
</div>