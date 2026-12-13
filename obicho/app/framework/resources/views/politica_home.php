<?php $this->extends('dashboard', ['title' => $title]); ?>

<style>
.header-signup {
  margin: 10px 0 30px;
  width: 100%;
}

.header-signup h1 {
    color: #f2f2f2 !important;
    font-size: 2.5rem !important;
    text-shadow: 0 0px 30px #FDD880 !important;
}
.header-signup h2 {
  color: #f2f2f2;
  font-size: 1rem;
  font-weight: 300;
  margin: 10px 0;
}
p.header-signup {
  color: #FDD880 !important;
}


.container-home .container-complete-signup {
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  color: #fff;
  margin: 30px auto 15px;
}

.container-home .container-complete-signup p a {
  color: var(--primary);
}

.container-home .btn-signup {
  margin: 15px;
  width: 100%;
  background: var(--primary);
  padding: 20px;
  border-radius: 5px;
  font-size: 1.5rem;
  font-weight: 700;
}

.container-home .message-error {
  background: var(--danger);
  width: 100%;
  color: #fff;
  padding: 20px;
  text-align: center;
  margin: 30px 0 0;
}

/* TERMOS, PRIVACIDADE, POLITICA, ETC... */
.container-mania {
  background-size: 300% 300%;
  animation: gradient 10s ease infinite;
  padding: 20px;
  min-height: 50vh;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
}

.content-mania {
  flex-direction: column;
}
</style>
<div class="container mx-auto max-w-[1280px] h-full p-3 sm:p-6"  style="
    width: 80%;
    margin-left: 10%;
"><div class="undefined flex flex-col w-full gap-2 justify-center items-center"><h1 class=" header-signup font-medium text-[20px] text-center">Política de Privacidade</h1><p class="text-[12px] sm:text-[15px] font-light text-center"></p></div><div id="terms" class="ps-6 pe-3 tracking-widest leading-relaxed text-sm decoration-inherit"><div><ol>
<li>
<p>Consentimento</p>
<ul>
<li style="list-style-type: disc;">
<p>Ao usar o nosso serviço você concorda com os seus termos e a nossa Política de Privacidade</p>
</li>
</ul>
</li>
<li>
<p>Informações coletadas</p>
<ul>
<li style="list-style-type: disc;">
<p>Para poder efetuar o registro, podemos solicitar informação como Nome, Email, celular, data de nascimento entre outras.</p>
</li>
</ul>
</li>
<li>
<p>Utilização da informação</p>
</li>
</ol>
<p>A informação fornecida por você é coletada para:</p>
<ul>
<li>
<p>Manter e operar com o nosso site</p>
</li>
<li>
<p>Analisar como você usa o nosso site</p>
</li>
<li>
<p>Desenvolver funcionalidades e produtos</p>
</li>
<li>
<p>Enviar emails para você</p>
</li>
<li>
<p>Evitar fraudes</p>
</li>
</ul>
<ol start="4">
<li>
<p>Proteção de Dados</p>
<ul>
<li style="list-style-type: disc;">
<p>Direito da exclusão: Você pode solicitar que seus dados pessoais&nbsp;sejam apagados em determinadas condições.</p>
</li>
<li style="list-style-type: disc;">
<p>Direito da retificação: Você pode solicitar que corrijamos informações imprecisas ou incorretas.</p>
</li>
</ul>
</li>
</ol>
<p>Se você deseja exercer algum desses direitos, entre em contato conosco.</p></div></div></div>
