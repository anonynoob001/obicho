<?php $this->extends('dashboard', ['title' => $title]); ?>



<div class="modal d-none modal-success">
    <div class="modal-content">
        <button class="btn btn-close-modal close-modal-success">
            <i class="fas fa-times-circle"></i>
        </button>
        <div class="modal-title">
            <img src="assets/images/success.svg" alt="Aposta realizada com sucesso!">
            <h1>Aposta concluída!</h1>
            <h2 id="text-message-success">Jogos realizados com sucesso, você pode ver suas aposta na aba <span class="hour-bet">Apostas</span>. Localizada no menu lateral.</h2>
        </div>
        <div class="modal-body">
            <div class="container-info-purchase">
                <div class="content-info-purchase">
                    <h1>PULE DA SORTE</h1>
                    <h2>SORTEIO: <span class="date-info-purchase"></span></h2>
                </div>
                <div class="content-info-history-purchase">
                    <h1 class="user-history">
                    </h1>
                    <h2 class="history-purchase">
                    </h2>
                </div>
            </div>
            <div class="container-list-purchase">
                <div class="header-list-purchase">
                    <div class="content-header-list">
                        <h1>Tipos de jogos: <span class="type-game"></span></h1>
                    </div>
                    <div class="content-header-list">
                        <button class="btn btn-showmore active">Ver menos <i class="fas fa-minus-circle"></i></button>
                    </div>
                </div>
                <div class="content-list-purchase">
                    <table id="injectGamesSuccess">

                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <div class="container-footer">
                <h3>Fique atento ao resultado. Boa sorte!</h3>
                <img src="https://bichomania.bet/assets/images/clover.svg" alt="">
            </div>
        </div>
    </div>
</div>


<section id="stepsGames" class="effect-first-step">
    <button class="btn-back" data-backstep="" style="display: none;">
        <span>
            <i class="fas fa-chevron-left"></i>
        </span>
        Voltar
    </button>
    <div class="header-steps">
        <div class="content-header-steps">
            <div class="progress-bar-off"></div>
            <div class="progress-bar">
                <span class="contents-progress modalities active">
                    <div class="line-progress"></div>
                    <div class="name-progress">Modalidade</div>
                    <div class="content-circle-progress">
                        <div class="item-progress">1</div>
                    </div>
                </span>
                <span class="contents-progress guess">
                    <div class="line-progress"></div>
                    <div class="name-progress">Palpite</div>
                    <div class="content-circle-progress">
                        <div class="item-progress">2</div>
                    </div>
                </span>
                <span class="contents-progress lotteries">
                    <div class="line-progress"></div>
                    <div class="name-progress">Loterias</div>
                    <div class="content-circle-progress">
                        <div class="item-progress">3</div>
                    </div>
                </span>
                <span class="contents-progress placements">
                    <div class="line-progress"></div>
                    <div class="name-progress">Colocações</div>
                    <div class="content-circle-progress">
                        <div class="item-progress">4</div>
                    </div>
                </span>
                <span class="contents-progress bet">
                    <div class="line-progress"></div>
                    <div class="name-progress">Valor da aposta</div>
                    <div class="content-circle-progress">
                        <div class="item-progress">5</div>
                    </div>
                </span>
            </div>
        </div>
    </div>
    <hr class="separator-steps">
    <article class="container-steps container-modalities" style="">
        <div class="header-modalities header-games">
            <h1 class="title">Escolha uma <span>modalidade</span></h1>
            <h2 class="subtitle">Selecione somente uma opção</h2>
        </div>
        <div class="content-modalities"></div>
        <div class="next-step">
            <button class="btn-next" data-nextstep=".container-groups">Próximo</button>
        </div>
    </article>

    <article class="container-steps container-groups" style="display: none;">
        <div class="header-groups header-games">
            <h1 class="title">Escolha um <span>grupo</span></h1>
            <h2 class="subtitle">Selecione um ou mais grupos</h2>
        </div>
        <div class="favorite-games">
            <a id="myFavoriteGames" class="btn-favorite">
                <div class="star-animate"></div><span class="text-favorite">Resgatar palpites favoritos?</span>
            </a>
        </div>
        <div class="container-select-animal">

        </div>
        <div class="next-step-desktop">
            <div class="next-step">
                <button class="btn-next" data-nextstep=".container-groups">Próximo</button>
            </div>
        </div>
    </article>

    <article class="container-steps container-keyboard" style="display: none;">
        <div class="header-keyboard header-games">
            <h1 class="title">Insira sua <span>aposta</span></h1>
            <h2 class="subtitle">Utilize o teclado virtual</h2>
        </div>
        <div class="favorite-games">
            <a id="myFavoriteGames" class="btn-favorite">
                <div class="star-animate"></div><span class="text-favorite">Resgatar palpites favoritos?</span>
            </a>
        </div>
        <div class="container-select-numbers">
            <div class="content-select-numbers">
                <!-- TECLADO DIGITAL -->
            </div>
            <div class="content-place-numbers">
                <!-- INPUTS -->
            </div>
        </div>
        <div class="next-step-desktop">
            <div class="next-step">
                <button class="btn-next" data-nextstep=".container-groups">Próximo</button>
            </div>
        </div>
    </article>

    <article class="container-steps container-lotteries" style="display: none;">
        <div class="header-lotteries header-games">
            <h1 class="title">Escolha a <span>loteria</span></h1>
            <h2 class="subtitle">Selecione uma opção</h2>
        </div>
        <div class="container-date-lot">
            <button id="sub-date-lot">
                <i class="fas fa-caret-left"></i>
            </button>
            <span id="date-lottery-selected" data-time="0" data-date="0000-00-00">00/00/0000</span>
            <button id="sum-date-lot">
                <i class="fas fa-caret-right"></i>
            </button>
        </div>
        <div class="content-lotteries">
            <!-- LOTERIAS -->
        </div>
        <div class="next-step-desktop">
            <div class="next-step">
                <button class="btn-next" data-nextstep=".container-groups">Próximo</button>
            </div>
        </div>
    </article>

    <article class="container-steps container-placements" style="display: none;">
        <div class="header-placements header-games">
            <!-- TÍTULO E SUBTÍTULO -->
        </div>
        <div class="content-placements">
            <!-- CHECKBOXS -->
        </div>
        <div class="next-step-desktop">
            <div class="next-step">
                <button class="btn-next" data-nextstep=".container-groups">Próximo</button>
            </div>
        </div>
    </article>

    <article class="container-steps container-purchase" style="display: none;">
        <div class="header-purchase header-games">
            <h1 class="title">Escolha o <span>valor</span></h1>
            <h2 class="subtitle">Insira o valor que você quer apostar</h2>
        </div>
        <div class="content-purchase">
            <div class="item-purchase value-bet">
                <label for="valueBet">R$</label>
                <input type="tel" placeholder="00,00" id="valueBet" value="1,00">
            </div>
            <div class="item-purchase">
                <input type="checkbox" name="Dividir valor aposta" id="divideStakes">
                <label for="divideStakes">Dividir valor para todas as apostas</label>
            </div>
        </div>
        <div class="content-favorite">
            <a id="saveFavoritesGuesses">
                <div class="star-animate"></div><span class="text-favorite">Favoritar seus palpites selecionados?</span>
            </a>
        </div>
        <hr class="separator-steps">
        <div class="step-final">
            <div class="content-final">
                <div class="content-amount-purchase">
                    <h2>TOTAL APOSTAS</h2>
                    <div class="value-bet-purchase">
                        <span>R$</span>
                        <span class="money-total">0,00</span>
                    </div>
                </div>
                <button id="sendGame" class="btn-final">Apostar</button>
            </div>
            <div id="error-text"></div>
            <div class="footer-purchase">
                <p>
                    <span><img src="https://bichomania.bet/assets/images/protected-payment.svg" alt="Pagamento seguro - Pule da Sorte"></span>
                    Todos os dados cadastrados em nossa plataforma está <strong>100% protegido</strong> com tecnologia de
                    ponta.
                    <br>
                    Processamos os pagamentos com <strong>segurança máxima</strong>, juntamente com o <strong>Mercado
                        Pago</strong>.
                </p>
            </div>
        </div>
    </article>

</section>

<section id="listItemsGame" style="display: none;">
    <div class="container-list-items">
        <div class="container-bets">
            <div class="content-bets"></div>
            <button title="Ver outras apostas" class="btn btn-scroll-bets">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        <div class="content-amount">
            <div class="amount">
                <h2>TOTAL APOSTAS</h2>
                <div class="value-bet">
                    <span>R$</span>
                    <span class="money-total">0,00</span>
                </div>
            </div>
            <div class="next-step-mobile">
                <div class="next-step">
                    <button class="btn-next" data-nextstep=".container-groups">Próximo</button>
                </div>
            </div>
        </div>
    </div>
</section>
