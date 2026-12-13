<?php $this->extends('dashboard', ['title' => $title]); ?>

<div id="modalMania"></div>

<div class="modal modal-mybet d-none">
    <div class="modal-content">
        <div class="modal-title">
            <button class="btn btn-close-modal">
                <i class="fas fa-times-circle"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="container-mybet">
                <div class="container-resume">

                </div>
                <div class="container-poule">

                </div>
                <div class="container-resume">
                    <h1 class="title-resume">
                        Resumo
                    </h1>
                    <div class="content-resume">

                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <div class="container-result"></div>
        </div>
    </div>
</div>
<div class="main-games">
<section class="my-bets">
    <div class="container-inputs-bets">
          <div class="content-inputs-bets">
            <div class="form-group">
              <input type="date" id="inputData" min="2023-12-17" max="2023-12-21">
              <label for="inputData">Data</label>
            </div>

            <div class="form-group">
              <label for="filterStatus">Status</label>
              <select name="filterStatus" class="input-select" id="filterStatus">
                <option value="todos">Todos</option>
                <option value="2">Premiado</option>
                <option value="1">Aguardando</option>
                <option value="3">Não premiado</option>
              </select>
            </div>

            <div class="form-group">
              <label for="filterLoterie">Loterias</label>
              <select name="filterLoterie" class="input-select" id="filterLoterie">
                <option value="todos">Todos</option>
      </select>
            </div>

          </div>
        </div>
    <div class="container-games">
        <div class="content-games">

        </div>
    </div>
</section>
</div>
<script src="betsv2.js"></script>