<?php $this->extends('dashboard', ['title' => $title]); ?>
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <!-- Start col -->
        <div class="col-lg-12">
            <div class="card m-b-30">
                <div class="card-body">
                    <div class="row justify-content-center">
                        <div class="col-lg-4">
                            <div class="thankyou-content text-center my-5">
                                <?= $qrcode ?></br></br>
                                <h3 class="text-info">Aguardando leitura do qrcode...</h3>
                                <p class="my-4">Baixe o app GoogleAuthenticator e faça a leitura do qrcode.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End col -->
    </div>
</div>